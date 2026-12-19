<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FacturaResource\Pages;
use App\Models\Factura;
use App\Models\Cliente;
use App\Models\PedidoProducto;
use App\Models\FacturaProducto;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;
use Barryvdh\DomPDF\Facade\Pdf;

class FacturaResource extends Resource
{
    protected static ?string $model = Factura::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Ventas';
    protected static ?string $navigationLabel = 'Facturas';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('numero')->required()->maxLength(20),
            Forms\Components\Select::make('cliente_id')
                ->relationship('cliente', 'nombre')
                ->required()
                ->searchable()
                ->preload(),
            Forms\Components\DatePicker::make('fecha_emision')->required(),
            Forms\Components\Select::make('estado')
                ->options([
                    'pendiente' => 'Pendiente',
                    'pagada' => 'Pagada',
                    'anulada' => 'Anulada',
                ])
                ->default('pendiente')
                ->required(),
            Forms\Components\TextInput::make('subtotal')->numeric()->prefix('€')->disabled(),
            Forms\Components\TextInput::make('iva')->numeric()->prefix('€')->disabled(),
            Forms\Components\TextInput::make('total')->numeric()->prefix('€')->disabled(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('numero')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cliente.nombre')->label('Cliente')->searchable(),
                Tables\Columns\TextColumn::make('total')->money('EUR')->sortable(),
                Tables\Columns\TextColumn::make('estado')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'pagada' => 'success',
                        'pendiente' => 'warning',
                        'anulada' => 'danger',
                    }),
                Tables\Columns\TextColumn::make('fecha_emision')->date()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('estado')
                    ->options([
                        'pendiente' => 'Pendiente',
                        'pagada' => 'Pagada',
                        'anulada' => 'Anulada',
                    ]),
                Tables\Filters\SelectFilter::make('cliente_id')
                    ->label('Cliente')
                    ->relationship('cliente', 'nombre')
                    ->searchable()
                    ->preload(),
            ])
            ->defaultSort('fecha_emision', 'desc')
            ->headerActions([
                Tables\Actions\Action::make('generar_factura')
                    ->label('Generar desde pedido')
                    ->icon('heroicon-o-document-plus')
                    ->color('primary')
                    ->form([
                        Forms\Components\Select::make('pedido_id')
                            ->label('Seleccionar pedido')
                            ->options(PedidoProducto::with(['cliente', 'producto'])
                                ->get()
                                ->mapWithKeys(fn ($p) => [
                                    $p->id => $p->cliente->nombre . ' ' . $p->cliente->apellidos . ' - ' . $p->producto->nombre
                                ])
                            )
                            ->required()
                            ->searchable()
                            ->preload(),
                    ])
                    ->action(function (array $data) {
                        $pedido = PedidoProducto::with(['cliente', 'producto'])->find($data['pedido_id']);
                        if (!$pedido) return;

                        $numero = 'FAC-' . str_pad(Factura::count() + 1, 4, '0', STR_PAD_LEFT);
                        $subtotal = $pedido->precio_total;
                        $iva = $subtotal * 0.21;
                        $total = $subtotal + $iva;

                        $factura = Factura::create([
                            'numero' => $numero,
                            'cliente_id' => $pedido->cliente_id,
                            'fecha_emision' => now(),
                            'estado' => 'pendiente',
                            'subtotal' => $subtotal,
                            'iva' => $iva,
                            'total' => $total,
                        ]);

                        FacturaProducto::create([
                            'factura_id' => $factura->id,
                            'producto_id' => $pedido->producto_id,
                            'cantidad' => $pedido->cantidad,
                            'precio_und' => $pedido->producto->precio_und,
                            'total' => $subtotal,
                        ]);

                        Notification::make()
                            ->title('Factura generada')
                            ->body("Factura $numero creada correctamente")
                            ->success()
                            ->send();
                    }),
                Tables\Actions\Action::make('exportar_todas_pdf')
                    ->label('Exportar TODAS (PDF)')
                    ->icon('heroicon-o-document-text')
                    ->color('danger')
                    ->action(function () {
                        $facturas = Factura::with(['cliente', 'productos.producto'])->get();
                        $pdf = Pdf::loadView('exports.facturas_pdf', compact('facturas'));
                        return response()->streamDownload(fn () => print($pdf->output()), 'todas_facturas.pdf');
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkAction::make('exportar_seleccion_pdf')
                    ->label('Exportar PDF selección')
                    ->icon('heroicon-o-document-text')
                    ->color('warning')
                    ->action(function (Collection $records) {
                        $facturas = Factura::with(['cliente', 'productos.producto'])
                            ->whereIn('id', $records->pluck('id'))
                            ->get();
                        $pdf = Pdf::loadView('exports.facturas_pdf', compact('facturas'));
                        return response()->streamDownload(fn () => print($pdf->output()), 'facturas_seleccion.pdf');
                    })
                    ->requiresConfirmation()
                    ->modalHeading('Exportar facturas seleccionadas')
                    ->modalDescription('Se generará un PDF con las facturas marcadas.'),
            ])
            ->actions([
                Tables\Actions\Action::make('ver_pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-text')
                    ->color('info')
                    ->url(fn ($record) => route('factura.pdf', $record->id))
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFacturas::route('/'),
            'create' => Pages\CreateFactura::route('/create'),
            'edit' => Pages\EditFactura::route('/{record}/edit'),
        ];
    }
}