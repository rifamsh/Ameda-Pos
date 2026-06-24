@extends('layouts.app')

@section('title', 'Produk - AMEDA POS')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Produk</h2>
            <p class="text-gray-500 text-sm">Kelola data produk</p>
        </div>
        @if(auth()->user()->isAdmin())
        <button onclick="openModal()" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Produk
        </button>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="p-4 border-b border-gray-200">
            <input type="text" id="search" placeholder="Cari nama atau barcode..."
                class="w-full max-w-md px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                onkeyup="loadData(this.value)">
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-600">
                        <th class="text-left px-4 py-3 font-medium">Barcode</th>
                        <th class="text-left px-4 py-3 font-medium">Nama Produk</th>
                        <th class="text-left px-4 py-3 font-medium">Kategori</th>
                        <th class="text-right px-4 py-3 font-medium">Stok</th>
                        <th class="text-right px-4 py-3 font-medium">Harga Eceran</th>
                        @if(auth()->user()->isAdmin())
                        <th class="text-center px-4 py-3 font-medium">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody id="table-body" class="divide-y divide-gray-100">
                </tbody>
            </table>
        </div>
        <div id="loading" class="text-center py-8 text-gray-400 hidden">Memuat data...</div>
    </div>
</div>

<div id="modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-800" id="modal-title">Tambah Produk</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="product-form" class="space-y-4">
            <input type="hidden" id="product-id">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                <select id="category_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                <input type="text" id="name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Barcode</label>
                <div class="flex gap-2">
                    <input type="text" id="barcode" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <button type="button" onclick="generateBarcode()" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 whitespace-nowrap">Generate</button>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                    <input type="number" id="stock" required min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Eceran</label>
                    <input type="number" id="price_retail" required min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
            <div class="flex gap-2 pt-2">
                <button type="button" onclick="closeModal()" class="flex-1 py-2.5 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
let editingId = null;

function loadData(search = '') {
    const tbody = document.getElementById('table-body');
    const loading = document.getElementById('loading');
    loading.classList.remove('hidden');
    tbody.innerHTML = '';

    fetch(`/products/data?search=${encodeURIComponent(search)}`)
        .then(r => r.json())
        .then(res => {
            loading.classList.add('hidden');
            if (res.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="text-center py-8 text-gray-400">Tidak ada data</td></tr>';
                return;
            }
            res.data.forEach(p => {
                const isAdmin = {{ auth()->user()->isAdmin() ? 'true' : 'false' }};
                let actions = '';
                if (isAdmin) {
                    actions = `<td class="text-center px-4 py-3">
                        <button onclick="editProduct('${p.id}')" class="text-blue-600 hover:text-blue-800 mr-2">Edit</button>
                        <a href="/products/${p.id}/barcode" target="_blank" class="text-green-600 hover:text-green-800 mr-2">Cetak Barcode</a>
                        <button onclick="deleteProduct('${p.id}')" class="text-red-600 hover:text-red-800">Hapus</button>
                    </td>`;
                }
                const row = `<tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-600">${p.barcode || '-'}</td>
                    <td class="px-4 py-3 font-medium text-gray-800">${p.name}</td>
                    <td class="px-4 py-3 text-gray-600">${p.category?.name || '-'}</td>
                    <td class="px-4 py-3 text-right ${p.stock <= 5 ? 'text-red-600 font-semibold' : 'text-gray-600'}">${p.stock}</td>
                    <td class="px-4 py-3 text-right text-gray-800">Rp ${formatPrice(p.price_retail)}</td>
                    ${actions}
                </tr>`;
                tbody.innerHTML += row;
            });
        });
}

function openModal() {
    editingId = null;
    document.getElementById('modal-title').textContent = 'Tambah Produk';
    document.getElementById('product-form').reset();
    document.getElementById('product-id').value = '';
    document.getElementById('modal').classList.remove('hidden');
    document.getElementById('modal').classList.add('flex');
}

function closeModal() {
    document.getElementById('modal').classList.add('hidden');
    document.getElementById('modal').classList.remove('flex');
}

document.getElementById('product-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = document.getElementById('product-id').value;
    const data = {
        category_id: document.getElementById('category_id').value,
        name: document.getElementById('name').value,
        barcode: document.getElementById('barcode').value,
        stock: document.getElementById('stock').value,
        price_retail: document.getElementById('price_retail').value,
    };

    const url = id ? `/products/${id}` : '/products';
    const method = id ? 'PUT' : 'POST';

    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: JSON.stringify(data),
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            closeModal();
            loadData(document.getElementById('search').value);
        } else {
            alert(res.message || 'Gagal menyimpan data');
        }
    })
    .catch(err => alert('Terjadi kesalahan'));
});

function editProduct(id) {
    fetch(`/products/data`)
        .then(r => r.json())
        .then(res => {
            const product = res.data.find(p => p.id === id);
            if (!product) return;
            editingId = id;
            document.getElementById('modal-title').textContent = 'Edit Produk';
            document.getElementById('product-id').value = id;
            document.getElementById('category_id').value = product.category_id;
            document.getElementById('name').value = product.name;
            document.getElementById('barcode').value = product.barcode;
            document.getElementById('stock').value = product.stock;
            document.getElementById('price_retail').value = product.price_retail;
            document.getElementById('modal').classList.remove('hidden');
            document.getElementById('modal').classList.add('flex');
        });
}

function deleteProduct(id) {
    if (!confirm('Yakin ingin menghapus produk ini?')) return;
    fetch(`/products/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            loadData(document.getElementById('search').value);
        } else {
            alert(res.message || 'Gagal menghapus');
        }
    });
}

function formatPrice(n) {
    return new Intl.NumberFormat('id-ID').format(n || 0);
}

function generateBarcode() {
    fetch('/products/barcode/generate')
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                document.getElementById('barcode').value = res.data;
            }
        });
}

loadData();
</script>
@endpush
