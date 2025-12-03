<?php

namespace App\Filament\Widgets;

use App\Models\Review;
use App\Models\User;
use App\Models\Venue;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Toplam Üye', User::count())
                ->description('Sisteme kayıtlı kullanıcılar')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'), // Yeşil ikon
            
            Stat::make('Toplam Mekan', Venue::count())
                ->description('Aktif listelenen mekanlar')
                ->descriptionIcon('heroicon-m-building-storefront')
                ->color('warning'), // Sarı ikon

            Stat::make('Toplam Yorum', Review::count())
                ->description('Yapılan değerlendirmeler')
                ->descriptionIcon('heroicon-m-star')
                ->color('primary'), // Mavi ikon
        ];
    }
}