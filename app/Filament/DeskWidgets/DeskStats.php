<?php

namespace App\Filament\DeskWidgets;

use App\Models\DocumentManagerHotelRecord;
use App\Models\DocumentManagerHotelParty;
use App\Models\DocumentManagerHotelCash;
use App\Models\DocumentManagerHotelCrew;
use App\Models\DocumentManagerHotelSupply;
use App\Models\DocumentManagerHotelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Document Manager Hotel', (string) DocumentManagerHotelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Document Manager Hotel', (string) DocumentManagerHotelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Boldmill', (string) DocumentManagerHotelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dublin', (string) DocumentManagerHotelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Document Manager Hotel', (string) DocumentManagerHotelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Boldmill', (string) DocumentManagerHotelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
