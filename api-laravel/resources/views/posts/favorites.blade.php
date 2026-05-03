@extends('layout')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h2>Mis Favoritos (Base de Datos Local)</h2>
        <p class="text-muted mb-0">Mostrando los posts guardados en tu base de datos de Laravel.</p>
    </div>
    <div class="col-md-6 text-end">
        <form action="{{ route('favorites.index') }}" method="GET" class="d-flex justify-content-end">
            <input type="text" name="search" class="form-control me-2 w-50" placeholder="Buscar favorito..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline-primary">Buscar</button>
            @if(request('search'))
                <a href="{{ route('favorites.index') }}" class="btn btn-outline-secondary ms-1">Limpiar</a>
            @endif
        </form>
    </div>
</div>

<div class="row">
    @forelse($favorites as $favorite)
        <div class="col-md-6">
            <div class="card border-warning">
                <div class="card-header bg-warning text-dark font-weight-bold">
                    Post ID Original: {{ $favorite->post_id }}
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $favorite->title }}</h5>
                    <p class="card-text">{{ Str::limit($favorite->body, 100) }}</p>
                    
                    <div class="text-end mt-3">
                        <form action="{{ route('favorites.destroy', $favorite->post_id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Quitar de favoritos?')">Eliminar de favoritos</button>
                        </form>
                    </div>
                </div>
                <div class="card-footer text-muted small">
                    Guardado el: {{ $favorite->created_at->format('d/m/Y H:i') }}
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">
                Aún no tienes ningún post guardado en favoritos. Ve a la sección de <a href="{{ route('posts.index') }}" class="alert-link">Posts (API)</a> para añadir alguno.
            </div>
        </div>
    @endforelse
</div>
@endsection
