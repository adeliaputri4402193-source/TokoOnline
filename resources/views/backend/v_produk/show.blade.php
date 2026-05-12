@extends('backend.v_layouts.app')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">{{ $judul }}</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kategori</label>
                                <select name="kategori_id" class="form-control" disabled>
                                    <option value="" selected>- Pilih Kategori -</option>
                                    @foreach ($kategori as $row)
                                        <option value="{{ $row->id }}" {{ old('kategori_id', $show->kategori_id) == $row->id ? 'selected' : '' }}>
                                            {{ $row->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Nama Produk</label>
                                <input type="text" name="nama_produk" value="{{ old('nama_produk', $show->nama_produk) }}" class="form-control" disabled>
                            </div>

                            <div class="form-group">
                                <label>Detail</label>
                                <textarea name="detail" class="form-control" id="ckeditor" disabled>{{ old('detail', $show->detail) }}</textarea>
                            </div>

                            <div class="form-group">
                                <label>Foto Utama</label><br>
                                <img src="{{ asset('storage/img-produk/' . $show->foto) }}" class="foto-preview" width="100%">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label>Foto Tambahan</label>
                            <div class="row mb-3">
                                @forelse($show->fotoProduk as $gambar)
                                    <div class="col-md-8 mb-2">
                                        <img src="{{ asset('storage/img-produk/' . $gambar->foto) }}" width="100%">
                                    </div>
                                    <div class="col-md-4 mb-2">
                                        <form action="{{ route('backend.foto_produk.destroy', $gambar->id) }}" method="post">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus foto ini?')">Hapus</button>
                                        </form>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <p class="text-muted">Belum ada foto tambahan.</p>
                                    </div>
                                @endforelse
                            </div>

                            <form action="{{ route('backend.foto_produk.store') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="produk_id" value="{{ $show->id }}">
                                <div class="form-group">
                                    <label>Tambah Foto</label>
                                    <input type="file" name="foto_produk[]" class="form-control @error('foto_produk') is-invalid @enderror" multiple>
                                    @error('foto_produk')
                                        <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                                    @enderror
                                    @error('foto_produk.*')
                                        <span class="invalid-feedback alert-danger d-block" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-success">Simpan Foto</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="border-top">
                    <div class="card-body">
                        <a href="{{ route('backend.produk.index') }}">
                            <button type="button" class="btn btn-secondary">Kembali</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
