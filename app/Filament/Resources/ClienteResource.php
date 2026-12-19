<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClienteResource\Pages;
use App\Models\Cliente;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Exports\ClientesExport;
use Filament\Actions;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ClienteResource extends Resource
{
    protected static ?string $model = Cliente::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Gestión';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('dni')->required()->maxLength(20),
            Forms\Components\TextInput::make('nombre')->required()->maxLength(255),
            Forms\Components\TextInput::make('apellidos')->required()->maxLength(255),
            Forms\Components\TextInput::make('direccion')->required()->maxLength(255),
            Forms\Components\TextInput::make('telefono')->tel()->maxLength(20),
            Forms\Components\TextInput::make('email')->email()->maxLength(255),
            Forms\Components\DatePicker::make('fecha_nacimiento'),
        ]);
    }

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('dni')->searchable(),
            Tables\Columns\TextColumn::make('nombre')->searchable(),
            Tables\Columns\TextColumn::make('apellidos')->searchable(),
            Tables\Columns\TextColumn::make('email'),
            Tables\Columns\TextColumn::make('telefono'),
            Tables\Columns\TextColumn::make('fecha_nacimiento')->date(),
        ])
        ->filters([
        Tables\Filters\Filter::make('rango_nacimiento')
        ->label('Rango de nacimiento')
        ->form([
            Forms\Components\DatePicker::make('desde')->label('Desde'),
            Forms\Components\DatePicker::make('hasta')->label('Hasta'),
        ])
        ->query(fn ($query, array $data) => $query
            ->when($data['desde'] ?? null, fn ($q, $v) => $q->whereDate('fecha_nacimiento', '>=', $v))
            ->when($data['hasta'] ?? null, fn ($q, $v) => $q->whereDate('fecha_nacimiento', '<=', $v))
        ),
])
        ->headerActions([
            Tables\Actions\Action::make('exportar_excel')
                ->label('Exportar Excel')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->action(function () {
                    return Excel::download(new ClientesExport, 'clientes.xlsx');
                }),
            Tables\Actions\Action::make('exportar_pdf')
                ->label('Exportar PDF')
                ->icon('heroicon-o-document-text')
                ->color('danger')
                ->action(function () {
                    $clientes = Cliente::all();
                    $pdf = Pdf::loadView('exports.clientes_pdf', compact('clientes'));
                    return response()->streamDownload(fn () => print($pdf->output()), 'clientes.pdf');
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
            'index' => Pages\ListClientes::route('/'),
            'create' => Pages\CreateCliente::route('/create'),
            'edit' => Pages\EditCliente::route('/{record}/edit'),
        ];
    }
}