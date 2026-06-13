<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Product::count();
        $totalUser = User::count();

        $totalTransaksi = Transaction::whereDate('created_at', today())->count();

        $totalPenjualan = Transaction::whereDate('created_at', today())
            ->sum('total');

        $latestTransaction = Transaction::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalProduk',
            'totalUser',
            'totalTransaksi',
            'totalPenjualan',
            'latestTransaction'
        ));
    }
}