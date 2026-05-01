<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class PolarAreaChartWidget extends ChartWidget
{
    protected ?string $heading = 'Polar Area Chart Widget';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Blog posts created',
                    'data' => [15, 25, 35, 45, 55],
                    'backgroundColor' => ['#f87171', '#fbbf24', '#34d399', '#60a5fa', '#a78bfa'],
                ],
            ],
            'labels' => ['Red', 'Yellow', 'Green', 'Blue', 'Purple'],
        ];
    }

    protected function getType(): string
    {
        return 'polarArea';
    }
}
