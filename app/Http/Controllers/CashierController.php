<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class CashierController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get();

        $cart = session()->get('cart', []);

        $total = array_sum(array_column($cart, 'subtotal'));

        return view('cashier.index', compact('products', 'cart', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);
        $qty = (int) $request->qty;

        $cart = session()->get('cart', []);
        $id = $product->id;

        $currentQty = $cart[$id]['qty'] ?? 0;
        $newQty = $currentQty + $qty;

        if ($newQty > $product->stock) {
            return back()->with('error', 'Stok tidak cukup. Sisa: ' . $product->stock);
        }

        $cart[$id] = [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'qty' => $newQty,
            'subtotal' => $newQty * $product->price
        ];

        session()->put('cart', $cart);

        return redirect()->route('cashier.index');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back();
    }

    public function pay(Request $request)
    {
        $cart = session()->get('cart', []);

        if (!$cart) {
            return back()->with('error', 'Cart kosong');
        }

        $total = array_sum(array_column($cart, 'subtotal'));
        $cash = $request->cash;

        if ($cash < $total) {
            return back()->with('error', 'Uang tidak cukup');
        }

        try {

            $trx = DB::transaction(function () use ($cart, $total, $cash) {

                $trx = Transaction::create([
                    'total' => $total,
                    'cash' => $cash,
                    'change' => $cash - $total
                ]);

                foreach ($cart as $item) {

                    TransactionItem::create([
                        'transaction_id' => $trx->id,
                        'product_id' => $item['id'],
                        'price' => $item['price'],
                        'qty' => $item['qty'],
                        'subtotal' => $item['subtotal']
                    ]);

                    Product::where('id', $item['id'])
                        ->decrement('stock', $item['qty']);
                }

                return $trx;
            });

            session()->forget('cart');

            return response()->json([
                'success' => true,
                'redirect' => route('cashier.receipt', $trx->id)
            ]);

        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }

    public function receipt($id)
    {
        $trx = Transaction::with('items.product')->findOrFail($id);

        return view('cashier.receipt', compact('trx'));
    }

    public function history()
    {
        $transactions = Transaction::latest()->get();

        return view('transactions.history', compact('transactions'));
    }

    public function detail($id)
    {
        $trx = Transaction::with('items.product')->findOrFail($id);

        return view('transactions.detail', compact('trx'));
    }

    public function dashboard()
    {
        $today = Transaction::whereDate('created_at', now())->get();

        $totalPenjualan = $today->sum('total');
        $totalTransaksi = $today->count();

        $produkTerlaris = \DB::table('transaction_items')
            ->select('product_id', \DB::raw('SUM(qty) as total_qty'))
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $products = Product::all()->keyBy('id');

        $penjualanHarian = Transaction::selectRaw('DATE(created_at) as tanggal, SUM(total) as total')
            ->whereMonth('created_at', now()->month)
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        return view('dashboard.index', compact(
            'totalPenjualan',
            'totalTransaksi',
            'produkTerlaris',
            'products',
            'penjualanHarian'
        ));
    }

    public function reportPdf(Request $request)
    {
        $query = Transaction::query();

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $transactions = $query->latest()->get();
        $total = $transactions->sum('total');

        $pdf = Pdf::loadView('report.pdf', compact('transactions', 'total'));

        return $pdf->download('laporan-penjualan.pdf');
    }

    public function report(Request $request)
    {
        $query = Transaction::query();

        // kalau user isi tanggal
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $transactions = $query->latest()->get();

        $total = $transactions->sum('total');

        return view('report.index', compact('transactions', 'total'));
    }

    public function findProduct(Request $request)
    {
        $product = Product::where('barcode', $request->barcode)->first();

        if (!$product) {
            return response()->json([
                'success' => false
            ]);
        }

        return response()->json([
            'success' => true,
            'product' => $product
        ]);
    }
}