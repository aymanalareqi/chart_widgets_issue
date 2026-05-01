<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class PieChartWidget extends ChartWidget
{
    protected ?string $heading = 'Pie Chart Widget';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Blog posts created',
                    'data' => [10, 20, 30],
                    'backgroundColor' => ['#f87171', '#fbbf24', '#34d399'],
                ],
            ],
            'labels' => ['A', 'B', 'C'],
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
