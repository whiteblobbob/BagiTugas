<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class IncomeMonthlyChart extends ChartWidget
{
    protected int|string|array $columnSpan = 2;

    protected ?string $heading = 'Income Monthly Chart';

    protected function getData(): array
    {
        $data = Trend::model(Project::class)
            ->between(
                start: now()->startOfYear(),
                end: now()->endOfYear(),
            )
            ->perMonth()
            ->sum('budget')
            ->map(fn (TrendValue $value) => $value->aggregate);

        return [
            'datasets' => [
                [
                    'label' => 'Income',
                    'data' => $data,
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
