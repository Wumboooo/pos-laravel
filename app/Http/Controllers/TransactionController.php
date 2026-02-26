<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * HALAMAN KASIR (POS)
     */
    public function create()
    {
        $categories = Category::with(['products' => function ($query) {
            $query->orderBy('name', 'asc');
        }])
        ->orderBy('categories.id', 'asc') // urutkan kategori berdasarkan sort_order
        ->orderBy('name', 'asc')
        ->get();

        return view('pos.index', compact('categories'));
    }

    /**
     * SIMPAN TRANSAKSI
     */
    public function store(Request $request)
    {
        // 1. Ubah validasi: customer_id tidak lagi required karena kita pakai input nama/phone
        $request->validate([
            'first_name' => 'required|string|max:100',
            'phone'      => 'required|string|max:20',
            'items'      => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                
                // 2. LOGIKA CUSTOMER BARU/LAMA (Upsert)
                // Sistem akan mencari berdasarkan phone. Jika ketemu, update namanya. Jika tidak, buat baru.
                $customer = Customer::updateOrCreate(
                    ['phone' => $request->phone], // Kunci pencarian
                    [
                        'name' => $request->first_name . ' ' . ($request->last_name ?? ''),
                    ]
                );

                // 3. Simpan Transaksi menggunakan ID customer yang baru didapat/dibuat
                $transaction = Transaction::create([
                    'customer_id' => $customer->id,
                    'total' => 0,
                    'transaction_date' => now(),
                ]);

                $total = 0;
                foreach ($request->items as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                    if ($product->stock < $item['quantity']) {
                        throw new \Exception("Stok {$product->name} tidak cukup!");
                    }

                    $subtotal = $product->price * $item['quantity'];

                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'product_id'     => $product->id,
                        'quantity'       => $item['quantity'],
                        'price'          => $product->price,
                        'subtotal'       => $subtotal,
                    ]);

                    $product->decrement('stock', $item['quantity']);
                    $total += $subtotal;
                }

                $transaction->update(['total' => $total]);
            });

        } catch (\Exception $e) {
            return back()->withErrors($e->getMessage());
        }

        return redirect()->route('transactions.history')
            ->with('success', 'Transaksi berhasil disimpan');
    }


    /**
     * RIWAYAT TRANSAKSI
     */
    public function index()
    {
        return view('transactions.history', [
            'transactions' => Transaction::latest()->get()
        ]);
    }

    /**
     * DETAIL TRANSAKSI
     */
    public function show(Transaction $transaction)
    {
        $transaction->load('details.product');
        return view('transactions.show', compact('transaction'));
    }

}
