<?php

namespace App\Filament\Widgets;

use App\Models\Producto;
use Filament\Widgets\Widget;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class StockBajoWidget extends BaseWidget
{
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';

    protected function getTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return Producto::where('stock', '<', 100)->with('proveedor');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            ->columns([
                Tables\Columns\TextColumn::make('codigo')->label('Código'),
                Tables\Columns\TextColumn::make('nombre')->label('Producto'),
                Tables\Columns\TextColumn::make('stock')
                    ->label('Stock')
                    ->badge()
                    ->color(fn ($state) => $state < 50 ? 'danger' : 'warning'),
                Tables\Columns\TextColumn::make('proveedor.nombre')->label('Proveedor'),
            ])
            ->paginated(false);
    }
}