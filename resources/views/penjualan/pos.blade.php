@extends('layouts.app')

@section('title', 'POS')

@section('content')

@if(session('errors'))
    <div class="alert alert-danger">
        {{ session('errors') }}
    </div>
@endif

<h4 class="mb-3">
    {{ $mode === 'edit' ? 'Edit Transaksi' : 'Transaksi Baru' }}
</h4>

<div class="row">

    {{-- ================= PRODUK ================= --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-body" style="max-height:70vh; overflow:auto">

                <form method="GET" class="mb-3">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           class="form-control"
                           placeholder="Cari produk"
                           onkeyup="this.form.submit()">
                </form>

                @foreach($products as $product)
                    <form method="POST"
                          action="{{ route('itempenjualan.store') }}"
                          class="row mb-2">
                        @csrf

                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="col-7">
                            <button type="submit"
                                    class="btn btn-outline-primary w-100 text-start"
                                    {{ $sale->status === 'COMPLETED' ? 'disabled' : '' }}>
                                <strong>{{ $product->nama }}</strong><br>
                                <small>Rp {{ number_format($product->harga_jual) }}</small>
                            </button>
                        </div>

                        <div class="col-3">
                            <input type="number"
                                   name="quantity"
                                   value="1"
                                   min="1"
                                   class="form-control"
                                   {{ $sale->status === 'COMPLETED' ? 'readonly' : '' }}>
                        </div>

                        <div class="col-2">
                            <button class="btn btn-primary w-100"
                                    {{ $sale->status === 'COMPLETED' ? 'disabled' : '' }}>
                                +
                            </button>
                        </div>
                    </form>
                @endforeach

            </div>
        </div>
    </div>

    {{-- ================= KERANJANG ================= --}}
    <div class="col-md-6">
        <div class="card">
            <table class="table table-bordered mb-0">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>{{ $item->produk->nama }}</td>
                            <td>Rp {{ number_format($item->produk->harga_jual) }}</td>
                            <td>{{ $item->kuantitas }}</td>
                            <td>Rp {{ number_format($item->subtotal) }}</td>
                            <td>
                                @can('delete', $item)
                                <form method="POST"
                                      action="{{ route('itempenjualan.destroy', $item->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"
                                            {{ $sale->status === 'COMPLETED' ? 'disabled' : '' }}>
                                        Hapus
                                    </button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Keranjang kosong
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="card-footer">
                <strong>Total: Rp {{ number_format($sale->total_pembayaran) }}</strong>

                {{-- CHECKOUT --}}
                <form method="POST"
                      action="{{ route('penjualan.update', $sale->id) }}"
                      class="mt-2"
                      onsubmit="return confirm('Yakin ingin checkout?')">
                    @csrf
                    @method('PUT')

                    <select name="payment_method"
                            class="form-select mb-2"
                            required
                            {{ $sale->status === 'COMPLETED' ? 'disabled' : '' }}>
                        <option value="">Pilih Pembayaran</option>
                        <option value="CASH">Cash</option>
                        <option value="QRIS">QRIS</option>
                    </select>

                    <button class="btn btn-success w-100"
                            {{ $sale->status === 'COMPLETED' ? 'disabled' : '' }}>
                        Checkout
                    </button>
                </form>
                @can('delete', $sale)
                <form method="POST"
                      action="{{ route('penjualan.destroy', $sale->id) }}"
                      class="mt-2"
                      onsubmit="return confirm('Yakin ingin membatalkan transaksi?')">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-outline-danger w-100"
                            {{ $sale->status === 'COMPLETED' ? 'disabled' : '' }}>
                        Batalkan Transaksi
                    </button>
                </form>
                @endcan
            </div>
        </div>
    </div>

</div>
@endsection
