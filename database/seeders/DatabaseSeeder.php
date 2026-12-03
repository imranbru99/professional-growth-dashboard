<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalGrowthDashboardRecord;
use App\Models\ProfessionalGrowthDashboardParty;
use App\Models\ProfessionalGrowthDashboardCash;
use App\Models\ProfessionalGrowthDashboardCrew;
use App\Models\ProfessionalGrowthDashboardSupply;
use App\Models\ProfessionalGrowthDashboardDiary;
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
                'name' => 'Cleargate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+96600000624',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-growth-dashboard.test'],
            [
                'name' => 'Omar Hassan Cleargate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+966000006241',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-growth-dashboard.test'],
            [
                'name' => 'Layla Aziz Cleargate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+966000006242',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cleargate',
            'legal_name' => 'Cleargate Professional Growth Dashboard',
            'tagline' => 'Professional Growth Dashboard in Riyadh',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Saudi Arabia',
            'city' => 'Riyadh',
            'currency' => 'SAR',
            'address' => '724 King Fahd Road, Riyadh, Saudi Arabia',
            'timezone' => 'Asia/Riyadh',
            'locale' => 'ar_SA',
            'company_phone' => '+96600000624',
            'company_email' => 'hello@professional-growth-dashboard.test',
            'whatsapp' => '96600000624',
            'service_area' => 'Riyadh, Saudi Arabia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'CLEA-0624',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalGrowthDashboardRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Growth Dashboard record 1 · Omar Hassan Cleargate · Cleargate'],
            [
                'matter_code' => 'Professional Growth Dashboard record 1 · Omar Hassan Cleargate · Cleargate',
                'client_name' => 'Omar Hassan Cleargate',
                'balance_due' => 2296.00,
                'approved_flag' => true,
                'external_ref' => 'Riyadh External reference 1',
                'condition_note' => 'Professional Growth Dashboard record 1 · Omar Hassan Cleargate · Cleargate is a professional services row for Cleargate in Riyadh, Saudi Arabia. The amount on this row is 2296.00 SAR. It belongs on the Professional Growth Dashboard book and is not reused by another application.'
            ]
        );
        ProfessionalGrowthDashboardRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Growth Dashboard record 2 · Layla Aziz Cleargate · Cleargate'],
            [
                'matter_code' => 'Professional Growth Dashboard record 2 · Layla Aziz Cleargate · Cleargate',
                'client_name' => 'Layla Aziz Cleargate',
                'balance_due' => 2320.00,
                'approved_flag' => false,
                'external_ref' => 'Riyadh External reference 2',
                'condition_note' => 'Professional Growth Dashboard record 2 · Layla Aziz Cleargate · Cleargate is a professional services row for Cleargate in Riyadh, Saudi Arabia. The amount on this row is 2320.00 SAR. It belongs on the Professional Growth Dashboard book and is not reused by another application.'
            ]
        );
        ProfessionalGrowthDashboardRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Growth Dashboard record 3 · Hassan Hassan Cleargate · Cleargate'],
            [
                'matter_code' => 'Professional Growth Dashboard record 3 · Hassan Hassan Cleargate · Cleargate',
                'client_name' => 'Hassan Hassan Cleargate',
                'balance_due' => 2344.00,
                'approved_flag' => true,
                'external_ref' => 'Riyadh External reference 3',
                'condition_note' => 'Professional Growth Dashboard record 3 · Hassan Hassan Cleargate · Cleargate is a professional services row for Cleargate in Riyadh, Saudi Arabia. The amount on this row is 2344.00 SAR. It belongs on the Professional Growth Dashboard book and is not reused by another application.'
            ]
        );
        ProfessionalGrowthDashboardRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Growth Dashboard record 4 · Yara Aziz Cleargate · Cleargate'],
            [
                'matter_code' => 'Professional Growth Dashboard record 4 · Yara Aziz Cleargate · Cleargate',
                'client_name' => 'Yara Aziz Cleargate',
                'balance_due' => 2368.00,
                'approved_flag' => false,
                'external_ref' => 'Riyadh External reference 4',
                'condition_note' => 'Professional Growth Dashboard record 4 · Yara Aziz Cleargate · Cleargate is a professional services row for Cleargate in Riyadh, Saudi Arabia. The amount on this row is 2368.00 SAR. It belongs on the Professional Growth Dashboard book and is not reused by another application.'
            ]
        );
        ProfessionalGrowthDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Professional Growth Dashboard party 1 · Karim Hassan Cleargate · Cleargate'],
            [
                'account_name' => 'Professional Growth Dashboard party 1 · Karim Hassan Cleargate · Cleargate',
                'contact_name' => 'Karim Hassan Cleargate',
                'reference_code' => 'Riyadh Reference 1',
                'location_name' => 'Karim Hassan Cleargate',
                'money_amount' => 2307.00,
                'handler_name' => 'Karim Hassan Cleargate'
            ]
        );
        ProfessionalGrowthDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Professional Growth Dashboard party 2 · Hiba Aziz Cleargate · Cleargate'],
            [
                'account_name' => 'Professional Growth Dashboard party 2 · Hiba Aziz Cleargate · Cleargate',
                'contact_name' => 'Hiba Aziz Cleargate',
                'reference_code' => 'Riyadh Reference 2',
                'location_name' => 'Hiba Aziz Cleargate',
                'money_amount' => 2331.00,
                'handler_name' => 'Hiba Aziz Cleargate'
            ]
        );
        ProfessionalGrowthDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Professional Growth Dashboard party 3 · Samir Hassan Cleargate · Cleargate'],
            [
                'account_name' => 'Professional Growth Dashboard party 3 · Samir Hassan Cleargate · Cleargate',
                'contact_name' => 'Samir Hassan Cleargate',
                'reference_code' => 'Riyadh Reference 3',
                'location_name' => 'Samir Hassan Cleargate',
                'money_amount' => 2355.00,
                'handler_name' => 'Samir Hassan Cleargate'
            ]
        );
        ProfessionalGrowthDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Professional Growth Dashboard party 4 · Dina Aziz Cleargate · Cleargate'],
            [
                'account_name' => 'Professional Growth Dashboard party 4 · Dina Aziz Cleargate · Cleargate',
                'contact_name' => 'Dina Aziz Cleargate',
                'reference_code' => 'Riyadh Reference 4',
                'location_name' => 'Dina Aziz Cleargate',
                'money_amount' => 2379.00,
                'handler_name' => 'Dina Aziz Cleargate'
            ]
        );
        ProfessionalGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Professional Growth Dashboard cash 1 · Rashid Hassan Cleargate · Cleargate'],
            [
                'money_title' => 'Professional Growth Dashboard cash 1 · Rashid Hassan Cleargate · Cleargate',
                'paid_amount' => 2318.00,
                'reference_code' => 'Riyadh Reference 1',
                'chase_on' => '2026-12-04',
                'receipt_sent' => true,
                'money_note' => 'Professional Growth Dashboard cash 1 · Rashid Hassan Cleargate · Cleargate is a professional services row for Cleargate in Riyadh, Saudi Arabia. The amount on this row is 2318.00 SAR. It belongs on the Money · Cleargate book and is not reused by another application.'
            ]
        );
        ProfessionalGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Professional Growth Dashboard cash 2 · Salma Aziz Cleargate · Cleargate'],
            [
                'money_title' => 'Professional Growth Dashboard cash 2 · Salma Aziz Cleargate · Cleargate',
                'paid_amount' => 2342.00,
                'reference_code' => 'Riyadh Reference 2',
                'chase_on' => '2026-12-05',
                'receipt_sent' => false,
                'money_note' => 'Professional Growth Dashboard cash 2 · Salma Aziz Cleargate · Cleargate is a professional services row for Cleargate in Riyadh, Saudi Arabia. The amount on this row is 2342.00 SAR. It belongs on the Money · Cleargate book and is not reused by another application.'
            ]
        );
        ProfessionalGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Professional Growth Dashboard cash 3 · Farid Hassan Cleargate · Cleargate'],
            [
                'money_title' => 'Professional Growth Dashboard cash 3 · Farid Hassan Cleargate · Cleargate',
                'paid_amount' => 2366.00,
                'reference_code' => 'Riyadh Reference 3',
                'chase_on' => '2026-12-06',
                'receipt_sent' => true,
                'money_note' => 'Professional Growth Dashboard cash 3 · Farid Hassan Cleargate · Cleargate is a professional services row for Cleargate in Riyadh, Saudi Arabia. The amount on this row is 2366.00 SAR. It belongs on the Money · Cleargate book and is not reused by another application.'
            ]
        );
        ProfessionalGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Professional Growth Dashboard cash 4 · Amira Aziz Cleargate · Cleargate'],
            [
                'money_title' => 'Professional Growth Dashboard cash 4 · Amira Aziz Cleargate · Cleargate',
                'paid_amount' => 2390.00,
                'reference_code' => 'Riyadh Reference 4',
                'chase_on' => '2026-12-07',
                'receipt_sent' => false,
                'money_note' => 'Professional Growth Dashboard cash 4 · Amira Aziz Cleargate · Cleargate is a professional services row for Cleargate in Riyadh, Saudi Arabia. The amount on this row is 2390.00 SAR. It belongs on the Money · Cleargate book and is not reused by another application.'
            ]
        );
        ProfessionalGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Growth Dashboard crew 1 · Omar Hassan Cleargate · Cleargate'],
            [
                'crew_name' => 'Professional Growth Dashboard crew 1 · Omar Hassan Cleargate · Cleargate',
                'station_name' => 'Omar Hassan Cleargate',
                'review_on' => '2026-12-04',
                'crew_note' => 'Professional Growth Dashboard crew 1 · Omar Hassan Cleargate · Cleargate is a professional services row for Cleargate in Riyadh, Saudi Arabia. The amount on this row is 2329.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.',
                'emergency_name' => 'Omar Hassan Cleargate',
                'language_name' => 'Omar Hassan Cleargate'
            ]
        );
        ProfessionalGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Growth Dashboard crew 2 · Layla Aziz Cleargate · Cleargate'],
            [
                'crew_name' => 'Professional Growth Dashboard crew 2 · Layla Aziz Cleargate · Cleargate',
                'station_name' => 'Layla Aziz Cleargate',
                'review_on' => '2026-12-05',
                'crew_note' => 'Professional Growth Dashboard crew 2 · Layla Aziz Cleargate · Cleargate is a professional services row for Cleargate in Riyadh, Saudi Arabia. The amount on this row is 2353.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.',
                'emergency_name' => 'Layla Aziz Cleargate',
                'language_name' => 'Layla Aziz Cleargate'
            ]
        );
        ProfessionalGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Growth Dashboard crew 3 · Hassan Hassan Cleargate · Cleargate'],
            [
                'crew_name' => 'Professional Growth Dashboard crew 3 · Hassan Hassan Cleargate · Cleargate',
                'station_name' => 'Hassan Hassan Cleargate',
                'review_on' => '2026-12-06',
                'crew_note' => 'Professional Growth Dashboard crew 3 · Hassan Hassan Cleargate · Cleargate is a professional services row for Cleargate in Riyadh, Saudi Arabia. The amount on this row is 2377.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.',
                'emergency_name' => 'Hassan Hassan Cleargate',
                'language_name' => 'Hassan Hassan Cleargate'
            ]
        );
        ProfessionalGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Growth Dashboard crew 4 · Yara Aziz Cleargate · Cleargate'],
            [
                'crew_name' => 'Professional Growth Dashboard crew 4 · Yara Aziz Cleargate · Cleargate',
                'station_name' => 'Yara Aziz Cleargate',
                'review_on' => '2026-12-07',
                'crew_note' => 'Professional Growth Dashboard crew 4 · Yara Aziz Cleargate · Cleargate is a professional services row for Cleargate in Riyadh, Saudi Arabia. The amount on this row is 2401.00 SAR. It belongs on the Crew · Riyadh book and is not reused by another application.',
                'emergency_name' => 'Yara Aziz Cleargate',
                'language_name' => 'Yara Aziz Cleargate'
            ]
        );
        ProfessionalGrowthDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Growth Dashboard supply 1 · Karim Hassan Cleargate · Cleargate'],
            [
                'item_name' => 'Professional Growth Dashboard supply 1 · Karim Hassan Cleargate · Cleargate',
                'sku_code' => 'Riyadh Supplier SKU 1',
                'pack_qty' => 86,
                'next_delivery' => '2026-12-04',
                'preferred' => true,
                'warehouse_name' => 'Karim Hassan Cleargate'
            ]
        );
        ProfessionalGrowthDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Growth Dashboard supply 2 · Hiba Aziz Cleargate · Cleargate'],
            [
                'item_name' => 'Professional Growth Dashboard supply 2 · Hiba Aziz Cleargate · Cleargate',
                'sku_code' => 'Riyadh Supplier SKU 2',
                'pack_qty' => 91,
                'next_delivery' => '2026-12-05',
                'preferred' => false,
                'warehouse_name' => 'Hiba Aziz Cleargate'
            ]
        );
        ProfessionalGrowthDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Growth Dashboard supply 3 · Samir Hassan Cleargate · Cleargate'],
            [
                'item_name' => 'Professional Growth Dashboard supply 3 · Samir Hassan Cleargate · Cleargate',
                'sku_code' => 'Riyadh Supplier SKU 3',
                'pack_qty' => 6,
                'next_delivery' => '2026-12-06',
                'preferred' => true,
                'warehouse_name' => 'Samir Hassan Cleargate'
            ]
        );
        ProfessionalGrowthDashboardSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Growth Dashboard supply 4 · Dina Aziz Cleargate · Cleargate'],
            [
                'item_name' => 'Professional Growth Dashboard supply 4 · Dina Aziz Cleargate · Cleargate',
                'sku_code' => 'Riyadh Supplier SKU 4',
                'pack_qty' => 11,
                'next_delivery' => '2026-12-07',
                'preferred' => false,
                'warehouse_name' => 'Dina Aziz Cleargate'
            ]
        );
        ProfessionalGrowthDashboardDiary::query()->updateOrCreate(
            ['location_name' => 'Professional Growth Dashboard diary 1 · Rashid Hassan Cleargate · Cleargate'],
            [
                'location_name' => 'Professional Growth Dashboard diary 1 · Rashid Hassan Cleargate · Cleargate',
                'follow_up_on' => '2026-12-04',
                'entry_body' => 'Professional Growth Dashboard diary 1 · Rashid Hassan Cleargate · Cleargate is a professional services row for Cleargate in Riyadh, Saudi Arabia. The amount on this row is 2351.00 SAR. It belongs on the Diary · Cleargate book and is not reused by another application.',
                'next_step' => 'Riyadh Next step 1',
                'happened_on' => '2026-12-04',
                'happened_at' => '2026-12-04 08:15:00'
            ]
        );
        ProfessionalGrowthDashboardDiary::query()->updateOrCreate(
            ['location_name' => 'Professional Growth Dashboard diary 2 · Salma Aziz Cleargate · Cleargate'],
            [
                'location_name' => 'Professional Growth Dashboard diary 2 · Salma Aziz Cleargate · Cleargate',
                'follow_up_on' => '2026-12-05',
                'entry_body' => 'Professional Growth Dashboard diary 2 · Salma Aziz Cleargate · Cleargate is a professional services row for Cleargate in Riyadh, Saudi Arabia. The amount on this row is 2375.00 SAR. It belongs on the Diary · Cleargate book and is not reused by another application.',
                'next_step' => 'Riyadh Next step 2',
                'happened_on' => '2026-12-05',
                'happened_at' => '2026-12-05 09:15:00'
            ]
        );
        ProfessionalGrowthDashboardDiary::query()->updateOrCreate(
            ['location_name' => 'Professional Growth Dashboard diary 3 · Farid Hassan Cleargate · Cleargate'],
            [
                'location_name' => 'Professional Growth Dashboard diary 3 · Farid Hassan Cleargate · Cleargate',
                'follow_up_on' => '2026-12-06',
                'entry_body' => 'Professional Growth Dashboard diary 3 · Farid Hassan Cleargate · Cleargate is a professional services row for Cleargate in Riyadh, Saudi Arabia. The amount on this row is 2399.00 SAR. It belongs on the Diary · Cleargate book and is not reused by another application.',
                'next_step' => 'Riyadh Next step 3',
                'happened_on' => '2026-12-06',
                'happened_at' => '2026-12-06 10:15:00'
            ]
        );
        ProfessionalGrowthDashboardDiary::query()->updateOrCreate(
            ['location_name' => 'Professional Growth Dashboard diary 4 · Amira Aziz Cleargate · Cleargate'],
            [
                'location_name' => 'Professional Growth Dashboard diary 4 · Amira Aziz Cleargate · Cleargate',
                'follow_up_on' => '2026-12-07',
                'entry_body' => 'Professional Growth Dashboard diary 4 · Amira Aziz Cleargate · Cleargate is a professional services row for Cleargate in Riyadh, Saudi Arabia. The amount on this row is 2423.00 SAR. It belongs on the Diary · Cleargate book and is not reused by another application.',
                'next_step' => 'Riyadh Next step 4',
                'happened_on' => '2026-12-07',
                'happened_at' => '2026-12-07 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-growth-dashboard-open'],
            [
                'title' => 'How Cleargate opens Professional Growth Dashboard',
                'excerpt' => 'Cleargate in Riyadh: For professional services in Riyadh, Cleargate uses Professional Growth Dashboard instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Cleargate in Riyadh runs Professional Growth Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-growth-dashboard-monday'],
            [
                'title' => 'Professional Growth Dashboard Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional Growth Dashboard, then Money · Cleargate, then Diary · Cleargate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
