<?php

namespace App\Filament\Resources\ProdukResource\Pages;

use App\Filament\Resources\ProdukResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProduks extends ListRecords
{
    protected static string $resource = ProdukResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('kelola_kategori')
                ->label('Kelola Kategori Produk')
                ->color('secondary')
                ->url(fn(): string => \App\Filament\Resources\KategoriProdukResource::getUrl('index')),
            Actions\CreateAction::make(),
        ];
    }
}
