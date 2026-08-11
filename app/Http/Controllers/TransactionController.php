<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function index(): View
    {
        $transactions = Transaction::with(['details.product'])->latest()->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create(): View
    {
        $products = Product::all();
        return view('transactions.create', compact('products'));
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $totalPrice = 0;
            $transactionData = [];

            foreach ($request->items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                if ($product->stock < $item['qty']) {
                    throw new \Exception("Stok produk '{$product->name}' tidak mencukupi.");
                }

                $subtotal = $product->price * $item['qty'];
                $totalPrice += $subtotal;

                $transactionData[] = [
                    'product' => $product,
                    'qty' => $item['qty'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            $transaction = Transaction::create([
                'invoice_number' => 'INV-' . strtoupper(Str::random(8)),
                'total_price' => $totalPrice,
            ]);

            foreach ($transactionData as $data) {
                $transaction->details()->create([
                    'product_id' => $data['product']->id,
                    'qty' => $data['qty'],
                    'price' => $data['price'],
                    'subtotal' => $data['subtotal'],
                ]);

                $data['product']->decrement('stock', $data['qty']);
            }
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        DB::transaction(function () use ($transaction) {
            foreach ($transaction->details as $detail) {
                $detail->product?->increment('stock', $detail->qty);
            }

            $transaction->delete();
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus dan stok dikembalikan.');
    }
}