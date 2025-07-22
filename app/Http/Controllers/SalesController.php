<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class SalesController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['user', 'product'])
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Ventas/Index', ['sales' => $sales]);
    }

    public function create()
    {
        $products = Product::where('stock', '>', 0)->get();
        $users = User::all();

        return Inertia::render('Ventas/Create', [
            'products' => $products,
            'users' => $users
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        // Obtener el producto
        $product = Product::findOrFail($data['product_id']);

        // Verificar stock
        if ($product->stock < $data['quantity']) {
            return back()->withErrors(['quantity' => 'Stock insuficiente para esta cantidad']);
        }

        // Calcular total y puntos
        $totalAmount = $product->price * $data['quantity'];
        $pointsEarned = $product->points * $data['quantity'];

        // Iniciar transacción
        DB::beginTransaction();

        try {
            // Crear la venta
            $sale = Sale::create([
                'user_id' => $data['user_id'],
                'product_id' => $data['product_id'],
                'total_amount' => $totalAmount,
                'points_earned' => $pointsEarned,
            ]);

            // Actualizar stock del producto
            $product->decrement('stock', $data['quantity']);

            // Actualizar balance de MiCoins del usuario
            $user = User::findOrFail($data['user_id']);
            $user->increment('mi_coins_balance', $pointsEarned);

            DB::commit();

            return redirect()->route('admin.ventas.index')
                ->with('success', 'Venta registrada correctamente');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Error al procesar la venta: ' . $e->getMessage()]);
        }
    }

    public function show(Sale $sale)
    {
        $sale->load(['user', 'product']);
        return Inertia::render('Ventas/Show', ['sale' => $sale]);
    }

    public function edit(Sale $sale)
    {
        $sale->load(['user', 'product']);
        $products = Product::all();
        $users = User::all();

        return Inertia::render('Ventas/Edit', [
            'sale' => $sale,
            'products' => $products,
            'users' => $users
        ]);
    }

    public function update(Request $request, Sale $sale)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'total_amount' => 'required|numeric|min:0',
            'points_earned' => 'required|integer|min:0',
        ]);

        $sale->update($data);

        return redirect()->route('admin.ventas.index')
            ->with('success', 'Venta actualizada correctamente');
    }

    public function destroy(Sale $sale)
    {
        // Iniciar transacción para revertir la venta
        DB::beginTransaction();

        try {
            // Restaurar stock del producto (asumiendo cantidad 1 por defecto)
            $product = $sale->product;
            $product->increment('stock', 1);

            // Restar puntos del usuario
            $user = $sale->user;
            $user->decrement('mi_coins_balance', $sale->points_earned);

            // Eliminar la venta
            $sale->delete();

            DB::commit();

            return redirect()->route('admin.ventas.index')
                ->with('success', 'Venta eliminada correctamente');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Error al eliminar la venta: ' . $e->getMessage()]);
        }
    }

    /**
     * Obtener estadísticas de ventas
     */
    public function statistics()
    {
        $totalSales = Sale::count();
        $totalRevenue = Sale::sum('total_amount');
        $totalPointsEarned = Sale::sum('points_earned');
        
        // Ventas por mes (últimos 6 meses)
        $monthlySales = Sale::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, COUNT(*) as count, SUM(total_amount) as revenue')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month', 'year')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return Inertia::render('Ventas/Statistics', [
            'totalSales' => $totalSales,
            'totalRevenue' => $totalRevenue,
            'totalPointsEarned' => $totalPointsEarned,
            'monthlySales' => $monthlySales
        ]);
    }
}
