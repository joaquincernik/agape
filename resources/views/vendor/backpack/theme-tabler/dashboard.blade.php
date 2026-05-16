@extends(backpack_view('layouts.' . (backpack_theme_config('layout') ?? 'vertical')))
@php
@endphp

@php
  use Carbon\Carbon;
  use Backpack\CRUD\app\Library\Widget;

  $ventaSemanal = \App\Models\VentaDiaria::whereBetween('fecha', [
    Carbon::now()->subDays(13)->startOfDay(), // hace 6 días, comienzo del día
    Carbon::now()->endOfDay()               // hoy, fin del día
    // Carbon::now()->startOfMonth(), // 1º del mes, 00:00:00
    //Carbon::now()->endOfDay()      // hoy, hasta las 23:59:59
  ])->sum('total');


  $ventasDiarias = \App\Models\VentaDiaria::whereBetween('fecha', [
    Carbon::now()->subDays(13)->startOfDay(), // hace 6 días, comienzo del día
    Carbon::now()->endOfDay()               // hoy, fin del día

  ])->orderBy('fecha')->get();


  //column chart
  $ventaTransferenciaSemanal = \App\Models\VentaDiaria::whereBetween('fecha', [
    Carbon::now()->subDays(13)->startOfDay(), // hace 6 días, comienzo del día
    Carbon::now()->endOfDay()               // hoy, fin del día

  ])->sum('transferencia');
  $ventaContadoSemanal = \App\Models\VentaDiaria::whereBetween('fecha', [
    Carbon::now()->subDays(13)->startOfDay(), // hace 6 días, comienzo del día
    Carbon::now()->endOfDay()               // hoy, fin del día

  ])->sum('contado');
  $ventaTarjetaSemanal = \App\Models\VentaDiaria::whereBetween('fecha', [
    Carbon::now()->subDays(13)->startOfDay(), // hace 6 días, comienzo del día
    Carbon::now()->endOfDay()               // hoy, fin del día

  ])->sum('tarjeta');

  //pie chart 

  $cantidadMujeres = \App\Models\Venta::whereBetween('created_at', [
    Carbon::now()->subDays(13)->startOfDay(), // hace 6 días, comienzo del día
    Carbon::now()->endOfDay()               // hoy, fin del día

  ])->where('genero', 1)->count();

  $cantidadHombres = \App\Models\Venta::whereBetween('created_at', [
    Carbon::now()->subDays(13)->startOfDay(), // hace 6 días, comienzo del día
    Carbon::now()->endOfDay()               // hoy, fin del día

  ])->where('genero', 2)->count();

  $ventasPorDescripcion = \App\Models\Venta::select('id_descripcion', 'id_marca', 'genero', DB::raw('COUNT(*) as cantidad'))
    ->whereBetween('created_at', [
    Carbon::now()->subDays(13)->startOfDay(), // hace 6 días, comienzo del día
    Carbon::now()->endOfDay()               // hoy, fin del día

    ])
    ->groupBy('id_descripcion', 'id_marca', 'genero')
    ->orderBy('cantidad', 'desc')
    ->with('descripcion')
    ->with('marca')
    ->limit(15)
    ->get();

  //ventas semanales descripcion

  // Agregar un widget de tipo 'box' en la sección 'before_content'
@endphp

@section('before_breadcrumbs_widgets')
  @include(backpack_view('inc.widgets'), ['widgets' => app('widgets')->where('section', 'before_breadcrumbs')->toArray()])
@endsection

@section('after_breadcrumbs_widgets')
  @include(backpack_view('inc.widgets'), ['widgets' => app('widgets')->where('section', 'after_breadcrumbs')->toArray()])
@endsection

@section('before_content_widgets')
  @include(backpack_view('inc.widgets'), ['widgets' => app('widgets')->where('section', 'before_content')->toArray()])
@endsection

@section('content')

  <h1 class="title mb-2">Ventas en los ultimos 30 dias</h1>
  <div class="container">
    <div id="column-chart-semana"></div>
    <div class="d-flex mt-4 align-items-stretch justify-content-center gap-3">
  <!-- Pie chart de género -->
  <div class="col-md-3 d-flex flex-column">
    <h3 class="text-center">Género de prendas vendidas</h3>
    <div id="pie-chart-genero" style="flex: 1;"></div>
  </div>

  <!-- Bar chart de descripciones -->
  <div class="col-md-9 d-flex flex-column">
    <h3 class="text-center">Productos vendidos</h3>
    <div id="bar-chart-descripciones" style="flex: 1;"></div>
  </div>
