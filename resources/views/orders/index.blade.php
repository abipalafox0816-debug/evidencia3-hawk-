@extends('layouts.app')
 
@section('title', auth()->user()->role === 'Admin' ? 'Pedidos - Admin' : 'Mi Carrito')
 
@section('styles')
<style>
    .orders-layout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 2rem;
        align-items: start;
    }
 
    @media (max-width: 900px) {
        .orders-layout { grid-template-columns: 1fr; }
    }
 
    /* TABLA DE PEDIDOS */
    .orders-table-wrap {
        background: white;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    }
 
    .table-header {
        background: var(--gris);
        color: white;
        padding: 1.2rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
 
    .table-header h2 {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 1.3rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
 
    .order-row {
        display: grid;
        grid-template-columns: 1fr auto auto auto;
        gap: 1rem;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f0f0f0;
        align-items: center;
        transition: background 0.15s;
    }
 
    .order-row:hover { background: #fdf8f5; }
 
    .order-row:last-child { border-bottom: none; }
 
    .order-product {
        font-weight: 600;
        color: var(--gris);
    }
 
    .order-product small {
        display: block;
        color: #999;
        font-weight: 400;
        font-size: 0.82rem;
        margin-top: 2px;
    }
 
    .order-qty {
        background: #f5f5f5;
        border-radius: 8px;
        padding: 4px 12px;
        font-weight: 700;
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 1.1rem;
        text-align: center;
    }
 
    .order-price {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 1.2rem;
        font-weight: 900;
        color: var(--naranja);
        white-space: nowrap;
    }
 
    .order-actions {
        display: flex;
        gap: 6px;
    }
 
    /* RESUMEN */
    .summary-card {
        background: white;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        position: sticky;
        top: 80px;
    }
 
    .summary-header {
        background: var(--naranja);
        color: white;
        padding: 1.2rem 1.5rem;
    }
 
    .summary-header h3 {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 1.3rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
 
    .summary-body { padding: 1.5rem; }
 
    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #f0f0f0;
        font-size: 0.9rem;
    }
 
    .summary-row:last-of-type { border-bottom: none; }
 
    .summary-total {
        display: flex;
        justify-content: space-between;
        padding: 1rem 0 0;
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 1.5rem;
        font-weight: 900;
        color: var(--gris);
        border-top: 2px solid var(--gris);
        margin-top: 0.5rem;
    }
 
    .summary-total .precio { color: var(--naranja); }
 
    .btn-confirmar {
        width: 100%;
        padding: 14px;
        background: var(--naranja);
        color: white;
        border: none;
        border-radius: 10px;
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 1.1rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        cursor: pointer;
        margin-top: 1.2rem;
        transition: all 0.2s;
    }
 
    .btn-confirmar:hover {
        background: var(--naranja-dark);
        box-shadow: 0 8px 30px rgba(242,101,34,0.35);
        transform: translateY(-1px);
    }
 
    /* ADMIN - filtros de estado */
    .filter-tabs {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
    }
 
    .filter-tab {
        padding: 6px 16px;
        border-radius: 20px;
        border: 2px solid #e8e8e8;
        background: white;
        cursor: pointer;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.2s;
        color: #777;
    }
 
    .filter-tab.active, .filter-tab:hover {
        border-color: var(--naranja);
        color: var(--naranja);
    }
 
    .admin-order-card {
        background: white;
        border-radius: 12px;
        padding: 1.2rem 1.5rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        border-left: 4px solid var(--naranja);
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 1rem;
        align-items: center;
    }
 
    .admin-order-id {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 0.85rem;
        color: #999;
        letter-spacing: 1px;
    }
 
    .admin-order-client {
        font-weight: 700;
        color: var(--gris);
        font-size: 1rem;
    }
 
    .admin-order-detail {
        font-size: 0.88rem;
        color: #777;
        margin-top: 4px;
    }
 
    .admin-order-meta {
        text-align: right;
    }
 
    .admin-order-total {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 1.4rem;
        font-weight: 900;
        color: var(--naranja);
    }
 
    .status-select {
        margin-top: 6px;
        padding: 4px 10px;
        border-radius: 6px;
        border: 2px solid #e8e8e8;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        width: 100%;
    }
 
    .empty-cart {
        text-align: center;
        padding: 4rem;
        color: #bbb;
    }
 
    .empty-cart .icon { font-size: 5rem; margin-bottom: 1rem; }
</style>
@endsection
 
@section('content')
 
@if(auth()->user()->role === 'Admin')
{{-- =================== VISTA ADMIN =================== --}}
<div class="page-header">
    <div class="page-title">Gestión de <span>Pedidos</span></div>
    <div style="color:#999; font-size:0.9rem;">{{ $orders->count() }} pedidos en total</div>
</div>
 
<div class="filter-tabs">
    <div class="filter-tab active" onclick="filtrarStatus('todos', this)">Todos</div>
    <div class="filter-tab" onclick="filtrarStatus('pendiente', this)">⏳ Pendientes</div>
    <div class="filter-tab" onclick="filtrarStatus('procesando', this)">🔄 Procesando</div>
    <div class="filter-tab" onclick="filtrarStatus('completado', this)">✅ Completados</div>
    <div class="filter-tab" onclick="filtrarStatus('cancelado', this)">❌ Cancelados</div>
</div>
 
@if($orders->count() > 0)
    @foreach($orders as $order)
    <div class="admin-order-card" data-status="{{ strtolower($order->status ?? $order->estado ?? 'pendiente') }}">
        <div>
            <div class="admin-order-id">PEDIDO #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</div>
            <div class="admin-order-client">
                👤 {{ $order->user->name ?? 'Cliente #' . ($order->user_id ?? '') }}
            </div>
            <div class="admin-order-detail">
                📦 {{ $order->producto_nombre ?? $order->product_name ?? 'Producto' }}
                &nbsp;·&nbsp; Cantidad: {{ $order->cantidad ?? $order->quantity ?? 1 }}
                &nbsp;·&nbsp; 🕐 {{ $order->created_at ? $order->created_at->format('d/m/Y H:i') : '' }}
            </div>
        </div>
        <div class="admin-order-meta">
            <div class="admin-order-total">
                ${{ number_format(($order->precio_unitario ?? $order->price ?? 0) * ($order->cantidad ?? $order->quantity ?? 1), 2) }}
            </div>
            <span class="badge badge-{{ strtolower($order->status ?? $order->estado ?? 'pendiente') }}">
                {{ $order->status ?? $order->estado ?? 'Pendiente' }}
            </span>
            <form method="POST" action="{{ route('orders.update', $order->id) }}" style="margin-top:6px;">
                @csrf @method('PUT')
                <select name="status" class="status-select" onchange="this.form.submit()">
                    <option value="pendiente" {{ ($order->status ?? $order->estado) == 'pendiente' ? 'selected' : '' }}>⏳ Pendiente</option>
                    <option value="procesando" {{ ($order->status ?? $order->estado) == 'procesando' ? 'selected' : '' }}>🔄 Procesando</option>
                    <option value="completado" {{ ($order->status ?? $order->estado) == 'completado' ? 'selected' : '' }}>✅ Completado</option>
                    <option value="cancelado" {{ ($order->status ?? $order->estado) == 'cancelado' ? 'selected' : '' }}>❌ Cancelado</option>
                </select>
            </form>
        </div>
    </div>
    @endforeach
@else
    <div class="empty-cart">
        <div class="icon">📋</div>
        <p>No hay pedidos registrados aún.</p>
    </div>
@endif
 
@else
{{-- =================== VISTA CLIENTE (CARRITO) =================== --}}
<div class="page-header">
    <div class="page-title">Mi <span>Carrito</span></div>
    <a href="{{ route('catalog.index') }}" class="btn btn-outline">← Seguir comprando</a>
</div>
 
@if($orders->count() > 0)
<div class="orders-layout">
    <!-- Lista de items -->
    <div class="orders-table-wrap">
        <div class="table-header">
            <h2>🛒 Productos en el carrito</h2>
            <span style="font-size:0.85rem; opacity:0.7;">{{ $orders->count() }} artículo(s)</span>
        </div>
 
        @foreach($orders as $order)
        <div class="order-row">
            <div class="order-product">
                {{ $order->producto_nombre ?? $order->product_name ?? 'Producto' }}
                <small>Precio unitario: ${{ number_format($order->precio_unitario ?? $order->price ?? 0, 2) }}</small>
            </div>
            <div class="order-qty">x{{ $order->cantidad ?? $order->quantity ?? 1 }}</div>
            <div class="order-price">
                ${{ number_format(($order->precio_unitario ?? $order->price ?? 0) * ($order->cantidad ?? $order->quantity ?? 1), 2) }}
            </div>
            <div class="order-actions">
                <form method="POST" action="{{ route('orders.destroy', $order->id) }}" onsubmit="return confirm('¿Quitar del carrito?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
 
    <!-- Resumen -->
    <div class="summary-card">
        <div class="summary-header">
            <h3>Resumen del pedido</h3>
        </div>
        <div class="summary-body">
            @php
                $subtotal = $orders->sum(function($o) {
                    return ($o->precio_unitario ?? $o->price ?? 0) * ($o->cantidad ?? $o->quantity ?? 1);
                });
                $iva = $subtotal * 0.16;
                $total = $subtotal + $iva;
            @endphp
 
            <div class="summary-row">
                <span>Subtotal</span>
                <span>${{ number_format($subtotal, 2) }}</span>
            </div>
            <div class="summary-row">
                <span>IVA (16%)</span>
                <span>${{ number_format($iva, 2) }}</span>
            </div>
            <div class="summary-row">
                <span>Envío</span>
                <span style="color:green; font-weight:600;">Gratis</span>
            </div>
            <div class="summary-total">
                <span>TOTAL</span>
                <span class="precio">${{ number_format($total, 2) }}</span>
            </div>
 
            <form method="POST" action="{{ route('orders.store') }}">
                @csrf
                <input type="hidden" name="confirmar_pedido" value="1">
                <button type="submit" class="btn-confirmar">✅ Confirmar Pedido</button>
            </form>
        </div>
    </div>
</div>
@else
<div class="empty-cart">
    <div class="icon">🛒</div>
    <p>Tu carrito está vacío</p>
    <a href="{{ route('catalog.index') }}" class="btn btn-primary" style="margin-top:1rem;">Ver Catálogo</a>
</div>
@endif
@endif
 
@endsection
 
@section('scripts')
<script>
function filtrarStatus(status, tab) {
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    document.querySelectorAll('.admin-order-card').forEach(card => {
        if (status === 'todos' || card.dataset.status === status) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>
@endsection