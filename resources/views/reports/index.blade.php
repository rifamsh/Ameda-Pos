@extends('layouts.app')

@section('title', 'Laporan - AMEDA POS')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Laporan Penjualan</h2>
        <p class="text-gray-500 text-sm">Lihat laporan penjualan berdasarkan periode</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
        <div class="flex gap-3 items-end">
            <div>
                <label class="block text-xs text-gray-500 mb-1">Dari Tanggal</label>
                <input type="date" id="start-date" value="{{ now()->format('Y-m-d') }}"
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">Sampai Tanggal</label>
                <input type="date" id="end-date" value="{{ now()->format('Y-m-d') }}"
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <button onclick="loadReport()" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Tampilkan</button>
        </div>
    </div>

    <div id="summary-container" class="grid grid-cols-1 md:grid-cols-4 gap-4 hidden">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Total Transaksi</p>
            <p class="text-2xl font-bold text-gray-800 mt-1" id="total-transactions">0</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Total Pendapatan</p>
            <p class="text-2xl font-bold text-green-600 mt-1" id="total-revenue">Rp 0</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Total Tunai</p>
            <p class="text-2xl font-bold text-blue-600 mt-1" id="total-cash">Rp 0</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <p class="text-sm text-gray-500">Total Transfer</p>
            <p class="text-2xl font-bold text-purple-600 mt-1" id="total-transfer">Rp 0</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-4 border-b border-gray-200">
            <h3 class="font-semibold text-gray-800">Daftar Transaksi</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-600">
                        <th class="text-left px-4 py-3 font-medium">Waktu</th>
                        <th class="text-left px-4 py-3 font-medium">Kasir</th>
                        <th class="text-center px-4 py-3 font-medium">Item</th>
                        <th class="text-right px-4 py-3 font-medium">Total</th>
                        <th class="text-right px-4 py-3 font-medium">Tunai</th>
                        <th class="text-right px-4 py-3 font-medium">Transfer</th>
                        <th class="text-center px-4 py-3 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody id="table-body" class="divide-y divide-gray-100">
                </tbody>
            </table>
        </div>
        <div id="loading" class="text-center py-8 text-gray-400 hidden">Memuat data...</div>
    </div>
</div>

<div id="detail-modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-800">Detail Transaksi</h3>
            <button onclick="closeDetail()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div id="detail-content" class="space-y-3"></div>
        <div class="flex gap-2 mt-4">
            <button onclick="closeDetail()" class="flex-1 py-2.5 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50">Tutup</button>
            <a id="pdf-link" href="#" target="_blank" class="flex-1 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 text-center">Cetak PDF</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function loadReport() {
    const startDate = document.getElementById('start-date').value;
    const endDate = document.getElementById('end-date').value;
    const tbody = document.getElementById('table-body');
    const loading = document.getElementById('loading');
    loading.classList.remove('hidden');
    tbody.innerHTML = '';

    fetch(`/reports/data?start_date=${startDate}&end_date=${endDate}`)
        .then(r => r.json())
        .then(res => {
            loading.classList.add('hidden');

            if (!res.success) return;

            const data = res.data;
            document.getElementById('summary-container').classList.remove('hidden');
            document.getElementById('total-transactions').textContent = data.summary.total_transactions;
            document.getElementById('total-revenue').textContent = 'Rp ' + formatPrice(data.summary.total_revenue);
            document.getElementById('total-cash').textContent = 'Rp ' + formatPrice(data.summary.total_cash);
            document.getElementById('total-transfer').textContent = 'Rp ' + formatPrice(data.summary.total_transfer);

            if (data.transactions.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center py-8 text-gray-400">Tidak ada transaksi</td></tr>';
                return;
            }

            data.transactions.forEach(t => {
                const row = `<tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-600">${t.created_at}</td>
                    <td class="px-4 py-3 text-gray-800">${t.cashier}</td>
                    <td class="px-4 py-3 text-center text-gray-600">${t.item_count}</td>
                    <td class="px-4 py-3 text-right font-semibold text-gray-800">Rp ${formatPrice(t.total_price)}</td>
                    <td class="px-4 py-3 text-right text-gray-600">${t.cash_amount > 0 ? 'Rp ' + formatPrice(t.cash_amount) : '-'}</td>
                    <td class="px-4 py-3 text-right text-gray-600">${t.transfer_amount > 0 ? 'Rp ' + formatPrice(t.transfer_amount) : '-'}</td>
                    <td class="px-4 py-3 text-center">
                        <button onclick="showDetail('${t.id}')" class="text-blue-600 hover:text-blue-800 mr-2 text-xs">Detail</button>
                        <a href="/transactions/${t.id}/pdf" target="_blank" class="text-green-600 hover:text-green-800 text-xs">PDF</a>
                    </td>
                </tr>`;
                tbody.innerHTML += row;
            });
        });
}

function showDetail(id) {
    fetch(`/transactions/${id}`)
        .then(r => r.json())
        .then(res => {
            if (!res.success) return;
            const t = res.data;
            let html = `
                <div class="bg-gray-50 rounded-lg p-4 space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">ID Transaksi</span><span class="font-medium">${t.id}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Kasir</span><span class="font-medium">${t.cashier}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Waktu</span><span class="font-medium">${t.created_at}</span></div>
                    <hr class="border-dashed border-gray-300">
                    <p class="text-xs text-gray-400 font-medium">Item:</p>
            `;
            t.items.forEach(item => {
                html += `<div class="flex justify-between text-sm">
                    <span>${item.product} x${item.quantity}</span>
                    <span>Rp ${formatPrice(item.subtotal)}</span>
                </div>`;
            });
            html += `
                    <hr class="border-dashed border-gray-300">
                    <div class="flex justify-between font-bold text-base"><span>TOTAL</span><span>Rp ${formatPrice(t.total_price)}</span></div>
                    <div class="flex justify-between text-sm"><span>Tunai</span><span>Rp ${formatPrice(t.cash_amount)}</span></div>
                    <div class="flex justify-between text-sm"><span>Transfer</span><span>Rp ${formatPrice(t.transfer_amount)}</span></div>
                    ${t.change > 0 ? `<div class="flex justify-between text-sm"><span>Kembali</span><span>Rp ${formatPrice(t.change)}</span></div>` : ''}
                </div>
            `;
            document.getElementById('detail-content').innerHTML = html;
            document.getElementById('pdf-link').href = `/transactions/${t.id}/pdf`;
            document.getElementById('detail-modal').classList.remove('hidden');
            document.getElementById('detail-modal').classList.add('flex');
        });
}

function closeDetail() {
    document.getElementById('detail-modal').classList.add('hidden');
    document.getElementById('detail-modal').classList.remove('flex');
}

function formatPrice(n) {
    return new Intl.NumberFormat('id-ID').format(n || 0);
}

loadReport();
</script>
@endpush
