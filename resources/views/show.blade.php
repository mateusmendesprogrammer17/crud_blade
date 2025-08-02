@extends('layouts.main')
@section('title', 'Detalhes do Post')
@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Detalhes do Post</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $post->title }}</h5>
            <p class="card-text">{{ $post->content }}</p>
            <p class="card-text"><small class="text-muted">Criado em: {{ $post->created_at->format('d/m/Y H:i') }}</small></p>
            <a href="{{ route('posts.edit', $post, false) }}" class="btn btn-warning">Editar</a>
            <form action="{{ route('posts.destroy', $post, false) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este post?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Excluir</button>
            </form>
            <a href="{{ route('posts.index', [], false) }}" class="btn btn-secondary">Voltar</a>
        </div>
    </div>
</div>
@endsection