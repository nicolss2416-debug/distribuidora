<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    use HasFactory;

    /** Cantidad desde la cual un producto se considera con stock bajo (por defecto). */
    public const STOCK_BAJO = 10;

    protected $fillable = ['nombre', 'sku', 'descripcion', 'precio_cop', 'stock', 'activo'];
    protected function casts(): array { return ['precio_cop' => 'decimal:2', 'stock' => 'integer', 'activo' => 'boolean']; }
    /** Productos activos con stock menor o igual al umbral. */
    public function scopeStockBajo(Builder $query, ?int $umbral = null): Builder
    {
        return $query->where('activo', true)->where('stock', '<=', $umbral ?? self::STOCK_BAJO);
    }

    public function detallesPedido(): HasMany { return $this->hasMany(DetallePedido::class); }
}
