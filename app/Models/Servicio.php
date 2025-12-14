<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Servicio extends Model
{
    use SoftDeletes;
    
    protected $table = 'servicios';

    protected $fillable = [
        'codigo', 'nombre', 'descripcion', 'destino', 'fecha', 'costo'
    ];

    public function paquetes(): BelongsToMany
    {
        return $this->belongsToMany(Paquete::class, 'paquete_servicio', 'servicio_id', 'paquete_id')
                    ->withTimestamps();
    }
}