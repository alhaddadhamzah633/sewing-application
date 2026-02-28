<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\AccountType;
use App\Models\Currency;
use App\Models\Company;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AccountsExport;
use App\Imports\AccountsImport;


class AccountController extends Controller
{
    /**
     * عرض قائمة الحسابات + الشجرة المحاسبية.
     */
    public function index()
    {
        // جدول مسطّح مع paginate
        $accounts = Account::with(['type', 'parent', 'currency', 'company'])
            ->orderBy('code')
            ->paginate(25);

        // جذور الشجرة مع تحميل الأبناء المتكرّر (childrenRecursive)
        $treeRoots = Account::with(['childrenRecursive', 'type'])
            ->roots()
            ->orderBy('code')
            ->get();

        return view('accounts.index', compact('accounts', 'treeRoots'));
    }

    /**
     * (اختياري) شجرة كـ JSON لاستعمالها بالـ AJAX.
     */
    public function tree()
    {
        $roots = Account::with(['childrenRecursive', 'type'])
            ->roots()
            ->orderBy('code')
            ->get();

        return response()->json($roots);
    }

    /**
     * صفحة إنشاء حساب جديد.
     */
   public function create()
{
    $accountTypes = AccountType::orderBy('name')->get();
    $currencies   = Currency::orderBy('name')->get();
    $companies    = Company::orderBy('name')->get();
    $parents      = Account::orderBy('code')->get();

    // كود ابتدائي عند فتح الصفحة (بدون اختيار أب)
    // لو في old('parent_id') (رجوع من فشل تحقق) نولّد على أساسه
    $oldParentId = old('parent_id');
    if ($oldParentId) {
        $initialCode = $this->generateChildCode((int) $oldParentId);
    } else {
        $initialCode = $this->generateRootCode();
    }

    return view('accounts.create', compact(
        'accountTypes',
        'currencies',
        'companies',
        'parents',
        'initialCode'
    ));
}


