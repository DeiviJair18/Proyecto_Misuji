<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::withCount('products')->get();
        $totalTaggedProducts = \App\Models\Product::whereHas('tags')->count();
        
        return Inertia::render('Admin/Tags/Index', [
            'tags' => $tags,
            'totalTaggedProducts' => $totalTaggedProducts
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Tags/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:tags,name',
        ]);
        Tag::create($data);
        return redirect()->route('admin.tags.index')->with('success', 'Etiqueta creada correctamente');
    }

    public function edit(Tag $tag)
    {
        return Inertia::render('Admin/Tags/Edit', [
            'tag' => $tag
        ]);
    }

    public function update(Request $request, Tag $tag)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:tags,name,' . $tag->id,
        ]);
        $tag->update($data);
        return redirect()->route('admin.tags.index')->with('success', 'Etiqueta actualizada correctamente');
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();
        return redirect()->route('admin.tags.index')->with('success', 'Etiqueta eliminada correctamente');
    }
} 