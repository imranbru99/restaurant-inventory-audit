<?php

namespace App\Filament\DeskWidgets;

use App\Models\RestaurantInventoryAuditRecord;
use App\Models\RestaurantInventoryAuditParty;
use App\Models\RestaurantInventoryAuditCash;
use App\Models\RestaurantInventoryAuditCrew;
use App\Models\RestaurantInventoryAuditSupply;
use App\Models\RestaurantInventoryAuditDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Restaurant Inventory Audit', (string) RestaurantInventoryAuditRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Restaurant Inventory Audit', (string) RestaurantInventoryAuditParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Brightdesk', (string) RestaurantInventoryAuditCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dublin', (string) RestaurantInventoryAuditCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Restaurant Inventory Audit', (string) RestaurantInventoryAuditSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Brightdesk', (string) RestaurantInventoryAuditDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