     public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:191',
            'account_type_id' => 'required|exists:account_types,id',
            'parent_id'       => 'nullable|exists:accounts,id',
            'currency_id'     => 'nullable|exists:currencies,id',
            'company_id'      => 'nullable|exists:companies,id',
            'description'     => 'nullable|string',
            'code'            => 'nullable|string|max:50',
        ]);

        $parentId = $request->input('parent_id');

        if (empty($parentId)) {
            $code = $this->generateRootCode();
        } else {
            $code = $this->generateChildCode((int) $parentId);
        }

        $data = [
            'code'            => $code,
            'name'            => $request->input('name'),
            'account_type_id' => $request->input('account_type_id'),
            'parent_id'       => $parentId ?: null,
            'currency_id'     => $request->input('currency_id'),
            'company_id'      => $request->input('company_id'),
            'description'     => $request->input('description'),
            'is_leaf'         => $request->boolean('is_leaf', true),
            'is_active'       => $request->boolean('is_active', true),
        ];

        $data['level'] = $this->resolveLevel($parentId);

        Account::create($data);

        return redirect()
            ->route('accounts.index')
            ->with('success', "تم إضافة الحساب بنجاح. كود الحساب: {$code}");
    }



    /**
     * عرض حساب واحد (نوجّه إلى edit).
     */
    public function show(Account $account)
    {
        return redirect()->route('accounts.edit', $account);
    }

    /**
     * صفحة تعديل حساب.
     */
    public function edit(Account $account)
    {
        $accountTypes = AccountType::orderBy('name')->get();
        $currencies   = Currency::orderBy('name')->get();
        $companies    = Company::orderBy('name')->get();

        // استبعاد الحساب نفسه من قائمة الآباء حتى لا يكون أب نفسه
        $parents = Account::where('id', '!=', $account->id)
            ->orderBy('code')
            ->get();

        return view('accounts.edit', compact('account', 'accountTypes', 'currencies', 'companies', 'parents'));
    }

    /**
     * تحديث بيانات الحساب.
     *
     * ملاحظة:
     * - هنا نترك الكود كما هو (لا نعيد توليده تلقائياً عند التعديل) حتى لا نخرب الترميز.
     * - لو أردت تغيير الكود تلقائياً عند تغيير الأب؛ هذا يحتاج منطق إضافي لإعادة ترقيم الأبناء أيضاً.
     */
    public function update(Request $request, Account $account)
    {
        $request->validate([
            'name'            => 'required|string|max:191',
            'account_type_id' => 'required|exists:account_types,id',
            'parent_id'       => 'nullable|exists:accounts,id',
            'currency_id'     => 'nullable|exists:currencies,id',
            'company_id'      => 'nullable|exists:companies,id',
            'description'     => 'nullable|string',
            'code'            => 'required|string|max:50|unique:accounts,code,' . $account->id,
        ]);

        $parentId = $request->input('parent_id');

        $data = [
            'code'            => $request->input('code'), // هنا نسمح بتعديله يدويًا
            'name'            => $request->input('name'),
            'account_type_id' => $request->input('account_type_id'),
            'parent_id'       => $parentId ?: null,
            'currency_id'     => $request->input('currency_id'),
            'company_id'      => $request->input('company_id'),
            'description'     => $request->input('description'),
            'is_leaf'         => $request->boolean('is_leaf', $account->is_leaf),
            'is_active'       => $request->boolean('is_active', $account->is_active),
        ];

        // إعادة احتساب level عند تغيير الأب
        $data['level'] = $this->resolveLevel($parentId);

        $account->update($data);

        return redirect()
            ->route('accounts.index')
            ->with('success', 'تم تحديث الحساب بنجاح.');
    }

    /**
     * حذف (Soft Delete) حساب.
     */
    public function destroy(Account $account)
    {
        $account->delete();

        return redirect()
            ->route('accounts.index')
            ->with('success', 'تم حذف الحساب.');
    }

    /**
     * استعادة حساب محذوف.
     */
    public function restore($id)
    {
        $account = Account::withTrashed()->findOrFail($id);
        $account->restore();

        return redirect()
            ->route('accounts.index')
            ->with('success', 'تم استعادة الحساب.');
    }

       // حساب مستوى الحساب من الأب
    private function resolveLevel($parentId)
    {
        if (!$parentId) {
            return 1;
        }

        $parent = Account::find($parentId);
        if (!$parent) {
            return 1;
        }

        return (int) $parent->level + 1;
    }

    /**
     * توليد كود لحساب رئيسي (بدون أب).
     * يبدأ من 1 ثم 2 ثم 3 ...
     */
    private function generateRootCode(): string
    {
        $maxRootCode = Account::whereNull('parent_id')
            ->selectRaw('MAX(CAST(code AS UNSIGNED)) as max_code')
            ->value('max_code');

        if (!$maxRootCode) {
            return '1';
        }

        return (string) ((int) $maxRootCode + 1);
    }

    /**
     * توليد كود ابن جديد تحت أب معيّن حسب القاعدة:
     * level الأب = طول رقم التسلسل.
     * مثال:
     * - parent level=1, code=1 → الأبناء: 11, 12, 13...
     * - parent level=2, code=11 → الأبناء: 1101, 1102...
     */
    private function generateChildCode(int $parentId): string
    {
        $parent = Account::findOrFail($parentId);

        $parentCode  = (string) $parent->code;
        $parentLevel = (int) $parent->level;

        $suffixLength = max(1, $parentLevel);

        $maxChildCode = Account::where('parent_id', $parentId)->max('code');

        if (!$maxChildCode) {
            $nextSeq = 1;
        } else {
            $suffixStr = substr($maxChildCode, strlen($parentCode));
            $suffixInt = (int) $suffixStr;
            $nextSeq   = $suffixInt + 1;
        }

        $suffix = str_pad((string) $nextSeq, $suffixLength, '0', STR_PAD_LEFT);

        return $parentCode . $suffix;
    }
    /**
     * تصدير دليل الحسابات (مبدئيًا: ملف CSV بسيط).
     * لاحقًا تستطيع استبدالها بمكتبة Maatwebsite\Excel.
     */
          /**
     * تصدير دليل الحسابات إلى ملف إكسل (شجرة محاسبية).
     */
    public function export()
    {
        return Excel::download(new AccountsExport, 'accounts-chart.xlsx');
    }

    /**
     * استيراد دليل الحسابات من ملف إكسل/CSV.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(new AccountsImport, $request->file('file'));
        } catch (\Throwable $e) {
            return redirect()
                ->route('accounts.index')
                ->with('error', 'حدث خطأ أثناء استيراد الملف: ' . $e->getMessage());
        }

        // رسالة النجاح تم وضعها داخل AccountsImport -> session()->flash('success', ...)
        return redirect()->route('accounts.index');
    }

    /**
     * إرجاع الكود المتوقع لحساب جديد (رئيسي أو فرعي) للـ AJAX.
     */
   public function nextCode(Request $request)
{
    $parentId = $request->query('parent_id');

    if (!$parentId) {
        // حساب رئيسي (بدون أب)
        $code = $this->generateRootCode();
    } else {
        // حساب فرعي
        $code = $this->generateChildCode((int) $parentId);
    }

    return response()->json([
        'success' => true,
        'code'    => $code,
    ]);
}

}
