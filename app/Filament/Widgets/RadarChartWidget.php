<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class RadarChartWidget extends ChartWidget
{
    protected ?string $heading = 'Radar Chart Widget';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Dataset 1',
                    'data' => [65, 59, 90, 81, 56, 55, 40],
                    'borderColor' => '#f87171',
                ],
                [
                    'label' => 'Dataset 2',
                    'data' => [28, 48, 40, 19, 96, 27, 100],
                    'borderColor' => '#60a5fa',
                ],
            ],
            'labels' => ['Eating', 'Drinking', 'Sleeping', 'Designing', 'Coding', 'Cycling', 'Running'],
        ];
    }

    protected function getType(): string
    {
        return 'radar';
    }
}