</div>


  </div>
  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
  <script>

    const ventasSemana = @json($ventasDiarias);

    const fechas = ventasSemana.map(item => item.fecha);
    const serieContado = ventasSemana.map(item => item.contado);
    const serieTransferencia = ventasSemana.map(item => item.transferencia);
    const serieTarjeta = ventasSemana.map(item => item.tarjeta);


    //productos
    const ventasSemanaDescripcion = @json($ventasPorDescripcion);
    const dataDescripciones = ventasSemanaDescripcion.map(d => {
    const genero = parseInt(d.genero) == 1 ? 'mujer' : 'hombre';
    return {
      x: `${d.descripcion.nombre} ${d.marca.nombre} (${genero})`,
      y: d.cantidad
    };
    });

    console.log('====================================');
    console.log(ventasSemana);
    console.log('====================================');


    //grafico de torta
    document.addEventListener("DOMContentLoaded", function () {
    window.ApexCharts && (new ApexCharts(document.getElementById('pie-chart-semana'), {
      chart: {
      type: "pie",
      fontFamily: 'inherit',
      height: 250,
      sparkline: {
        enabled: true
      },
      animations: {
        enabled: true
      },
      },
      dataLabels: {
      enabled: true,
      formatter: function (val) {
        return val.toFixed(2) + "%"
      },
      },

      series: [{{ $ventaContadoSemanal }}, {{ $ventaTarjetaSemanal }}, {{ $ventaTransferenciaSemanal }}],
      labels: ["Contado", "Tarjeta", "Transferencia"],
      tooltip: {
      theme: 'dark'
      },
      grid: {
      strokeDashArray: 3,
      },
      colors: [
      'rgba(255,99,132,0.8)', 'rgba(255,206,86,0.8)', 'rgba(75, 192, 192, 0.8)'
      ],
      legend: {
      show: true,
      position: 'bottom',
      fontFamily: "inherit",
      offsetY: 12,
      markers: {
        width: 10,
        height: 10,
        radius: 100,
      },
      itemMargin: {
        horizontal: 8,
        vertical: 8
      },
      labels: {
        colors: 'rgba(255, 255, 255)',
      }
      },
      tooltip: {
      fillSeriesColor: false
      },
    })).render();
    window.ApexCharts && (new ApexCharts(document.getElementById('column-chart-semana'), {
      series: [{
      name: 'Tarjeta',
      data: serieTarjeta
      }, {
      name: 'Transferencia',
      data: serieTransferencia
      }, {
      name: 'Contado',
      data: serieContado
      }],
      chart: {
      type: 'bar',
      height: 500,
      stacked: true,
      toolbar: {
        show: true
      },
      zoom: {
        enabled: true
      }
      },
      responsive: [{
      breakpoint: 480,
      options: {
        legend: {
        position: 'bottom',
        offsetX: -10,
        offsetY: 0
        }
      }
      }],
      plotOptions: {
      bar: {
        horizontal: false,
        borderRadius: 10,
        borderRadiusApplication: 'end',
        borderRadiusWhenStacked: 'last',
        dataLabels: {
        total: {
          enabled: true,
          style: {
          fontSize: '13px',
          fontWeight: 900,
          color: '#ffffff'
          },
          formatter: function (val) {
          return '$' + val.toLocaleString('es-AR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
          });
          }
        }
        }
      }
      },
      dataLabels: {
      enabled: true,
      style: {
        colors: ['#ffffff']
      },
      formatter: function (val) {
        return '$' + val.toLocaleString('es-AR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
        });
      }
      },
      yaxis: {
      labels: {
        style: {
        colors: '#ffffff'
        },

      },

      },
      xaxis: {
      labels: {
        style: {
        colors: '#ffffff', // blanco
        }
      },
      type: 'datetime',
      categories: fechas,
      },
      legend: {
      position: 'right',
      offsetY: 40,
      labels: {
        colors: '#ffffff'
      }
      },
      tooltip: {
      theme: 'dark'
      },
      fill: {
      opacity: 1
      }

    })).render();

    //pie chart de genero
    window.ApexCharts && (new ApexCharts(document.getElementById('pie-chart-genero'), {
      chart: {
      type: "pie",
      fontFamily: 'inherit',
      height: 350,
      sparkline: {
        enabled: true
      },
      animations: {
        enabled: true
      },
      },
      dataLabels: {
      enabled: true,
      formatter: function (val) {
        return val.toFixed(2) + "%"
      },
      },

      series: [{{ $cantidadHombres }}, {{ $cantidadMujeres }}],
      labels: ["Hombres", "Mujeres"],
      tooltip: {
      theme: 'dark'
      },
      grid: {
      strokeDashArray: 3,
      },
      colors: [
      'rgba(54, 162, 235, 0.8)',   // Azul suave
      'rgba(255, 99, 132, 0.8)'    // Rojo coral
      ]
      ,
      legend: {
      show: true,
      position: 'bottom',
      fontFamily: "inherit",
      offsetY: 12,
      markers: {
        width: 10,
        height: 10,
        radius: 100,
      },
      itemMargin: {
        horizontal: 8,
        vertical: 8
      },
      labels: {
        colors: 'rgba(255, 255, 255)',
      }
      },
      tooltip: {
      fillSeriesColor: false
      },
    })).render();


    window.ApexCharts && (new ApexCharts(document.getElementById('bar-chart-descripciones'), {
      series: [
      {
        name: 'Actual',
        data: dataDescripciones
      }
      ],
      chart: {
      height: 350,
      type: 'bar'
      },
      plotOptions: {
      bar: {
        horizontal: true,
      }
      },
      colors: ['#00E396'],
      tooltip: {
      theme: 'dark'
      },
      legend: {
      show: true,
      showForSingleSeries: true,
      customLegendItems: ['Cantidad de productos vendidos'],
      markers: {
        fillColors: ['#00E396', '#775DD0']
      },
      labels: {
        colors: '#ffffff' // ✅ letras blancas en la leyenda
      }
      },
      xaxis: {
      labels: {
        style: {
        colors: '#ffffff' // ✅ letras blancas en eje X
        }
      }
      },
      yaxis: {
      labels: {
        style: {
        colors: '#ffffff' // ✅ letras blancas en eje Y
        }
      }
      },
      dataLabels: {
      enabled: true,
      style: {
        colors: ['#ffffff'] // ✅ letras blancas en los valores sobre las barras
      }
      }
    })).render();

    });
  </script>

@endsection

@section('after_content_widgets')
  @include(backpack_view('inc.widgets'), ['widgets' => app('widgets')->where('section', 'after_content')->toArray()])
@endsection