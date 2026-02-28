<?php

namespace App\Imports;

use App\Models\Account;
use App\Models\AccountType;
use App\Models\Currency;
use App\Models\Company;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class AccountsImport implements ToCollection
{
    /**
     * يتم تنفيذ هذه الدالة بعد قراءة ملف الإكسل كاملًا.
     *
     * $rows عبارة عن Collection من الصفوف،
     * كل صف عبارة عن مصفوفة [col0, col1, col2, ...]
     */
    public function collection(Collection $rows)
    {
        if ($rows->isEmpty()) {
            return;
        }

        // كاش للمرجعيات لتقليل الاستعلامات
        $typesByName = AccountType::all()->keyBy('name');  // نوع الحساب بالاسم
        $currByCode  = Currency::all()->keyBy('code');     // كود العملة
        $compByName  = Company::all()->keyBy('name');      // اسم الشركة
        $accByCode   = Account::all()->keyBy('code');      // كود الحساب -> Account

        $created = 0;
        $updated = 0;
        $skipped = 0;

        foreach ($rows as $index => $row) {
            // الصف الأول (index = 0) هو عناوين الأعمدة (header) → نتجاهله
            if ($index === 0) {
                continue;
            }

            $rowArr = $row->toArray();
            // نتأكد أن على الأقل عندنا 9 أعمدة
            $rowArr = array_pad($rowArr, 9, null);

            $code         = trim((string) ($rowArr[0] ?? ''));
            $name         = trim((string) ($rowArr[1] ?? ''));
            $typeName     = trim((string) ($rowArr[2] ?? ''));
            $parentCode   = trim((string) ($rowArr[3] ?? ''));
            $currencyCode = trim((string) ($rowArr[4] ?? ''));
            $companyName  = trim((string) ($rowArr[5] ?? ''));
            $isLeafRaw    = trim((string) ($rowArr[6] ?? ''));
            $isActiveRaw  = trim((string) ($rowArr[7] ?? ''));
            $description  = isset($rowArr[8]) ? (string) $rowArr[8] : null;

            // لو الكود أو الاسم فاضي → تجاهل
            if ($code === '' || $name === '') {
                $skipped++;
                continue;
            }

            // نوع الحساب
            $type = $typesByName->get($typeName);
            if (!$type) {
                // نوع الحساب غير موجود في جدول account_types
                $skipped++;
                continue;
            }

            // العملة
            $currencyId = null;
            if ($currencyCode !== '') {
                $currency = $currByCode->get($currencyCode);
                if ($currency) {
                    $currencyId = $currency->id;
                }
            }

            // الشركة
            $companyId = null;
            if ($companyName !== '') {
                $company = $compByName->get($companyName);
                if ($company) {
                    $companyId = $company->id;
                }
            }

            // الأب
            $parentId = null;
            if ($parentCode !== '') {
                $parent = $accByCode->get($parentCode);
                if ($parent) {
                    $parentId = $parent->id;
                } else {
                    // الأب غير موجود لا في قاعدة البيانات ولا مما تم إنشاؤه خلال الاستيراد
                    $skipped++;
                    continue;
                }
            }

            // تحويل is_leaf / is_active (نقبل 1, true, yes, نعم بالعربي)
            $isLeaf = in_array(mb_strtolower($isLeafRaw, 'UTF-8'), ['1', 'true', 'yes', 'نعم'], true);
            $isActive = in_array(mb_strtolower($isActiveRaw, 'UTF-8'), ['1', 'true', 'yes', 'نعم'], true);

            // حساب المستوى
            $level = $this->resolveLevel($parentId, $accByCode);

            // هل الحساب موجود مسبقًا بالكود؟
            $account = $accByCode->get($code);

            if ($account) {
                // تحديث حساب موجود
                $account->update([
                    'name'            => $name,
                    'account_type_id' => $type->id,
                    'parent_id'       => $parentId,
                    'currency_id'     => $currencyId,
                    'company_id'      => $companyId,
                    'description'     => $description,
                    'is_leaf'         => $isLeaf,
                    'is_active'       => $isActive,
                    'level'           => $level,
                ]);

                $updated++;
            } else {
                // إنشاء حساب جديد
                $account = Account::create([
                    'code'            => $code,
                    'name'            => $name,
                    'account_type_id' => $type->id,
                    'parent_id'       => $parentId,
                    'currency_id'     => $currencyId,
                    'company_id'      => $companyId,
                    'description'     => $description,
                    'is_leaf'         => $isLeaf,
                    'is_active'       => $isActive,
                    'level'           => $level,
                ]);

                $created++;
                // نضيفه للكاش حتى يستفيد منه الأبناء اللاحقون
                $accByCode->put($code, $account);
            }
        }

        // نخزن رسالة في الـ session لعرضها بعد الرجوع للواجهة
        session()->flash(
            'success',
            "تم الاستيراد بنجاح. حسابات جديدة: {$created}، محدّثة: {$updated}، متجاهلة: {$skipped}."
        );
    }

    /**
     * إعادة حساب مستوى الحساب بناءً على الأب.
     */
    private function resolveLevel(?int $parentId, Collection $accByCode): int
    {
        if (!$parentId) {
            return 1;
        }

        // نحاول إيجاد الأب من الكاش أولاً، لو مش موجود نرجع لقاعدة البيانات
        $parent = $accByCode->firstWhere('id', $parentId) ?? Account::find($parentId);

        if (!$parent) {
            return 1;
        }

        return (int) $parent->level + 1;
    }
}
