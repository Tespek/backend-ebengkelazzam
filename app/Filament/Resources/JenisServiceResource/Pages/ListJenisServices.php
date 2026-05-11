<?php

namespace App\Filament\Resources\JenisServiceResource\Pages;

use App\Filament\Resources\JenisServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJenisServices extends ListRecords
{
    protected static string $resource = JenisServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
