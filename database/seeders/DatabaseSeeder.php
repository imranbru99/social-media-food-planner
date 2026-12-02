<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SocialMediaFoodPlannerRecord;
use App\Models\SocialMediaFoodPlannerParty;
use App\Models\SocialMediaFoodPlannerCash;
use App\Models\SocialMediaFoodPlannerCrew;
use App\Models\SocialMediaFoodPlannerSupply;
use App\Models\SocialMediaFoodPlannerDiary;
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
                'name' => 'Oakdesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+21200000121',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@social-media-food-planner.test'],
            [
                'name' => 'Amara Okeke Oakdesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+212000001211',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@social-media-food-planner.test'],
            [
                'name' => 'Chika Mwangi Oakdesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+212000001212',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Oakdesk',
            'legal_name' => 'Oakdesk Social Media Food Planner',
            'tagline' => 'Social Media Food Planner in Casablanca',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Morocco',
            'city' => 'Casablanca',
            'currency' => 'MAD',
            'address' => '221 Boulevard Zerktouni, Casablanca, Morocco',
            'timezone' => 'Africa/Casablanca',
            'locale' => 'fr_MA',
            'company_phone' => '+21200000121',
            'company_email' => 'hello@social-media-food-planner.test',
            'whatsapp' => '21200000121',
            'service_area' => 'Casablanca, Morocco',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'OAKD-0121',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SocialMediaFoodPlannerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Social Media Food Planner record 1 · Amara Okeke Oakdesk · Oakdesk'],
            [
                'ticket_no' => 'Social Media Food Planner record 1 · Amara Okeke Oakdesk · Oakdesk',
                'table_code' => 'Casablanca Table 1',
                'cover_count' => 33,
                'quantity_count' => 33,
                'window_start' => '2026-12-14 08:15:00',
                'condition_note' => 'Social Media Food Planner record 1 · Amara Okeke Oakdesk · Oakdesk is a restaurant row for Oakdesk in Casablanca, Morocco. The amount on this row is 2339.00 MAD. It belongs on the Social Media Food Planner book and is not reused by another application.'
            ]
        );
        SocialMediaFoodPlannerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Social Media Food Planner record 2 · Chika Mwangi Oakdesk · Oakdesk'],
            [
                'ticket_no' => 'Social Media Food Planner record 2 · Chika Mwangi Oakdesk · Oakdesk',
                'table_code' => 'Casablanca Table 2',
                'cover_count' => 38,
                'quantity_count' => 38,
                'window_start' => '2026-12-15 09:15:00',
                'condition_note' => 'Social Media Food Planner record 2 · Chika Mwangi Oakdesk · Oakdesk is a restaurant row for Oakdesk in Casablanca, Morocco. The amount on this row is 2363.00 MAD. It belongs on the Social Media Food Planner book and is not reused by another application.'
            ]
        );
        SocialMediaFoodPlannerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Social Media Food Planner record 3 · Kwame Okeke Oakdesk · Oakdesk'],
            [
                'ticket_no' => 'Social Media Food Planner record 3 · Kwame Okeke Oakdesk · Oakdesk',
                'table_code' => 'Casablanca Table 3',
                'cover_count' => 43,
                'quantity_count' => 43,
                'window_start' => '2026-12-16 10:15:00',
                'condition_note' => 'Social Media Food Planner record 3 · Kwame Okeke Oakdesk · Oakdesk is a restaurant row for Oakdesk in Casablanca, Morocco. The amount on this row is 2387.00 MAD. It belongs on the Social Media Food Planner book and is not reused by another application.'
            ]
        );
        SocialMediaFoodPlannerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Social Media Food Planner record 4 · Amina Mwangi Oakdesk · Oakdesk'],
            [
                'ticket_no' => 'Social Media Food Planner record 4 · Amina Mwangi Oakdesk · Oakdesk',
                'table_code' => 'Casablanca Table 4',
                'cover_count' => 48,
                'quantity_count' => 48,
                'window_start' => '2026-12-17 11:15:00',
                'condition_note' => 'Social Media Food Planner record 4 · Amina Mwangi Oakdesk · Oakdesk is a restaurant row for Oakdesk in Casablanca, Morocco. The amount on this row is 2411.00 MAD. It belongs on the Social Media Food Planner book and is not reused by another application.'
            ]
        );
        SocialMediaFoodPlannerParty::query()->updateOrCreate(
            ['guest_name' => 'Social Media Food Planner party 1 · Jelani Okeke Oakdesk · Oakdesk'],
            [
                'guest_name' => 'Social Media Food Planner party 1 · Jelani Okeke Oakdesk · Oakdesk',
                'favourite_dish' => 'Casablanca Favourite dish 1',
                'cover_count' => 33,
                'guest_note' => 'Social Media Food Planner party 1 · Jelani Okeke Oakdesk · Oakdesk is a restaurant row for Oakdesk in Casablanca, Morocco. The amount on this row is 2350.00 MAD. It belongs on the Accounts · Social Media Food Planner book and is not reused by another application.',
                'external_ref' => 'Casablanca External reference 1',
                'renewal_on' => '2026-12-14'
            ]
        );
        SocialMediaFoodPlannerParty::query()->updateOrCreate(
            ['guest_name' => 'Social Media Food Planner party 2 · Zuri Mwangi Oakdesk · Oakdesk'],
            [
                'guest_name' => 'Social Media Food Planner party 2 · Zuri Mwangi Oakdesk · Oakdesk',
                'favourite_dish' => 'Casablanca Favourite dish 2',
                'cover_count' => 38,
                'guest_note' => 'Social Media Food Planner party 2 · Zuri Mwangi Oakdesk · Oakdesk is a restaurant row for Oakdesk in Casablanca, Morocco. The amount on this row is 2374.00 MAD. It belongs on the Accounts · Social Media Food Planner book and is not reused by another application.',
                'external_ref' => 'Casablanca External reference 2',
                'renewal_on' => '2026-12-15'
            ]
        );
        SocialMediaFoodPlannerParty::query()->updateOrCreate(
            ['guest_name' => 'Social Media Food Planner party 3 · Kofi Okeke Oakdesk · Oakdesk'],
            [
                'guest_name' => 'Social Media Food Planner party 3 · Kofi Okeke Oakdesk · Oakdesk',
                'favourite_dish' => 'Casablanca Favourite dish 3',
                'cover_count' => 43,
                'guest_note' => 'Social Media Food Planner party 3 · Kofi Okeke Oakdesk · Oakdesk is a restaurant row for Oakdesk in Casablanca, Morocco. The amount on this row is 2398.00 MAD. It belongs on the Accounts · Social Media Food Planner book and is not reused by another application.',
                'external_ref' => 'Casablanca External reference 3',
                'renewal_on' => '2026-12-16'
            ]
        );
        SocialMediaFoodPlannerParty::query()->updateOrCreate(
            ['guest_name' => 'Social Media Food Planner party 4 · Ayo Mwangi Oakdesk · Oakdesk'],
            [
                'guest_name' => 'Social Media Food Planner party 4 · Ayo Mwangi Oakdesk · Oakdesk',
                'favourite_dish' => 'Casablanca Favourite dish 4',
                'cover_count' => 48,
                'guest_note' => 'Social Media Food Planner party 4 · Ayo Mwangi Oakdesk · Oakdesk is a restaurant row for Oakdesk in Casablanca, Morocco. The amount on this row is 2422.00 MAD. It belongs on the Accounts · Social Media Food Planner book and is not reused by another application.',
                'external_ref' => 'Casablanca External reference 4',
                'renewal_on' => '2026-12-17'
            ]
        );
        SocialMediaFoodPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Social Media Food Planner cash 1 · Imani Okeke Oakdesk · Oakdesk'],
            [
                'money_title' => 'Social Media Food Planner cash 1 · Imani Okeke Oakdesk · Oakdesk',
                'net_amount' => 2361.00,
                'tax_amount' => 2361.00,
                'reference_code' => 'Casablanca Reference 1',
                'receipt_sent' => true,
                'late_fee' => 2361.00
            ]
        );
        SocialMediaFoodPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Social Media Food Planner cash 2 · Thabo Mwangi Oakdesk · Oakdesk'],
            [
                'money_title' => 'Social Media Food Planner cash 2 · Thabo Mwangi Oakdesk · Oakdesk',
                'net_amount' => 2385.00,
                'tax_amount' => 2385.00,
                'reference_code' => 'Casablanca Reference 2',
                'receipt_sent' => false,
                'late_fee' => 2385.00
            ]
        );
        SocialMediaFoodPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Social Media Food Planner cash 3 · Nia Okeke Oakdesk · Oakdesk'],
            [
                'money_title' => 'Social Media Food Planner cash 3 · Nia Okeke Oakdesk · Oakdesk',
                'net_amount' => 2409.00,
                'tax_amount' => 2409.00,
                'reference_code' => 'Casablanca Reference 3',
                'receipt_sent' => true,
                'late_fee' => 2409.00
            ]
        );
        SocialMediaFoodPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Social Media Food Planner cash 4 · Sefu Mwangi Oakdesk · Oakdesk'],
            [
                'money_title' => 'Social Media Food Planner cash 4 · Sefu Mwangi Oakdesk · Oakdesk',
                'net_amount' => 2433.00,
                'tax_amount' => 2433.00,
                'reference_code' => 'Casablanca Reference 4',
                'receipt_sent' => false,
                'late_fee' => 2433.00
            ]
        );
        SocialMediaFoodPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Social Media Food Planner crew 1 · Amara Okeke Oakdesk · Oakdesk'],
            [
                'crew_name' => 'Social Media Food Planner crew 1 · Amara Okeke Oakdesk · Oakdesk',
                'phone_no' => 'Casablanca Phone 1',
                'active_crew' => true,
                'station_name' => 'Amara Okeke Oakdesk',
                'crew_note' => 'Social Media Food Planner crew 1 · Amara Okeke Oakdesk · Oakdesk is a restaurant row for Oakdesk in Casablanca, Morocco. The amount on this row is 2372.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'emergency_name' => 'Amara Okeke Oakdesk'
            ]
        );
        SocialMediaFoodPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Social Media Food Planner crew 2 · Chika Mwangi Oakdesk · Oakdesk'],
            [
                'crew_name' => 'Social Media Food Planner crew 2 · Chika Mwangi Oakdesk · Oakdesk',
                'phone_no' => 'Casablanca Phone 2',
                'active_crew' => false,
                'station_name' => 'Chika Mwangi Oakdesk',
                'crew_note' => 'Social Media Food Planner crew 2 · Chika Mwangi Oakdesk · Oakdesk is a restaurant row for Oakdesk in Casablanca, Morocco. The amount on this row is 2396.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'emergency_name' => 'Chika Mwangi Oakdesk'
            ]
        );
        SocialMediaFoodPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Social Media Food Planner crew 3 · Kwame Okeke Oakdesk · Oakdesk'],
            [
                'crew_name' => 'Social Media Food Planner crew 3 · Kwame Okeke Oakdesk · Oakdesk',
                'phone_no' => 'Casablanca Phone 3',
                'active_crew' => true,
                'station_name' => 'Kwame Okeke Oakdesk',
                'crew_note' => 'Social Media Food Planner crew 3 · Kwame Okeke Oakdesk · Oakdesk is a restaurant row for Oakdesk in Casablanca, Morocco. The amount on this row is 2420.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'emergency_name' => 'Kwame Okeke Oakdesk'
            ]
        );
        SocialMediaFoodPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Social Media Food Planner crew 4 · Amina Mwangi Oakdesk · Oakdesk'],
            [
                'crew_name' => 'Social Media Food Planner crew 4 · Amina Mwangi Oakdesk · Oakdesk',
                'phone_no' => 'Casablanca Phone 4',
                'active_crew' => false,
                'station_name' => 'Amina Mwangi Oakdesk',
                'crew_note' => 'Social Media Food Planner crew 4 · Amina Mwangi Oakdesk · Oakdesk is a restaurant row for Oakdesk in Casablanca, Morocco. The amount on this row is 2444.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'emergency_name' => 'Amina Mwangi Oakdesk'
            ]
        );
        SocialMediaFoodPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Social Media Food Planner supply 1 · Jelani Okeke Oakdesk · Oakdesk'],
            [
                'supplier_name' => 'Social Media Food Planner supply 1 · Jelani Okeke Oakdesk · Oakdesk',
                'lead_days' => 33,
                'next_delivery' => '2026-12-14',
                'preferred' => true,
                'warehouse_name' => 'Jelani Okeke Oakdesk',
                'tax_number' => 'Casablanca Tax number 1'
            ]
        );
        SocialMediaFoodPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Social Media Food Planner supply 2 · Zuri Mwangi Oakdesk · Oakdesk'],
            [
                'supplier_name' => 'Social Media Food Planner supply 2 · Zuri Mwangi Oakdesk · Oakdesk',
                'lead_days' => 38,
                'next_delivery' => '2026-12-15',
                'preferred' => false,
                'warehouse_name' => 'Zuri Mwangi Oakdesk',
                'tax_number' => 'Casablanca Tax number 2'
            ]
        );
        SocialMediaFoodPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Social Media Food Planner supply 3 · Kofi Okeke Oakdesk · Oakdesk'],
            [
                'supplier_name' => 'Social Media Food Planner supply 3 · Kofi Okeke Oakdesk · Oakdesk',
                'lead_days' => 43,
                'next_delivery' => '2026-12-16',
                'preferred' => true,
                'warehouse_name' => 'Kofi Okeke Oakdesk',
                'tax_number' => 'Casablanca Tax number 3'
            ]
        );
        SocialMediaFoodPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Social Media Food Planner supply 4 · Ayo Mwangi Oakdesk · Oakdesk'],
            [
                'supplier_name' => 'Social Media Food Planner supply 4 · Ayo Mwangi Oakdesk · Oakdesk',
                'lead_days' => 48,
                'next_delivery' => '2026-12-17',
                'preferred' => false,
                'warehouse_name' => 'Ayo Mwangi Oakdesk',
                'tax_number' => 'Casablanca Tax number 4'
            ]
        );
        SocialMediaFoodPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Social Media Food Planner diary 1 · Imani Okeke Oakdesk · Oakdesk'],
            [
                'entry_title' => 'Social Media Food Planner diary 1 · Imani Okeke Oakdesk · Oakdesk',
                'follow_up_on' => '2026-12-14',
                'severity' => 'info',
                'witness_name' => 'Imani Okeke Oakdesk',
                'next_step' => 'Casablanca Next step 1',
                'diary_note' => 'Social Media Food Planner diary 1 · Imani Okeke Oakdesk · Oakdesk is a restaurant row for Oakdesk in Casablanca, Morocco. The amount on this row is 2394.00 MAD. It belongs on the Diary · Oakdesk book and is not reused by another application.'
            ]
        );
        SocialMediaFoodPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Social Media Food Planner diary 2 · Thabo Mwangi Oakdesk · Oakdesk'],
            [
                'entry_title' => 'Social Media Food Planner diary 2 · Thabo Mwangi Oakdesk · Oakdesk',
                'follow_up_on' => '2026-12-15',
                'severity' => 'watch',
                'witness_name' => 'Thabo Mwangi Oakdesk',
                'next_step' => 'Casablanca Next step 2',
                'diary_note' => 'Social Media Food Planner diary 2 · Thabo Mwangi Oakdesk · Oakdesk is a restaurant row for Oakdesk in Casablanca, Morocco. The amount on this row is 2418.00 MAD. It belongs on the Diary · Oakdesk book and is not reused by another application.'
            ]
        );
        SocialMediaFoodPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Social Media Food Planner diary 3 · Nia Okeke Oakdesk · Oakdesk'],
            [
                'entry_title' => 'Social Media Food Planner diary 3 · Nia Okeke Oakdesk · Oakdesk',
                'follow_up_on' => '2026-12-16',
                'severity' => 'act',
                'witness_name' => 'Nia Okeke Oakdesk',
                'next_step' => 'Casablanca Next step 3',
                'diary_note' => 'Social Media Food Planner diary 3 · Nia Okeke Oakdesk · Oakdesk is a restaurant row for Oakdesk in Casablanca, Morocco. The amount on this row is 2442.00 MAD. It belongs on the Diary · Oakdesk book and is not reused by another application.'
            ]
        );
        SocialMediaFoodPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Social Media Food Planner diary 4 · Sefu Mwangi Oakdesk · Oakdesk'],
            [
                'entry_title' => 'Social Media Food Planner diary 4 · Sefu Mwangi Oakdesk · Oakdesk',
                'follow_up_on' => '2026-12-17',
                'severity' => 'stop',
                'witness_name' => 'Sefu Mwangi Oakdesk',
                'next_step' => 'Casablanca Next step 4',
                'diary_note' => 'Social Media Food Planner diary 4 · Sefu Mwangi Oakdesk · Oakdesk is a restaurant row for Oakdesk in Casablanca, Morocco. The amount on this row is 2466.00 MAD. It belongs on the Diary · Oakdesk book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'social-media-food-planner-open'],
            [
                'title' => 'How Oakdesk opens Social Media Food Planner',
                'excerpt' => 'Social Media Food Planner is the operating desk Oakdesk uses in Casablanca for restaurant work: customers, stock, money, and the people on the kitchen.',
                'body' => 'Oakdesk in Casablanca runs Social Media Food Planner from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'social-media-food-planner-monday'],
            [
                'title' => 'Social Media Food Planner Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Social Media Food Planner, then Money · Oakdesk, then Diary · Oakdesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
