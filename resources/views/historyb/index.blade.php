@extends('layouts.app')
 
@section('title', 'Historial de Compras')
 
@section('styles')
<style>
    .historial-grid {
        display: grid;
        gap: 1rem;
    }
 
    .historial-card {
        background: white;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        transition: box-shadow 0.2s;
    }
 
    .historial-card:hover {
        box-shadow: 0 6px 24px rgba(242,101,34,0.15);
    }
 
    .historial-head {
        display: grid;
        grid-template-columns: auto 1fr auto auto;
        gap: 1rem;
        padding: 1.2rem 1.5rem;
        background: #fafafa;
        border-bottom: 1px solid #f0f0f0;
        align-items: center;
    }
 
    .historial-id {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 1rem;
        font-weight: 700;
        color: var(--naranja);
        background: #fff3ee;
        padding: 4px 12px;
        border-radius: 20px;
        white-space: nowrap;
    }
 
    .historial-fecha {
        color: #999;
        font-size: 0.85rem;
    }
 
    .historial-total {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 1.3rem;
        font-weight: 900;
        color: var(--gris);
    }
 
    .historial-body {
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }
 
    .historial-producto {
        font-weight: 600;
        color: var(--gris);
    }
 
    .historial-detail {
        color: #888;
        font-size: 0.85rem;
        margin-top: 2px;
    }
 
    /* STATS HEADER */
    .stats-bar {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 2rem;
    }
 
    .stat-card {
        background: white;
        border-radius: 14px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 4px 16px rgba(0,0,0,0.07);
        border-top: 4px solid var(--naranja);
    }
 
    .stat-number {
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 2.2rem;
        font-weight: 900;
        color: var(--naranja);
        line-height: 1;
    }
 
    .stat-label {
        color: #999;
        font-size: 0.85rem;
        margin-top: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }
 
    .empty-state {
        text-align: center;
        padding: 4rem;
        color: #bbb;
        background: white;
        border-radius: 14px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
    }
    .empty-state .icon { font-size: 4rem; margin-bottom: 1rem; }
</style>
@endsection
 
@section('content')
<div class="page-header">
    <div class="page-title">
        @if(auth()->user()->role === 'Admin')
            Historial <span>General</span>
        @else
            Mis <span>Compras</span>
        @endif
    </div>
</div>
 
@if($historybs->count() > 0)
 
<!-- Stats -->
@php
    $totalGastado = $historybs->sum(function($h) {
        return ($h->total ?? ($h->precio_unitario ?? 0) * ($h->cantidad ?? 1));
    });
    $totalPedidos = $historybs->count();
    $completados = $historybs->where('status', 'completado')->count();
@endphp
<div class="stats-bar">
    <div class="stat-card">
        <div class="stat-number">{{ $totalPedidos }}</div>
        <div class="stat-label">Total Pedidos</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">${{ number_format($totalGastado, 0) }}</div>
        <div class="stat-label">Total Gastado</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $completados }}</div>
        <div class="stat-label">Completados</div>
    </div>
</div>
 
<!-- Lista -->
<div class="historial-grid">
    @foreach($historybs as $item)
    <div class="historial-card">
        <div class="historial-head">
            <span class="historial-id">#{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</span>
            <div>
                @if(auth()->user()->role === 'Admin')
                    <strong>{{ $item->user->name ?? 'Cliente' }}</strong>
                @else
                    <span style="color:#555">Pedido realizado</span>
                @endif
                <div class="historial-fecha">{{ $item->created_at ? $item->created_at->format('d \d\e F, Y - H:i') : 'Sin fecha' }}</div>
            </div>
            <span class="badge badge-{{ strtolower($item->status ?? $item->estado ?? 'completado') }}">
                {{ ucfirst($item->status ?? $item->estado ?? 'Completado') }}
            </span>
            <div class="historial-total">
                ${{ number_format($item->total ?? (($item->precio_unitario ?? 0) * ($item->cantidad ?? 1)), 2) }}
            </div>
        </div>
        <div class="historial-body">
            <div>
                <div class="historial-producto">
                    📦 {{ $item->producto_nombre ?? $item->product_name ?? 'Producto' }}
                </div>
                <div class="historial-detail">
                    Cantidad: {{ $item->cantidad ?? $item->quantity ?? 1 }}
                    &nbsp;·&nbsp;
                    Precio unitario: ${{ number_format($item->precio_unitario ?? $item->price ?? 0, 2) }}
                </div>
            </div>
            <a href="{{ route('historyb.show', $item->id) }}" class="btn btn-outline btn-sm">Ver detalle →</a>
        </div>
    </div>
    @endforeach
</div>
 
@else
<div class="empty-state">
    <div class="icon">📋</div>
    <p>No hay compras registradas aún.</p>
    <a href="{{ route('catalog.index') }}" class="btn btn-primary" style="margin-top:1rem;">Ver Catálogo</a>
</div>
@endif
@endsection
 