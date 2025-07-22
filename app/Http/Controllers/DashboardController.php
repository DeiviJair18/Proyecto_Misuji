<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Sale;
use App\Models\User;
use App\Models\MiCoinsTransaction;
use App\Models\Auction;
use App\Models\Product;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Obtener filtros de fecha
        $filterType = $request->get('filter', 'month'); // 'month', 'day', 'custom'
        $selectedDate = $request->get('date', now()->format('Y-m-d'));
        $selectedMonth = $request->get('month', now()->format('Y-m'));
        
        // Calcular fechas según el filtro
        $startDate = null;
        $endDate = null;
        $compareStartDate = null;
        $compareEndDate = null;
        
        switch ($filterType) {
            case 'day':
                $startDate = Carbon::parse($selectedDate)->startOfDay();
                $endDate = Carbon::parse($selectedDate)->endOfDay();
                $compareStartDate = Carbon::parse($selectedDate)->subDay()->startOfDay();
                $compareEndDate = Carbon::parse($selectedDate)->subDay()->endOfDay();
                break;
            case 'month':
                $startDate = Carbon::parse($selectedMonth . '-01')->startOfMonth();
                $endDate = Carbon::parse($selectedMonth . '-01')->endOfMonth();
                $compareStartDate = Carbon::parse($selectedMonth . '-01')->subMonth()->startOfMonth();
                $compareEndDate = Carbon::parse($selectedMonth . '-01')->subMonth()->endOfMonth();
                break;
            case 'custom':
                $startDate = Carbon::parse($request->get('start_date', now()->startOfMonth()));
                $endDate = Carbon::parse($request->get('end_date', now()->endOfMonth()));
                $daysDiff = $startDate->diffInDays($endDate);
                $compareStartDate = $startDate->copy()->subDays($daysDiff + 1);
                $compareEndDate = $startDate->copy()->subDay();
                break;
        }

        // 1. Ventas Totales
        $salesCurrent = Sale::whereBetween('created_at', [$startDate, $endDate])->sum('total_amount');
        $salesPrevious = Sale::whereBetween('created_at', [$compareStartDate, $compareEndDate])->sum('total_amount');
        $salesPercentageChange = $salesPrevious > 0 ? (($salesCurrent - $salesPrevious) / $salesPrevious) * 100 : ($salesCurrent > 0 ? 100 : 0);

        // 2. Nuevos Usuarios
        $usersCurrent = User::whereBetween('created_at', [$startDate, $endDate])->count();
        $usersPrevious = User::whereBetween('created_at', [$compareStartDate, $compareEndDate])->count();
        $usersPercentageChange = $usersPrevious > 0 ? (($usersCurrent - $usersPrevious) / $usersPrevious) * 100 : ($usersCurrent > 0 ? 100 : 0);

        // 3. MiCoins Activos
        $totalMiCoins = User::sum('mi_coins_balance');
        $miCoinsGainedCurrent = MiCoinsTransaction::whereBetween('created_at', [$startDate, $endDate])->where('amount', '>', 0)->sum('amount');
        $miCoinsGainedPrevious = MiCoinsTransaction::whereBetween('created_at', [$compareStartDate, $compareEndDate])->where('amount', '>', 0)->sum('amount');
        $miCoinsPercentageChange = $miCoinsGainedPrevious > 0 ? (($miCoinsGainedCurrent - $miCoinsGainedPrevious) / $miCoinsGainedPrevious) * 100 : ($miCoinsGainedCurrent > 0 ? 100 : 0);

        // 4. Subastas Activas
        $activeAuctionsCount = Auction::where('status', 'active')->count();
        $auctionsCreatedCurrent = Auction::whereBetween('created_at', [$startDate, $endDate])->count();
        $auctionsCreatedPrevious = Auction::whereBetween('created_at', [$compareStartDate, $compareEndDate])->count();
        $auctionsChange = $auctionsCreatedCurrent - $auctionsCreatedPrevious;
        
        $stats = [
            'totalSales' => [
                'value' => $salesCurrent,
                'percentageChange' => $salesPercentageChange,
            ],
            'newUsers' => [
                'value' => $usersCurrent,
                'percentageChange' => $usersPercentageChange,
            ],
            'activeMiCoins' => [
                'value' => $totalMiCoins,
                'percentageChange' => $miCoinsPercentageChange,
            ],
            'activeAuctions' => [
                'value' => $activeAuctionsCount,
                'change' => $auctionsChange,
            ],
        ];

        // Productos recientes
        $recentProducts = Product::orderBy('created_at', 'desc')->take(5)->get();
        
        // Subastas activas
        $activeAuctions = Auction::with('product')
                                ->where('status', 'active')
                                ->orderBy('end_date', 'asc')
                                ->take(5)
                                ->get();

        // Datos para gráficos
        $productsForChart = Product::select('name', 'price', 'stock')->orderBy('created_at', 'desc')->take(5)->get();
        
        return Inertia::render('Dashboard/Index', [
            'stats' => $stats,
            'products' => $recentProducts,
            'auctions' => $activeAuctions,
            'productsForChart' => $productsForChart,
            'filters' => [
                'filterType' => $filterType,
                'selectedDate' => $selectedDate,
                'selectedMonth' => $selectedMonth,
                'startDate' => $startDate->format('Y-m-d'),
                'endDate' => $endDate->format('Y-m-d'),
                'periodLabel' => $this->getPeriodLabel($filterType, $startDate, $endDate),
            ],
        ]);
    }

    private function getPeriodLabel($filterType, $startDate, $endDate)
    {
        switch ($filterType) {
            case 'day':
                return $startDate->format('d/m/Y');
            case 'month':
                return $startDate->format('F Y');
            case 'custom':
                return $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y');
            default:
                return 'Período actual';
        }
    }
} 