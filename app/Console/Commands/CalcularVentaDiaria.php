<?php

namespace App\Console\Commands;

use App\Models\VentaDiaria;
use App\Models\Venta;
use Carbon\Carbon;
use Illuminate\Console\Command;

// class CalcularVentaDiaria extends Command
// {
//     /**
//      * The name and signature of the console command.
//      *
//      * @var string
//      */
//     protected $signature = 'app:calcular-venta-diaria';

//     /**
//      * The console command description.
//      *
//      * @var string
//      */
//     protected $description = 'Calcula la venta diaria';

//     /**
//      * Execute the console command.
//      */
//     public function handle()
//     {

//         $ventasHoy = \App\Models\Venta::whereDate('created_at', Carbon::today())->sum('precio');

//         $ventasContadoHoy = \App\Models\Venta::whereDate('created_at', Carbon::today())->where('contado',1)->sum('precio');
//         $ventasTransferenciaHoy = \App\Models\Venta::whereDate('created_at', Carbon::today())->where('contado',2)->sum('precio');
//         $ventasTarjetaHoy = \App\Models\Venta::whereDate('created_at', Carbon::today())->where('contado','>',2)->sum('precio');
//         VentaDiaria::create([
//             'fecha' => Carbon::today(),
//             'total' => $ventasHoy,
//             'contado' => $ventasContadoHoy,
//             'transferencia' => $ventasTransferenciaHoy,
//             'tarjeta' => $ventasTarjetaHoy,

//         ]);

//         $this->info("Ventas del día: $ventasHoy");
//     }
// }

class CalcularVentaDiaria extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:calcular-venta-diaria {fecha?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calcula la venta de una fecha específica (formato: YYYY-MM-DD)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Obtener la fecha del argumento, o usar hoy por defecto
        $fechaInput = $this->argument('fecha');
        $fecha = $fechaInput ? Carbon::parse($fechaInput)->startOfDay() : Carbon::today();

        // Validación básica
        if ($fechaInput && !Carbon::hasFormat($fechaInput, 'Y-m-d')) {
            $this->error("Formato de fecha inválido. Usá: YYYY-MM-DD");
            return;
        }

        // Calcular ventas
        $ventasTotal = Venta::whereDate('created_at', $fecha)->sum('precio');
        $ventasContado = Venta::whereDate('created_at', $fecha)->where('contado', 1)->sum('precio');
        $ventasTransferencia = Venta::whereDate('created_at', $fecha)->where('contado', 2)->sum('precio');
        $ventasTarjeta = Venta::whereDate('created_at', $fecha)->where('contado', '>', 2)->sum('precio');

        // Guardar en tabla ventas_diarias
        VentaDiaria::updateOrCreate(
            ['fecha' => $fecha],
            [
                'total' => $ventasTotal,
                'contado' => $ventasContado,
                'transferencia' => $ventasTransferencia,
                'tarjeta' => $ventasTarjeta,
            ]
        );

        // Mensaje de éxito
        $this->info("✅ Venta del día {$fecha->toDateString()}:");
        $this->line("- Total: $$ventasTotal");
        $this->line("- Contado: $$ventasContado");
        $this->line("- Transferencia: $$ventasTransferencia");
        $this->line("- Tarjeta: $$ventasTarjeta");
    }
}