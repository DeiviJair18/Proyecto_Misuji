<?php

namespace App\Http\Controllers;

use App\Models\MiCoinsTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MiCoinsTransactionController extends Controller
{
    public function index()
    {
        $transactions = MiCoinsTransaction::with('user:id,name,email')
            ->latest()
            ->paginate(20);

        return Inertia::render('MiCoins/Transactions/Index', [
            'transactions' => $transactions,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|integer',
            'description' => 'required|string|max:255',
            'transaction_type' => 'required|string|max:50',
        ]);

        $user = User::findOrFail($request->user_id);

        $transaction = MiCoinsTransaction::create([
            'user_id' => $user->id,
            'amount' => $request->amount,
            'description' => $request->description,
            'transaction_type' => $request->transaction_type,
        ]);

        // Update user's MiCoins balance
        $user->mi_coins_balance += $request->amount;
        $user->save();

        return redirect()->route('admin.micoins.index')->with('success', 'Transacción de MiCoins creada con éxito.');
    }

    public function statistics()
    {
        $stats = [
            'totalTransactions' => MiCoinsTransaction::count(),
            'totalPositive' => MiCoinsTransaction::where('amount', '>', 0)->sum('amount'),
            'totalNegative' => abs(MiCoinsTransaction::where('amount', '<', 0)->sum('amount')),
        ];
        
        $stats['netBalance'] = $stats['totalPositive'] - $stats['totalNegative'];

        $transactionsByType = MiCoinsTransaction::selectRaw('transaction_type, count(*) as count, sum(amount) as total_amount')
            ->groupBy('transaction_type')
            ->get();

        $topEarners = User::orderBy('mi_coins_balance', 'desc')->take(5)->get(['name', 'email', 'mi_coins_balance']);
        
        $topSpenders = User::select('users.name', 'users.email', \DB::raw('SUM(mi_coins_transactions.amount) as total_spent'))
            ->join('mi_coins_transactions', 'users.id', '=', 'mi_coins_transactions.user_id')
            ->where('mi_coins_transactions.amount', '<', 0)
            ->groupBy('users.id', 'users.name', 'users.email')
            ->orderBy('total_spent', 'asc')
            ->take(5)
            ->get();

        return Inertia::render('MiCoins/Transactions/Statistics', [
            'stats' => $stats,
            'transactionsByType' => $transactionsByType,
            'topEarners' => $topEarners,
            'topSpenders' => $topSpenders,
        ]);
    }
}
