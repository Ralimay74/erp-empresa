<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Proveedor;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\PedidoProducto;
use App\Models\Factura;
use App\Models\FacturaProducto;

class EmpresaSeeder extends Seeder
{
    public function run(): void
    {
        // 10 Proveedores
        $proveedores = [
            ['nif'=>'B11111111','nombre'=>'Distribuciones García SL','direccion'=>'C/ Mayor 1, Sevilla','telefono'=>'954111111','email'=>'garcia@mail.com'],
            ['nif'=>'B22222222','nombre'=>'Almacenes López SA','direccion'=>'Av. Constitución 5, Sevilla','telefono'=>'954222222','email'=>'lopez@mail.com'],
            ['nif'=>'B33333333','nombre'=>'Suministros Martínez','direccion'=>'C/ Sierpes 10, Sevilla','telefono'=>'954333333','email'=>'martinez@mail.com'],
            ['nif'=>'B44444444','nombre'=>'Comercial Fernández','direccion'=>'C/ Tetuán 3, Sevilla','telefono'=>'954444444','email'=>'fernandez@mail.com'],
            ['nif'=>'B55555555','nombre'=>'Mayorista Rodríguez','direccion'=>'Av. Reina Mercedes 20, Sevilla','telefono'=>'954555555','email'=>'rodriguez@mail.com'],
            ['nif'=>'B66666666','nombre'=>'Importaciones Sánchez','direccion'=>'C/ Asunción 7, Sevilla','telefono'=>'954666666','email'=>'sanchez@mail.com'],
            ['nif'=>'B77777777','nombre'=>'Exportaciones Pérez','direccion'=>'C/ Feria 15, Sevilla','telefono'=>'954777777','email'=>'perez@mail.com'],
            ['nif'=>'B88888888','nombre'=>'Distribuidora Gómez','direccion'=>'Av. Kansas City 8, Sevilla','telefono'=>'954888888','email'=>'gomez@mail.com'],
            ['nif'=>'B99999999','nombre'=>'Logística Díaz','direccion'=>'C/ Resolana 22, Sevilla','telefono'=>'954999999','email'=>'diaz@mail.com'],
            ['nif'=>'B10101010','nombre'=>'Almacenes Ruiz','direccion'=>'C/ Feria 45, Sevilla','telefono'=>'954101010','email'=>'ruiz@mail.com'],
        ];

        foreach ($proveedores as $p) {
            Proveedor::create($p);
        }

        // 10 Clientes
        $clientes = [
            ['dni'=>'12345678A','nombre'=>'Juan','apellidos'=>'Pérez García','direccion'=>'C/ Sol 1','telefono'=>'600111111','email'=>'juan@mail.com','fecha_nacimiento'=>'1990-01-15'],
            ['dni'=>'23456789B','nombre'=>'María','apellidos'=>'López Ruiz','direccion'=>'C/ Luna 2','telefono'=>'600222222','email'=>'maria@mail.com','fecha_nacimiento'=>'1985-03-22'],
            ['dni'=>'34567890C','nombre'=>'Carlos','apellidos'=>'Martínez Díaz','direccion'=>'C/ Estrella 3','telefono'=>'600333333','email'=>'carlos@mail.com','fecha_nacimiento'=>'1992-07-10'],
            ['dni'=>'45678901D','nombre'=>'Ana','apellidos'=>'Sánchez Moreno','direccion'=>'C/ Sol 4','telefono'=>'600444444','email'=>'ana@mail.com','fecha_nacimiento'=>'1988-11-05'],
            ['dni'=>'56789012E','nombre'=>'Pedro','apellidos'=>'Gómez Fernández','direccion'=>'C/ Luna 5','telefono'=>'600555555','email'=>'pedro@mail.com','fecha_nacimiento'=>'1995-02-28'],
            ['dni'=>'67890123F','nombre'=>'Laura','apellidos'=>'Rodríguez López','direccion'=>'C/ Estrella 6','telefono'=>'600666666','email'=>'laura@mail.com','fecha_nacimiento'=>'1993-06-18'],
            ['dni'=>'78901234G','nombre'=>'Miguel','apellidos'=>'Pérez Sánchez','direccion'=>'C/ Sol 7','telefono'=>'600777777','email'=>'miguel@mail.com','fecha_nacimiento'=>'1987-09-12'],
            ['dni'=>'89012345H','nombre'=>'Carmen','apellidos'=>'Díaz Martínez','direccion'=>'C/ Luna 8','telefono'=>'600888888','email'=>'carmen@mail.com','fecha_nacimiento'=>'1991-04-25'],
            ['dni'=>'90123456I','nombre'=>'Francisco','apellidos'=>'Ruiz García','direccion'=>'C/ Estrella 9','telefono'=>'600999999','email'=>'francisco@mail.com','fecha_nacimiento'=>'1989-12-03'],
            ['dni'=>'01234567J','nombre'=>'Isabel','apellidos'=>'Moreno Pérez','direccion'=>'C/ Sol 10','telefono'=>'600000000','email'=>'isabel@mail.com','fecha_nacimiento'=>'1994-08-17'],
        ];

        foreach ($clientes as $c) {
            Cliente::create($c);
        }

        // 10 Productos
        $productos = [
            ['codigo'=>'P001','nombre'=>'Tornillo M6x20','precio_und'=>0.15,'stock'=>5000,'proveedor_id'=>1],
            ['codigo'=>'P002','nombre'=>'Tuerca M6','precio_und'=>0.10,'stock'=>5000,'proveedor_id'=>1],
            ['codigo'=>'P003','nombre'=>'Arandela plana','precio_und'=>0.08,'stock'=>8000,'proveedor_id'=>2],
            ['codigo'=>'P004','nombre'=>'Cable eléctrico 2.5mm','precio_und'=>1.20,'stock'=>1000,'proveedor_id'=>3],
            ['codigo'=>'P005','nombre'=>'Enchufe Schuko','precio_und'=>3.50,'stock'=>300,'proveedor_id'=>4],
            ['codigo'=>'P006','nombre'=>'Interruptor simple','precio_und'=>2.80,'stock'=>400,'proveedor_id'=>4],
            ['codigo'=>'P007','nombre'=>'Foco LED 12W','precio_und'=>8.90,'stock'=>200,'proveedor_id'=>5],
            ['codigo'=>'P008','nombre'=>'Regleta 5 tomas','precio_und'=>12.50,'stock'=>150,'proveedor_id'=>6],
            ['codigo'=>'P009','nombre'=>'Caja derivación','precio_und'=>4.20,'stock'=>250,'proveedor_id'=>7],
            ['codigo'=>'P010','nombre'=>'Diferencial 25A','precio_und'=>35.00,'stock'=>80,'proveedor_id'=>8],
        ];

        foreach ($productos as $pr) {
            Producto::create($pr);
        }

        // 15 Pedidos aleatorios
        $clientesIds = Cliente::pluck('id')->toArray();
        $productosIds = Producto::pluck('id')->toArray();

        for ($i = 0; $i < 15; $i++) {
            $producto = Producto::find($productosIds[array_rand($productosIds)]);
            $cantidad = rand(1, 20);
            PedidoProducto::create([
                'cliente_id' => $clientesIds[array_rand($clientesIds)],
                'producto_id' => $producto->id,
                'cantidad' => $cantidad,
                'precio_total' => $producto->precio_und * $cantidad,
                'fecha_pedido' => now()->subDays(rand(1, 30))->format('Y-m-d'),
            ]);
        }
        // 5 Facturas de ejemplo
$clientesIds = Cliente::pluck('id')->toArray();
$productosIds = Producto::pluck('id')->toArray();

for ($i = 1; $i <= 5; $i++) {
    $factura = Factura::create([
        'numero' => 'FAC-' . str_pad($i, 4, '0', STR_PAD_LEFT),
        'cliente_id' => $clientesIds[array_rand($clientesIds)],
        'fecha_emision' => now()->subDays(rand(1, 60))->format('Y-m-d'),
        'estado' => ['pendiente', 'pagada', 'pagada', 'pendiente', 'anulada'][$i - 1],
    ]);

    $subtotal = 0;
    for ($j = 0; $j < rand(1, 3); $j++) {
        $producto = Producto::find($productosIds[array_rand($productosIds)]);
        $cantidad = rand(1, 10);
        $total = $producto->precio_und * $cantidad;
        $subtotal += $total;

        FacturaProducto::create([
            'factura_id' => $factura->id,
            'producto_id' => $producto->id,
            'cantidad' => $cantidad,
            'precio_und' => $producto->precio_und,
            'total' => $total,
        ]);
    }

    $iva = $subtotal * 0.21;
    $factura->update([
        'subtotal' => $subtotal,
        'iva' => $iva,
        'total' => $subtotal + $iva,
    ]);
    }
    }
}