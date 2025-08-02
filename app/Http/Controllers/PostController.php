<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    /**
     * Exibe a lista de posts.
     */
    public function index()
    {
        $posts = Post::all();
        return view('posts', compact('posts'));
    }

    /**
     * Exibe o formulário para criar um novo post.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Armazena um novo post no banco de dados.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'updated_at' => 'nullable',
            'created_at' => 'nullable',
        ]);
        
        Post::create($request->all());

        return redirect()->route('posts.index')
                         ->with('success', 'Post criado com sucesso.');
    }

    /**
     * Exibe um post específico.
     */
    public function show(Post $post)
    {
        return view('show', compact('post'));
    }

    /**
     * Exibe o formulário para editar um post existente.
     */
    public function edit(Post $post)
    {
        return view('edit', compact('post'));
    }

    /**
     * Atualiza o post no banco de dados.
     */
    public function update(Request $request, Post $post)
    {
        $validated = $this->validateRequest($request);
        $post->update($validated);

        return redirect()->route('posts.index')
                         ->with('success', 'Post atualizado com sucesso.');
    }

    /**
     * Remove um post do banco de dados.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('posts.index')
                         ->with('success', 'Post deletado com sucesso.');
    }

    /**
     * Valida os dados do formulário.
     */
    private function validateRequest(Request $request)
    {
        return $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);
    }
}
