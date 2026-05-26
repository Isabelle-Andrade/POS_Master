<?php

namespace App\Filament\Resources\VendaResource\Pages;

use App\Filament\Resources\VendaResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Acessorio; 
use Filament\Notifications\Notification;

class CreateVenda extends CreateRecord
{
    protected static string $resource = VendaResource::class;

    protected function beforeCreate(): void
    {
        $data = $this->data;
        $acessorio = Acessorio::find($data['acessorio_id']); 
        $quantidade = $data['quantidade'] ?? 0;
        $tipo = $data['tipo'] ?? 0;

        if (!$acessorio) {
            Notification::make()
                ->title('Produto não encontrado')
                ->body('Selecione um produto válido.')
                ->danger()
                ->send();

            $this->halt();
        }

        if ($tipo === 'saida' && $quantidade > $acessorio->quantidade) { 
            Notification::make()
                ->title('Estoque insuficiente')
                ->body("Estoque de '{$acessorio->nome}' é de apenas {$acessorio->quantidade} unidades.")
                ->danger()
                ->send();

            $this->halt();
        }
    }

    protected function afterCreate(): void
    {
        $venda = $this->getRecord();
        $acessorio = $venda->acessorio; 

        if ($venda->tipo === 'entrada') {
            $acessorio->increment('quantidade'); 
        } else {
            $acessorio->decrement('quantidade'); 
        }
    }
}