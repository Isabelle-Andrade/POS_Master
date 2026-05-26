<?php

namespace App\Filament\Resources\AcessorioResource\Pages; 

use App\Filament\Resources\AcessorioResource;         
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ListRecords\Tab;               
use Illuminate\Database\Eloquent\Builder;                  

class ListAcessorio extends ListRecords
{
    protected static string $resource = AcessorioResource::class; 

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Novo Acessório')  
                ->icon('heroicon-o-plus'),
        ];
    }

   
}