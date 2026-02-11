@extends('layouts.app')

@section('title', 'Data Penjualan')

@section('content')

<div class="container">

    <h4 class="mb-3">Data Penjualan</h4>

    <a href="{{ route('penjualan.create') }}" class="btn btn-primary mb-3">
        + Transaksi Baru
    </a>

    <div class="card">
        <div class="card-body p-0">

            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">#</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($sales as $sale)
                        <tr>
                            <td>{{ $loop->iteration + ($sales->currentPage() - 1) * $sales->perPage() }}</td>

                            <td>
                                {{ $sale->created_at->format('d-m-Y H:i') }}
                            </td>

                            <td>
                                {{ $sale->user->name ?? '-' }}
                            </td>

                            <td>
                                Rp {{ number_format($sale->total_pembayaran) }}
                            </td>

                            <td>
                                {{ $sale->metode_pembayaran ?? '-' }}
                            </td>

                            <td>
                                {{ $sale->status }}
                            </td>

                            <td>
                                <a href="{{ route('penjualan.show', $sale->id) }}"
                                   class="btn btn-primary btn-sm">
                                    Detail
                                </a>
                                @can('view', $sale)
                                ||
                                <a href="{{ route('penjualan.edit', $sale->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                                @endcan
                                @can('delete', $sale)
                                ||
                                <form action="{{ route('penjualan.destroy', $sale->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin hapus transaksi?')">
                                        Hapus
                                    </button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Data tidak ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

    <div class="mt-3">
        {{ $sales->links() }}
    </div>

</div>

@endsection
