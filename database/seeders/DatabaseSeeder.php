<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AutomotiveBusinessPanelRecord;
use App\Models\AutomotiveBusinessPanelParty;
use App\Models\AutomotiveBusinessPanelCash;
use App\Models\AutomotiveBusinessPanelCrew;
use App\Models\AutomotiveBusinessPanelSupply;
use App\Models\AutomotiveBusinessPanelDiary;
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
                'name' => 'Swiftbarn Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6500000775',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@automotive-business-panel.test'],
            [
                'name' => 'Hana Tan Swiftbarn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+65000007751',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@automotive-business-panel.test'],
            [
                'name' => 'Kenji Pham Swiftbarn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+65000007752',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Swiftbarn',
            'legal_name' => 'Swiftbarn Automotive Business Panel',
            'tagline' => 'Automotive Business Panel in Singapore',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Singapore',
            'city' => 'Singapore',
            'currency' => 'SGD',
            'address' => '875 Orchard Road, Singapore, Singapore',
            'timezone' => 'Asia/Singapore',
            'locale' => 'en_SG',
            'company_phone' => '+6500000775',
            'company_email' => 'hello@automotive-business-panel.test',
            'whatsapp' => '6500000775',
            'service_area' => 'Singapore, Singapore',
            'tax_name' => 'GST',
            'tax_rate' => '9',
            'invoice_prefix' => 'SWIF-0775',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AutomotiveBusinessPanelRecord::query()->updateOrCreate(
            ['job_card' => 'Automotive Business Panel record 1 · Hana Tan Swiftbarn · Swiftbarn'],
            [
                'job_card' => 'Automotive Business Panel record 1 · Hana Tan Swiftbarn · Swiftbarn',
                'plate_no' => 'Singapore Plate 1',
                'priority_band' => 'low',
                'channel_name' => 'Hana Tan Swiftbarn',
                'money_amount' => 365.00,
                'tax_amount' => 365.00
            ]
        );
        AutomotiveBusinessPanelRecord::query()->updateOrCreate(
            ['job_card' => 'Automotive Business Panel record 2 · Kenji Pham Swiftbarn · Swiftbarn'],
            [
                'job_card' => 'Automotive Business Panel record 2 · Kenji Pham Swiftbarn · Swiftbarn',
                'plate_no' => 'Singapore Plate 2',
                'priority_band' => 'normal',
                'channel_name' => 'Kenji Pham Swiftbarn',
                'money_amount' => 389.00,
                'tax_amount' => 389.00
            ]
        );
        AutomotiveBusinessPanelRecord::query()->updateOrCreate(
            ['job_card' => 'Automotive Business Panel record 3 · Mei Tan Swiftbarn · Swiftbarn'],
            [
                'job_card' => 'Automotive Business Panel record 3 · Mei Tan Swiftbarn · Swiftbarn',
                'plate_no' => 'Singapore Plate 3',
                'priority_band' => 'high',
                'channel_name' => 'Mei Tan Swiftbarn',
                'money_amount' => 413.00,
                'tax_amount' => 413.00
            ]
        );
        AutomotiveBusinessPanelRecord::query()->updateOrCreate(
            ['job_card' => 'Automotive Business Panel record 4 · Sora Pham Swiftbarn · Swiftbarn'],
            [
                'job_card' => 'Automotive Business Panel record 4 · Sora Pham Swiftbarn · Swiftbarn',
                'plate_no' => 'Singapore Plate 4',
                'priority_band' => 'urgent',
                'channel_name' => 'Sora Pham Swiftbarn',
                'money_amount' => 437.00,
                'tax_amount' => 437.00
            ]
        );
        AutomotiveBusinessPanelParty::query()->updateOrCreate(
            ['account_name' => 'Automotive Business Panel party 1 · Minh Tan Swiftbarn · Swiftbarn'],
            [
                'account_name' => 'Automotive Business Panel party 1 · Minh Tan Swiftbarn · Swiftbarn',
                'contact_name' => 'Minh Tan Swiftbarn',
                'priority_band' => 'low',
                'location_name' => 'Minh Tan Swiftbarn',
                'external_ref' => 'Singapore External reference 1',
                'condition_note' => 'Automotive Business Panel party 1 · Minh Tan Swiftbarn · Swiftbarn is a automotive row for Swiftbarn in Singapore, Singapore. The amount on this row is 376.00 SGD. It belongs on the Accounts · Automotive Business Panel book and is not reused by another application.'
            ]
        );
        AutomotiveBusinessPanelParty::query()->updateOrCreate(
            ['account_name' => 'Automotive Business Panel party 2 · Aya Pham Swiftbarn · Swiftbarn'],
            [
                'account_name' => 'Automotive Business Panel party 2 · Aya Pham Swiftbarn · Swiftbarn',
                'contact_name' => 'Aya Pham Swiftbarn',
                'priority_band' => 'normal',
                'location_name' => 'Aya Pham Swiftbarn',
                'external_ref' => 'Singapore External reference 2',
                'condition_note' => 'Automotive Business Panel party 2 · Aya Pham Swiftbarn · Swiftbarn is a automotive row for Swiftbarn in Singapore, Singapore. The amount on this row is 400.00 SGD. It belongs on the Accounts · Automotive Business Panel book and is not reused by another application.'
            ]
        );
        AutomotiveBusinessPanelParty::query()->updateOrCreate(
            ['account_name' => 'Automotive Business Panel party 3 · Wei Tan Swiftbarn · Swiftbarn'],
            [
                'account_name' => 'Automotive Business Panel party 3 · Wei Tan Swiftbarn · Swiftbarn',
                'contact_name' => 'Wei Tan Swiftbarn',
                'priority_band' => 'high',
                'location_name' => 'Wei Tan Swiftbarn',
                'external_ref' => 'Singapore External reference 3',
                'condition_note' => 'Automotive Business Panel party 3 · Wei Tan Swiftbarn · Swiftbarn is a automotive row for Swiftbarn in Singapore, Singapore. The amount on this row is 424.00 SGD. It belongs on the Accounts · Automotive Business Panel book and is not reused by another application.'
            ]
        );
        AutomotiveBusinessPanelParty::query()->updateOrCreate(
            ['account_name' => 'Automotive Business Panel party 4 · Haruto Pham Swiftbarn · Swiftbarn'],
            [
                'account_name' => 'Automotive Business Panel party 4 · Haruto Pham Swiftbarn · Swiftbarn',
                'contact_name' => 'Haruto Pham Swiftbarn',
                'priority_band' => 'urgent',
                'location_name' => 'Haruto Pham Swiftbarn',
                'external_ref' => 'Singapore External reference 4',
                'condition_note' => 'Automotive Business Panel party 4 · Haruto Pham Swiftbarn · Swiftbarn is a automotive row for Swiftbarn in Singapore, Singapore. The amount on this row is 448.00 SGD. It belongs on the Accounts · Automotive Business Panel book and is not reused by another application.'
            ]
        );
        AutomotiveBusinessPanelCash::query()->updateOrCreate(
            ['currency_code' => 'Automotive Business Panel cash 1 · Linh Tan Swiftbarn · Swiftbarn'],
            [
                'currency_code' => 'Automotive Business Panel cash 1 · Linh Tan Swiftbarn · Swiftbarn',
                'late_fee' => 387.00,
                'approved_flag' => true,
                'issued_on' => '2026-12-20',
                'due_on' => '2026-12-20',
                'method_name' => 'cash'
            ]
        );
        AutomotiveBusinessPanelCash::query()->updateOrCreate(
            ['currency_code' => 'Automotive Business Panel cash 2 · Jiwoo Pham Swiftbarn · Swiftbarn'],
            [
                'currency_code' => 'Automotive Business Panel cash 2 · Jiwoo Pham Swiftbarn · Swiftbarn',
                'late_fee' => 411.00,
                'approved_flag' => false,
                'issued_on' => '2026-12-21',
                'due_on' => '2026-12-21',
                'method_name' => 'card'
            ]
        );
        AutomotiveBusinessPanelCash::query()->updateOrCreate(
            ['currency_code' => 'Automotive Business Panel cash 3 · An Tan Swiftbarn · Swiftbarn'],
            [
                'currency_code' => 'Automotive Business Panel cash 3 · An Tan Swiftbarn · Swiftbarn',
                'late_fee' => 435.00,
                'approved_flag' => true,
                'issued_on' => '2026-12-22',
                'due_on' => '2026-12-22',
                'method_name' => 'transfer'
            ]
        );
        AutomotiveBusinessPanelCash::query()->updateOrCreate(
            ['currency_code' => 'Automotive Business Panel cash 4 · Riku Pham Swiftbarn · Swiftbarn'],
            [
                'currency_code' => 'Automotive Business Panel cash 4 · Riku Pham Swiftbarn · Swiftbarn',
                'late_fee' => 459.00,
                'approved_flag' => false,
                'issued_on' => '2026-12-23',
                'due_on' => '2026-12-23',
                'method_name' => 'credit'
            ]
        );
        AutomotiveBusinessPanelCrew::query()->updateOrCreate(
            ['phone_no' => 'Automotive Business Panel crew 1 · Hana Tan Swiftbarn · Swiftbarn'],
            [
                'phone_no' => 'Automotive Business Panel crew 1 · Hana Tan Swiftbarn · Swiftbarn',
                'hired_on' => '2026-12-20',
                'active_crew' => true,
                'skill_name' => 'Hana Tan Swiftbarn',
                'review_on' => '2026-12-20',
                'shift_name' => 'open'
            ]
        );
        AutomotiveBusinessPanelCrew::query()->updateOrCreate(
            ['phone_no' => 'Automotive Business Panel crew 2 · Kenji Pham Swiftbarn · Swiftbarn'],
            [
                'phone_no' => 'Automotive Business Panel crew 2 · Kenji Pham Swiftbarn · Swiftbarn',
                'hired_on' => '2026-12-21',
                'active_crew' => false,
                'skill_name' => 'Kenji Pham Swiftbarn',
                'review_on' => '2026-12-21',
                'shift_name' => 'mid'
            ]
        );
        AutomotiveBusinessPanelCrew::query()->updateOrCreate(
            ['phone_no' => 'Automotive Business Panel crew 3 · Mei Tan Swiftbarn · Swiftbarn'],
            [
                'phone_no' => 'Automotive Business Panel crew 3 · Mei Tan Swiftbarn · Swiftbarn',
                'hired_on' => '2026-12-22',
                'active_crew' => true,
                'skill_name' => 'Mei Tan Swiftbarn',
                'review_on' => '2026-12-22',
                'shift_name' => 'close'
            ]
        );
        AutomotiveBusinessPanelCrew::query()->updateOrCreate(
            ['phone_no' => 'Automotive Business Panel crew 4 · Sora Pham Swiftbarn · Swiftbarn'],
            [
                'phone_no' => 'Automotive Business Panel crew 4 · Sora Pham Swiftbarn · Swiftbarn',
                'hired_on' => '2026-12-23',
                'active_crew' => false,
                'skill_name' => 'Sora Pham Swiftbarn',
                'review_on' => '2026-12-23',
                'shift_name' => 'night'
            ]
        );
        AutomotiveBusinessPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Automotive Business Panel supply 1 · Minh Tan Swiftbarn · Swiftbarn'],
            [
                'sku_code' => 'Automotive Business Panel supply 1 · Minh Tan Swiftbarn · Swiftbarn',
                'last_cost' => 409.00,
                'next_delivery' => '2026-12-20',
                'min_order' => 57,
                'quality_ok' => true,
                'warehouse_name' => 'Minh Tan Swiftbarn'
            ]
        );
        AutomotiveBusinessPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Automotive Business Panel supply 2 · Aya Pham Swiftbarn · Swiftbarn'],
            [
                'sku_code' => 'Automotive Business Panel supply 2 · Aya Pham Swiftbarn · Swiftbarn',
                'last_cost' => 433.00,
                'next_delivery' => '2026-12-21',
                'min_order' => 62,
                'quality_ok' => false,
                'warehouse_name' => 'Aya Pham Swiftbarn'
            ]
        );
        AutomotiveBusinessPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Automotive Business Panel supply 3 · Wei Tan Swiftbarn · Swiftbarn'],
            [
                'sku_code' => 'Automotive Business Panel supply 3 · Wei Tan Swiftbarn · Swiftbarn',
                'last_cost' => 457.00,
                'next_delivery' => '2026-12-22',
                'min_order' => 67,
                'quality_ok' => true,
                'warehouse_name' => 'Wei Tan Swiftbarn'
            ]
        );
        AutomotiveBusinessPanelSupply::query()->updateOrCreate(
            ['sku_code' => 'Automotive Business Panel supply 4 · Haruto Pham Swiftbarn · Swiftbarn'],
            [
                'sku_code' => 'Automotive Business Panel supply 4 · Haruto Pham Swiftbarn · Swiftbarn',
                'last_cost' => 481.00,
                'next_delivery' => '2026-12-23',
                'min_order' => 72,
                'quality_ok' => false,
                'warehouse_name' => 'Haruto Pham Swiftbarn'
            ]
        );
        AutomotiveBusinessPanelDiary::query()->updateOrCreate(
            ['location_name' => 'Automotive Business Panel diary 1 · Linh Tan Swiftbarn · Swiftbarn'],
            [
                'location_name' => 'Automotive Business Panel diary 1 · Linh Tan Swiftbarn · Swiftbarn',
                'witness_name' => 'Linh Tan Swiftbarn',
                'minutes_spent' => 57,
                'cost_impact' => 420.00,
                'public_flag' => true,
                'happened_at' => '2026-12-20 08:15:00'
            ]
        );
        AutomotiveBusinessPanelDiary::query()->updateOrCreate(
            ['location_name' => 'Automotive Business Panel diary 2 · Jiwoo Pham Swiftbarn · Swiftbarn'],
            [
                'location_name' => 'Automotive Business Panel diary 2 · Jiwoo Pham Swiftbarn · Swiftbarn',
                'witness_name' => 'Jiwoo Pham Swiftbarn',
                'minutes_spent' => 62,
                'cost_impact' => 444.00,
                'public_flag' => false,
                'happened_at' => '2026-12-21 09:15:00'
            ]
        );
        AutomotiveBusinessPanelDiary::query()->updateOrCreate(
            ['location_name' => 'Automotive Business Panel diary 3 · An Tan Swiftbarn · Swiftbarn'],
            [
                'location_name' => 'Automotive Business Panel diary 3 · An Tan Swiftbarn · Swiftbarn',
                'witness_name' => 'An Tan Swiftbarn',
                'minutes_spent' => 67,
                'cost_impact' => 468.00,
                'public_flag' => true,
                'happened_at' => '2026-12-22 10:15:00'
            ]
        );
        AutomotiveBusinessPanelDiary::query()->updateOrCreate(
            ['location_name' => 'Automotive Business Panel diary 4 · Riku Pham Swiftbarn · Swiftbarn'],
            [
                'location_name' => 'Automotive Business Panel diary 4 · Riku Pham Swiftbarn · Swiftbarn',
                'witness_name' => 'Riku Pham Swiftbarn',
                'minutes_spent' => 72,
                'cost_impact' => 492.00,
                'public_flag' => false,
                'happened_at' => '2026-12-23 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'automotive-business-panel-open'],
            [
                'title' => 'How Swiftbarn opens Automotive Business Panel',
                'excerpt' => 'Swiftbarn\'s Automotive Business Panel is the automotive record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Swiftbarn in Singapore runs Automotive Business Panel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'automotive-business-panel-monday'],
            [
                'title' => 'Automotive Business Panel Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Automotive Business Panel, then Money · Swiftbarn, then Diary · Swiftbarn. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
