<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class StockBajoWebController extends Controller
{
    public function __invoke(Request $request)
    {
        $datos = $request->validate(['umbral' => ['nullable', 'integer', 'min:0', 'max:100000']]);
        $umbral = isset($datos['umbral']) ? (int) $datos['umbral'] : Producto::STOCK_BAJO;
        return view('stock-bajo.index', [
            'umbral' => $umbral,
            'productos' => Producto::stockBajo($umbral)->orderBy('stock')->orderBy('nombre')->get(),
        ]);
    }
}
