<?php

namespace App\Filament\DeskWidgets;

use App\Models\AutomotiveBusinessPanelRecord;
use App\Models\AutomotiveBusinessPanelParty;
use App\Models\AutomotiveBusinessPanelCash;
use App\Models\AutomotiveBusinessPanelCrew;
use App\Models\AutomotiveBusinessPanelSupply;
use App\Models\AutomotiveBusinessPanelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Automotive Business Panel', (string) AutomotiveBusinessPanelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Automotive Business Panel', (string) AutomotiveBusinessPanelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live party rows')->color('primary'),            Stat::make('Money · Swiftbarn', (string) AutomotiveBusinessPanelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Singapore', (string) AutomotiveBusinessPanelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Automotive Business Panel', (string) AutomotiveBusinessPanelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Swiftbarn', (string) AutomotiveBusinessPanelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live diary rows')->color('primary'),
        ];
    }
}
