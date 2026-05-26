<?php

namespace App\Filament\Resources\AcessorioResource\Pages; 
use App\Filament\Resources\AcessorioResource;             
use Filament\Resources\Pages\CreateRecord;
class CreateAcessorio extends CreateRecord
{
    protected static string $resource = AcessorioResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Produto cadastrado com sucesso!';
    }
}