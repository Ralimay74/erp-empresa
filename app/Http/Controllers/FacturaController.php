<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use Barryvdh\DomPDF\Facade\Pdf;

class FacturaController extends Controller
{
    public function pdf($id)
    {
        $factura = Factura::with(['cliente', 'productos.producto'])->findOrFail($id);
        $pdf = Pdf::loadView('exports.factura_pdf', compact('factura'));
        return $pdf->download("factura_{$factura->numero}.pdf");
    }
}