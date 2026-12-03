<?php

namespace App\Filament\DeskWidgets;

use App\Models\OilChangeTrackerRecord;
use App\Models\OilChangeTrackerParty;
use App\Models\OilChangeTrackerCash;
use App\Models\OilChangeTrackerCrew;
use App\Models\OilChangeTrackerSupply;
use App\Models\OilChangeTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Oil Change Tracker', (string) OilChangeTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Oil Change Tracker', (string) OilChangeTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live party rows')->color('primary'),            Stat::make('Money · Anchorbarn', (string) OilChangeTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Jakarta', (string) OilChangeTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Oil Change Tracker', (string) OilChangeTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Anchorbarn', (string) OilChangeTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live diary rows')->color('primary'),
        ];
    }
}
