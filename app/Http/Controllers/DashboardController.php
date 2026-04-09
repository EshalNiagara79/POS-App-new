<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $stats = [
            'categories' => Category::count(),
            'products' => Product::count(),
            'customers' => Customer::count(),
            'transactions' => Transaction::count(),
            'lowStock' => Product::whereColumn('stock', '<=', 'reorder_level')->count(),
        ];

        $recentTransactions = Transaction::with(['customer', 'user'])
            ->latest('created_at')
            ->take(5)
            ->get();

        $roleLabel = match ($user->role) {
            'admin' => 'Admin',
            'manager' => 'Manager',
            'cashier' => 'Kasir',
            'staff' => 'Staff',
            default => 'Pengguna',
        };

        return view('dashboard', compact('user', 'roleLabel', 'stats', 'recentTransactions'));
    }
}
