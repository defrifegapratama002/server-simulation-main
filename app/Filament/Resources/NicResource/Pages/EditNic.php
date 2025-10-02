<?php

namespace App\Filament\Resources\NicResource\Pages;

use App\Filament\Resources\NicResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditNic extends EditRecord
{
    protected static string $resource = NicResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
