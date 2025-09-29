<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Polling;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class DashboardStatsCards extends StatsOverviewWidget
{

    protected ?string $pollingInterval = '15s'; // refresh every 15 seconds

    protected function getStats(): array
    {

        $winningCity = Polling::select('city', 'county', DB::raw('COUNT(*) as total'))
            ->groupBy('city', 'county')
            ->orderByDesc('total')
            ->first();

        $total_votes = Polling::count();
        $number_of_cities = Polling::distinct('city')->count('city');

        return [
            Stat::make('Total Votes',   $total_votes)
                // ->description('All registered users')
                // ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),

            Stat::make('Cities / Towns', $number_of_cities)
                // ->description('Articles in the system')
                // ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),

            Stat::make('Winning City', $winningCity ? $winningCity->city  . ' - ( ' . $winningCity->total . ' )' : 'N/A')
                // ->description('This month: ')
                // ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('warning'),
        ];
    }
}
