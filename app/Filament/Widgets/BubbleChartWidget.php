<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class BubbleChartWidget extends ChartWidget
{
    protected ?string $heading = 'Bubble Chart Widget';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Dataset 1',
                    'data' => [
                        ['x' => 20, 'y' => 30, 'r' => 15],
                        ['x' => 40, 'y' => 10, 'r' => 10],
                        ['x' => 10, 'y' => 40, 'r' => 20],
                    ],
                    'backgroundColor' => '#f87171',
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bubble';
    }
}
