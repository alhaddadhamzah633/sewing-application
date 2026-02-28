<?php
// app/Http/Controllers/DetailInvoiceController.php

namespace App\Http\Controllers;
  // ← أضِف هذا
use App\Models\DetailInvoice;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailInvoiceController extends Controller
{
   /**
     * عرض قائمة جميع الفواتير مع إمكانية البحث
     */
    public function index(Request $request)
{
    $query = DetailInvoice::with(['customer', 'user', 'orderItems', 'payments']);
    
    // البحث برقم الفاتورة
    if ($request->has('invoice_number') && $request->invoice_number != '') {
        $query->whereRaw("CAST(invoice_number AS CHAR) LIKE ?", ['%' . $request->invoice_number . '%']);
    }
    
    // البحث بالتاريخ من - إلى
    if ($request->has('date_from') && $request->date_from != '') {
        $query->where('date', '>=', $request->date_from);
    }
    
    if ($request->has('date_to') && $request->date_to != '') {
        $query->where('date', '<=', $request->date_to);
    }
    
    // البحث بنوع الخياطة
    if ($request->has('sewing_type') && $request->sewing_type != '') {
        $query->where('sewing_type', $request->sewing_type);
    }
    
    // البحث بحالة الفاتورة
    if ($request->has('status') && $request->status != '') {
        $query->where('status', $request->status);
    }

    // البحث بالعميل (اسم جزئي/كامل – كود عميل – رقم الهاتف)
    if ($request->filled('customer_query')) {
        $customerQuery = trim($request->customer_query);

        $query->where(function ($q) use ($customerQuery) {
            // بالاسم أو الهاتف من جدول العملاء
            $q->whereHas('customer', function ($c) use ($customerQuery) {
                $c->where('name', 'like', '%' . $customerQuery . '%')
                  ->orWhere('phone', 'like', '%' . $customerQuery . '%');
            });

            // لو المستخدم أدخل رقم فقط نسمح بالبحث على كود العميل (id)
            if (is_numeric($customerQuery)) {
                $q->orWhere('customer_id', (int) $customerQuery);
            }
        });
    }
    
    // عدد العناصر في الصفحة (مع قيمة افتراضية)
    $perPage = $request->get('per_page', 10);
    
    $invoices = $query->latest()->paginate($perPage);
    
    // إضافة معاملات البحث إلى links Pagination
    $invoices->appends($request->except('page'));
    
    // حساب إجمالي عدد القطع بعد نفس الفلاتر
    $totalClothesCount = (clone $query)->sum('clothes_count');
    
    $sewingTypes     = ['حباكة', 'دعسة', 'جينز'];
    $statuses        = ['مسودة', 'جاري', 'جاهز', 'منتهي'];
    $perPageOptions  = [5, 10, 20, 50, 100];
    
    return view('detail-invoices.index', compact(
        'invoices', 
        'totalClothesCount', 
        'sewingTypes', 
        'statuses',
        'perPageOptions'
    ));
}

   /**
     * عرض نموذج إنشاء فاتورة جديدة
     */
    public function create()
    {
        $customers = Customer::where('active', true)->get();
        $users = User::where('active', true)->get();
        $sewingTypes = ['حباكة', 'دعسة', 'جينز'];
        
        // الحصول على رقم الفاتورة التالي تلقائياً
        $nextInvoiceNumber = $this->getNextInvoiceNumber();

        return view('detail-invoices.create', compact(
            'customers', 
            'users', 
            'sewingTypes',
            'nextInvoiceNumber'
        ));
    }

    /**
     * حفظ الفاتورة الجديدة (مثل API)
     */
    /**
     * حفظ الفاتورة الجديدة (مثل API)
     */
    public function store(Request $request)
    {
        $request->validate([
            'invoice_number' => 'nullable|string|unique:detail_invoices',
            'date' => 'required|date',
            'sewing_type' => 'required|in:حباكة,دعسة,جينز',
            'clothes_count' => 'required|integer|min:1',
            'customer_id' => 'nullable|exists:customers,id',
            'delivery_date' => 'required|date|after_or_equal:date',
            'sewing_date' => 'nullable|date',
            'customer_name' => 'nullable|string|required_without:customer_id',
            'customer_phone' => 'nullable|string',
            'customer_email' => 'nullable|email',
            'customer_address' => 'nullable|string',
              'note' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            $data = $request->only([
                'invoice_number', 'date', 'sewing_type', 'clothes_count',
                'customer_id', 'delivery_date', 'sewing_date','note'
            ]);

            // توليد رقم الفاتورة تلقائيًا إذا لم يتم إدخاله
            if (empty($data['invoice_number'])) {
                $data['invoice_number'] = $this->getNextInvoiceNumber();
            }

            // إضافة حقول إضافية مع القيم الافتراضية (تم إزالة transferred)
            $data['user_id'] = auth()->id();
            $data['status'] = 'مسودة';
            $data['payment_status'] = 'غير مدفوع';

            // إنشاء عميل جديد إذا تم إدخال بياناته
            if (empty($data['customer_id']) && $request->filled('customer_name')) {
                $customer = Customer::create([
                    'name' => $request->customer_name,
                    'phone' => $request->customer_phone,
                    'email' => $request->customer_email,
                    'address' => $request->customer_address,
                    'active' => true
                ]);
                $data['customer_id'] = $customer->id;
            }

            // التحقق من وجود customer_id أو بيانات عميل جديد
            if (empty($data['customer_id']) && !$request->filled('customer_name')) {
                throw new \Exception('يجب اختيار عميل موجود أو إضافة عميل جديد');
            }

            $invoice = DetailInvoice::create($data);

            DB::commit();
            
            return redirect()->route('detail-invoices.show', $invoice->id)
                ->with('success', 'تم إنشاء الفاتورة بنجاح');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء إنشاء الفاتورة: ' . $e->getMessage())
                         ->withInput();
        }
    }

    /**
     * الحصول على رقم الفاتورة التالي
     */
    private function getNextInvoiceNumber()
    {
        $maxNumber = DetailInvoice::withTrashed()
            ->selectRaw('MAX(CAST(invoice_number AS UNSIGNED)) as max_number')
            ->value('max_number');

        return ((int) $maxNumber) + 1;
    }

    /**
     * عرض تفاصيل فاتورة محددة
     */
    public function show($id)
    {
        $invoice = DetailInvoice::with([
            'customer',
            'user',
            'orderItems.item',
            'orderItems.accessories',
            'payments'
        ])->findOrFail($id);

        $totalOrders = $invoice->orderItems->count();
        $completedOrders = $invoice->orderItems->where('order_status', \App\Models\OrderItem::STATUS_COMPLETED)->count();
        $allOrdersCompleted = $totalOrders > 0 && $completedOrders === $totalOrders;
        $user = auth()->user();
        $canIssueStock = $allOrdersCompleted && !$invoice->products_issued && $user && $user->hasPermission('inventory_transactions.create');
        $canTransferAccounting = $invoice->products_issued && !$invoice->transferred && $user && $user->hasPermission('journal_entries.create');
        $isIssued = (bool) $invoice->products_issued;
        $isTransferred = (bool) $invoice->transferred;

        return view('detail-invoices.show', compact(
            'invoice',
            'allOrdersCompleted',
            'canIssueStock',
            'canTransferAccounting',
            'isIssued',
            'isTransferred',
            'completedOrders',
            'totalOrders'
        ));
    }

    /**
     * عرض نموذج تعديل الفاتورة
     */
    public function edit($id)
    {
        $invoice = DetailInvoice::findOrFail($id);
        if ($invoice->transferred) {
            return redirect()->route('detail-invoices.show', $invoice->id)
                ->with('error', 'لا يمكن تعديل الفاتورة بعد تحويلها محاسبياً.');
        }
        $customers = Customer::where('active', true)->get();
        $users = User::where('active', true)->get();
        $sewingTypes = ['حباكة', 'دعسة', 'جينز']; // تم التعديل
        $statuses = ['مسودة', 'جاري', 'جاهز', 'منتهي']; // تم التعديل
        $paymentStatuses = ['غير مدفوع', 'مدفوع جزئياً', 'مدفوع كلياً']; // تم التعديل
        
        return view('detail-invoices.edit', compact('invoice', 'customers', 'users', 'sewingTypes', 'statuses', 'paymentStatuses'));
    }

    /**
     * تحديث الفاتورة
     */
     /**
     * تحديث الفاتورة (محدث ليكون مشابهاً للـ API)
     */
    public function update(Request $request, $id)
    {
        $invoice = DetailInvoice::findOrFail($id);
        
        $request->validate([
            'invoice_number' => 'required|string|unique:detail_invoices,invoice_number,' . $id,
            'date' => 'required|date',
            'sewing_type' => 'required|in:حباكة,دعسة,جينز',
            'clothes_count' => 'required|integer|min:1',
            'customer_id' => 'nullable|exists:customers,id',
            'delivery_date' => 'required|date|after_or_equal:date',
            'sewing_date' => 'nullable|date',
            'customer_name' => 'nullable|string|required_without:customer_id',
            'customer_phone' => 'nullable|string',
            'customer_email' => 'nullable|email',
            'customer_address' => 'nullable|string',
              'note' => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            $data = $request->only([
                'invoice_number', 'date', 'sewing_type', 'clothes_count',
                'customer_id', 'delivery_date', 'sewing_date', 'status', 'payment_status'
            ]);

            // إضافة حقول إضافية
            $data['user_id'] = auth()->id();

            // إنشاء عميل جديد إذا تم إدخال بياناته
            if (empty($data['customer_id']) && $request->filled('customer_name')) {
                $customer = Customer::create([
                    'name' => $request->customer_name,
                    'phone' => $request->customer_phone,
                    'email' => $request->customer_email,
                    'address' => $request->customer_address,
                    'active' => true
                ]);
                $data['customer_id'] = $customer->id;
            }

            // التحقق من وجود customer_id أو بيانات عميل جديد
            if (empty($data['customer_id']) && !$request->filled('customer_name')) {
                throw new \Exception('يجب اختيار عميل موجود أو إضافة عميل جديد');
            }

            $invoice->update($data);

            DB::commit();
            
            return redirect()->route('detail-invoices.show', $invoice->id)
                ->with('success', 'تم تحديث الفاتورة بنجاح');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء تحديث الفاتورة: ' . $e->getMessage())
                         ->withInput();
        }
    } 
    /**
     * حذف الفاتورة
     */
    public function destroy($id)
    {
        $invoice = DetailInvoice::findOrFail($id);
        
        DB::beginTransaction();
        try {
            $invoice->delete();
            DB::commit();
            
            return redirect()->route('detail-invoices.index')
                ->with('success', 'تم حذف الفاتورة بنجاح');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء حذف الفاتورة: ' . $e->getMessage());
        }
    }
    public function printSalePdf($id)
{
    $invoice = DetailInvoice::with([
        'customer',
        'user',
        'orderItems.item',
        'orderItems.accessories.accessoryType',
        'orderItems.accessories.embroideryType',
        'payments'
    ])->findOrFail($id);

    // حساب المجاميع
    $ordersTotal      = $invoice->orderItems->sum('total');
    $accessoriesTotal = $invoice->orderItems->flatMap->accessories->sum('total');
    $subtotal         = $ordersTotal + $accessoriesTotal;
    $discount         = 0;  // عدّل إذا عندك خصومات
    $tax              = 0;  // عدّل إذا عندك ضريبة
    $finalTotal       = $subtotal - $discount + $tax;
    $paid             = $invoice->payments->where('status', '!=', 'ملغى')->sum('paid_amount');
    $remaining        = $finalTotal - $paid;

    $data = compact('invoice','ordersTotal','accessoriesTotal','subtotal','discount','tax','finalTotal','paid','remaining');

    $pdf = Pdf::loadView('pdf.invoices.sale', $data)->setOptions([
        'isHtml5ParserEnabled'     => true,
        'isRemoteEnabled'          => true,
        'defaultFont'              => 'Tajawal',
        'isPhpEnabled'             => true,
        'isFontSubsettingEnabled'  => true,
    ]);

    return $pdf->download('invoice-'.$invoice->invoice_number.'.pdf');
}

public function printMeasurementsPdf($id)
{
    $invoice = DetailInvoice::with([
        'customer',
        'user',
        'orderItems.item',
        'orderItems.orderMeasurements.measurementEncoding' // إن كان اسم العلاقة مختلف عدّله
    ])->findOrFail($id);

    $data = compact('invoice');

    $pdf = Pdf::loadView('pdf.invoices.measurements', $data)->setOptions([
        'isHtml5ParserEnabled'     => true,
        'isRemoteEnabled'          => true,
        'defaultFont'              => 'Tajawal',
        'isPhpEnabled'             => true,
        'isFontSubsettingEnabled'  => true,
    ]);

    return $pdf->download('measurements-'.$invoice->invoice_number.'.pdf');
}
}