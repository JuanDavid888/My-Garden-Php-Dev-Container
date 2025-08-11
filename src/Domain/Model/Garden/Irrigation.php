<?php

declare(strict_types=1);

namespace App\Domain\Model\Garden;

use Illuminate\Database\Eloquent\Model;

class Irrigation extends Model
{
    protected $table = 'riego';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['categoria', 'frecuencia_riego'];
}
