<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Http;
use App\Models\Favorite;

class PostController extends Controller
{
    protected $apiUrl = 'https://jsonplaceholder.typicode.com/posts';

    // Parte 2: GET y Parte 3: Mostrar posts (API)
    public function index(Request $request)
    {
        $response = Http::get($this->apiUrl);
        // Limitamos a 10 para no saturar la vista, o pasamos todos
        $posts = array_slice($response->json(), 0, 10);
        
        // Funcionalidad de filtrado
        if ($request->has('search') && !empty($request->search)) {
            $search = strtolower($request->search);
            $posts = array_filter($posts, function($post) use ($search) {
                return str_contains(strtolower($post['title']), $search) || str_contains(strtolower($post['body']), $search);
            });
        }
        
        // Cargar IDs de favoritos para evitar duplicados en la UI
        $favorites = Favorite::pluck('post_id')->toArray();

        return view('posts.index', compact('posts', 'favorites'));
    }

    // Parte 2: POST
    public function store(Request $request)
    {
        $response = Http::post($this->apiUrl, [
            'title' => $request->title,
            'body' => $request->body,
            'userId' => 1,
        ]);

        return back()->with('success', 'Post creado (Simulado) en API. Respuesta: ' . json_encode($response->json()));
    }

    // Parte 2: PUT
    public function update(Request $request, $id)
    {
        $response = Http::put("{$this->apiUrl}/{$id}", [
            'id' => $id,
            'title' => $request->title,
            'body' => $request->body,
            'userId' => 1,
        ]);

        return back()->with('success', 'Post modificado (Simulado) en API. Respuesta: ' . json_encode($response->json()));
    }

    // Parte 2: DELETE
    public function destroy($id)
    {
        $response = Http::delete("{$this->apiUrl}/{$id}");

        return back()->with('success', 'Post eliminado (Simulado) en API. Código HTTP: ' . $response->status());
    }

    // Parte 3: Guardar favorito (BD)
    public function saveFavorite(Request $request)
    {
        $request->validate([
            'post_id' => 'required|integer',
            'title' => 'required|string',
            'body' => 'required|string',
        ]);

        // Evitar duplicados
        $exists = Favorite::where('post_id', $request->post_id)->first();
        
        if (!$exists) {
            Favorite::create([
                'post_id' => $request->post_id,
                'title' => $request->title,
                'body' => $request->body,
            ]);
            return back()->with('success', 'Post añadido a favoritos.');
        }

        return back()->with('info', 'El post ya estaba en favoritos.');
    }

    // Parte 3: Mostrar quins són favorits
    public function favorites(Request $request)
    {
        $query = Favorite::query();
        
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('body', 'LIKE', "%{$search}%");
        }
        
        $favorites = $query->get();
        return view('posts.favorites', compact('favorites'));
    }

    // Opcional: Eliminar favorits
    public function removeFavorite($id)
    {
        $favorite = Favorite::where('post_id', $id)->first();
        if ($favorite) {
            $favorite->delete();
            return back()->with('success', 'Post eliminado de favoritos.');
        }
        return back()->with('error', 'Favorito no encontrado.');
    }
}
