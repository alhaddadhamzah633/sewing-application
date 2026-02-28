<?php

namespace App\Http\Controllers;

use App\Models\AuditTrail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AuditTrailController extends Controller
{
    /**
     * صفحة الإدارة + فلاتر + استجابة AJAX (tbody + pagination + إحصائيات)
     */
    public function index(Request $request)
    {
        [$auditTrails, $filters] = $this->search($request);

        // إحصائيات عامة (يمكن تحديثها بالواجهة من رد الـ AJAX)
        $statistics = [
            'total'   => $auditTrails->total(),
            'inserts' => AuditTrail::where('ChangeType', 'I')->count(),
            'updates' => AuditTrail::where('ChangeType', 'U')->count(),
            'deletes' => AuditTrail::where('ChangeType', 'D')->count(),
        ];

        // عند AJAX: نعيد HTML tbody + HTML الترقيم + إحصائيات محدثة
        if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
            $tbodyHtml = view('audit-trails._tbody', compact('auditTrails'))->render();

            // مهم: لا تنادي عرض الترقيم مباشرة. خليه هو يبني نفسه من الـ paginator.
            $paginationHtml = $auditTrails
                ->withQueryString()
                ->onEachSide(1)
                ->links()      // يرجّع HtmlString جاهز
                ->toHtml();    // نحوله سترنج

            // اختياري: إحصائيات أو أي بيانات إضافية
            $statistics = [
                'total'   => $auditTrails->total(),
                'inserts' => \App\Models\AuditTrail::where('ChangeType', 'I')->count(),
                'updates' => \App\Models\AuditTrail::where('ChangeType', 'U')->count(),
                'deletes' => \App\Models\AuditTrail::where('ChangeType', 'D')->count(),
            ];

            return response()->json([
                'ok'               => true,
                'tbody_html'       => $tbodyHtml,
                'pagination_html'  => $paginationHtml,
                'statistics'       => $statistics,
            ]);
        }


        // مصادر الفلاتر
        $tables = AuditTrail::query()->distinct()->pluck('TableName');
        $users  = User::where('IsActive', true)->get(['id', 'name', 'email']);

        // اعرض صفحة الإدارة (استبدل 'audit-trails.manage' باسم الـ view عندك)
        return view('audit-trails.manage', [
            'auditTrails' => $auditTrails,
            'filters'     => $filters,
            'tables'      => $tables,
            'users'       => $users,
            'statistics'  => $statistics,
        ]);
    }

    /**
     * تفكيك الفلاتر وبناء الاستعلام + إرجاع المجمّع مع القيم المطبقة
     */
    protected function search(Request $request): array
    {
        $search     = $request->input('q') ?? $request->input('search');
        $table      = $request->input('table');
        $changeType = $request->input('change_type');
        $userId     = $request->input('user_id');
        $dateFrom   = $request->input('date_from');
        $dateTo     = $request->input('date_to');

        $query = AuditTrail::with('changedByUser')
            ->orderBy('ChangeDate', 'desc');

        if ($search) {
            $query->where(function ($qq) use ($search) {
                $qq->where('TableName', 'like', "%{$search}%")
                    ->orWhere('Details',   'like', "%{$search}%")
                    ->orWhere('RecordID',  'like', "%{$search}%")
                    ->orWhereHas('changedByUser', function ($q) use ($search) {
                        $q->where('name',  'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($table)      $query->where('TableName',  $table);
        if ($changeType) $query->where('ChangeType', $changeType);
        if ($userId)     $query->where('ChangedBy',  $userId);
        if ($dateFrom)   $query->whereDate('ChangeDate', '>=', $dateFrom);
        if ($dateTo)     $query->whereDate('ChangeDate', '<=', $dateTo);

        $auditTrails = $query->paginate(20)->appends($request->query());

        return [$auditTrails, [
            'q'           => $search,
            'table'       => $table,
            'change_type' => $changeType,
            'user_id'     => $userId,
            'date_from'   => $dateFrom,
            'date_to'     => $dateTo,
        ]];
    }

    /**
     * عرض سجل (للـ AJAX يعيد JSON لملء النموذج/بريفيو)
     */
    public function show(Request $request, AuditTrail $auditTrail)
    {
        $auditTrail->load('changedByUser');

        if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
            // صياغة التاريخ كنص ISO بسيط ليسهل عرضه
            $auditTrail->ChangeDate = optional($auditTrail->ChangeDate)->format('Y-m-d H:i:s');

            return response()->json([
                'ok'          => true,
                'auditTrail'  => $auditTrail,
            ]);
        }

        // عرض تقليدي (لو احتجته)
        return view('audit-trails.show', compact('auditTrail'));
    }

    /**
     * حذف سجل تدقيق — يدعم AJAX (JSON) وسينكروني (Redirect)
     */
    public function destroy(Request $request, AuditTrail $auditTrail)
    {
        DB::beginTransaction();
        try {
            // تسجيل عملية الحذف نفسها
            self::log(
                'audit_trails',
                $auditTrail->id,
                'D',
                'حذف سجل التدقيق: ' . $auditTrail->TableName . ' - ' . $auditTrail->ChangeDate,
                Auth::id()
            );

            $auditTrail->delete();
            DB::commit();

            if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
                return $this->jsonOk('تم حذف سجل التدقيق.');
            }

            return redirect()->route('audit-trails.index')
                ->with('success', 'تم حذف سجل التدقيق بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
                return $this->jsonErr(['error' => [$e->getMessage()]], 500);
            }

            return back()->with('error', 'حدث خطأ أثناء حذف سجل التدقيق: ' . $e->getMessage());
        }
    }

    /**
     * تصدير CSV (تبقى كما هي). عند AJAX نعيد رسالة نجاح بسيطة (مع رابط لو حبيت تولّد وتخزن)
     */
    public function export(Request $request)
    {
        $query = AuditTrail::with('changedByUser')
            ->orderBy('ChangeDate', 'desc');

        if ($request->filled('table'))       $query->where('TableName',  $request->table);
        if ($request->filled('change_type')) $query->where('ChangeType', $request->change_type);
        if ($request->filled('date_from'))   $query->whereDate('ChangeDate', '>=', $request->date_from);
        if ($request->filled('date_to'))     $query->whereDate('ChangeDate', '<=', $request->date_to);

        $auditTrails = $query->get();

        $fileName = 'audit_trails_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function () use ($auditTrails) {
            $file = fopen('php://output', 'w');
            // UTF-8 BOM
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'التاريخ والوقت',
                'الجدول',
                'معرف السجل',
                'نوع التغيير',
                'المستخدم',
                'التفاصيل'
            ]);

            foreach ($auditTrails as $trail) {
                fputcsv($file, [
                    optional($trail->ChangeDate)->format('Y-m-d H:i:s'),
                    $trail->TableName,
                    $trail->RecordID,
                    $this->getChangeTypeArabic($trail->ChangeType),
                    optional($trail->changedByUser)->name ?? 'غير معروف',
                    $trail->Details
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * تنظيف السجلات الأقدم من N يوم — يدعم AJAX
     */
    public function cleanup(Request $request)
    {
        $request->validate([
            'days' => 'required|integer|min:1|max:365'
        ]);

        $days = (int) $request->days;
        $cutoffDate = now()->subDays($days);

        DB::beginTransaction();
        try {
            $deletedCount = AuditTrail::where('ChangeDate', '<', $cutoffDate)->delete();
            DB::commit();

            // تسجيل العملية
            self::log(
                'audit_trails',
                0,
                'D',
                'تنظيف سجلات التدقيق الأقدم من ' . $days . ' يوم. تم حذف ' . $deletedCount . ' سجل.',
                Auth::id()
            );

            if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
                return $this->jsonOk('تم التنظيف بنجاح. المحذوف: ' . $deletedCount);
            }

            return redirect()->route('audit-trails.index')
                ->with('success', 'تم تنظيف ' . $deletedCount . ' سجل تدقيق بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
                return $this->jsonErr(['error' => [$e->getMessage()]], 500);
            }

            return back()->with('error', 'حدث خطأ أثناء تنظيف السجلات: ' . $e->getMessage());
        }
    }

    /* ======================= مساعدات العرض/الـ AJAX ======================= */

    protected function rowHtml(AuditTrail $trail): string
    {
        $trail->load('changedByUser');
        return view('audit-trails._row', ['row' => $trail])->render();
    }

    protected function jsonOk(string $message, AuditTrail $trail = null)
    {
        return response()->json([
            'ok'        => true,
            'message'   => $message,
            'audit'     => $trail,
            'row_html'  => $trail ? $this->rowHtml($trail) : null,
        ]);
    }

    protected function jsonErr($errors, int $status = 422)
    {
        return response()->json([
            'ok'     => false,
            'errors' => $errors instanceof \Illuminate\Support\MessageBag ? $errors->toArray() : (array)$errors,
        ], $status);
    }

    private function getChangeTypeArabic($changeType)
    {
        $types = ['I' => 'إضافة', 'U' => 'تعديل', 'D' => 'حذف'];
        return $types[$changeType] ?? $changeType;
    }

    /**
     * تسجيل عملية
     */
    public static function log($tableName, $recordId, $changeType, $details, $changedBy)
    {
        AuditTrail::create([
            'TableName'  => $tableName,
            'RecordID'   => $recordId,
            'ChangeType' => $changeType,
            'Details'    => $details,
            'ChangedBy'  => $changedBy,
            'ChangeDate' => now(),
        ]);
    }
}
