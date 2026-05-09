@extends('layouts.app')
 
@section('title', 'Usuarios - Admin')
 
@section('styles')
<style>
    .users-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1.2rem;
        margin-top: 1.5rem;
    }
 
    .user-card {
        background: white;
        border-radius: 14px;
        padding: 1.5rem;
        box-shadow: 0 4px 16px rgba(0,0,0,0.07);
        display: flex;
        flex-direction: column;
        gap: 1rem;
        transition: all 0.2s;
        border-top: 4px solid transparent;
    }
 
    .user-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(242,101,34,0.15);
        border-top-color: var(--naranja);
    }
 
    .user-avatar {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        font-weight: 900;
        font-family: 'Barlow Condensed', sans-serif;
        color: white;
        flex-shrink: 0;
    }
 
    .avatar-admin { background: var(--gris); }
    .avatar-empleado { background: #0066cc; }
    .avatar-usuario { background: var(--naranja); }
 
    .user-info { flex: 1; }
 
    .user-name {
        font-weight: 700;
        font-size: 1rem;
        color: var(--gris);
        margin-bottom: 2px;
    }
 
    .user-number {
        font-size: 0.82rem;
        color: #999;
        font-family: 'Barlow Condensed', sans-serif;
        letter-spacing: 1px;
    }
 
    .user-head {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
 
    .role-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .role-Admin { background: #2d2d2d; color: white; }
    .role-Empleado { background: #cce5ff; color: #004085; }
    .role-Usuario { background: #fff3ee; color: var(--naranja); }
 
    .user-actions {
        display: flex;
        gap: 8px;
        padding-top: 1rem;
        border-top: 1px solid #f5f5f5;
    }
 
    /* FORM */
    .form-card {
        background: white;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        max-width: 500px;
    }
 
    .form-card-header {
        background: var(--naranja);
        color: white;
        padding: 1.2rem 1.5rem;
        font-family: 'Barlow Condensed', sans-serif;
        font-size: 1.3rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
 
    .form-card-body { padding: 1.5rem; }
</style>
@endsection
 
@section('content')
<div class="page-header">
    <div class="page-title">Gestión de <span>Usuarios</span></div>
    <a href="{{ route('users.create') }}" class="btn btn-primary">+ Nuevo Usuario</a>
</div>
 
<!-- Stats rápidas -->
@php
    $admins = $users->where('role', 'Admin')->count();
    $empleados = $users->where('role', 'Empleado')->count();
    $clientes = $users->where('role', 'Usuario')->count();
@endphp
<div style="display:flex; gap:1rem; margin-bottom:2rem; flex-wrap:wrap;">
    <div style="background:white;border-radius:10px;padding:12px 20px;box-shadow:0 2px 8px rgba(0,0,0,0.07);display:flex;align-items:center;gap:10px;">
        <span style="font-size:1.5rem;">👑</span>
        <div><strong style="font-family:'Barlow Condensed',sans-serif;font-size:1.3rem;">{{ $admins }}</strong><br><small style="color:#999;text-transform:uppercase;font-size:0.75rem;letter-spacing:0.5px;">Admins</small></div>
    </div>
    <div style="background:white;border-radius:10px;padding:12px 20px;box-shadow:0 2px 8px rgba(0,0,0,0.07);display:flex;align-items:center;gap:10px;">
        <span style="font-size:1.5rem;">👔</span>
        <div><strong style="font-family:'Barlow Condensed',sans-serif;font-size:1.3rem;">{{ $empleados }}</strong><br><small style="color:#999;text-transform:uppercase;font-size:0.75rem;letter-spacing:0.5px;">Empleados</small></div>
    </div>
    <div style="background:white;border-radius:10px;padding:12px 20px;box-shadow:0 2px 8px rgba(0,0,0,0.07);display:flex;align-items:center;gap:10px;">
        <span style="font-size:1.5rem;">🛒</span>
        <div><strong style="font-family:'Barlow Condensed',sans-serif;font-size:1.3rem;">{{ $clientes }}</strong><br><small style="color:#999;text-transform:uppercase;font-size:0.75rem;letter-spacing:0.5px;">Clientes</small></div>
    </div>
</div>
 
<!-- Grid de usuarios -->
@if($users->count() > 0)
<div class="users-grid">
    @foreach($users as $user)
    <div class="user-card">
        <div class="user-head">
            <div class="user-avatar avatar-{{ $user->role }}">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="user-info">
                <div class="user-name">{{ $user->name }}</div>
                <div class="user-number">N° {{ $user->user_number }}</div>
                <span class="role-badge role-{{ $user->role }}">{{ $user->role }}</span>
            </div>
        </div>
        <div class="user-actions">
            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-outline btn-sm" style="flex:1;justify-content:center;">✏️ Editar</a>
            @if(auth()->id() !== $user->id)
            <form method="POST" action="{{ route('users.destroy', $user->id) }}" onsubmit="return confirm('¿Eliminar usuario {{ $user->name }}?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
            </form>
            @endif
        </div>
    </div>
    @endforeach
</div>
@else
<div style="text-align:center;padding:3rem;background:white;border-radius:14px;color:#bbb;">
    <div style="font-size:3rem;margin-bottom:1rem;">👥</div>
    <p>No hay usuarios registrados.</p>
</div>
@endif
@endsection