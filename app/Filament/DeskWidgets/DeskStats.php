<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClinicPayrollRecord;
use App\Models\ClinicPayrollParty;
use App\Models\ClinicPayrollCash;
use App\Models\ClinicPayrollCrew;
use App\Models\ClinicPayrollSupply;
use App\Models\ClinicPayrollDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Clinic Payroll', (string) ClinicPayrollRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Clinic Payroll', (string) ClinicPayrollParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Quarryyard', (string) ClinicPayrollCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Madrid', (string) ClinicPayrollCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Clinic Payroll', (string) ClinicPayrollSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quarryyard', (string) ClinicPayrollDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
