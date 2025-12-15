<?php

namespace App\Filament\Resources\DataPendaftarResource\Pages;

use App\Filament\Resources\DataPendaftarResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDataPendaftars extends ListRecords
{
    protected static string $resource = DataPendaftarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
