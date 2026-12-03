<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalGrowthDashboardRecord;
use App\Models\ProfessionalGrowthDashboardParty;
use App\Models\ProfessionalGrowthDashboardCash;
use App\Models\ProfessionalGrowthDashboardCrew;
use App\Models\ProfessionalGrowthDashboardSupply;
use App\Models\ProfessionalGrowthDashboardDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional Growth Dashboard', (string) ProfessionalGrowthDashboardRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional Growth Dashboard', (string) ProfessionalGrowthDashboardParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Cleargate', (string) ProfessionalGrowthDashboardCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Riyadh', (string) ProfessionalGrowthDashboardCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional Growth Dashboard', (string) ProfessionalGrowthDashboardSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Cleargate', (string) ProfessionalGrowthDashboardDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
