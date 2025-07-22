<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Category;
use App\Models\Tag;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'tags'])->orderBy('created_at', 'desc')->paginate(8);
        $stateOptions = Product::getStateOptions();
        $categories = Category::all();
        $tags = Tag::all();
        return Inertia::render('Productos/Index', [
            'products' => $products,
            'stateOptions' => $stateOptions,
            'categories' => $categories,
            'tags' => $tags,
        ]);
    }

    public function create()
    {
        $stateOptions = Product::getStateOptions();
        $categories = Category::all();
        $tags = Tag::all();
        return Inertia::render('Productos/Create', [
            'stateOptions' => $stateOptions,
            'categories' => $categories,
            'tags' => $tags,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'size' => 'nullable|string|max:100',
            'state' => 'required|integer|in:1,2,3',
            'points' => 'required|integer',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'nullable|exists:categories,id',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
        ]);

        // Lógica automática de estado basada en el stock
        if ($data['stock'] == 0) {
            $data['state'] = Product::STATE_SOLD_OUT; // Agotado
        } elseif ($data['stock'] > 0) {
            $data['state'] = Product::STATE_ACTIVE; // Activo
        }

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('imagenes_Misuji'), $imageName);
            $data['image_url'] = 'imagenes_Misuji/' . $imageName;
        }

        $tags = $data['tag_ids'] ?? [];
        unset($data['tag_ids']);

        $product = Product::create($data);
        $product->tags()->sync($tags);

        return redirect()->route('admin.productos.index')->with('success', 'Producto creado correctamente');
    }

    public function edit(Product $product)
    {
        $stateOptions = Product::getStateOptions();
        $categories = Category::all();
        $tags = Tag::all();
        return Inertia::render('Productos/Edit', [
            'product' => $product,
            'stateOptions' => $stateOptions,
            'categories' => $categories,
            'tags' => $tags,
        ]);
    }

    public function update(Request $request, $id)
    {
        // Buscar el producto manualmente
        $product = Product::find($id);

        // Log para debuggear qué datos llegan al controlador
        \Log::info('Datos recibidos en update:', $request->all());
        \Log::info('ID del producto a actualizar:', ['id' => $id]);
        \Log::info('Producto a actualizar ID:', ['product_id' => $product ? $product->id : 'NULL']);
        \Log::info('Producto a actualizar:', $product ? $product->toArray() : ['error' => 'Producto no encontrado']);

        // Verificar si el producto existe
        if (!$product) {
            \Log::error('Producto no encontrado');
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'size' => 'nullable|string|max:100',
            'state' => 'required|integer|in:1,2,3',
            'points' => 'required|integer',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'nullable|exists:categories,id',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
        ]);

        // Lógica automática de estado basada en el stock
        if ($data['stock'] == 0) {
            $data['state'] = Product::STATE_SOLD_OUT; // Agotado
        } elseif ($data['stock'] > 0) {
            $data['state'] = Product::STATE_ACTIVE; // Activo
        }

        \Log::info('Datos validados:', $data);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(base_path('../public_html/imagenes_Misuji'), $imageName);
            $data['image_url'] = 'imagenes_Misuji/' . $imageName;
        }

        $tags = $data['tag_ids'] ?? [];
        unset($data['tag_ids']);

        $product->update($data);
        $product->tags()->sync($tags);

        \Log::info('Producto actualizado exitosamente:', $product->fresh()->toArray());

        // Retornar una respuesta HTTP simple
        return redirect()->route('admin.productos.index')->with('success', 'Producto actualizado correctamente');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('admin.productos.index')->with('success', 'Producto eliminado correctamente');
    }
}
