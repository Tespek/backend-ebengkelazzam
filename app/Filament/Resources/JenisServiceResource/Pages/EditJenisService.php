<?php

namespace App\Filament\Resources\JenisServiceResource\Pages;

use App\Filament\Resources\JenisServiceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJenisService extends EditRecord
{
    protected static string $resource = JenisServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
