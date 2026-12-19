<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PedidoProductoResource\Pages;
use App\Models\PedidoProducto;
use App\Exports\PedidosExport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class PedidoProductoResource extends Resource
{
    protected static ?string $model = PedidoProducto::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationGroup = 'Ventas';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('cliente_id')
                ->relationship('cliente', 'nombre')
                ->required()
                ->searchable()
                ->preload(),
            Forms\Components\Select::make('producto_id')
                ->relationship('producto', 'nombre')
                ->required()
                ->searchable()
                ->preload(),
            Forms\Components\TextInput::make('cantidad')->numeric()->required(),
            Forms\Components\TextInput::make('precio_total')->numeric()->prefix('€'),
            Forms\Components\DatePicker::make('fecha_pedido')->required(),
        ]);
    }

   public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('cliente.nombre')->label('Cliente')->searchable()
                ->formatStateUsing(fn ($record) => $record->cliente->nombre . ' ' . $record->cliente->apellidos),
            Tables\Columns\TextColumn::make('producto.nombre')->label('Producto')->searchable(),
            Tables\Columns\TextColumn::make('cantidad')->sortable(),
            Tables\Columns\TextColumn::make('precio_total')->money('EUR')->sortable(),
            Tables\Columns\TextColumn::make('fecha_pedido')->date()->sortable(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('cliente_id')
                ->label('Cliente')
                ->relationship('cliente', 'nombre')
                ->searchable()
                ->preload(),
            Tables\Filters\SelectFilter::make('producto_id')
                ->label('Producto')
                ->relationship('producto', 'nombre')
                ->searchable()
                ->preload(),
            Tables\Filters\Filter::make('rango_fechas')
                ->label('Rango de fechas')
                ->form([
                    Forms\Components\DatePicker::make('desde')->label('Desde'),
                    Forms\Components\DatePicker::make('hasta')->label('Hasta'),
                ])
                ->query(fn ($query, array $data) => $query
                    ->when($data['desde'] ?? null, fn ($q, $v) => $q->whereDate('fecha_pedido', '>=', $v))
                    ->when($data['hasta'] ?? null, fn ($q, $v) => $q->whereDate('fecha_pedido', '<=', $v))
                ),
        ])
        ->defaultSort('fecha_pedido', 'desc')
        ->headerActions([
            Tables\Actions\Action::make('exportar_excel')
                ->label('Exportar Excel')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->action(fn () => Excel::download(new PedidosExport, 'pedidos.xlsx')),
            Tables\Actions\Action::make('exportar_pdf')
                ->label('Exportar PDF')
                ->icon('heroicon-o-document-text')
                ->color('danger')
                ->action(function () {
                    $pedidos = PedidoProducto::with(['cliente', 'producto'])->get();
                    $pdf = Pdf::loadView('exports.pedidos_pdf', compact('pedidos'));
                    return response()->streamDownload(fn () => print($pdf->output()), 'pedidos.pdf');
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
            'index' => Pages\ListPedidoProductos::route('/'),
            'create' => Pages\CreatePedidoProducto::route('/create'),
            'edit' => Pages\EditPedidoProducto::route('/{record}/edit'),
        ];
    }
}