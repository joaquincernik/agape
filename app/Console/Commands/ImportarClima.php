<?php

namespace App\Console\Commands;

use App\Models\WeatherData;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ImportarClima extends Command
{
    protected $signature = 'app:importar-clima {--inicio=} {--fin=}';

    protected $description = 'Importa datos climáticos de Open-Meteo para Roque Sáenz Peña';

    private const LAT = -26.82;
    private const LON = -60.45;

    public function handle(): int
    {
        $inicio = $this->option('inicio') 
            ? Carbon::parse($this->option('inicio')) 
            : Carbon::now()->subMonths(6);
        
        $fin = $this->option('fin') 
            ? Carbon::parse($this->option('fin')) 
            : Carbon::now();

        $this->info("📥 Importando clima desde {$inicio->toDateString()} hasta {$fin->toDateString()}...");

        $url = 'https://archive-api.open-meteo.com/v1/archive';
        $response = Http::get($url, [
            'latitude' => self::LAT,
            'longitude' => self::LON,
            'start_date' => $inicio->toDateString(),
            'end_date' => $fin->toDateString(),
            'daily' => 'temperature_2m_max,temperature_2m_min,temperature_2m_mean,precipitation_sum',
            'timezone' => 'America/Argentina/Buenos_Aires',
        ]);

        if (!$response->successful()) {
            $this->error('❌ Error al obtener datos de Open-Meteo');
            return self::FAILURE;
        }

        $data = $response->json()['daily'];
        $count = 0;

        foreach ($data['time'] as $index => $date) {
            WeatherData::updateOrCreate(
                ['date' => $date],
                [
                    'temperature_max' => $data['temperature_2m_max'][$index] ?? null,
                    'temperature_min' => $data['temperature_2m_min'][$index] ?? null,
                    'temperature_mean' => $data['temperature_2m_mean'][$index] ?? null,
                    'precipitation' => $data['precipitation_sum'][$index] ?? null,
                ]
            );
            $count++;
        }

        $this->info("✅ Importados {$count} registros de clima");
        
        $this->line("\n🌡️ Clima actual en Roque Sáenz Peña:");
        $actual = WeatherData::orderByDesc('date')->first();
        if ($actual) {
            $this->line("- Temp máx: {$actual->temperature_max}°C");
            $this->line("- Temp mín: {$actual->temperature_min}°C");
            $this->line("- Temp prom: {$actual->temperature_mean}°C");
            $this->line("- Precipitación: {$actual->precipitation}mm");
        }

        return self::SUCCESS;
    }
}