<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\OilChangeTrackerRecord;
use App\Models\OilChangeTrackerParty;
use App\Models\OilChangeTrackerCash;
use App\Models\OilChangeTrackerCrew;
use App\Models\OilChangeTrackerSupply;
use App\Models\OilChangeTrackerDiary;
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
                'name' => 'Anchorbarn Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6200000777',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@oil-change-tracker.test'],
            [
                'name' => 'Hana Tran Anchorbarn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+62000007771',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@oil-change-tracker.test'],
            [
                'name' => 'Kenji Nguyen Anchorbarn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+62000007772',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Anchorbarn',
            'legal_name' => 'Anchorbarn Oil Change Tracker',
            'tagline' => 'Oil Change Tracker in Jakarta',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Indonesia',
            'city' => 'Jakarta',
            'currency' => 'IDR',
            'address' => '877 Jalan Sudirman, Jakarta, Indonesia',
            'timezone' => 'Asia/Jakarta',
            'locale' => 'id_ID',
            'company_phone' => '+6200000777',
            'company_email' => 'hello@oil-change-tracker.test',
            'whatsapp' => '6200000777',
            'service_area' => 'Jakarta, Indonesia',
            'tax_name' => 'PPN',
            'tax_rate' => '11',
            'invoice_prefix' => 'ANCH-0777',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                OilChangeTrackerRecord::query()->updateOrCreate(
            ['job_card' => 'Oil Change Tracker record 1 · Hana Tran Anchorbarn · Anchorbarn'],
            [
                'job_card' => 'Oil Change Tracker record 1 · Hana Tran Anchorbarn · Anchorbarn',
                'plate_no' => 'Jakarta Plate 1',
                'priority_band' => 'low',
                'channel_name' => 'Hana Tran Anchorbarn',
                'window_end' => '2026-12-22 08:15:00',
                'sequence_no' => 59
            ]
        );
        OilChangeTrackerRecord::query()->updateOrCreate(
            ['job_card' => 'Oil Change Tracker record 2 · Kenji Nguyen Anchorbarn · Anchorbarn'],
            [
                'job_card' => 'Oil Change Tracker record 2 · Kenji Nguyen Anchorbarn · Anchorbarn',
                'plate_no' => 'Jakarta Plate 2',
                'priority_band' => 'normal',
                'channel_name' => 'Kenji Nguyen Anchorbarn',
                'window_end' => '2026-12-23 09:15:00',
                'sequence_no' => 64
            ]
        );
        OilChangeTrackerRecord::query()->updateOrCreate(
            ['job_card' => 'Oil Change Tracker record 3 · Mei Tran Anchorbarn · Anchorbarn'],
            [
                'job_card' => 'Oil Change Tracker record 3 · Mei Tran Anchorbarn · Anchorbarn',
                'plate_no' => 'Jakarta Plate 3',
                'priority_band' => 'high',
                'channel_name' => 'Mei Tran Anchorbarn',
                'window_end' => '2026-12-24 10:15:00',
                'sequence_no' => 69
            ]
        );
        OilChangeTrackerRecord::query()->updateOrCreate(
            ['job_card' => 'Oil Change Tracker record 4 · Sora Nguyen Anchorbarn · Anchorbarn'],
            [
                'job_card' => 'Oil Change Tracker record 4 · Sora Nguyen Anchorbarn · Anchorbarn',
                'plate_no' => 'Jakarta Plate 4',
                'priority_band' => 'urgent',
                'channel_name' => 'Sora Nguyen Anchorbarn',
                'window_end' => '2026-12-25 11:15:00',
                'sequence_no' => 74
            ]
        );
        OilChangeTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Oil Change Tracker party 1 · Minh Tran Anchorbarn · Anchorbarn'],
            [
                'account_name' => 'Oil Change Tracker party 1 · Minh Tran Anchorbarn · Anchorbarn',
                'contact_name' => 'Minh Tran Anchorbarn',
                'priority_band' => 'low',
                'quantity_count' => 59,
                'window_start' => '2026-12-22 08:15:00',
                'approved_flag' => true
            ]
        );
        OilChangeTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Oil Change Tracker party 2 · Aya Nguyen Anchorbarn · Anchorbarn'],
            [
                'account_name' => 'Oil Change Tracker party 2 · Aya Nguyen Anchorbarn · Anchorbarn',
                'contact_name' => 'Aya Nguyen Anchorbarn',
                'priority_band' => 'normal',
                'quantity_count' => 64,
                'window_start' => '2026-12-23 09:15:00',
                'approved_flag' => false
            ]
        );
        OilChangeTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Oil Change Tracker party 3 · Wei Tran Anchorbarn · Anchorbarn'],
            [
                'account_name' => 'Oil Change Tracker party 3 · Wei Tran Anchorbarn · Anchorbarn',
                'contact_name' => 'Wei Tran Anchorbarn',
                'priority_band' => 'high',
                'quantity_count' => 69,
                'window_start' => '2026-12-24 10:15:00',
                'approved_flag' => true
            ]
        );
        OilChangeTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Oil Change Tracker party 4 · Haruto Nguyen Anchorbarn · Anchorbarn'],
            [
                'account_name' => 'Oil Change Tracker party 4 · Haruto Nguyen Anchorbarn · Anchorbarn',
                'contact_name' => 'Haruto Nguyen Anchorbarn',
                'priority_band' => 'urgent',
                'quantity_count' => 74,
                'window_start' => '2026-12-25 11:15:00',
                'approved_flag' => false
            ]
        );
        OilChangeTrackerCash::query()->updateOrCreate(
            ['reference_code' => 'Oil Change Tracker cash 1 · Linh Tran Anchorbarn · Anchorbarn'],
            [
                'reference_code' => 'Oil Change Tracker cash 1 · Linh Tran Anchorbarn · Anchorbarn',
                'chase_on' => '2026-12-22',
                'receipt_sent' => true,
                'approved_flag' => true,
                'issued_on' => '2026-12-22',
                'due_on' => '2026-12-22'
            ]
        );
        OilChangeTrackerCash::query()->updateOrCreate(
            ['reference_code' => 'Oil Change Tracker cash 2 · Jiwoo Nguyen Anchorbarn · Anchorbarn'],
            [
                'reference_code' => 'Oil Change Tracker cash 2 · Jiwoo Nguyen Anchorbarn · Anchorbarn',
                'chase_on' => '2026-12-23',
                'receipt_sent' => false,
                'approved_flag' => false,
                'issued_on' => '2026-12-23',
                'due_on' => '2026-12-23'
            ]
        );
        OilChangeTrackerCash::query()->updateOrCreate(
            ['reference_code' => 'Oil Change Tracker cash 3 · An Tran Anchorbarn · Anchorbarn'],
            [
                'reference_code' => 'Oil Change Tracker cash 3 · An Tran Anchorbarn · Anchorbarn',
                'chase_on' => '2026-12-24',
                'receipt_sent' => true,
                'approved_flag' => true,
                'issued_on' => '2026-12-24',
                'due_on' => '2026-12-24'
            ]
        );
        OilChangeTrackerCash::query()->updateOrCreate(
            ['reference_code' => 'Oil Change Tracker cash 4 · Riku Nguyen Anchorbarn · Anchorbarn'],
            [
                'reference_code' => 'Oil Change Tracker cash 4 · Riku Nguyen Anchorbarn · Anchorbarn',
                'chase_on' => '2026-12-25',
                'receipt_sent' => false,
                'approved_flag' => false,
                'issued_on' => '2026-12-25',
                'due_on' => '2026-12-25'
            ]
        );
        OilChangeTrackerCrew::query()->updateOrCreate(
            ['phone_no' => 'Oil Change Tracker crew 1 · Hana Tran Anchorbarn · Anchorbarn'],
            [
                'phone_no' => 'Oil Change Tracker crew 1 · Hana Tran Anchorbarn · Anchorbarn',
                'hired_on' => '2026-12-22',
                'station_name' => 'Hana Tran Anchorbarn',
                'overtime_ok' => true,
                'emergency_name' => 'Hana Tran Anchorbarn',
                'shift_name' => 'open'
            ]
        );
        OilChangeTrackerCrew::query()->updateOrCreate(
            ['phone_no' => 'Oil Change Tracker crew 2 · Kenji Nguyen Anchorbarn · Anchorbarn'],
            [
                'phone_no' => 'Oil Change Tracker crew 2 · Kenji Nguyen Anchorbarn · Anchorbarn',
                'hired_on' => '2026-12-23',
                'station_name' => 'Kenji Nguyen Anchorbarn',
                'overtime_ok' => false,
                'emergency_name' => 'Kenji Nguyen Anchorbarn',
                'shift_name' => 'mid'
            ]
        );
        OilChangeTrackerCrew::query()->updateOrCreate(
            ['phone_no' => 'Oil Change Tracker crew 3 · Mei Tran Anchorbarn · Anchorbarn'],
            [
                'phone_no' => 'Oil Change Tracker crew 3 · Mei Tran Anchorbarn · Anchorbarn',
                'hired_on' => '2026-12-24',
                'station_name' => 'Mei Tran Anchorbarn',
                'overtime_ok' => true,
                'emergency_name' => 'Mei Tran Anchorbarn',
                'shift_name' => 'close'
            ]
        );
        OilChangeTrackerCrew::query()->updateOrCreate(
            ['phone_no' => 'Oil Change Tracker crew 4 · Sora Nguyen Anchorbarn · Anchorbarn'],
            [
                'phone_no' => 'Oil Change Tracker crew 4 · Sora Nguyen Anchorbarn · Anchorbarn',
                'hired_on' => '2026-12-25',
                'station_name' => 'Sora Nguyen Anchorbarn',
                'overtime_ok' => false,
                'emergency_name' => 'Sora Nguyen Anchorbarn',
                'shift_name' => 'night'
            ]
        );
        OilChangeTrackerSupply::query()->updateOrCreate(
            ['sku_code' => 'Oil Change Tracker supply 1 · Minh Tran Anchorbarn · Anchorbarn'],
            [
                'sku_code' => 'Oil Change Tracker supply 1 · Minh Tran Anchorbarn · Anchorbarn',
                'last_cost' => 447.00,
                'preferred' => true,
                'contact_name' => 'Minh Tran Anchorbarn',
                'min_order' => 59,
                'tax_number' => 'Jakarta Tax number 1'
            ]
        );
        OilChangeTrackerSupply::query()->updateOrCreate(
            ['sku_code' => 'Oil Change Tracker supply 2 · Aya Nguyen Anchorbarn · Anchorbarn'],
            [
                'sku_code' => 'Oil Change Tracker supply 2 · Aya Nguyen Anchorbarn · Anchorbarn',
                'last_cost' => 471.00,
                'preferred' => false,
                'contact_name' => 'Aya Nguyen Anchorbarn',
                'min_order' => 64,
                'tax_number' => 'Jakarta Tax number 2'
            ]
        );
        OilChangeTrackerSupply::query()->updateOrCreate(
            ['sku_code' => 'Oil Change Tracker supply 3 · Wei Tran Anchorbarn · Anchorbarn'],
            [
                'sku_code' => 'Oil Change Tracker supply 3 · Wei Tran Anchorbarn · Anchorbarn',
                'last_cost' => 495.00,
                'preferred' => true,
                'contact_name' => 'Wei Tran Anchorbarn',
                'min_order' => 69,
                'tax_number' => 'Jakarta Tax number 3'
            ]
        );
        OilChangeTrackerSupply::query()->updateOrCreate(
            ['sku_code' => 'Oil Change Tracker supply 4 · Haruto Nguyen Anchorbarn · Anchorbarn'],
            [
                'sku_code' => 'Oil Change Tracker supply 4 · Haruto Nguyen Anchorbarn · Anchorbarn',
                'last_cost' => 519.00,
                'preferred' => false,
                'contact_name' => 'Haruto Nguyen Anchorbarn',
                'min_order' => 74,
                'tax_number' => 'Jakarta Tax number 4'
            ]
        );
        OilChangeTrackerDiary::query()->updateOrCreate(
            ['witness_name' => 'Oil Change Tracker diary 1 · Linh Tran Anchorbarn · Anchorbarn'],
            [
                'witness_name' => 'Oil Change Tracker diary 1 · Linh Tran Anchorbarn · Anchorbarn',
                'cost_impact' => 458.00,
                'happened_at' => '2026-12-22 08:15:00',
                'follow_up_on' => '2026-12-22',
                'closed_flag' => true,
                'entry_body' => 'Oil Change Tracker diary 1 · Linh Tran Anchorbarn · Anchorbarn is a automotive row for Anchorbarn in Jakarta, Indonesia. The amount on this row is 458.00 IDR. It belongs on the Diary · Anchorbarn book and is not reused by another application.'
            ]
        );
        OilChangeTrackerDiary::query()->updateOrCreate(
            ['witness_name' => 'Oil Change Tracker diary 2 · Jiwoo Nguyen Anchorbarn · Anchorbarn'],
            [
                'witness_name' => 'Oil Change Tracker diary 2 · Jiwoo Nguyen Anchorbarn · Anchorbarn',
                'cost_impact' => 482.00,
                'happened_at' => '2026-12-23 09:15:00',
                'follow_up_on' => '2026-12-23',
                'closed_flag' => false,
                'entry_body' => 'Oil Change Tracker diary 2 · Jiwoo Nguyen Anchorbarn · Anchorbarn is a automotive row for Anchorbarn in Jakarta, Indonesia. The amount on this row is 482.00 IDR. It belongs on the Diary · Anchorbarn book and is not reused by another application.'
            ]
        );
        OilChangeTrackerDiary::query()->updateOrCreate(
            ['witness_name' => 'Oil Change Tracker diary 3 · An Tran Anchorbarn · Anchorbarn'],
            [
                'witness_name' => 'Oil Change Tracker diary 3 · An Tran Anchorbarn · Anchorbarn',
                'cost_impact' => 506.00,
                'happened_at' => '2026-12-24 10:15:00',
                'follow_up_on' => '2026-12-24',
                'closed_flag' => true,
                'entry_body' => 'Oil Change Tracker diary 3 · An Tran Anchorbarn · Anchorbarn is a automotive row for Anchorbarn in Jakarta, Indonesia. The amount on this row is 506.00 IDR. It belongs on the Diary · Anchorbarn book and is not reused by another application.'
            ]
        );
        OilChangeTrackerDiary::query()->updateOrCreate(
            ['witness_name' => 'Oil Change Tracker diary 4 · Riku Nguyen Anchorbarn · Anchorbarn'],
            [
                'witness_name' => 'Oil Change Tracker diary 4 · Riku Nguyen Anchorbarn · Anchorbarn',
                'cost_impact' => 530.00,
                'happened_at' => '2026-12-25 11:15:00',
                'follow_up_on' => '2026-12-25',
                'closed_flag' => false,
                'entry_body' => 'Oil Change Tracker diary 4 · Riku Nguyen Anchorbarn · Anchorbarn is a automotive row for Anchorbarn in Jakarta, Indonesia. The amount on this row is 530.00 IDR. It belongs on the Diary · Anchorbarn book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'oil-change-tracker-open'],
            [
                'title' => 'How Anchorbarn opens Oil Change Tracker',
                'excerpt' => 'Oil Change Tracker is the operating desk Anchorbarn uses in Jakarta for automotive work: customers, stock, money, and the people on the garage.',
                'body' => 'Anchorbarn in Jakarta runs Oil Change Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'oil-change-tracker-monday'],
            [
                'title' => 'Oil Change Tracker Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Oil Change Tracker, then Money · Anchorbarn, then Diary · Anchorbarn. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
