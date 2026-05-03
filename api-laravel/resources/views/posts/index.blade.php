@extends('layout')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-5">
        <h2>Posts de la API</h2>
        <p class="text-muted mb-0">Mostrando posts obtenidos mediante GET.</p>
    </div>
    <div class="col-md-7 text-end">
        <div class="d-flex justify-content-end gap-2">
            <form action="{{ route('posts.index') }}" method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Buscar post..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-outline-primary">Buscar</button>
                @if(request('search'))
                    <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary ms-1">Limpiar</a>
                @endif
            </form>
            <button class="btn btn-success text-nowrap" data-bs-toggle="modal" data-bs-target="#createModal">Crear Post</button>
        </div>
    </div>
</div>

<div class="row">
    @forelse($posts as $post)
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $post['title'] }}</h5>
                    <p class="card-text">{{ Str::limit($post['body'], 100) }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            @if(in_array($post['id'], $favorites))
                                <span class="badge bg-warning text-dark">En Favoritos</span>
                            @else
                                <form action="{{ route('favorites.store') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="post_id" value="{{ $post['id'] }}">
                                    <input type="hidden" name="title" value="{{ $post['title'] }}">
                                    <input type="hidden" name="body" value="{{ $post['body'] }}">
                                    <button type="submit" class="btn btn-sm btn-outline-warning">⭐ Guardar Favorito</button>
                                </form>
                            @endif
                        </div>
                        
                        <div>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $post['id'] }}">Editar (PUT)</button>
                            <form action="{{ route('posts.destroy', $post['id']) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este post?')">Eliminar (DEL)</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div class="modal fade" id="editModal{{ $post['id'] }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('posts.update', $post['id']) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title">Editar Post #{{ $post['id'] }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label>Título</label>
                                <input type="text" name="title" class="form-control" value="{{ $post['title'] }}" required>
                            </div>
                            <div class="mb-3">
                                <label>Contenido</label>
                                <textarea name="body" class="form-control" rows="3" required>{{ $post['body'] }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Actualizar (PUT)</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">
                No se encontraron posts que coincidan con la búsqueda.
            </div>
        </div>
    @endforelse
</div>

<!-- Create Modal -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('posts.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Crear Nuevo Post</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Título</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Contenido</label>
                        <textarea name="body" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Crear (POST)</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
