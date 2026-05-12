@extends('layouts.app')

@section('title', 'CRUD Produk Realtime - Toko Online')

@section('content')
    <style>
        .container {
            max-width: 1120px;
        }

        .card {
            padding: 24px;
        }

        .grid {
            display: grid;
            grid-template-columns: 330px 1fr;
            gap: 16px;
        }

        .panel {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 16px;
            background: #ffffff;
        }

        .panel h2 {
            margin: 0 0 14px;
            font-size: 18px;
        }

        textarea {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            padding: 11px 12px;
            font-size: 15px;
            margin-bottom: 14px;
            outline: none;
            min-height: 90px;
            resize: vertical;
        }

        textarea:focus {
            border-color: #0f766e;
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.15);
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .actions .btn {
            width: auto;
            flex: 1;
        }

        .btn-secondary {
            background: #374151;
        }

        .btn-secondary:hover {
            background: #1f2937;
        }

        .toolbar {
            display: flex;
            gap: 10px;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            min-width: 620px;
            font-size: 14px;
        }

        th,
        td {
            padding: 10px 12px;
            border-bottom: 1px solid #eef2f7;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f8fafc;
            font-weight: 700;
            color: #334155;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .row-actions {
            display: flex;
            gap: 8px;
        }

        .mini-btn {
            border: none;
            border-radius: 8px;
            padding: 7px 10px;
            font-size: 12px;
            cursor: pointer;
            font-weight: 700;
        }

        .mini-edit {
            background: #e0f2fe;
            color: #075985;
        }

        .mini-delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        .meta {
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 0;
        }

        @media (max-width: 860px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <h1>CRUD Produk Realtime</h1>
    <p class="meta">Data tersimpan ke MySQL dan langsung terlihat di phpMyAdmin / DB Client Extension.</p>

    <div class="toolbar">
        <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
        <span class="meta">Sinkron otomatis setiap 5 detik</span>
    </div>

    <div id="alert-box"></div>

    <div class="grid">
        <div class="panel">
            <h2 id="form-title">Tambah Produk</h2>

            <form id="product-form">
                @csrf
                <label for="name">Nama Produk</label>
                <input id="name" type="text" name="name" required>

                <label for="price">Harga</label>
                <input id="price" type="number" name="price" min="0" step="0.01" required>

                <label for="stock">Stok</label>
                <input id="stock" type="number" name="stock" min="0" step="1" required>

                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" placeholder="Opsional"></textarea>

                <div class="actions">
                    <button type="submit" class="btn" id="submit-btn">Simpan</button>
                    <button type="button" class="btn btn-secondary" id="cancel-btn" style="display: none;">Batal</button>
                </div>
            </form>
        </div>

        <div class="panel">
            <h2>Daftar Produk</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody id="products-body">
                    <tr>
                        <td colspan="6">Memuat data...</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const csrfToken = '{{ csrf_token() }}';
        const baseUrl = '{{ url('/produk') }}';
        const listUrl = '{{ route('products.list') }}';
        const storeUrl = '{{ route('products.store') }}';

        const form = document.getElementById('product-form');
        const productsBody = document.getElementById('products-body');
        const alertBox = document.getElementById('alert-box');
        const cancelBtn = document.getElementById('cancel-btn');
        const formTitle = document.getElementById('form-title');
        const submitBtn = document.getElementById('submit-btn');
        const fieldName = document.getElementById('name');
        const fieldPrice = document.getElementById('price');
        const fieldStock = document.getElementById('stock');
        const fieldDescription = document.getElementById('description');

        let editingId = null;

        function setAlert(message, type = 'success') {
            const cls = type === 'success' ? 'alert-success' : 'alert-danger';
            alertBox.innerHTML = `<div class="alert ${cls}">${message}</div>`;
        }

        function clearAlert() {
            alertBox.innerHTML = '';
        }

        function formatRupiah(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(Number(value || 0));
        }

        function escapeHtml(value) {
            return String(value ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        function resetForm() {
            form.reset();
            editingId = null;
            formTitle.textContent = 'Tambah Produk';
            submitBtn.textContent = 'Simpan';
            cancelBtn.style.display = 'none';
        }

        function getErrorMessage(payload, fallback) {
            if (payload && payload.errors) {
                const all = Object.values(payload.errors).flat();
                if (all.length) {
                    return all.join('<br>');
                }
            }

            return (payload && payload.message) ? payload.message : fallback;
        }

        async function fetchProducts(showLoading = false) {
            if (showLoading) {
                productsBody.innerHTML = '<tr><td colspan="6">Memuat data...</td></tr>';
            }

            try {
                const response = await fetch(listUrl, {
                    headers: {Accept: 'application/json'}
                });
                const products = await response.json();

                if (!Array.isArray(products) || products.length === 0) {
                    productsBody.innerHTML = '<tr><td colspan="6">Belum ada data produk.</td></tr>';
                    return;
                }

                productsBody.innerHTML = products.map((product) => `
                    <tr>
                        <td>${product.id}</td>
                        <td>${escapeHtml(product.name)}</td>
                        <td>${formatRupiah(product.price)}</td>
                        <td>${product.stock}</td>
                        <td>${product.description ? escapeHtml(product.description) : '-'}</td>
                        <td>
                            <div class="row-actions">
                                <button class="mini-btn mini-edit" data-action="edit" data-id="${product.id}">Edit</button>
                                <button class="mini-btn mini-delete" data-action="delete" data-id="${product.id}">Hapus</button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            } catch (error) {
                productsBody.innerHTML = '<tr><td colspan="6">Gagal memuat data.</td></tr>';
            }
        }

        async function submitForm(event) {
            event.preventDefault();
            clearAlert();

            const formData = new FormData(form);
            let url = storeUrl;

            if (editingId) {
                formData.append('_method', 'PUT');
                url = `${baseUrl}/${editingId}`;
            }

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        Accept: 'application/json'
                    },
                    body: formData
                });

                const payload = await response.json().catch(() => ({}));

                if (!response.ok) {
                    setAlert(getErrorMessage(payload, 'Terjadi kesalahan saat menyimpan data.'), 'error');
                    return;
                }

                setAlert(payload.message || 'Data berhasil disimpan.');
                resetForm();
                await fetchProducts();
            } catch (error) {
                setAlert('Tidak bisa terhubung ke server.', 'error');
            }
        }

        async function editProduct(id) {
            clearAlert();

            try {
                const response = await fetch(`${baseUrl}/${id}`, {
                    headers: {Accept: 'application/json'}
                });
                const product = await response.json();

                if (!response.ok) {
                    setAlert(product.message || 'Data produk tidak ditemukan.', 'error');
                    return;
                }

                editingId = product.id;
                fieldName.value = product.name;
                fieldPrice.value = product.price;
                fieldStock.value = product.stock;
                fieldDescription.value = product.description ?? '';
                formTitle.textContent = `Edit Produk #${product.id}`;
                submitBtn.textContent = 'Update';
                cancelBtn.style.display = 'inline-block';
                window.scrollTo({top: 0, behavior: 'smooth'});
            } catch (error) {
                setAlert('Gagal mengambil detail produk.', 'error');
            }
        }

        async function deleteProduct(id) {
            const isConfirmed = confirm('Yakin ingin menghapus produk ini?');
            if (!isConfirmed) {
                return;
            }

            clearAlert();

            const formData = new FormData();
            formData.append('_method', 'DELETE');

            try {
                const response = await fetch(`${baseUrl}/${id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        Accept: 'application/json'
                    },
                    body: formData
                });
                const payload = await response.json().catch(() => ({}));

                if (!response.ok) {
                    setAlert(payload.message || 'Gagal menghapus data.', 'error');
                    return;
                }

                if (editingId === Number(id)) {
                    resetForm();
                }

                setAlert(payload.message || 'Produk berhasil dihapus.');
                await fetchProducts();
            } catch (error) {
                setAlert('Tidak bisa terhubung ke server.', 'error');
            }
        }

        productsBody.addEventListener('click', (event) => {
            const target = event.target;
            const action = target.getAttribute('data-action');
            const id = target.getAttribute('data-id');

            if (!action || !id) {
                return;
            }

            if (action === 'edit') {
                editProduct(id);
            }

            if (action === 'delete') {
                deleteProduct(id);
            }
        });

        form.addEventListener('submit', submitForm);
        cancelBtn.addEventListener('click', resetForm);

        fetchProducts(true);
        setInterval(fetchProducts, 5000);
    </script>
@endsection
