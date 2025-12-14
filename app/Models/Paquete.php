<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Paquete extends Model
{
    use SoftDeletes;

    protected $table = 'paquetes';

    protected $fillable = [
        'nombre', 'costo_calculado'
    ];

    public function servicios(): BelongsToMany
    {
        return $this->belongsToMany(Servicio::class, 'paquete_servicio', 'paquete_id', 'servicio_id')
                    ->withTimestamps();
    }

    public function calcularCostoTotal(): float
    {
        $costoBase = $this->servicios->sum('costo');
        return round($costoBase * 0.90, 2);
    }
}