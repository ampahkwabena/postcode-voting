<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Polling;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class PostcodeVoteChart extends ChartWidget
{
    protected ?string $heading = 'Postcode Vote Chart';

    protected ?string $pollingInterval = '15s';

    protected string $color = 'danger';

    protected function getData(): array
    {

        $cities = Polling::select('city', 'county', DB::raw('COUNT(*) as total'))
            ->groupBy('city', 'county')
            ->orderByDesc('total')
            ->orderBy('city')
            ->get();

        return [
            'labels' => $cities->pluck('city'),
            'datasets' => [
                [
                    'label' => 'Votes',
                    'data' => $cities->pluck('total'),
                    'backgroundColor' => '#ef4444', // 🔴 danger color
                    'borderWidth' => 0,             // no border
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y', // 🔑 makes it horizontal
        ];
    }

    protected int | string | array $columnSpan = 'full';

    protected function getContainerClasses(): string
    {
        return 'w-full max-w-full p-0';
    }
}
