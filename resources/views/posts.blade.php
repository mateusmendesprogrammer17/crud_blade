@extends('layouts.main')
@section('title', 'Posts')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Posts</h1>
        <a href="{{ route('posts.create', [], false) }}" class="btn btn-primary">Criar Novo Post</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Título</th>
                    <th>Conteúdo</th>
                    <th class="text-center" style="width: 200px;">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                    <tr>
                        <td>{{ $post->title }}</td>
                        <td class="text-truncate" style="max-width: 400px;">{{ $post->content }}</td>
                        <td class="text-center">
                            {{-- Botão Ver Detalhes --}}
                            <a href="{{ route('posts.show', $post, false) }}" class="btn btn-sm btn-info me-1" title="Ver Detalhes">
                                <i class="bi bi-eye"></i> Ver
                            </a>

                            {{-- Botão Editar --}}
                            <a href="{{ route('posts.edit', $post, false) }}" class="btn btn-sm btn-warning me-1" title="Editar">
                                <i class="bi bi-pencil"></i> Editar
                            </a>

                            {{-- Botão Excluir --}}
                            <form action="{{ route('posts.destroy', $post, false) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este post?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Excluir">
                                    <i class="bi bi-trash"></i> Excluir
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Nenhum post encontrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
