@extends('layouts.app')
@section('title', 'Stock bajo')
@section('heading', 'Alertas de stock bajo')
@section('content')
<div class="toolbar">
    <p class="muted">Productos activos con <b>{{ $umbral }}</b> unidades o menos. Reponlos antes de que se agoten.</p>
    <form class="search-form" method="GET" action="{{ route('stock-bajo.index') }}">
        <input type="number" name="umbral" min="0" max="100000" value="{{ $umbral }}" aria-label="Umbral de stock">
        <button class="btn secondary">Aplicar umbral</button>
    </form>
</div>
<section class="panel">
@if($productos->isEmpty())
    <div class="empty-state">¡Todo en orden! No hay productos con {{ $umbral }} unidades o menos.</div>
@else
    <div class="table-wrap"><table>
        <thead><tr><th>SKU</th><th>Producto</th><th>Precio</th><th>Stock</th><th>Nivel</th><th></th></tr></thead>
        <tbody>
        @foreach($productos as $p)
            <tr>
                <td class="mono">{{ $p->sku }}</td>
                <td><b>{{ $p->nombre }}</b></td>
                <td class="money">${{ number_format($p->precio_cop, 0, ',', '.') }}</td>
                <td><span class="stock low">{{ $p->stock }}</span></td>
                <td>@if($p->stock === 0)<span class="status cancelado">Agotado</span>@else<span class="status pendiente">Por agotarse</span>@endif</td>
                <td><a class="text-link" href="{{ route('productos.edit', $p) }}">Reponer →</a></td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
@endif
</section>
@endsection
