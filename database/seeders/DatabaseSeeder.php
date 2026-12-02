<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RestaurantInventoryAuditRecord;
use App\Models\RestaurantInventoryAuditParty;
use App\Models\RestaurantInventoryAuditCash;
use App\Models\RestaurantInventoryAuditCrew;
use App\Models\RestaurantInventoryAuditSupply;
use App\Models\RestaurantInventoryAuditDiary;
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
                'name' => 'Brightdesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35300000106',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@restaurant-inventory-audit.test'],
            [
                'name' => 'Elena Rossi Brightdesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+353000001061',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@restaurant-inventory-audit.test'],
            [
                'name' => 'Jonas Berg Brightdesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+353000001062',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brightdesk',
            'legal_name' => 'Brightdesk Restaurant Inventory Audit',
            'tagline' => 'Restaurant Inventory Audit in Dublin',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ireland',
            'city' => 'Dublin',
            'currency' => 'EUR',
            'address' => '206 Grafton Street, Dublin, Ireland',
            'timezone' => 'Europe/Dublin',
            'locale' => 'en_IE',
            'company_phone' => '+35300000106',
            'company_email' => 'hello@restaurant-inventory-audit.test',
            'whatsapp' => '35300000106',
            'service_area' => 'Dublin, Ireland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'BRIG-0106',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RestaurantInventoryAuditRecord::query()->updateOrCreate(
            ['sku_code' => 'Restaurant Inventory Audit record 1 · Elena Rossi Brightdesk · Brightdesk'],
            [
                'sku_code' => 'Restaurant Inventory Audit record 1 · Elena Rossi Brightdesk · Brightdesk',
                'bin_code' => 'Dublin Bin 1',
                'on_hand' => 18,
                'barcode_value' => 'Dublin Barcode 1',
                'balance_due' => 2054.00,
                'source_name' => 'Elena Rossi Brightdesk'
            ]
        );
        RestaurantInventoryAuditRecord::query()->updateOrCreate(
            ['sku_code' => 'Restaurant Inventory Audit record 2 · Jonas Berg Brightdesk · Brightdesk'],
            [
                'sku_code' => 'Restaurant Inventory Audit record 2 · Jonas Berg Brightdesk · Brightdesk',
                'bin_code' => 'Dublin Bin 2',
                'on_hand' => 23,
                'barcode_value' => 'Dublin Barcode 2',
                'balance_due' => 2078.00,
                'source_name' => 'Jonas Berg Brightdesk'
            ]
        );
        RestaurantInventoryAuditRecord::query()->updateOrCreate(
            ['sku_code' => 'Restaurant Inventory Audit record 3 · Ines Rossi Brightdesk · Brightdesk'],
            [
                'sku_code' => 'Restaurant Inventory Audit record 3 · Ines Rossi Brightdesk · Brightdesk',
                'bin_code' => 'Dublin Bin 3',
                'on_hand' => 28,
                'barcode_value' => 'Dublin Barcode 3',
                'balance_due' => 2102.00,
                'source_name' => 'Ines Rossi Brightdesk'
            ]
        );
        RestaurantInventoryAuditRecord::query()->updateOrCreate(
            ['sku_code' => 'Restaurant Inventory Audit record 4 · Hugo Berg Brightdesk · Brightdesk'],
            [
                'sku_code' => 'Restaurant Inventory Audit record 4 · Hugo Berg Brightdesk · Brightdesk',
                'bin_code' => 'Dublin Bin 4',
                'on_hand' => 33,
                'barcode_value' => 'Dublin Barcode 4',
                'balance_due' => 2126.00,
                'source_name' => 'Hugo Berg Brightdesk'
            ]
        );
        RestaurantInventoryAuditParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Inventory Audit party 1 · Greta Rossi Brightdesk · Brightdesk'],
            [
                'guest_name' => 'Restaurant Inventory Audit party 1 · Greta Rossi Brightdesk · Brightdesk',
                'favourite_dish' => 'Dublin Favourite dish 1',
                'cover_count' => 18,
                'guest_note' => 'Restaurant Inventory Audit party 1 · Greta Rossi Brightdesk · Brightdesk is a restaurant row for Brightdesk in Dublin, Ireland. The amount on this row is 2065.00 EUR. It belongs on the Accounts · Restaurant Inventory Audit book and is not reused by another application.',
                'open_balance' => 2065.00,
                'handler_name' => 'Greta Rossi Brightdesk'
            ]
        );
        RestaurantInventoryAuditParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Inventory Audit party 2 · Luca Berg Brightdesk · Brightdesk'],
            [
                'guest_name' => 'Restaurant Inventory Audit party 2 · Luca Berg Brightdesk · Brightdesk',
                'favourite_dish' => 'Dublin Favourite dish 2',
                'cover_count' => 23,
                'guest_note' => 'Restaurant Inventory Audit party 2 · Luca Berg Brightdesk · Brightdesk is a restaurant row for Brightdesk in Dublin, Ireland. The amount on this row is 2089.00 EUR. It belongs on the Accounts · Restaurant Inventory Audit book and is not reused by another application.',
                'open_balance' => 2089.00,
                'handler_name' => 'Luca Berg Brightdesk'
            ]
        );
        RestaurantInventoryAuditParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Inventory Audit party 3 · Freya Rossi Brightdesk · Brightdesk'],
            [
                'guest_name' => 'Restaurant Inventory Audit party 3 · Freya Rossi Brightdesk · Brightdesk',
                'favourite_dish' => 'Dublin Favourite dish 3',
                'cover_count' => 28,
                'guest_note' => 'Restaurant Inventory Audit party 3 · Freya Rossi Brightdesk · Brightdesk is a restaurant row for Brightdesk in Dublin, Ireland. The amount on this row is 2113.00 EUR. It belongs on the Accounts · Restaurant Inventory Audit book and is not reused by another application.',
                'open_balance' => 2113.00,
                'handler_name' => 'Freya Rossi Brightdesk'
            ]
        );
        RestaurantInventoryAuditParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Inventory Audit party 4 · Mateo Berg Brightdesk · Brightdesk'],
            [
                'guest_name' => 'Restaurant Inventory Audit party 4 · Mateo Berg Brightdesk · Brightdesk',
                'favourite_dish' => 'Dublin Favourite dish 4',
                'cover_count' => 33,
                'guest_note' => 'Restaurant Inventory Audit party 4 · Mateo Berg Brightdesk · Brightdesk is a restaurant row for Brightdesk in Dublin, Ireland. The amount on this row is 2137.00 EUR. It belongs on the Accounts · Restaurant Inventory Audit book and is not reused by another application.',
                'open_balance' => 2137.00,
                'handler_name' => 'Mateo Berg Brightdesk'
            ]
        );
        RestaurantInventoryAuditCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Inventory Audit cash 1 · Clara Rossi Brightdesk · Brightdesk'],
            [
                'money_title' => 'Restaurant Inventory Audit cash 1 · Clara Rossi Brightdesk · Brightdesk',
                'due_on' => '2026-12-26',
                'paid_amount' => 2076.00,
                'money_state' => 'draft',
                'late_fee' => 2076.00,
                'approved_flag' => true
            ]
        );
        RestaurantInventoryAuditCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Inventory Audit cash 2 · Soren Berg Brightdesk · Brightdesk'],
            [
                'money_title' => 'Restaurant Inventory Audit cash 2 · Soren Berg Brightdesk · Brightdesk',
                'due_on' => '2026-12-27',
                'paid_amount' => 2100.00,
                'money_state' => 'sent',
                'late_fee' => 2100.00,
                'approved_flag' => false
            ]
        );
        RestaurantInventoryAuditCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Inventory Audit cash 3 · Petra Rossi Brightdesk · Brightdesk'],
            [
                'money_title' => 'Restaurant Inventory Audit cash 3 · Petra Rossi Brightdesk · Brightdesk',
                'due_on' => '2026-12-01',
                'paid_amount' => 2124.00,
                'money_state' => 'partial',
                'late_fee' => 2124.00,
                'approved_flag' => true
            ]
        );
        RestaurantInventoryAuditCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Inventory Audit cash 4 · Nolan Berg Brightdesk · Brightdesk'],
            [
                'money_title' => 'Restaurant Inventory Audit cash 4 · Nolan Berg Brightdesk · Brightdesk',
                'due_on' => '2026-12-02',
                'paid_amount' => 2148.00,
                'money_state' => 'paid',
                'late_fee' => 2148.00,
                'approved_flag' => false
            ]
        );
        RestaurantInventoryAuditCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Inventory Audit crew 1 · Elena Rossi Brightdesk · Brightdesk'],
            [
                'crew_name' => 'Restaurant Inventory Audit crew 1 · Elena Rossi Brightdesk · Brightdesk',
                'hourly_rate' => 2087.00,
                'skill_name' => 'Elena Rossi Brightdesk',
                'review_on' => '2026-12-26',
                'overtime_ok' => true,
                'emergency_name' => 'Elena Rossi Brightdesk'
            ]
        );
        RestaurantInventoryAuditCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Inventory Audit crew 2 · Jonas Berg Brightdesk · Brightdesk'],
            [
                'crew_name' => 'Restaurant Inventory Audit crew 2 · Jonas Berg Brightdesk · Brightdesk',
                'hourly_rate' => 2111.00,
                'skill_name' => 'Jonas Berg Brightdesk',
                'review_on' => '2026-12-27',
                'overtime_ok' => false,
                'emergency_name' => 'Jonas Berg Brightdesk'
            ]
        );
        RestaurantInventoryAuditCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Inventory Audit crew 3 · Ines Rossi Brightdesk · Brightdesk'],
            [
                'crew_name' => 'Restaurant Inventory Audit crew 3 · Ines Rossi Brightdesk · Brightdesk',
                'hourly_rate' => 2135.00,
                'skill_name' => 'Ines Rossi Brightdesk',
                'review_on' => '2026-12-01',
                'overtime_ok' => true,
                'emergency_name' => 'Ines Rossi Brightdesk'
            ]
        );
        RestaurantInventoryAuditCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Inventory Audit crew 4 · Hugo Berg Brightdesk · Brightdesk'],
            [
                'crew_name' => 'Restaurant Inventory Audit crew 4 · Hugo Berg Brightdesk · Brightdesk',
                'hourly_rate' => 2159.00,
                'skill_name' => 'Hugo Berg Brightdesk',
                'review_on' => '2026-12-02',
                'overtime_ok' => false,
                'emergency_name' => 'Hugo Berg Brightdesk'
            ]
        );
        RestaurantInventoryAuditSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Inventory Audit supply 1 · Greta Rossi Brightdesk · Brightdesk'],
            [
                'supplier_name' => 'Restaurant Inventory Audit supply 1 · Greta Rossi Brightdesk · Brightdesk',
                'last_cost' => 2098.00,
                'lead_days' => 18,
                'min_order' => 18,
                'supply_note' => 'Restaurant Inventory Audit supply 1 · Greta Rossi Brightdesk · Brightdesk is a restaurant row for Brightdesk in Dublin, Ireland. The amount on this row is 2098.00 EUR. It belongs on the Suppliers · Restaurant Inventory Audit book and is not reused by another application.',
                'currency_code' => 'Dublin Currency 1'
            ]
        );
        RestaurantInventoryAuditSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Inventory Audit supply 2 · Luca Berg Brightdesk · Brightdesk'],
            [
                'supplier_name' => 'Restaurant Inventory Audit supply 2 · Luca Berg Brightdesk · Brightdesk',
                'last_cost' => 2122.00,
                'lead_days' => 23,
                'min_order' => 23,
                'supply_note' => 'Restaurant Inventory Audit supply 2 · Luca Berg Brightdesk · Brightdesk is a restaurant row for Brightdesk in Dublin, Ireland. The amount on this row is 2122.00 EUR. It belongs on the Suppliers · Restaurant Inventory Audit book and is not reused by another application.',
                'currency_code' => 'Dublin Currency 2'
            ]
        );
        RestaurantInventoryAuditSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Inventory Audit supply 3 · Freya Rossi Brightdesk · Brightdesk'],
            [
                'supplier_name' => 'Restaurant Inventory Audit supply 3 · Freya Rossi Brightdesk · Brightdesk',
                'last_cost' => 2146.00,
                'lead_days' => 28,
                'min_order' => 28,
                'supply_note' => 'Restaurant Inventory Audit supply 3 · Freya Rossi Brightdesk · Brightdesk is a restaurant row for Brightdesk in Dublin, Ireland. The amount on this row is 2146.00 EUR. It belongs on the Suppliers · Restaurant Inventory Audit book and is not reused by another application.',
                'currency_code' => 'Dublin Currency 3'
            ]
        );
        RestaurantInventoryAuditSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Inventory Audit supply 4 · Mateo Berg Brightdesk · Brightdesk'],
            [
                'supplier_name' => 'Restaurant Inventory Audit supply 4 · Mateo Berg Brightdesk · Brightdesk',
                'last_cost' => 2170.00,
                'lead_days' => 33,
                'min_order' => 33,
                'supply_note' => 'Restaurant Inventory Audit supply 4 · Mateo Berg Brightdesk · Brightdesk is a restaurant row for Brightdesk in Dublin, Ireland. The amount on this row is 2170.00 EUR. It belongs on the Suppliers · Restaurant Inventory Audit book and is not reused by another application.',
                'currency_code' => 'Dublin Currency 4'
            ]
        );
        RestaurantInventoryAuditDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Inventory Audit diary 1 · Clara Rossi Brightdesk · Brightdesk'],
            [
                'entry_title' => 'Restaurant Inventory Audit diary 1 · Clara Rossi Brightdesk · Brightdesk',
                'location_name' => 'Clara Rossi Brightdesk',
                'entry_body' => 'Restaurant Inventory Audit diary 1 · Clara Rossi Brightdesk · Brightdesk is a restaurant row for Brightdesk in Dublin, Ireland. The amount on this row is 2109.00 EUR. It belongs on the Diary · Brightdesk book and is not reused by another application.',
                'witness_name' => 'Clara Rossi Brightdesk',
                'attachment_ref' => 'Dublin File reference 1',
                'diary_note' => 'Restaurant Inventory Audit diary 1 · Clara Rossi Brightdesk · Brightdesk is a restaurant row for Brightdesk in Dublin, Ireland. The amount on this row is 2109.00 EUR. It belongs on the Diary · Brightdesk book and is not reused by another application.'
            ]
        );
        RestaurantInventoryAuditDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Inventory Audit diary 2 · Soren Berg Brightdesk · Brightdesk'],
            [
                'entry_title' => 'Restaurant Inventory Audit diary 2 · Soren Berg Brightdesk · Brightdesk',
                'location_name' => 'Soren Berg Brightdesk',
                'entry_body' => 'Restaurant Inventory Audit diary 2 · Soren Berg Brightdesk · Brightdesk is a restaurant row for Brightdesk in Dublin, Ireland. The amount on this row is 2133.00 EUR. It belongs on the Diary · Brightdesk book and is not reused by another application.',
                'witness_name' => 'Soren Berg Brightdesk',
                'attachment_ref' => 'Dublin File reference 2',
                'diary_note' => 'Restaurant Inventory Audit diary 2 · Soren Berg Brightdesk · Brightdesk is a restaurant row for Brightdesk in Dublin, Ireland. The amount on this row is 2133.00 EUR. It belongs on the Diary · Brightdesk book and is not reused by another application.'
            ]
        );
        RestaurantInventoryAuditDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Inventory Audit diary 3 · Petra Rossi Brightdesk · Brightdesk'],
            [
                'entry_title' => 'Restaurant Inventory Audit diary 3 · Petra Rossi Brightdesk · Brightdesk',
                'location_name' => 'Petra Rossi Brightdesk',
                'entry_body' => 'Restaurant Inventory Audit diary 3 · Petra Rossi Brightdesk · Brightdesk is a restaurant row for Brightdesk in Dublin, Ireland. The amount on this row is 2157.00 EUR. It belongs on the Diary · Brightdesk book and is not reused by another application.',
                'witness_name' => 'Petra Rossi Brightdesk',
                'attachment_ref' => 'Dublin File reference 3',
                'diary_note' => 'Restaurant Inventory Audit diary 3 · Petra Rossi Brightdesk · Brightdesk is a restaurant row for Brightdesk in Dublin, Ireland. The amount on this row is 2157.00 EUR. It belongs on the Diary · Brightdesk book and is not reused by another application.'
            ]
        );
        RestaurantInventoryAuditDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Inventory Audit diary 4 · Nolan Berg Brightdesk · Brightdesk'],
            [
                'entry_title' => 'Restaurant Inventory Audit diary 4 · Nolan Berg Brightdesk · Brightdesk',
                'location_name' => 'Nolan Berg Brightdesk',
                'entry_body' => 'Restaurant Inventory Audit diary 4 · Nolan Berg Brightdesk · Brightdesk is a restaurant row for Brightdesk in Dublin, Ireland. The amount on this row is 2181.00 EUR. It belongs on the Diary · Brightdesk book and is not reused by another application.',
                'witness_name' => 'Nolan Berg Brightdesk',
                'attachment_ref' => 'Dublin File reference 4',
                'diary_note' => 'Restaurant Inventory Audit diary 4 · Nolan Berg Brightdesk · Brightdesk is a restaurant row for Brightdesk in Dublin, Ireland. The amount on this row is 2181.00 EUR. It belongs on the Diary · Brightdesk book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'restaurant-inventory-audit-open'],
            [
                'title' => 'How Brightdesk opens Restaurant Inventory Audit',
                'excerpt' => 'In Dublin, Brightdesk runs Restaurant Inventory Audit as the daily book of the kitchen, from the first quote to the paid invoice.',
                'body' => 'Brightdesk in Dublin runs Restaurant Inventory Audit from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'restaurant-inventory-audit-monday'],
            [
                'title' => 'Restaurant Inventory Audit Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Restaurant Inventory Audit, then Money · Brightdesk, then Diary · Brightdesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
