<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\PartnerType;

class PartnerTypesSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['code' => 'employee', 'name' => 'الموظفين'],
            ['code' => 'supplier', 'name' => 'الموردين'],
            ['code' => 'customer', 'name' => 'العملاء'],
            ['code' => 'tailor',  'name' => 'الخياطين'],
            ['code' => 'cutter',  'name' => 'القصاصين'],
        ];

        DB::transaction(function () use ($types) {

            foreach ($types as $t) {

                $data = [
                    'name' => $t['name'],
                ];

                // دعم is_active أو active إن وجدت
                if (Schema::hasColumn('partner_types', 'is_active')) {
                    $data['is_active'] = true;
                }
                if (Schema::hasColumn('partner_types', 'active')) {
                    $data['active'] = true;
                }

                // إذا عندك account_id لكنك لا تريد ربطه الآن، نخليه null (إذا كان العمود موجود ومسموح null)
                if (Schema::hasColumn('partner_types', 'account_id')) {
                    $data['account_id'] = null;
                }

                // إذا عندك company_id وتريد تركه null
                if (Schema::hasColumn('partner_types', 'company_id')) {
                    $data['company_id'] = null;
                }

                // updateOrCreate مع مراعاة soft deletes
                $partnerType = PartnerType::withTrashed()->updateOrCreate(
                    ['code' => $t['code']],
                    $data
                );

                // لو كان محذوف SoftDelete نرجعه
                if (method_exists($partnerType, 'trashed') && $partnerType->trashed()) {
                    $partnerType->restore();
                }
            }
        });
    }
}
