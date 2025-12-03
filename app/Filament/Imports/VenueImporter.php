<?php

namespace App\Filament\Imports;

use App\Models\Venue;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;

class VenueImporter extends Importer
{
    protected static ?string $model = Venue::class;

    public static function getColumns(): array
    {
        return [
            // Mekan Adı
            ImportColumn::make('name')
                ->label('Mekan Adı')
                ->requiredMapping()
                ->rules(['required', 'max:255']),

            // Kategori (İsimden ID bulur)
            ImportColumn::make('category')
                ->label('Kategori')
                ->relationship(resolveUsing: 'name'), // Excel'de "Restoran" yaz, o ID'sini bulur

            // Mekan Sahibi (Email adresinden ID bulur)
            ImportColumn::make('user')
                ->label('Mekan Sahibi (Email)')
                ->relationship(resolveUsing: 'email'),

            // İletişim ve Adres
            ImportColumn::make('address')->label('Adres'),
            ImportColumn::make('phone')->label('Telefon'),
            ImportColumn::make('website')->label('Web Sitesi'),
            ImportColumn::make('email')->label('Email'),
            
            // Konum
            ImportColumn::make('latitude')->numeric()->label('Enlem (Lat)'),
            ImportColumn::make('longitude')->numeric()->label('Boylam (Long)'),
            ImportColumn::make('price_level')->numeric()->label('Fiyat (1-4)'),

            // Özellikler (Excel'de virgülle ayır: Wifi,Otopark,Klima)
            ImportColumn::make('amenities')
                ->label('Özellikler')
                ->array(','), // Virgülleri parçalayıp JSON yapar
        ];
    }

    public function resolveRecord(): ?Venue
    {
        $venue = parent::resolveRecord();

        // Eğer Excel'de kullanıcı belirtilmemişse, işlemi yapan Admin'i sahibi yap
        if ($venue->user_id === null) {
            $venue->user_id = auth()->id();
        }
        
        // Slug boşsa isimden otomatik üret
        if (empty($venue->slug)) {
            $venue->slug = \Illuminate\Support\Str::slug($venue->name);
        }

        return $venue;
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Mekan içe aktarımı tamamlandı: ' . number_format($import->successful_rows) . ' ' . str('satır')->plural($import->successful_rows) . ' eklendi.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('satır')->plural($failedRowsCount) . ' hatalı olduğu için eklenemedi.';
        }

        return $body;
    }
}