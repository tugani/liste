<?php

namespace App\Filament\Widgets;

use App\Models\Review;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class ReviewChart extends ChartWidget
{
    protected static ?string $heading = 'Günlük Gelen Yorumlar';
    protected static ?int $sort = 3; 

    protected function getData(): array
    {
        $data = Trend::model(Review::class)
            ->between(
                start: now()->subMonth(),
                end: now(),
            )
            ->perDay()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Yorum Sayısı',
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                    'backgroundColor' => '#10b981', // Yeşil sütunlar
                    'borderColor' => '#10b981',
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) => $value->date),
        ];
    }

    protected function getType(): string
    {
        return 'bar'; // Sütun grafik
    }
}