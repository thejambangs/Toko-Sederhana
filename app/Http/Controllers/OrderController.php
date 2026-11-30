<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer', 'product'])->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::orderBy('nama_pelanggan')->get();
        $products = Product::where('stok', '>', 0)->orderBy('nama_produk')->get();

        return view('orders.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id'   => 'required|exists:customers,id',
            'product_id'    => 'required|exists:products,id',
            'jumlah'        => 'required|integer|min:1',
            'tanggal_pesan' => 'required|date',
            'status'        => 'required|in:Pending,Diproses,Selesai,Dibatalkan',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($validated['jumlah'] > $product->stok) {
            return back()
                ->withInput()
                ->withErrors(['jumlah' => 'Stok produk tidak mencukupi. Sisa stok saat ini: ' . $product->stok]);
        }

        $validated['total_harga'] = $product->harga * $validated['jumlah'];

        Order::create($validated);

        // Kurangi stok produk sesuai jumlah pesanan
        $product->decrement('stok', $validated['jumlah']);

        return redirect()->route('orders.index')
            ->with('success', 'Data pesanan berhasil ditambahkan dan stok produk telah diperbarui.');
    }

    public function show(Order $order)
    {
        return redirect()->route('orders.index');
    }

    public function edit(Order $order)
    {
        $customers = Customer::orderBy('nama_pelanggan')->get();
        $products = Product::orderBy('nama_produk')->get();

        return view('orders.edit', compact('order', 'customers', 'products'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customer_id'   => 'required|exists:customers,id',
            'product_id'    => 'required|exists:products,id',
            'jumlah'        => 'required|integer|min:1',
            'tanggal_pesan' => 'required|date',
            'status'        => 'required|in:Pending,Diproses,Selesai,Dibatalkan',
        ]);

        // Kembalikan stok produk lama terlebih dahulu sebelum menghitung ulang
        $oldProduct = Product::findOrFail($order->product_id);
        $oldProduct->increment('stok', $order->jumlah);

        $newProduct = Product::findOrFail($validated['product_id']);

        if ($validated['jumlah'] > $newProduct->stok) {
            // Batalkan pengembalian stok jika stok baru ternyata tidak cukup
            $oldProduct->decrement('stok', $order->jumlah);

            return back()
                ->withInput()
                ->withErrors(['jumlah' => 'Stok produk tidak mencukupi. Sisa stok tersedia: ' . $newProduct->stok]);
        }

        $validated['total_harga'] = $newProduct->harga * $validated['jumlah'];

        $order->update($validated);
        $newProduct->decrement('stok', $validated['jumlah']);

        return redirect()->route('orders.index')
            ->with('success', 'Data pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order)
    {
        // Kembalikan stok produk saat pesanan dihapus
        if ($order->product) {
            $order->product->increment('stok', $order->jumlah);
        }

        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Data pesanan berhasil dihapus dan stok produk telah dikembalikan.');
    }
}