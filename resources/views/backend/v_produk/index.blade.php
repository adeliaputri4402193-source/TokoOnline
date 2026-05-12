@extends('backend.v_layouts.app')
@section('content')
<div class="row">
    <div class="col-12">
        <a href="{{ route('backend.produk.create') }}">
            <button type="button" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</button>
        </a>
        <div class="card mt-3">
            <div class="card-body">
                <h5 class="card-title">{{ $judul }}</h5>
                <div class="table-responsive">
                    <table id="zero_config" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($index as $row)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ optional($row->kategori)->nama_kategori }}</td>
                                    <td>
                                        @if ($row->status == 1)
                                            <span class="badge badge-success">Publis</span>
                                        @else
                                            <span class="badge badge-secondary">Blok</span>
                                        @endif
                                    </td>
                                    <td>{{ $row->nama_produk }}</td>
                                    <td>Rp. {{ number_format($row->harga, 0, ',', '.') }}</td>
                                    <td>{{ $row->stok }}</td>
                                    <td>
                                        <a href="{{ route('backend.produk.edit', $row->id) }}" title="Ubah Data">
                                            <button type="button" class="btn btn-cyan btn-sm"><i class="far fa-edit"></i> Ubah</button>
                                        </a>
                                        <a href="{{ route('backend.produk.show', $row->id) }}" title="Kelola Foto">
                                            <button type="button" class="btn btn-warning btn-sm"><i class="fas fa-plus"></i> Gambar</button>
                                        </a>

                                        <form method="POST" action="{{ route('backend.produk.destroy', $row->id) }}" style="display: inline-block;">
                                            @method('delete')
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm show_confirm" data-konf-delete="{{ $row->nama_produk }}" title="Hapus Data">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    function loadProduk() {
        $.ajax({
            url: '/api/produk',
            method: 'GET',
            success: function(data) {
                updateTable(data);
            },
            error: function() {
                console.log('Error loading produk');
            }
        });
    }

    function updateTable(produk) {
        var tbody = $('#zero_config tbody');
        tbody.empty();
        produk.forEach(function(row, index) {
            var statusBadge = row.status == 1 ? '<span class="badge badge-success">Publis</span>' : '<span class="badge badge-secondary">Blok</span>';
            var harga = 'Rp. ' + new Intl.NumberFormat('id-ID').format(row.harga);
            var actions = `
                <a href="/backend/produk/${row.id}/edit" title="Ubah Data">
                    <button type="button" class="btn btn-cyan btn-sm"><i class="far fa-edit"></i> Ubah</button>
                </a>
                <a href="/backend/produk/${row.id}" title="Kelola Foto">
                    <button type="button" class="btn btn-warning btn-sm"><i class="fas fa-plus"></i> Gambar</button>
                </a>
                <form method="POST" action="/backend/produk/${row.id}" style="display: inline-block;">
                    <input type="hidden" name="_method" value="DELETE">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <button type="submit" class="btn btn-danger btn-sm show_confirm" data-konf-delete="${row.nama_produk}" title="Hapus Data">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            `;
            var tr = `
                <tr>
                    <td>${index + 1}</td>
                    <td>${row.kategori ? row.kategori.nama_kategori : ''}</td>
                    <td>${statusBadge}</td>
                    <td>${row.nama_produk}</td>
                    <td>${harga}</td>
                    <td>${row.stok}</td>
                    <td>${actions}</td>
                </tr>
            `;
            tbody.append(tr);
        });
    }

    // Load data initially
    loadProduk();

    // Reload every 5 seconds
    setInterval(loadProduk, 5000);
});
</script>
@endsection
