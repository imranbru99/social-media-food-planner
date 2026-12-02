<?php

namespace App\Filament\DeskWidgets;

use App\Models\SocialMediaFoodPlannerRecord;
use App\Models\SocialMediaFoodPlannerParty;
use App\Models\SocialMediaFoodPlannerCash;
use App\Models\SocialMediaFoodPlannerCrew;
use App\Models\SocialMediaFoodPlannerSupply;
use App\Models\SocialMediaFoodPlannerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Social Media Food Planner', (string) SocialMediaFoodPlannerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Social Media Food Planner', (string) SocialMediaFoodPlannerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live party rows')->color('primary'),            Stat::make('Money · Oakdesk', (string) SocialMediaFoodPlannerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Casablanca', (string) SocialMediaFoodPlannerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Social Media Food Planner', (string) SocialMediaFoodPlannerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Oakdesk', (string) SocialMediaFoodPlannerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live diary rows')->color('primary'),
        ];
    }
}
