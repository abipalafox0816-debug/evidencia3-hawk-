@extends('layouts.app')
 
@section('title', 'Catálogo - Ferretería')
 
@section('styles')
<style>
    .catalog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 1.5rem;
    }
 
    .product-card {
        background: white;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        transition: all 0.25s;
        display: flex;
        flex-direction: column;
    }
 
    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(242,101,34,0.18);
    }
 
    .product-img {
        height: 180px;
        background: linear-gradient(135deg, #f5f5f5, #e8e8e8);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        position: relative;
        overflow: hidden;
    }
 
    .product-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
 
    .product-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: var(--naranja);
        color: white;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
 
    .product-info {
        padding: 1.2rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
 
    .product-category {
        font-size: 0.75rem;
        color: #999;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
        margin-bottom: 4px;
    }
 
    .product-name {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--gris);
        margin-bottom: 6px;
        line-height: 1.2;
    }
 
    .product-desc {
        font-size: 0.85rem;
        color: #777;
        flex: 1;
        margin-bottom: 1rem;
        line-height: 1.4;
    }
 
    .product-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 1rem;
        border-top: 1px solid #f0f0f0;
    }
 
    .product-price {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 1.5rem;
        font-weight: 900;
        color: var(--naranja);
    }
 
    .product-price span {
        font-size: 0.9rem;
        color: #999;
        font-weight: 400;
    }
 
    .btn-agregar {
        background: var(--naranja);
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-family: 'Barlow', sans-serif;
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 6px;
    }
 
    .btn-agregar:hover {
        background: var(--naranja-dark);
        transform: scale(1.05);
    }
 
    .qty-control {
        display: none;
        align-items: center;
        gap: 8px;
        background: #f5f5f5;
        border-radius: 8px;
        padding: 4px 8px;
    }
 
    .qty-btn {
        background: var(--naranja);
        color: white;
        border: none;
        width: 26px;
        height: 26px;
        border-radius: 6px;
        font-size: 1rem;
        cursor: pointer;
        font-weight: 700;
        transition: background 0.2s;
    }
 
    .qty-btn:hover { background: var(--naranja-dark); }
 
    .qty-num {
        font-weight: 700;
        min-width: 20px;
        text-align: center;
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 1rem;
    }
 
    /* BUSCADOR */
    .search-bar {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        align-items: center;
    }
 
    .search-input-wrap {
        position: relative;
        flex: 1;
        min-width: 200px;
    }
 
    .search-input-wrap input {
        padding-left: 40px;
        border-radius: 10px;
        border: 2px solid #e8e8e8;
        background: white;
    }
 
    .search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #bbb;
    }
 
    /* CARRITO FLOTANTE */
    .cart-float {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        background: var(--naranja);
        color: white;
        border-radius: 50px;
        padding: 14px 24px;
        box-shadow: 0 8px 30px rgba(242,101,34,0.4);
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 1.1rem;
        font-weight: 700;
        letter-spacing: 1px;
        transition: all 0.2s;
        z-index: 50;
    }
 
    .cart-float:hover {
        background: var(--naranja-dark);
        transform: translateY(-2px);
        box-shadow: 0 12px 40px rgba(242,101,34,0.5);
    }
 
    .cart-float-count {
        background: white;
        color: var(--naranja);
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        font-weight: 900;
    }
 
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #bbb;
    }
    .empty-state .icon { font-size: 4rem; margin-bottom: 1rem; }
    .empty-state p { font-size: 1.1rem; }
</style>
@endsection
 
@section('content')
<div class="page-header">
    <div class="page-title">Catálogo de <span>Productos</span></div>
    @if(auth()->user()->role === 'Admin')
        <a href="{{ route('catalog.create') }}" class="btn btn-primary">+ Agregar Producto</a>
    @endif
</div>
 
<!-- Buscador -->
<div class="search-bar">
    <div class="search-input-wrap">
        <span class="search-icon">🔍</span>
        <input type="text" id="buscar" placeholder="Buscar producto..." oninput="filtrar()">
    </div>
</div>
 
<!-- Grid de productos -->
@if($catalogs->count() > 0)
<div class="catalog-grid" id="products-grid">
    @foreach($catalogs as $producto)
    <div class="product-card" data-name="{{ strtolower($producto->name ?? $producto->nombre ?? '') }}">
        <div class="product-img">
            @if(!empty($producto->imagen))
                <img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->name ?? $producto->nombre }}">
            @else
                🔩
            @endif
            @if(!empty($producto->categoria))
                <span class="product-badge">{{ $producto->categoria }}</span>
            @endif
        </div>
        <div class="product-info">
            @if(!empty($producto->categoria))
                <div class="product-category">{{ $producto->categoria }}</div>
            @endif
            <div class="product-name">{{ $producto->name ?? $producto->nombre }}</div>
            @if(!empty($producto->descripcion))
                <div class="product-desc">{{ Str::limit($producto->descripcion, 80) }}</div>
            @endif
            <div class="product-footer">
                <div class="product-price">
                    ${{ number_format($producto->precio ?? $producto->price ?? 0, 2) }}
                    <span>MXN</span>
                </div>
                @if(auth()->user()->role !== 'Admin')
                <form method="POST" action="{{ route('orders.store') }}" style="display:inline;">
                    @csrf
                    <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                    <input type="hidden" name="producto_nombre" value="{{ $producto->name ?? $producto->nombre }}">
                    <input type="hidden" name="producto_precio" value="{{ $producto->precio ?? $producto->price ?? 0 }}">
                    <input type="hidden" name="cantidad" value="1">
                    <button type="submit" class="btn-agregar">🛒 Agregar</button>
                </form>
                @else
                <div style="display:flex;gap:6px;">
                    <a href="{{ route('catalog.edit', $producto->id) }}" class="btn btn-outline btn-sm">✏️</a>
                    <form method="POST" action="{{ route('catalog.destroy', $producto->id) }}" onsubmit="return confirm('¿Eliminar este producto?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="empty-state">
    <div class="icon">📦</div>
    <p>No hay productos en el catálogo aún.</p>
    @if(auth()->user()->role === 'Admin')
        <a href="{{ route('catalog.create') }}" class="btn btn-primary" style="margin-top:1rem;">+ Agregar primer producto</a>
    @endif
</div>
@endif
 
<!-- Botón flotante del carrito (solo clientes) -->
@if(auth()->user()->role !== 'Admin')
<a href="{{ route('orders.index') }}" class="cart-float">
    🛒 Ver Carrito
    @php $cartCount = session('cart') ? count(session('cart')) : 0; @endphp
    @if($cartCount > 0)
        <span class="cart-float-count">{{ $cartCount }}</span>
    @endif
</a>
@endif
@endsection
 
@section('scripts')
<script>
function filtrar() {
    const q = document.getElementById('buscar').value.toLowerCase();
    document.querySelectorAll('.product-card').forEach(card => {
        const nombre = card.dataset.name || '';
        card.style.display = nombre.includes(q) ? '' : 'none';
    });
}
</script>
@endsection