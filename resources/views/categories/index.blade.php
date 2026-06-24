@extends('layouts.app')

@section('title', 'Kategori - AMEDA POS')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Kategori</h2>
            <p class="text-gray-500 text-sm">Kelola kategori produk</p>
        </div>
        @if(auth()->user()->isAdmin())
        <button onclick="openModal()" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Kategori
        </button>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-gray-600">
                    <th class="text-left px-4 py-3 font-medium">Nama Kategori</th>
                    <th class="text-center px-4 py-3 font-medium">Jumlah Produk</th>
                    @if(auth()->user()->isAdmin())
                    <th class="text-center px-4 py-3 font-medium">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody id="table-body" class="divide-y divide-gray-100">
            </tbody>
        </table>
        <div id="loading" class="text-center py-8 text-gray-400 hidden">Memuat data...</div>
    </div>
</div>

<div id="modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-800" id="modal-title">Tambah Kategori</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="category-form" class="space-y-4">
            <input type="hidden" id="category-id">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                <input type="text" id="name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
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
function loadData() {
    const tbody = document.getElementById('table-body');
    const loading = document.getElementById('loading');
    loading.classList.remove('hidden');
    tbody.innerHTML = '';

    fetch('/categories/data')
        .then(r => r.json())
        .then(res => {
            loading.classList.add('hidden');
            if (res.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="{{ auth()->user()->isAdmin() ? 3 : 2 }}" class="text-center py-8 text-gray-400">Tidak ada data</td></tr>';
                return;
            }
            const isAdmin = {{ auth()->user()->isAdmin() ? 'true' : 'false' }};
            res.data.forEach(c => {
                let actions = '';
                if (isAdmin) {
                    actions = `<td class="text-center px-4 py-3">
                        <button onclick="editCategory('${c.id}')" class="text-blue-600 hover:text-blue-800 mr-2">Edit</button>
                        <button onclick="deleteCategory('${c.id}')" class="text-red-600 hover:text-red-800">Hapus</button>
                    </td>`;
                }
                const row = `<tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium text-gray-800">${c.name}</td>
                    <td class="px-4 py-3 text-center text-gray-600">${c.products_count}</td>
                    ${actions}
                </tr>`;
                tbody.innerHTML += row;
            });
        });
}

function openModal() {
    document.getElementById('modal-title').textContent = 'Tambah Kategori';
    document.getElementById('category-form').reset();
    document.getElementById('category-id').value = '';
    document.getElementById('modal').classList.remove('hidden');
    document.getElementById('modal').classList.add('flex');
}

function closeModal() {
    document.getElementById('modal').classList.add('hidden');
    document.getElementById('modal').classList.remove('flex');
}

document.getElementById('category-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = document.getElementById('category-id').value;
    const data = { name: document.getElementById('name').value };
    const url = id ? `/categories/${id}` : '/categories';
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
            loadData();
        } else {
            alert(res.message || 'Gagal menyimpan data');
        }
    })
    .catch(() => alert('Terjadi kesalahan'));
});

function editCategory(id) {
    fetch('/categories/data')
        .then(r => r.json())
        .then(res => {
            const cat = res.data.find(c => c.id === id);
            if (!cat) return;
            document.getElementById('modal-title').textContent = 'Edit Kategori';
            document.getElementById('category-id').value = id;
            document.getElementById('name').value = cat.name;
            document.getElementById('modal').classList.remove('hidden');
            document.getElementById('modal').classList.add('flex');
        });
}

function deleteCategory(id) {
    if (!confirm('Yakin ingin menghapus kategori ini?')) return;
    fetch(`/categories/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            loadData();
        } else {
            alert(res.message || 'Gagal menghapus');
        }
    });
}

loadData();
</script>
@endpush
