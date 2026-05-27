<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VendaResource\Pages;
use App\Models\Venda;
use App\Models\Acessorio;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VendaResource extends Resource
{
    protected static ?string $model = Venda::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationLabel = 'Vendas';

    protected static ?string $modelLabel = 'Venda';

    protected static ?string $pluralModelLabel = 'Vendas';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // ── Seção: Produto ──────────────────────────────────
                Forms\Components\Section::make('Acessório')
                    ->schema([
                        Forms\Components\Select::make('acessorio_id')
                            ->relationship('acessorio', 'nome')
                            ->required(),
                        

                        Forms\Components\TextInput::make('compatibilidade')
                            ->label('Compatibilidade (Modelo do celular/PC)')
                            ->required()
                            ->maxLength(150)
                            ->placeholder('Ex: iPhone 15 Pro, Samsung Galaxy S24'),

                        Forms\Components\TextInput::make('tipos')
                            ->label('Tipo de Aparelho Eletrônico')
                            ->required()
                            ->maxLength(150)
                            ->placeholder('Ex: Computador/Telefone'),

                        Forms\Components\TextInput::make('cor')
                            ->label('Cor')
                            ->required()
                            ->maxLength(50)
                            ->placeholder('Ex: Preto, Azul Marinho'),

                        Forms\Components\TextInput::make('material')
                            ->label('Material')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Ex: Silicone, Couro sintético'),
                    ])
                    ->columns(2),

                // ── Seção: Comercial ─────────────────────────────────
                Forms\Components\Section::make('Informações Comerciais')
                    ->schema([

                        Forms\Components\Radio::make('garantia_estendida')
                            ->label('Possui Garantia Estendida?')
                            ->options([
                                1 => 'Sim',
                                0 => 'Não',
                            ])
                            ->default(0)
                            ->inline(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('compatibilidade')
                    ->label('Compatibilidade')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('tipos')
                    ->label('Tipo de Aparelho Eletrônico')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('cor')
                    ->label('Cor')
                    ->searchable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('material')
                    ->label('Material')
                    ->searchable()
                    ->toggleable(),


                Tables\Columns\IconColumn::make('garantia_estendida')
                    ->label('Garantia Estendida')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Data da Venda')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped();
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListVendas::route('/'),
            'create' => Pages\CreateVenda::route('/create'),
            'edit'   => Pages\EditVenda::route('/{record}/edit'),
        ];
    }
}