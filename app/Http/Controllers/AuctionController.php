<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AuctionController extends Controller
{
    public function index()
    {
        $auctions = Auction::with('product')->orderBy('id', 'desc')->get();
        $products = Product::all();
        return Inertia::render('Subasta/Index', [
            'auctions' => $auctions,
            'products' => $products
        ]);
    }

    public function create()
    {
        $products = Product::all();
        return Inertia::render('Subasta/Create', ['products' => $products]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'highest_bid' => 'nullable|numeric',
            'status' => 'nullable|string|max:50',
        ]);
        $data['highest_bid'] = $data['highest_bid'] ?? 0;
        $data['status'] = $data['status'] ?? 'active';
        Auction::create($data);
        return redirect()->route('admin.auctions.index')->with('success', 'Subasta creada correctamente');
    }

    public function edit(Auction $auction)
    {
        $products = Product::all();
        return Inertia::render('Subasta/Edit', [
            'auction' => $auction->load('product'),
            'products' => $products
        ]);
    }

    public function update(Request $request, Auction $auction)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'highest_bid' => 'nullable|numeric',
            'status' => 'nullable|string|max:50',
        ]);
        $auction->update($data);
        return redirect()->route('admin.auctions.index')->with('success', 'Subasta actualizada correctamente');
    }

    public function destroy(Auction $auction)
    {
        $auction->delete();
        return redirect()->route('admin.auctions.index')->with('success', 'Subasta eliminada correctamente');
    }
} 