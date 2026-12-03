<?php

namespace App\Filament\DeskWidgets;

use App\Models\WeeklyClinicReviewRecord;
use App\Models\WeeklyClinicReviewParty;
use App\Models\WeeklyClinicReviewCash;
use App\Models\WeeklyClinicReviewCrew;
use App\Models\WeeklyClinicReviewSupply;
use App\Models\WeeklyClinicReviewDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Weekly Clinic Review', (string) WeeklyClinicReviewRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Weekly Clinic Review', (string) WeeklyClinicReviewParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live party rows')->color('primary'),            Stat::make('Money · Summitandco', (string) WeeklyClinicReviewCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Addis Ababa', (string) WeeklyClinicReviewCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Weekly Clinic Review', (string) WeeklyClinicReviewSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Summitandco', (string) WeeklyClinicReviewDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live diary rows')->color('primary'),
        ];
    }
}
