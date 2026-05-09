@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="page-header">
    <div class="page-title">Editar <span>Producto</span></div>
    <a href="{{ route('catalog.index') }}" class="btn btn-outline">← Volver</a>
</div>

<div style="max-width:600px;">
    <div class="card">
        <div class="card-header">📦 Editar Producto</div>
        <div class="card-body">
            <form method="POST" action="{{ route('catalog.update', $catalog->id) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nombre del Producto *</label>
                    <input type="text" name="name" value="{{ old('name', $catalog->name) }}" required>
                </div>

                <div class="form-group">
                    <label>Descripción</label>
                    <textarea name="descripcion" rows="3">{{ old('descripcion', $catalog->descripcion) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Precio (MXN) *</label>
                    <input type="number" name="precio" value="{{ old('precio', $catalog->precio) }}" step="0.01" min="0" required>
                </div>

                <div class="form-group">
                    <label>Categoría</label>
                    <select name="categoria">
                        <option value="">-- Seleccionar --</option>
                        @foreach(['Herramientas','Tornillería','Electricidad','Plomería','Pintura','Seguridad','Construcción','Jardín'] as $cat)
                            <option value="{{ $cat }}" {{ $catalog->categoria == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="display:flex; gap:1rem; margin-top:1.5rem;">
                    <button type="submit" class="btn btn-primary" style="flex:1;">✅ Actualizar Producto</button>
                    <a href="{{ route('catalog.index') }}" class="btn btn-outline">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection