<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductoResource\Pages;
use App\Models\Producto;
use App\Exports\ProductosExport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductoResource extends Resource
{
    protected static ?string $model = Producto::class;
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationGroup = 'Gestión';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('codigo')->required()->maxLength(20),
            Forms\Components\TextInput::make('nombre')->required()->maxLength(255),
            Forms\Components\TextInput::make('precio_und')->numeric()->prefix('€'),
            Forms\Components\TextInput::make('stock')->numeric()->default(0),
            Forms\Components\Select::make('proveedor_id')
                ->relationship('proveedor', 'nombre')
                ->required()
                ->searchable()
                ->preload(),
        ]);
    }

   public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('codigo')->searchable(),
            Tables\Columns\TextColumn::make('nombre')->searchable(),
            Tables\Columns\TextColumn::make('precio_und')->money('EUR')->sortable(),
            Tables\Columns\TextColumn::make('stock')->badge()
                ->color(fn ($state) => $state < 50 ? 'danger' : ($state < 100 ? 'warning' : 'success'))
                ->sortable(),
            Tables\Columns\TextColumn::make('proveedor.nombre')->searchable(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('proveedor_id')
                ->label('Proveedor')
                ->relationship('proveedor', 'nombre')
                ->searchable()
                ->preload(),
            Tables\Filters\TernaryFilter::make('stock_bajo')
                ->label('Stock bajo (< 100)')
                ->queries(
                    true: fn ($query) => $query->where('stock', '<', 100),
                    false: fn ($query) => $query->where('stock', '>=', 100),
                ),
            Tables\Filters\Filter::make('precio_rango')
                ->label('Rango de precio')
                ->form([
                    Forms\Components\TextInput::make('min')->numeric()->label('Mínimo €'),
                    Forms\Components\TextInput::make('max')->numeric()->label('Máximo €'),
                ])
                ->query(fn ($query, array $data) => $query
                    ->when($data['min'] ?? null, fn ($q, $v) => $q->where('precio_und', '>=', $v))
                    ->when($data['max'] ?? null, fn ($q, $v) => $q->where('precio_und', '<=', $v))
                ),
        ])
        ->defaultSort('stock', 'asc')
        ->headerActions([
            Tables\Actions\Action::make('exportar_excel')
                ->label('Exportar Excel')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->action(fn () => Excel::download(new ProductosExport, 'productos.xlsx')),
            Tables\Actions\Action::make('exportar_pdf')
                ->label('Exportar PDF')
                ->icon('heroicon-o-document-text')
                ->color('danger')
                ->action(function () {
                    $productos = Producto::with('proveedor')->get();
                    $pdf = Pdf::loadView('exports.productos_pdf', compact('productos'));
                    return response()->streamDownload(fn () => print($pdf->output()), 'productos.pdf');
                }),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
}
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductos::route('/'),
            'create' => Pages\CreateProducto::route('/create'),
            'edit' => Pages\EditProducto::route('/{record}/edit'),
        ];
    }
}