<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class DoughnutChartWidget extends ChartWidget
{
    protected ?string $heading = 'Doughnut Chart Widget';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Blog posts created',
                    'data' => [40, 10, 50],
                    'backgroundColor' => ['#60a5fa', '#a78bfa', '#f472b6'],
                ],
            ],
            'labels' => ['X', 'Y', 'Z'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
