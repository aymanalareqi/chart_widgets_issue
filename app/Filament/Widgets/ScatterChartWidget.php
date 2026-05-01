<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class ScatterChartWidget extends ChartWidget
{
    protected ?string $heading = 'Scatter Chart Widget';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Dataset 1',
                    'data' => [
                        ['x' => -10, 'y' => 0],
                        ['x' => 0, 'y' => 10],
                        ['x' => 10, 'y' => 5],
                        ['x' => 0.5, 'y' => 5.5],
                    ],
                    'backgroundColor' => '#34d399',
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'scatter';
    }
}
