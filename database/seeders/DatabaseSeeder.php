<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ClinicPayrollRecord;
use App\Models\ClinicPayrollParty;
use App\Models\ClinicPayrollCash;
use App\Models\ClinicPayrollCrew;
use App\Models\ClinicPayrollSupply;
use App\Models\ClinicPayrollDiary;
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
                'name' => 'Quarryyard Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3400000293',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clinic-payroll.test'],
            [
                'name' => 'Elena Keller Quarryyard',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+34000002931',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@clinic-payroll.test'],
            [
                'name' => 'Jonas Lind Quarryyard',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+34000002932',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quarryyard',
            'legal_name' => 'Quarryyard Clinic Payroll',
            'tagline' => 'Clinic Payroll in Madrid',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Spain',
            'city' => 'Madrid',
            'currency' => 'EUR',
            'address' => '393 Calle Alcala, Madrid, Spain',
            'timezone' => 'Europe/Madrid',
            'locale' => 'es_ES',
            'company_phone' => '+3400000293',
            'company_email' => 'hello@clinic-payroll.test',
            'whatsapp' => '3400000293',
            'service_area' => 'Madrid, Spain',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'QUAR-0293',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ClinicPayrollRecord::query()->updateOrCreate(
            ['pay_period' => 'Clinic Payroll record 1 · Elena Keller Quarryyard · Quarryyard'],
            [
                'pay_period' => 'Clinic Payroll record 1 · Elena Keller Quarryyard · Quarryyard',
                'worker_name' => 'Elena Keller Quarryyard',
                'hours_worked' => 807.00,
                'priority_band' => 'low',
                'window_start' => '2026-12-24 08:15:00',
                'sequence_no' => 25
            ]
        );
        ClinicPayrollRecord::query()->updateOrCreate(
            ['pay_period' => 'Clinic Payroll record 2 · Jonas Lind Quarryyard · Quarryyard'],
            [
                'pay_period' => 'Clinic Payroll record 2 · Jonas Lind Quarryyard · Quarryyard',
                'worker_name' => 'Jonas Lind Quarryyard',
                'hours_worked' => 831.00,
                'priority_band' => 'normal',
                'window_start' => '2026-12-25 09:15:00',
                'sequence_no' => 30
            ]
        );
        ClinicPayrollRecord::query()->updateOrCreate(
            ['pay_period' => 'Clinic Payroll record 3 · Ines Keller Quarryyard · Quarryyard'],
            [
                'pay_period' => 'Clinic Payroll record 3 · Ines Keller Quarryyard · Quarryyard',
                'worker_name' => 'Ines Keller Quarryyard',
                'hours_worked' => 855.00,
                'priority_band' => 'high',
                'window_start' => '2026-12-26 10:15:00',
                'sequence_no' => 35
            ]
        );
        ClinicPayrollRecord::query()->updateOrCreate(
            ['pay_period' => 'Clinic Payroll record 4 · Hugo Lind Quarryyard · Quarryyard'],
            [
                'pay_period' => 'Clinic Payroll record 4 · Hugo Lind Quarryyard · Quarryyard',
                'worker_name' => 'Hugo Lind Quarryyard',
                'hours_worked' => 879.00,
                'priority_band' => 'urgent',
                'window_start' => '2026-12-27 11:15:00',
                'sequence_no' => 40
            ]
        );
        ClinicPayrollParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Payroll party 1 · Greta Keller Quarryyard · Quarryyard'],
            [
                'patient_name' => 'Clinic Payroll party 1 · Greta Keller Quarryyard · Quarryyard',
                'chart_no' => 'Madrid Chart 1',
                'visit_count' => 25,
                'balance_due' => 818.00,
                'phone_no' => 'Madrid Phone 1',
                'city_name' => 'Greta Keller Quarryyard'
            ]
        );
        ClinicPayrollParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Payroll party 2 · Luca Lind Quarryyard · Quarryyard'],
            [
                'patient_name' => 'Clinic Payroll party 2 · Luca Lind Quarryyard · Quarryyard',
                'chart_no' => 'Madrid Chart 2',
                'visit_count' => 30,
                'balance_due' => 842.00,
                'phone_no' => 'Madrid Phone 2',
                'city_name' => 'Luca Lind Quarryyard'
            ]
        );
        ClinicPayrollParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Payroll party 3 · Freya Keller Quarryyard · Quarryyard'],
            [
                'patient_name' => 'Clinic Payroll party 3 · Freya Keller Quarryyard · Quarryyard',
                'chart_no' => 'Madrid Chart 3',
                'visit_count' => 35,
                'balance_due' => 866.00,
                'phone_no' => 'Madrid Phone 3',
                'city_name' => 'Freya Keller Quarryyard'
            ]
        );
        ClinicPayrollParty::query()->updateOrCreate(
            ['patient_name' => 'Clinic Payroll party 4 · Mateo Lind Quarryyard · Quarryyard'],
            [
                'patient_name' => 'Clinic Payroll party 4 · Mateo Lind Quarryyard · Quarryyard',
                'chart_no' => 'Madrid Chart 4',
                'visit_count' => 40,
                'balance_due' => 890.00,
                'phone_no' => 'Madrid Phone 4',
                'city_name' => 'Mateo Lind Quarryyard'
            ]
        );
        ClinicPayrollCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Payroll cash 1 · Clara Keller Quarryyard · Quarryyard'],
            [
                'reference_code' => 'Clinic Payroll cash 1 · Clara Keller Quarryyard · Quarryyard',
                'receipt_sent' => true,
                'late_fee' => 829.00,
                'issued_on' => '2026-12-24',
                'due_on' => '2026-12-24',
                'tax_amount' => 829.00
            ]
        );
        ClinicPayrollCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Payroll cash 2 · Soren Lind Quarryyard · Quarryyard'],
            [
                'reference_code' => 'Clinic Payroll cash 2 · Soren Lind Quarryyard · Quarryyard',
                'receipt_sent' => false,
                'late_fee' => 853.00,
                'issued_on' => '2026-12-25',
                'due_on' => '2026-12-25',
                'tax_amount' => 853.00
            ]
        );
        ClinicPayrollCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Payroll cash 3 · Petra Keller Quarryyard · Quarryyard'],
            [
                'reference_code' => 'Clinic Payroll cash 3 · Petra Keller Quarryyard · Quarryyard',
                'receipt_sent' => true,
                'late_fee' => 877.00,
                'issued_on' => '2026-12-26',
                'due_on' => '2026-12-26',
                'tax_amount' => 877.00
            ]
        );
        ClinicPayrollCash::query()->updateOrCreate(
            ['reference_code' => 'Clinic Payroll cash 4 · Nolan Lind Quarryyard · Quarryyard'],
            [
                'reference_code' => 'Clinic Payroll cash 4 · Nolan Lind Quarryyard · Quarryyard',
                'receipt_sent' => false,
                'late_fee' => 901.00,
                'issued_on' => '2026-12-27',
                'due_on' => '2026-12-27',
                'tax_amount' => 901.00
            ]
        );
        ClinicPayrollCrew::query()->updateOrCreate(
            ['language_name' => 'Clinic Payroll crew 1 · Elena Keller Quarryyard · Quarryyard'],
            [
                'language_name' => 'Clinic Payroll crew 1 · Elena Keller Quarryyard · Quarryyard',
                'shift_name' => 'open',
                'hourly_rate' => 840.00,
                'hours_week' => 25,
                'review_on' => '2026-12-24',
                'overtime_ok' => true
            ]
        );
        ClinicPayrollCrew::query()->updateOrCreate(
            ['language_name' => 'Clinic Payroll crew 2 · Jonas Lind Quarryyard · Quarryyard'],
            [
                'language_name' => 'Clinic Payroll crew 2 · Jonas Lind Quarryyard · Quarryyard',
                'shift_name' => 'mid',
                'hourly_rate' => 864.00,
                'hours_week' => 30,
                'review_on' => '2026-12-25',
                'overtime_ok' => false
            ]
        );
        ClinicPayrollCrew::query()->updateOrCreate(
            ['language_name' => 'Clinic Payroll crew 3 · Ines Keller Quarryyard · Quarryyard'],
            [
                'language_name' => 'Clinic Payroll crew 3 · Ines Keller Quarryyard · Quarryyard',
                'shift_name' => 'close',
                'hourly_rate' => 888.00,
                'hours_week' => 35,
                'review_on' => '2026-12-26',
                'overtime_ok' => true
            ]
        );
        ClinicPayrollCrew::query()->updateOrCreate(
            ['language_name' => 'Clinic Payroll crew 4 · Hugo Lind Quarryyard · Quarryyard'],
            [
                'language_name' => 'Clinic Payroll crew 4 · Hugo Lind Quarryyard · Quarryyard',
                'shift_name' => 'night',
                'hourly_rate' => 912.00,
                'hours_week' => 40,
                'review_on' => '2026-12-27',
                'overtime_ok' => false
            ]
        );
        ClinicPayrollSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Payroll supply 1 · Greta Keller Quarryyard · Quarryyard'],
            [
                'sku_code' => 'Clinic Payroll supply 1 · Greta Keller Quarryyard · Quarryyard',
                'pack_qty' => 25,
                'contract_until' => '2026-12-24',
                'quality_ok' => true,
                'supply_note' => 'Clinic Payroll supply 1 · Greta Keller Quarryyard · Quarryyard is a healthcare row for Quarryyard in Madrid, Spain. The amount on this row is 851.00 EUR. It belongs on the Suppliers · Clinic Payroll book and is not reused by another application.',
                'tax_number' => 'Madrid Tax number 1'
            ]
        );
        ClinicPayrollSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Payroll supply 2 · Luca Lind Quarryyard · Quarryyard'],
            [
                'sku_code' => 'Clinic Payroll supply 2 · Luca Lind Quarryyard · Quarryyard',
                'pack_qty' => 30,
                'contract_until' => '2026-12-25',
                'quality_ok' => false,
                'supply_note' => 'Clinic Payroll supply 2 · Luca Lind Quarryyard · Quarryyard is a healthcare row for Quarryyard in Madrid, Spain. The amount on this row is 875.00 EUR. It belongs on the Suppliers · Clinic Payroll book and is not reused by another application.',
                'tax_number' => 'Madrid Tax number 2'
            ]
        );
        ClinicPayrollSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Payroll supply 3 · Freya Keller Quarryyard · Quarryyard'],
            [
                'sku_code' => 'Clinic Payroll supply 3 · Freya Keller Quarryyard · Quarryyard',
                'pack_qty' => 35,
                'contract_until' => '2026-12-26',
                'quality_ok' => true,
                'supply_note' => 'Clinic Payroll supply 3 · Freya Keller Quarryyard · Quarryyard is a healthcare row for Quarryyard in Madrid, Spain. The amount on this row is 899.00 EUR. It belongs on the Suppliers · Clinic Payroll book and is not reused by another application.',
                'tax_number' => 'Madrid Tax number 3'
            ]
        );
        ClinicPayrollSupply::query()->updateOrCreate(
            ['sku_code' => 'Clinic Payroll supply 4 · Mateo Lind Quarryyard · Quarryyard'],
            [
                'sku_code' => 'Clinic Payroll supply 4 · Mateo Lind Quarryyard · Quarryyard',
                'pack_qty' => 40,
                'contract_until' => '2026-12-27',
                'quality_ok' => false,
                'supply_note' => 'Clinic Payroll supply 4 · Mateo Lind Quarryyard · Quarryyard is a healthcare row for Quarryyard in Madrid, Spain. The amount on this row is 923.00 EUR. It belongs on the Suppliers · Clinic Payroll book and is not reused by another application.',
                'tax_number' => 'Madrid Tax number 4'
            ]
        );
        ClinicPayrollDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Payroll diary 1 · Clara Keller Quarryyard · Quarryyard'],
            [
                'location_name' => 'Clinic Payroll diary 1 · Clara Keller Quarryyard · Quarryyard',
                'follow_up_on' => '2026-12-24',
                'public_flag' => true,
                'next_step' => 'Madrid Next step 1',
                'diary_note' => 'Clinic Payroll diary 1 · Clara Keller Quarryyard · Quarryyard is a healthcare row for Quarryyard in Madrid, Spain. The amount on this row is 862.00 EUR. It belongs on the Diary · Quarryyard book and is not reused by another application.',
                'happened_at' => '2026-12-24 08:15:00'
            ]
        );
        ClinicPayrollDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Payroll diary 2 · Soren Lind Quarryyard · Quarryyard'],
            [
                'location_name' => 'Clinic Payroll diary 2 · Soren Lind Quarryyard · Quarryyard',
                'follow_up_on' => '2026-12-25',
                'public_flag' => false,
                'next_step' => 'Madrid Next step 2',
                'diary_note' => 'Clinic Payroll diary 2 · Soren Lind Quarryyard · Quarryyard is a healthcare row for Quarryyard in Madrid, Spain. The amount on this row is 886.00 EUR. It belongs on the Diary · Quarryyard book and is not reused by another application.',
                'happened_at' => '2026-12-25 09:15:00'
            ]
        );
        ClinicPayrollDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Payroll diary 3 · Petra Keller Quarryyard · Quarryyard'],
            [
                'location_name' => 'Clinic Payroll diary 3 · Petra Keller Quarryyard · Quarryyard',
                'follow_up_on' => '2026-12-26',
                'public_flag' => true,
                'next_step' => 'Madrid Next step 3',
                'diary_note' => 'Clinic Payroll diary 3 · Petra Keller Quarryyard · Quarryyard is a healthcare row for Quarryyard in Madrid, Spain. The amount on this row is 910.00 EUR. It belongs on the Diary · Quarryyard book and is not reused by another application.',
                'happened_at' => '2026-12-26 10:15:00'
            ]
        );
        ClinicPayrollDiary::query()->updateOrCreate(
            ['location_name' => 'Clinic Payroll diary 4 · Nolan Lind Quarryyard · Quarryyard'],
            [
                'location_name' => 'Clinic Payroll diary 4 · Nolan Lind Quarryyard · Quarryyard',
                'follow_up_on' => '2026-12-27',
                'public_flag' => false,
                'next_step' => 'Madrid Next step 4',
                'diary_note' => 'Clinic Payroll diary 4 · Nolan Lind Quarryyard · Quarryyard is a healthcare row for Quarryyard in Madrid, Spain. The amount on this row is 934.00 EUR. It belongs on the Diary · Quarryyard book and is not reused by another application.',
                'happened_at' => '2026-12-27 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'clinic-payroll-open'],
            [
                'title' => 'How Quarryyard opens Clinic Payroll',
                'excerpt' => 'Open Quarryyard when the clinic in Madrid needs Clinic Payroll handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Quarryyard in Madrid runs Clinic Payroll from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'clinic-payroll-monday'],
            [
                'title' => 'Clinic Payroll Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Clinic Payroll, then Money · Quarryyard, then Diary · Quarryyard. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
