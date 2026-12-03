<?php

namespace App\Filament\DeskWidgets;

use App\Models\EducationAnalyticsRecord;
use App\Models\EducationAnalyticsParty;
use App\Models\EducationAnalyticsCash;
use App\Models\EducationAnalyticsCrew;
use App\Models\EducationAnalyticsSupply;
use App\Models\EducationAnalyticsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Education Analytics', (string) EducationAnalyticsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Education Analytics', (string) EducationAnalyticsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live party rows')->color('primary'),            Stat::make('Money · Fieldroom', (string) EducationAnalyticsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Busan', (string) EducationAnalyticsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Education Analytics', (string) EducationAnalyticsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fieldroom', (string) EducationAnalyticsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live diary rows')->color('primary'),
        ];
    }
}
