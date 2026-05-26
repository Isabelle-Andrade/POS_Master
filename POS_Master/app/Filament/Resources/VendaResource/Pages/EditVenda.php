<?php

namespace App\Filament\Resources\VendaResource\Pages;

use App\Filament\Resources\VendaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Models\Acessorio;
use Filament\Notifications\Notification;

class Editvenda extends EditRecord
{
    protected static string $resource = VendaResource::class;

    // Guarda os valores originais antes de editar
    protected array $dadosAntigos = [];

    protected function beforeFill(): void
    {
        $venda = $this->getRecord();
        $this->dadosAntigos = [
            'tipo'       => $venda->tipo,
            'quantidade' => $venda->quantidade,
            'produto_id' => $venda->produto_id,
        ];
    }

    protected function beforeSave(): void
    {
        $data = $this->data;
        $acessorio = Acessorio::find($data['produto_id']);
        $novaQtd = (int) $data['quantidade'];
        $novoTipo = $data['tipo'];

        if (!$acessorio) {
            Notification::make()
                ->title('Produto não encontrado')
                ->body('Selecione um produto válido.')
                ->danger()
                ->send();

            $this->halt();
        }


        // Verifica se tem estoque para o novo venda
        if ($novoTipo === 'saida' && $novaQtd > $acessorio->quantidade) {
            // Reverte a reversão para não deixar o estoque inconsistente
            if ($this->dadosAntigos['tipo'] === 'entrada') {
                $acessorio->increment('quantidade', $this->dadosAntigos['quantidade']);
            } else {
                $acessorio->decrement('quantidade', $this->dadosAntigos['quantidade']);
            }

            Notification::make()
                ->title('Estoque insuficiente')
                ->body("Estoque de '{$acessorio->nome}' é de apenas {$acessorio->quantidade} unidades.")
                ->danger()
                ->send();

            $this->halt();
        }

        // Aplica o novo venda
        if ($novoTipo === 'entrada') {
            $acessorio->increment('quantidade', $novaQtd);
        } else {
            $acessorio->decrement('quantidade', $novaQtd);
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}