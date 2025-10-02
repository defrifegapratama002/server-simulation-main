<?php

namespace App\Filament\Resources\NicResource\Pages;

use App\Filament\Resources\NicResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListNics extends ListRecords
{
    protected static string $resource = NicResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
