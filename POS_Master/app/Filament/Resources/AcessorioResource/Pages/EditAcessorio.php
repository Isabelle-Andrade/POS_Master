<?php

namespace App\Filament\Resources\AcessorioResource\Pages; 
use App\Filament\Resources\AcessorioResource;             
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAcessorio extends EditRecord
{
    protected static string $resource = AcessorioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Produto atualizado com sucesso!';
    }
}