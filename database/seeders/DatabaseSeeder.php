<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EducationAnalyticsRecord;
use App\Models\EducationAnalyticsParty;
use App\Models\EducationAnalyticsCash;
use App\Models\EducationAnalyticsCrew;
use App\Models\EducationAnalyticsSupply;
use App\Models\EducationAnalyticsDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Fieldroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8200000358',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@education-analytics.test'],
            [
                'name' => 'Hana Kim Fieldroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+82000003581',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@education-analytics.test'],
            [
                'name' => 'Kenji Park Fieldroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+82000003582',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fieldroom',
            'legal_name' => 'Fieldroom Education Analytics',
            'tagline' => 'Education Analytics in Busan',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Korea',
            'city' => 'Busan',
            'currency' => 'KRW',
            'address' => '458 Haeundae Beach Road, Busan, South Korea',
            'timezone' => 'Asia/Seoul',
            'locale' => 'ko_KR',
            'company_phone' => '+8200000358',
            'company_email' => 'hello@education-analytics.test',
            'whatsapp' => '8200000358',
            'service_area' => 'Busan, South Korea',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'FIEL-0358',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EducationAnalyticsRecord::query()->updateOrCreate(
            ['student_code' => 'Education Analytics record 1 · Hana Kim Fieldroom · Fieldroom'],
            [
                'student_code' => 'Education Analytics record 1 · Hana Kim Fieldroom · Fieldroom',
                'course_name' => 'Hana Kim Fieldroom',
                'fee_balance' => 2042.00,
                'balance_due' => 2042.00,
                'condition_note' => 'Education Analytics record 1 · Hana Kim Fieldroom · Fieldroom is a education row for Fieldroom in Busan, South Korea. The amount on this row is 2042.00 KRW. It belongs on the Education Analytics book and is not reused by another application.',
                'renewal_on' => '2026-12-08'
            ]
        );
        EducationAnalyticsRecord::query()->updateOrCreate(
            ['student_code' => 'Education Analytics record 2 · Kenji Park Fieldroom · Fieldroom'],
            [
                'student_code' => 'Education Analytics record 2 · Kenji Park Fieldroom · Fieldroom',
                'course_name' => 'Kenji Park Fieldroom',
                'fee_balance' => 2066.00,
                'balance_due' => 2066.00,
                'condition_note' => 'Education Analytics record 2 · Kenji Park Fieldroom · Fieldroom is a education row for Fieldroom in Busan, South Korea. The amount on this row is 2066.00 KRW. It belongs on the Education Analytics book and is not reused by another application.',
                'renewal_on' => '2026-12-09'
            ]
        );
        EducationAnalyticsRecord::query()->updateOrCreate(
            ['student_code' => 'Education Analytics record 3 · Mei Kim Fieldroom · Fieldroom'],
            [
                'student_code' => 'Education Analytics record 3 · Mei Kim Fieldroom · Fieldroom',
                'course_name' => 'Mei Kim Fieldroom',
                'fee_balance' => 2090.00,
                'balance_due' => 2090.00,
                'condition_note' => 'Education Analytics record 3 · Mei Kim Fieldroom · Fieldroom is a education row for Fieldroom in Busan, South Korea. The amount on this row is 2090.00 KRW. It belongs on the Education Analytics book and is not reused by another application.',
                'renewal_on' => '2026-12-10'
            ]
        );
        EducationAnalyticsRecord::query()->updateOrCreate(
            ['student_code' => 'Education Analytics record 4 · Sora Park Fieldroom · Fieldroom'],
            [
                'student_code' => 'Education Analytics record 4 · Sora Park Fieldroom · Fieldroom',
                'course_name' => 'Sora Park Fieldroom',
                'fee_balance' => 2114.00,
                'balance_due' => 2114.00,
                'condition_note' => 'Education Analytics record 4 · Sora Park Fieldroom · Fieldroom is a education row for Fieldroom in Busan, South Korea. The amount on this row is 2114.00 KRW. It belongs on the Education Analytics book and is not reused by another application.',
                'renewal_on' => '2026-12-11'
            ]
        );
        EducationAnalyticsParty::query()->updateOrCreate(
            ['learner_name' => 'Education Analytics party 1 · Minh Kim Fieldroom · Fieldroom'],
            [
                'learner_name' => 'Education Analytics party 1 · Minh Kim Fieldroom · Fieldroom',
                'guardian_name' => 'Minh Kim Fieldroom',
                'attendance_pct' => 90,
                'enrolled_on' => '2026-12-08',
                'owner_name' => 'Minh Kim Fieldroom',
                'renewal_on' => '2026-12-08'
            ]
        );
        EducationAnalyticsParty::query()->updateOrCreate(
            ['learner_name' => 'Education Analytics party 2 · Aya Park Fieldroom · Fieldroom'],
            [
                'learner_name' => 'Education Analytics party 2 · Aya Park Fieldroom · Fieldroom',
                'guardian_name' => 'Aya Park Fieldroom',
                'attendance_pct' => 5,
                'enrolled_on' => '2026-12-09',
                'owner_name' => 'Aya Park Fieldroom',
                'renewal_on' => '2026-12-09'
            ]
        );
        EducationAnalyticsParty::query()->updateOrCreate(
            ['learner_name' => 'Education Analytics party 3 · Wei Kim Fieldroom · Fieldroom'],
            [
                'learner_name' => 'Education Analytics party 3 · Wei Kim Fieldroom · Fieldroom',
                'guardian_name' => 'Wei Kim Fieldroom',
                'attendance_pct' => 10,
                'enrolled_on' => '2026-12-10',
                'owner_name' => 'Wei Kim Fieldroom',
                'renewal_on' => '2026-12-10'
            ]
        );
        EducationAnalyticsParty::query()->updateOrCreate(
            ['learner_name' => 'Education Analytics party 4 · Haruto Park Fieldroom · Fieldroom'],
            [
                'learner_name' => 'Education Analytics party 4 · Haruto Park Fieldroom · Fieldroom',
                'guardian_name' => 'Haruto Park Fieldroom',
                'attendance_pct' => 15,
                'enrolled_on' => '2026-12-11',
                'owner_name' => 'Haruto Park Fieldroom',
                'renewal_on' => '2026-12-11'
            ]
        );
        EducationAnalyticsCash::query()->updateOrCreate(
            ['currency_code' => 'Education Analytics cash 1 · Linh Kim Fieldroom · Fieldroom'],
            [
                'currency_code' => 'Education Analytics cash 1 · Linh Kim Fieldroom · Fieldroom',
                'due_on' => '2026-12-08',
                'net_amount' => 2064.00,
                'tax_amount' => 2064.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        EducationAnalyticsCash::query()->updateOrCreate(
            ['currency_code' => 'Education Analytics cash 2 · Jiwoo Park Fieldroom · Fieldroom'],
            [
                'currency_code' => 'Education Analytics cash 2 · Jiwoo Park Fieldroom · Fieldroom',
                'due_on' => '2026-12-09',
                'net_amount' => 2088.00,
                'tax_amount' => 2088.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        EducationAnalyticsCash::query()->updateOrCreate(
            ['currency_code' => 'Education Analytics cash 3 · An Kim Fieldroom · Fieldroom'],
            [
                'currency_code' => 'Education Analytics cash 3 · An Kim Fieldroom · Fieldroom',
                'due_on' => '2026-12-10',
                'net_amount' => 2112.00,
                'tax_amount' => 2112.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        EducationAnalyticsCash::query()->updateOrCreate(
            ['currency_code' => 'Education Analytics cash 4 · Riku Park Fieldroom · Fieldroom'],
            [
                'currency_code' => 'Education Analytics cash 4 · Riku Park Fieldroom · Fieldroom',
                'due_on' => '2026-12-11',
                'net_amount' => 2136.00,
                'tax_amount' => 2136.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        EducationAnalyticsCrew::query()->updateOrCreate(
            ['phone_no' => 'Education Analytics crew 1 · Hana Kim Fieldroom · Fieldroom'],
            [
                'phone_no' => 'Education Analytics crew 1 · Hana Kim Fieldroom · Fieldroom',
                'hours_week' => 90,
                'skill_name' => 'Hana Kim Fieldroom',
                'review_on' => '2026-12-08',
                'badge_code' => 'Busan Badge 1',
                'hourly_rate' => 2075.00
            ]
        );
        EducationAnalyticsCrew::query()->updateOrCreate(
            ['phone_no' => 'Education Analytics crew 2 · Kenji Park Fieldroom · Fieldroom'],
            [
                'phone_no' => 'Education Analytics crew 2 · Kenji Park Fieldroom · Fieldroom',
                'hours_week' => 5,
                'skill_name' => 'Kenji Park Fieldroom',
                'review_on' => '2026-12-09',
                'badge_code' => 'Busan Badge 2',
                'hourly_rate' => 2099.00
            ]
        );
        EducationAnalyticsCrew::query()->updateOrCreate(
            ['phone_no' => 'Education Analytics crew 3 · Mei Kim Fieldroom · Fieldroom'],
            [
                'phone_no' => 'Education Analytics crew 3 · Mei Kim Fieldroom · Fieldroom',
                'hours_week' => 10,
                'skill_name' => 'Mei Kim Fieldroom',
                'review_on' => '2026-12-10',
                'badge_code' => 'Busan Badge 3',
                'hourly_rate' => 2123.00
            ]
        );
        EducationAnalyticsCrew::query()->updateOrCreate(
            ['phone_no' => 'Education Analytics crew 4 · Sora Park Fieldroom · Fieldroom'],
            [
                'phone_no' => 'Education Analytics crew 4 · Sora Park Fieldroom · Fieldroom',
                'hours_week' => 15,
                'skill_name' => 'Sora Park Fieldroom',
                'review_on' => '2026-12-11',
                'badge_code' => 'Busan Badge 4',
                'hourly_rate' => 2147.00
            ]
        );
        EducationAnalyticsSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Education Analytics supply 1 · Minh Kim Fieldroom · Fieldroom'],
            [
                'warehouse_name' => 'Education Analytics supply 1 · Minh Kim Fieldroom · Fieldroom',
                'currency_code' => 'Busan Currency 1',
                'pack_qty' => 90,
                'last_cost' => 2086.00,
                'min_order' => 90,
                'contract_until' => '2026-12-08'
            ]
        );
        EducationAnalyticsSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Education Analytics supply 2 · Aya Park Fieldroom · Fieldroom'],
            [
                'warehouse_name' => 'Education Analytics supply 2 · Aya Park Fieldroom · Fieldroom',
                'currency_code' => 'Busan Currency 2',
                'pack_qty' => 5,
                'last_cost' => 2110.00,
                'min_order' => 5,
                'contract_until' => '2026-12-09'
            ]
        );
        EducationAnalyticsSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Education Analytics supply 3 · Wei Kim Fieldroom · Fieldroom'],
            [
                'warehouse_name' => 'Education Analytics supply 3 · Wei Kim Fieldroom · Fieldroom',
                'currency_code' => 'Busan Currency 3',
                'pack_qty' => 10,
                'last_cost' => 2134.00,
                'min_order' => 10,
                'contract_until' => '2026-12-10'
            ]
        );
        EducationAnalyticsSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Education Analytics supply 4 · Haruto Park Fieldroom · Fieldroom'],
            [
                'warehouse_name' => 'Education Analytics supply 4 · Haruto Park Fieldroom · Fieldroom',
                'currency_code' => 'Busan Currency 4',
                'pack_qty' => 15,
                'last_cost' => 2158.00,
                'min_order' => 15,
                'contract_until' => '2026-12-11'
            ]
        );
        EducationAnalyticsDiary::query()->updateOrCreate(
            ['owner_name' => 'Education Analytics diary 1 · Linh Kim Fieldroom · Fieldroom'],
            [
                'owner_name' => 'Education Analytics diary 1 · Linh Kim Fieldroom · Fieldroom',
                'follow_up_on' => '2026-12-08',
                'entry_body' => 'Education Analytics diary 1 · Linh Kim Fieldroom · Fieldroom is a education row for Fieldroom in Busan, South Korea. The amount on this row is 2097.00 KRW. It belongs on the Diary · Fieldroom book and is not reused by another application.',
                'severity' => 'info',
                'public_flag' => true,
                'next_step' => 'Busan Next step 1'
            ]
        );
        EducationAnalyticsDiary::query()->updateOrCreate(
            ['owner_name' => 'Education Analytics diary 2 · Jiwoo Park Fieldroom · Fieldroom'],
            [
                'owner_name' => 'Education Analytics diary 2 · Jiwoo Park Fieldroom · Fieldroom',
                'follow_up_on' => '2026-12-09',
                'entry_body' => 'Education Analytics diary 2 · Jiwoo Park Fieldroom · Fieldroom is a education row for Fieldroom in Busan, South Korea. The amount on this row is 2121.00 KRW. It belongs on the Diary · Fieldroom book and is not reused by another application.',
                'severity' => 'watch',
                'public_flag' => false,
                'next_step' => 'Busan Next step 2'
            ]
        );
        EducationAnalyticsDiary::query()->updateOrCreate(
            ['owner_name' => 'Education Analytics diary 3 · An Kim Fieldroom · Fieldroom'],
            [
                'owner_name' => 'Education Analytics diary 3 · An Kim Fieldroom · Fieldroom',
                'follow_up_on' => '2026-12-10',
                'entry_body' => 'Education Analytics diary 3 · An Kim Fieldroom · Fieldroom is a education row for Fieldroom in Busan, South Korea. The amount on this row is 2145.00 KRW. It belongs on the Diary · Fieldroom book and is not reused by another application.',
                'severity' => 'act',
                'public_flag' => true,
                'next_step' => 'Busan Next step 3'
            ]
        );
        EducationAnalyticsDiary::query()->updateOrCreate(
            ['owner_name' => 'Education Analytics diary 4 · Riku Park Fieldroom · Fieldroom'],
            [
                'owner_name' => 'Education Analytics diary 4 · Riku Park Fieldroom · Fieldroom',
                'follow_up_on' => '2026-12-11',
                'entry_body' => 'Education Analytics diary 4 · Riku Park Fieldroom · Fieldroom is a education row for Fieldroom in Busan, South Korea. The amount on this row is 2169.00 KRW. It belongs on the Diary · Fieldroom book and is not reused by another application.',
                'severity' => 'stop',
                'public_flag' => false,
                'next_step' => 'Busan Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'education-analytics-open'],
            [
                'title' => 'How Fieldroom opens Education Analytics',
                'excerpt' => 'Busan is where Fieldroom put Education Analytics. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Fieldroom in Busan runs Education Analytics from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'education-analytics-monday'],
            [
                'title' => 'Education Analytics Monday checklist',
                'category' => 'education',
                'body' => 'Open Education Analytics, then Money · Fieldroom, then Diary · Fieldroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
