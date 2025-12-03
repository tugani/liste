<?php

namespace App\Filament\Resources\VenueResource\Pages;

use App\Filament\Imports\VenueImporter;
use App\Filament\Resources\VenueResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListVenues extends ListRecords
{
    protected static string $resource = VenueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // IMPORT BUTONU
            Actions\ImportAction::make()
                ->importer(VenueImporter::class)
                ->label('Excel Yükle')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('primary'),

            Actions\CreateAction::make(),
        ];
    }
}