<?php

namespace App\Exports;

use App\Models\Account;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class AccountsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    /**
     * البيانات المصدَّرة (مرتّبة بحسب الكود = شجرة مرتبة).
     */
    public function collection()
    {
        return Account::with(['type', 'parent', 'currency', 'company'])
            ->orderBy('code')
            ->get();
    }

    /**
     * عناوين الأعمدة (تظهر في الصف الأول من ملف إكسل).
     * ملاحظة: الترتيب مهم لأنه نفسه اللي بنستخدمه في الاستيراد.
     */
    public function headings(): array
    {
        return [
            'كود الحساب',        // [0] code
            'اسم الحساب',        // [1] name
            'نوع الحساب',        // [2] type_name
            'كود الحساب الأب',   // [3] parent_code
            'كود العملة',        // [4] currency_code
            'رقم الشركة',        // [5] company_name
            'حساب نهائي؟',       // [6] is_leaf
            'مفعّل؟',            // [7] is_active
            'الوصف',             // [8] description
            'المستوى',           // [9] level (اختياري – الاستيراد يتجاهله)
        ];
    }

    /**
     * طريقة تحويل كل حساب إلى صف داخل الإكسل.
     */
    public function map($acc): array
    {
        // لإظهار شكل الشجرة في الإكسل: نضيف مسافات/شرطة حسب مستوى الحساب
        $indentedName = str_repeat('— ', max(0, ((int) $acc->level - 1))) . $acc->name;

        return [
            $acc->code,
            $indentedName,
            $acc->type?->name,
            $acc->parent?->code,
            $acc->currency?->code,
            $acc->company?->id,
            $acc->is_leaf ? 1 : 0,
            $acc->is_active ? 1 : 0,
            $acc->description,
            $acc->level, // هذه فقط عرض إضافي في الإكسل
        ];
    }
}
