<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WeeklyClinicReviewRecord;
use App\Models\WeeklyClinicReviewParty;
use App\Models\WeeklyClinicReviewCash;
use App\Models\WeeklyClinicReviewCrew;
use App\Models\WeeklyClinicReviewSupply;
use App\Models\WeeklyClinicReviewDiary;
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
                'name' => 'Summitandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25100000310',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@weekly-clinic-review.test'],
            [
                'name' => 'Amara Boateng Summitandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+251000003101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@weekly-clinic-review.test'],
            [
                'name' => 'Chika Osei Summitandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+251000003102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Summitandco',
            'legal_name' => 'Summitandco Weekly Clinic Review',
            'tagline' => 'Weekly Clinic Review in Addis Ababa',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ethiopia',
            'city' => 'Addis Ababa',
            'currency' => 'ETB',
            'address' => '410 Bole Road, Addis Ababa, Ethiopia',
            'timezone' => 'Africa/Addis_Ababa',
            'locale' => 'en_ET',
            'company_phone' => '+25100000310',
            'company_email' => 'hello@weekly-clinic-review.test',
            'whatsapp' => '25100000310',
            'service_area' => 'Addis Ababa, Ethiopia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'SUMM-0310',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WeeklyClinicReviewRecord::query()->updateOrCreate(
            ['chart_no' => 'Weekly Clinic Review record 1 · Amara Boateng Summitandco · Summitandco'],
            [
                'chart_no' => 'Weekly Clinic Review record 1 · Amara Boateng Summitandco · Summitandco',
                'clinician_name' => 'Amara Boateng Summitandco',
                'fee_amount' => 1130.00,
                'owner_name' => 'Amara Boateng Summitandco',
                'tax_amount' => 1130.00,
                'external_ref' => 'Addis Ababa External reference 1'
            ]
        );
        WeeklyClinicReviewRecord::query()->updateOrCreate(
            ['chart_no' => 'Weekly Clinic Review record 2 · Chika Osei Summitandco · Summitandco'],
            [
                'chart_no' => 'Weekly Clinic Review record 2 · Chika Osei Summitandco · Summitandco',
                'clinician_name' => 'Chika Osei Summitandco',
                'fee_amount' => 1154.00,
                'owner_name' => 'Chika Osei Summitandco',
                'tax_amount' => 1154.00,
                'external_ref' => 'Addis Ababa External reference 2'
            ]
        );
        WeeklyClinicReviewRecord::query()->updateOrCreate(
            ['chart_no' => 'Weekly Clinic Review record 3 · Kwame Boateng Summitandco · Summitandco'],
            [
                'chart_no' => 'Weekly Clinic Review record 3 · Kwame Boateng Summitandco · Summitandco',
                'clinician_name' => 'Kwame Boateng Summitandco',
                'fee_amount' => 1178.00,
                'owner_name' => 'Kwame Boateng Summitandco',
                'tax_amount' => 1178.00,
                'external_ref' => 'Addis Ababa External reference 3'
            ]
        );
        WeeklyClinicReviewRecord::query()->updateOrCreate(
            ['chart_no' => 'Weekly Clinic Review record 4 · Amina Osei Summitandco · Summitandco'],
            [
                'chart_no' => 'Weekly Clinic Review record 4 · Amina Osei Summitandco · Summitandco',
                'clinician_name' => 'Amina Osei Summitandco',
                'fee_amount' => 1202.00,
                'owner_name' => 'Amina Osei Summitandco',
                'tax_amount' => 1202.00,
                'external_ref' => 'Addis Ababa External reference 4'
            ]
        );
        WeeklyClinicReviewParty::query()->updateOrCreate(
            ['patient_name' => 'Weekly Clinic Review party 1 · Jelani Boateng Summitandco · Summitandco'],
            [
                'patient_name' => 'Weekly Clinic Review party 1 · Jelani Boateng Summitandco · Summitandco',
                'chart_no' => 'Addis Ababa Chart 1',
                'visit_count' => 42,
                'balance_due' => 1141.00,
                'approved_flag' => true,
                'sequence_no' => 42
            ]
        );
        WeeklyClinicReviewParty::query()->updateOrCreate(
            ['patient_name' => 'Weekly Clinic Review party 2 · Zuri Osei Summitandco · Summitandco'],
            [
                'patient_name' => 'Weekly Clinic Review party 2 · Zuri Osei Summitandco · Summitandco',
                'chart_no' => 'Addis Ababa Chart 2',
                'visit_count' => 47,
                'balance_due' => 1165.00,
                'approved_flag' => false,
                'sequence_no' => 47
            ]
        );
        WeeklyClinicReviewParty::query()->updateOrCreate(
            ['patient_name' => 'Weekly Clinic Review party 3 · Kofi Boateng Summitandco · Summitandco'],
            [
                'patient_name' => 'Weekly Clinic Review party 3 · Kofi Boateng Summitandco · Summitandco',
                'chart_no' => 'Addis Ababa Chart 3',
                'visit_count' => 52,
                'balance_due' => 1189.00,
                'approved_flag' => true,
                'sequence_no' => 52
            ]
        );
        WeeklyClinicReviewParty::query()->updateOrCreate(
            ['patient_name' => 'Weekly Clinic Review party 4 · Ayo Osei Summitandco · Summitandco'],
            [
                'patient_name' => 'Weekly Clinic Review party 4 · Ayo Osei Summitandco · Summitandco',
                'chart_no' => 'Addis Ababa Chart 4',
                'visit_count' => 57,
                'balance_due' => 1213.00,
                'approved_flag' => false,
                'sequence_no' => 57
            ]
        );
        WeeklyClinicReviewCash::query()->updateOrCreate(
            ['reference_code' => 'Weekly Clinic Review cash 1 · Imani Boateng Summitandco · Summitandco'],
            [
                'reference_code' => 'Weekly Clinic Review cash 1 · Imani Boateng Summitandco · Summitandco',
                'chase_on' => '2026-12-14',
                'issued_on' => '2026-12-14',
                'net_amount' => 1152.00,
                'tax_amount' => 1152.00,
                'paid_amount' => 1152.00
            ]
        );
        WeeklyClinicReviewCash::query()->updateOrCreate(
            ['reference_code' => 'Weekly Clinic Review cash 2 · Thabo Osei Summitandco · Summitandco'],
            [
                'reference_code' => 'Weekly Clinic Review cash 2 · Thabo Osei Summitandco · Summitandco',
                'chase_on' => '2026-12-15',
                'issued_on' => '2026-12-15',
                'net_amount' => 1176.00,
                'tax_amount' => 1176.00,
                'paid_amount' => 1176.00
            ]
        );
        WeeklyClinicReviewCash::query()->updateOrCreate(
            ['reference_code' => 'Weekly Clinic Review cash 3 · Nia Boateng Summitandco · Summitandco'],
            [
                'reference_code' => 'Weekly Clinic Review cash 3 · Nia Boateng Summitandco · Summitandco',
                'chase_on' => '2026-12-16',
                'issued_on' => '2026-12-16',
                'net_amount' => 1200.00,
                'tax_amount' => 1200.00,
                'paid_amount' => 1200.00
            ]
        );
        WeeklyClinicReviewCash::query()->updateOrCreate(
            ['reference_code' => 'Weekly Clinic Review cash 4 · Sefu Osei Summitandco · Summitandco'],
            [
                'reference_code' => 'Weekly Clinic Review cash 4 · Sefu Osei Summitandco · Summitandco',
                'chase_on' => '2026-12-17',
                'issued_on' => '2026-12-17',
                'net_amount' => 1224.00,
                'tax_amount' => 1224.00,
                'paid_amount' => 1224.00
            ]
        );
        WeeklyClinicReviewCrew::query()->updateOrCreate(
            ['phone_no' => 'Weekly Clinic Review crew 1 · Amara Boateng Summitandco · Summitandco'],
            [
                'phone_no' => 'Weekly Clinic Review crew 1 · Amara Boateng Summitandco · Summitandco',
                'hours_week' => 42,
                'active_crew' => true,
                'crew_note' => 'Weekly Clinic Review crew 1 · Amara Boateng Summitandco · Summitandco is a healthcare row for Summitandco in Addis Ababa, Ethiopia. The amount on this row is 1163.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'language_name' => 'Amara Boateng Summitandco',
                'shift_name' => 'open'
            ]
        );
        WeeklyClinicReviewCrew::query()->updateOrCreate(
            ['phone_no' => 'Weekly Clinic Review crew 2 · Chika Osei Summitandco · Summitandco'],
            [
                'phone_no' => 'Weekly Clinic Review crew 2 · Chika Osei Summitandco · Summitandco',
                'hours_week' => 47,
                'active_crew' => false,
                'crew_note' => 'Weekly Clinic Review crew 2 · Chika Osei Summitandco · Summitandco is a healthcare row for Summitandco in Addis Ababa, Ethiopia. The amount on this row is 1187.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'language_name' => 'Chika Osei Summitandco',
                'shift_name' => 'mid'
            ]
        );
        WeeklyClinicReviewCrew::query()->updateOrCreate(
            ['phone_no' => 'Weekly Clinic Review crew 3 · Kwame Boateng Summitandco · Summitandco'],
            [
                'phone_no' => 'Weekly Clinic Review crew 3 · Kwame Boateng Summitandco · Summitandco',
                'hours_week' => 52,
                'active_crew' => true,
                'crew_note' => 'Weekly Clinic Review crew 3 · Kwame Boateng Summitandco · Summitandco is a healthcare row for Summitandco in Addis Ababa, Ethiopia. The amount on this row is 1211.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'language_name' => 'Kwame Boateng Summitandco',
                'shift_name' => 'close'
            ]
        );
        WeeklyClinicReviewCrew::query()->updateOrCreate(
            ['phone_no' => 'Weekly Clinic Review crew 4 · Amina Osei Summitandco · Summitandco'],
            [
                'phone_no' => 'Weekly Clinic Review crew 4 · Amina Osei Summitandco · Summitandco',
                'hours_week' => 57,
                'active_crew' => false,
                'crew_note' => 'Weekly Clinic Review crew 4 · Amina Osei Summitandco · Summitandco is a healthcare row for Summitandco in Addis Ababa, Ethiopia. The amount on this row is 1235.00 ETB. It belongs on the Crew · Addis Ababa book and is not reused by another application.',
                'language_name' => 'Amina Osei Summitandco',
                'shift_name' => 'night'
            ]
        );
        WeeklyClinicReviewSupply::query()->updateOrCreate(
            ['sku_code' => 'Weekly Clinic Review supply 1 · Jelani Boateng Summitandco · Summitandco'],
            [
                'sku_code' => 'Weekly Clinic Review supply 1 · Jelani Boateng Summitandco · Summitandco',
                'last_cost' => 1174.00,
                'contact_name' => 'Jelani Boateng Summitandco',
                'contract_until' => '2026-12-14',
                'quality_ok' => true,
                'tax_number' => 'Addis Ababa Tax number 1'
            ]
        );
        WeeklyClinicReviewSupply::query()->updateOrCreate(
            ['sku_code' => 'Weekly Clinic Review supply 2 · Zuri Osei Summitandco · Summitandco'],
            [
                'sku_code' => 'Weekly Clinic Review supply 2 · Zuri Osei Summitandco · Summitandco',
                'last_cost' => 1198.00,
                'contact_name' => 'Zuri Osei Summitandco',
                'contract_until' => '2026-12-15',
                'quality_ok' => false,
                'tax_number' => 'Addis Ababa Tax number 2'
            ]
        );
        WeeklyClinicReviewSupply::query()->updateOrCreate(
            ['sku_code' => 'Weekly Clinic Review supply 3 · Kofi Boateng Summitandco · Summitandco'],
            [
                'sku_code' => 'Weekly Clinic Review supply 3 · Kofi Boateng Summitandco · Summitandco',
                'last_cost' => 1222.00,
                'contact_name' => 'Kofi Boateng Summitandco',
                'contract_until' => '2026-12-16',
                'quality_ok' => true,
                'tax_number' => 'Addis Ababa Tax number 3'
            ]
        );
        WeeklyClinicReviewSupply::query()->updateOrCreate(
            ['sku_code' => 'Weekly Clinic Review supply 4 · Ayo Osei Summitandco · Summitandco'],
            [
                'sku_code' => 'Weekly Clinic Review supply 4 · Ayo Osei Summitandco · Summitandco',
                'last_cost' => 1246.00,
                'contact_name' => 'Ayo Osei Summitandco',
                'contract_until' => '2026-12-17',
                'quality_ok' => false,
                'tax_number' => 'Addis Ababa Tax number 4'
            ]
        );
        WeeklyClinicReviewDiary::query()->updateOrCreate(
            ['witness_name' => 'Weekly Clinic Review diary 1 · Imani Boateng Summitandco · Summitandco'],
            [
                'witness_name' => 'Weekly Clinic Review diary 1 · Imani Boateng Summitandco · Summitandco',
                'minutes_spent' => 42,
                'happened_at' => '2026-12-14 08:15:00',
                'follow_up_on' => '2026-12-14',
                'entry_body' => 'Weekly Clinic Review diary 1 · Imani Boateng Summitandco · Summitandco is a healthcare row for Summitandco in Addis Ababa, Ethiopia. The amount on this row is 1185.00 ETB. It belongs on the Diary · Summitandco book and is not reused by another application.',
                'severity' => 'info'
            ]
        );
        WeeklyClinicReviewDiary::query()->updateOrCreate(
            ['witness_name' => 'Weekly Clinic Review diary 2 · Thabo Osei Summitandco · Summitandco'],
            [
                'witness_name' => 'Weekly Clinic Review diary 2 · Thabo Osei Summitandco · Summitandco',
                'minutes_spent' => 47,
                'happened_at' => '2026-12-15 09:15:00',
                'follow_up_on' => '2026-12-15',
                'entry_body' => 'Weekly Clinic Review diary 2 · Thabo Osei Summitandco · Summitandco is a healthcare row for Summitandco in Addis Ababa, Ethiopia. The amount on this row is 1209.00 ETB. It belongs on the Diary · Summitandco book and is not reused by another application.',
                'severity' => 'watch'
            ]
        );
        WeeklyClinicReviewDiary::query()->updateOrCreate(
            ['witness_name' => 'Weekly Clinic Review diary 3 · Nia Boateng Summitandco · Summitandco'],
            [
                'witness_name' => 'Weekly Clinic Review diary 3 · Nia Boateng Summitandco · Summitandco',
                'minutes_spent' => 52,
                'happened_at' => '2026-12-16 10:15:00',
                'follow_up_on' => '2026-12-16',
                'entry_body' => 'Weekly Clinic Review diary 3 · Nia Boateng Summitandco · Summitandco is a healthcare row for Summitandco in Addis Ababa, Ethiopia. The amount on this row is 1233.00 ETB. It belongs on the Diary · Summitandco book and is not reused by another application.',
                'severity' => 'act'
            ]
        );
        WeeklyClinicReviewDiary::query()->updateOrCreate(
            ['witness_name' => 'Weekly Clinic Review diary 4 · Sefu Osei Summitandco · Summitandco'],
            [
                'witness_name' => 'Weekly Clinic Review diary 4 · Sefu Osei Summitandco · Summitandco',
                'minutes_spent' => 57,
                'happened_at' => '2026-12-17 11:15:00',
                'follow_up_on' => '2026-12-17',
                'entry_body' => 'Weekly Clinic Review diary 4 · Sefu Osei Summitandco · Summitandco is a healthcare row for Summitandco in Addis Ababa, Ethiopia. The amount on this row is 1257.00 ETB. It belongs on the Diary · Summitandco book and is not reused by another application.',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'weekly-clinic-review-open'],
            [
                'title' => 'How Summitandco opens Weekly Clinic Review',
                'excerpt' => 'Addis Ababa is where Summitandco put Weekly Clinic Review. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Summitandco in Addis Ababa runs Weekly Clinic Review from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'weekly-clinic-review-monday'],
            [
                'title' => 'Weekly Clinic Review Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Weekly Clinic Review, then Money · Summitandco, then Diary · Summitandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
