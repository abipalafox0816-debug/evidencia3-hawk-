@extends('layouts.app')

@section('title', 'Agregar Producto')

@section('content')
<div class="page-header">
    <div class="page-title">Agregar <span>Producto</span></div>
    <a href="{{ route('catalog.index') }}" class="btn btn-outline">← Volver</a>
</div>

<div style="max-width:600px;">
    <div class="card">
        <div class="card-header">📦 Nuevo Producto</div>
        <div class="card-body">
            <form method="POST" action="{{ route('catalog.store') }}">
                @csrf

                <div class="form-group">
                    <label>Nombre del Producto *</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Ej: Martillo de Carpintero" required>
                </div>

                <div class="form-group">
                    <label>Descripción</label>
                    <textarea name="descripcion" rows="3" placeholder="Describe el producto...">{{ old('descripcion') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Precio (MXN) *</label>
                    <input type="number" name="precio" value="{{ old('precio') }}" placeholder="0.00" step="0.01" min="0" required>
                </div>

                <div class="form-group">
                    <label>Categoría</label>
                    <select name="categoria">
                        <option value="">-- Seleccionar --</option>
                        <option value="Herramientas">Herramientas</option>
                        <option value="Tornillería">Tornillería</option>
                        <option value="Electricidad">Electricidad</option>
                        <option value="Plomería">Plomería</option>
                        <option value="Pintura">Pintura</option>
                        <option value="Seguridad">Seguridad</option>
                        <option value="Construcción">Construcción</option>
                        <option value="Jardín">Jardín</option>
                    </select>
                </div>

                <div style="display:flex; gap:1rem; margin-top:1.5rem;">
                    <button type="submit" class="btn btn-primary" style="flex:1;">✅ Guardar Producto</button>
                    <a href="{{ route('catalog.index') }}" class="btn btn-outline">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection