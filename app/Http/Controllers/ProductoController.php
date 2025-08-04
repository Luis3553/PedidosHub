<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::paginate(10);
        return view('productos.index', compact('productos'));
    }
    public function create(Request $request)
    {
        $categorias = Categoria::all();
        return view('productos.create', compact('categorias'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'cantidad' => 'required|integer|min:1',
            'categoria_id' => 'required|exists:categorias,id',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'descripcion' => 'nullable|string',
        ], [
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'precio.required' => 'El precio del producto es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número válido.',
            'cantidad.required' => 'La cantidad es obligatoria.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'categoria_id.required' => 'La categoría es obligatoria.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
            'imagen.image' => 'El archivo debe ser una imagen.',
            'imagen.mimes' => 'El archivo debe ser de tipo: jpeg, png, jpg, gif.',
            'imagen.max' => 'La imagen no debe superar los 2MB.',
            'descripcion.string' => 'La descripción debe ser un texto.',
        ]);

        // Convert image to Base64 if file exists
        $base64Image = null;
        if ($request->hasFile('imagen') && $request->file('imagen')->isValid()) {
            $base64Image = base64_encode(file_get_contents($request->file('imagen')->getRealPath()));
        }

        // Store in database
        Producto::create([
            'nombre' => $request->nombre,
            'imagen' => $base64Image ?? "",
            'precio' => $request->precio,
            'cantidad' => $request->cantidad,
            'descripcion' => $request->descripcion,
            'categoria_id' => $request->categoria_id,
        ]);
        return redirect()->route('productos.index');
    }
    public function edit(Producto $producto)
    {
        $categorias = Categoria::all();
        return view('productos.edit', compact('producto', 'categorias'));
    }
    public function update(Request $request, Producto $producto)
    {
        // Convert image to Base64 if file exists
        $base64Image = null;
        if ($request->hasFile('imagen') && $request->file('imagen')->isValid()) {
            $base64Image = base64_encode(file_get_contents($request->file('imagen')->getRealPath()));
        }
        $data = $request->all();
        if ($base64Image) {
            $data['imagen'] = $base64Image;
        }
        $producto->update($data);
        return redirect()->route('productos.index');
    }
    public function destroy(Producto $producto)
    {
        $producto->delete();
        $productos = Producto::all();
        return view('productos.index', compact('productos'));
    }
}
