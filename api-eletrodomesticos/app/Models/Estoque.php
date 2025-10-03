<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estoque extends Model
{
    use HasFactory;

    protected $table = 'estoque';

    protected $fillable = [
        'nomeprod',
        'marcaprod',
        'descprod',
        'qtdprod',
        'dtentradaprod',
        'dtsaidaprod'
    ];

    protected $casts = [
        'dtentradaprod' => 'datetime',
        'dtsaidaprod' => 'datetime',
    ];
}