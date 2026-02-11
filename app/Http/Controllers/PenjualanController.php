<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $sales = Penjualan::with('user')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('penjualan.index', compact('sales'));
    }

    public function create(Request $request)
    {
        $sale = Penjualan::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'status'  => 'OPEN',
            ],
            [
                'total_pembayaran'  => 0,
                'payment_method' => 'null',
            ]
        );

        $products = Produk::when($request->search, function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            })
            ->orderBy('nama')
            ->get();

        $items = $sale->itemPenjualan()->with('produk')->get();
        $mode  = 'create';

        return view('penjualan.pos', compact(
            'sale',
            'products',
            'items',
            'mode'
        ));
    }

    /**
     * ⬅️ INI WAJIB ADA (BIAR TIDAK ERROR PUTIH)
     */
    public function store(Request $request)
    {
        return redirect()->route('penjualan.create');
    }

    public function edit(Penjualan $penjualan)
    {
        if ($penjualan->status === 'COMPLETED') {
            abort(403);
        }

        $sale     = $penjualan;
        $products = Produk::orderBy('nama')->get();
        $items    = $sale->itemPenjualan()->with('produk')->get();
        $mode     = 'edit';

        return view('penjualan.pos', compact(
            'sale',
            'products',
            'items',
            'mode'
        ));
    }

    public function update(Request $request, Penjualan $penjualan)
    {
        $request->validate([
            'payment_method' => 'required|in:CASH,QRIS',
        ]);

        if ($penjualan->status !== 'OPEN') {
            return back()->with('errors', 'Transaksi sudah selesai');
        }

        if ($penjualan->itemPenjualan()->count() === 0) {
            return back()->with('errors', 'Keranjang masih kosong');
        }

        DB::transaction(function () use ($penjualan, $request) {
            $total = $penjualan->itemPenjualan()->sum('subtotal');

            $penjualan->update([
                'payment_method' => $request->payment_method,
                'total_pembayaran'  => $total,
                'status'            => 'COMPLETED',
            ]);
        });

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Transaksi berhasil');
    }

    public function destroy(Penjualan $penjualan)
    {
        $this->authorize('delete', $penjualan);

        if ($penjualan->status !== 'OPEN') {
            return back()->with('errors', 'Transaksi tidak bisa dibatalkan');
        }

        DB::transaction(function () use ($penjualan) {
            foreach ($penjualan->itemPenjualan as $item) {
                $item->produk->increment('stok', $item->kuantitas);
            }

            $penjualan->itemPenjualan()->delete();
            $penjualan->delete();
        });

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Transaksi dibatalkan');
    }
}
