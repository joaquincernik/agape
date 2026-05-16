<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeatherData extends Model
{
    use HasFactory;

    protected $table = 'weather_data';
    public $timestamps = false;
    protected $guarded = ['id'];

    protected $casts = [
        'date' => 'date',
        'temperature_max' => 'float',
        'temperature_min' => 'float',
        'temperature_mean' => 'float',
        'precipitation' => 'float',
    ];
}