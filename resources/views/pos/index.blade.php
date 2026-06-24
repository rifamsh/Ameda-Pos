@extends('layouts.app')

@section('title', 'POS / Kasir - AMEDA POS')

@push('styles')
<style>
    .product-card:hover { transform: translateY(-2px); }
    #barcode-input:focus { outline: none; }
    .cart-item-enter { animation: slideIn 0.2s ease-out; }
    @keyframes slideIn { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: translateX(0); } }
    [x-cloak] { display: none !important; }
</style>
@endpush

@section('content')
<script>
function posApp() {
    return {
        products: @json($products),
        categories: @json($categories),
        cart: [],
        searchQuery: '',
        categoryFilter: '',
        paymentMethod: 'cash',
        cashAmount: 0,
        total: 0,
        change: 0,
        showReceipt: false,
        lastTransaction: null,
        lastPaymentMethod: 'cash',

        get filteredProducts() {
            let result = this.products;
            if (this.searchQuery) {
                const q = this.searchQuery.toLowerCase();
                result = result.filter(p => p.name.toLowerCase().includes(q) || p.barcode.includes(q));
            }
            if (this.categoryFilter) {
                result = result.filter(p => p.category_id === this.categoryFilter);
            }
            return result;
        },

        searchProducts(query) {
            this.searchQuery = query;
        },

        filterCategory(categoryId) {
            this.categoryFilter = categoryId;
        },

        scanBarcode(barcode) {
            if (!barcode) return;
            fetch(`/pos/products/barcode/${barcode}`)
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        this.addToCart(res.data);
                        document.getElementById('barcode-input').value = '';
                        document.getElementById('barcode-input').focus();
                    } else {
                        alert('Produk tidak ditemukan');
                    }
                })
                .catch(() => {
                    const product = this.products.find(p => p.barcode === barcode);
                    if (product) {
                        this.addToCart(product);
                    } else {
                        alert('Produk tidak ditemukan');
                    }
                    document.getElementById('barcode-input').value = '';
                    document.getElementById('barcode-input').focus();
                });
        },

        addToCart(product) {
            const existing = this.cart.find(item => item.product_id === product.id);
            if (existing) {
                if (existing.qty < product.stock) {
                    existing.qty++;
                } else {
                    alert('Stok tidak mencukupi');
                }
            } else {
                if (product.stock > 0) {
                    this.cart.push({
                        product_id: product.id,
                        name: product.name,
                        price: product.price_retail,
                        qty: 1,
                        stock: product.stock,
                    });
                } else {
                    alert('Stok habis');
                }
            }
            this.updateTotal();
        },

        removeFromCart(index) {
            this.cart.splice(index, 1);
            this.updateTotal();
        },

        incrementQty(index) {
            const item = this.cart[index];
            if (item.qty < item.stock) {
                item.qty++;
                this.updateTotal();
            } else {
                alert('Stok tidak mencukupi');
            }
        },

        decrementQty(index) {
            const item = this.cart[index];
            if (item.qty > 1) {
                item.qty--;
                this.updateTotal();
            } else {
                this.cart.splice(index, 1);
            }
            this.updateTotal();
        },

        updateTotal() {
            this.total = this.cart.reduce((sum, item) => sum + (item.qty * item.price), 0);
            this.calculateChange();
        },

        calculateChange() {
            this.change = (parseFloat(this.cashAmount) || 0) - this.total;
        },

        resetCart() {
            this.cart = [];
            this.cashAmount = 0;
            this.total = 0;
            this.change = 0;
            this.paymentMethod = 'cash';
            this.lastPaymentMethod = 'cash';
        },

        submitTransaction() {
            if (this.cart.length === 0) {
                alert('Keranjang masih kosong');
                return;
            }

            let cashAmount, transferAmount;

            if (this.paymentMethod === 'cash') {
                cashAmount = parseFloat(this.cashAmount) || 0;
                transferAmount = 0;
                if (cashAmount < this.total) {
                    alert('Uang customer kurang');
                    return;
                }
            } else {
                cashAmount = this.total;
                transferAmount = 0;
            }

            const items = this.cart.map(item => ({
                product_id: item.product_id,
                quantity: item.qty,
            }));

            fetch('/pos/transactions', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    total_price: this.total,
                    cash_amount: cashAmount,
                    transfer_amount: transferAmount,
                    items: items,
                }),
            })
            .then(r => r.json())
            .then(res => {
                if (res.success) {
                    this.lastPaymentMethod = this.paymentMethod;
                    this.lastTransaction = res.data;
                    this.showReceipt = true;
                    this.resetCart();
                } else {
                    alert(res.message || 'Gagal menyimpan transaksi');
                }
            })
            .catch(err => {
                alert('Terjadi kesalahan: ' + err.message);
            });
        },

        closeReceipt() {
            this.showReceipt = false;
            this.lastTransaction = null;
        },

        formatPrice(number) {
            return new Intl.NumberFormat('id-ID').format(number || 0);
        },
    };
}
</script>

<div class="flex gap-6 h-[calc(100vh-3rem)]" x-data="posApp()">
    <div class="flex-1 flex flex-col">
        <div class="flex gap-3 mb-4">
            <div class="flex-1 relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" id="search-input" placeholder="Cari nama produk..."
                    class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    @input.debounce="searchProducts($event.target.value)">
            </div>
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4V1m0 3V1m0 0V1m4 3a4 4 0 00-8 0M4 7h16"/></svg>
                <input type="text" id="barcode-input" placeholder="Scan barcode..."
                    class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    @keydown.enter.prevent="scanBarcode($event.target.value)">
            </div>
            <select class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                @change="filterCategory($event.target.value)">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex-1 overflow-y-auto">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3" id="products-grid">
                <template x-for="product in filteredProducts" :key="product.id">
                    <div class="product-card bg-white rounded-xl border border-gray-200 p-3 cursor-pointer hover:shadow-md transition-all"
                         @click="addToCart(product)"
                         x-show="!searchQuery || product.name.toLowerCase().includes(searchQuery.toLowerCase()) || product.barcode.includes(searchQuery)">
                        <p class="text-xs text-gray-400 mb-1" x-text="product.category?.name"></p>
                        <p class="text-sm font-medium text-gray-800 line-clamp-2" x-text="product.name"></p>
                        <p class="text-lg font-bold text-blue-600 mt-2">Rp <span x-text="formatPrice(product.price_retail)"></span></p>
                        <p class="text-xs text-gray-400 mt-1">Stok: <span x-text="product.stock"></span></p>
                    </div>
                </template>
                <div x-show="filteredProducts.length === 0" class="col-span-full text-center py-12 text-gray-400">
                    Tidak ada produk ditemukan
                </div>
            </div>
        </div>
    </div>

    <div class="w-96 flex-shrink-0 bg-white rounded-xl border border-gray-200 flex flex-col">
        <div class="p-4 border-b border-gray-200">
            <h3 class="font-semibold text-gray-800">Keranjang</h3>
        </div>

        <div class="flex-1 overflow-y-auto p-4 space-y-3" id="cart-items">
            <template x-for="(item, index) in cart" :key="item.product_id">
                <div class="cart-item-enter bg-gray-50 rounded-lg p-3">
                    <div class="flex items-start justify-between">
                        <div class="flex-1 min-w-0 mr-2">
                            <p class="text-sm font-medium text-gray-800 truncate" x-text="item.name"></p>
                            <p class="text-xs text-gray-400">Rp <span x-text="formatPrice(item.price)"></span></p>
                        </div>
                        <button @click="removeFromCart(index)" class="text-red-400 hover:text-red-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                    <div class="flex items-center justify-between mt-2">
                        <div class="flex items-center gap-2">
                            <button @click="decrementQty(index)" class="w-7 h-7 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-200 text-sm font-medium">-</button>
                            <span class="text-sm font-medium w-6 text-center" x-text="item.qty"></span>
                            <button @click="incrementQty(index)" class="w-7 h-7 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-200 text-sm font-medium">+</button>
                        </div>
                        <span class="text-sm font-semibold text-gray-800">Rp <span x-text="formatPrice(item.qty * item.price)"></span></span>
                    </div>
                </div>
            </template>
            <div x-show="cart.length === 0" class="text-center py-12 text-gray-400">
                <svg class="w-16 h-16 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                <p class="text-sm">Belum ada item</p>
            </div>
        </div>

        <div class="p-4 border-t border-gray-200 space-y-3">
            <div class="flex gap-3">
                <label class="flex-1 flex items-center justify-center gap-2 p-3 border-2 rounded-lg cursor-pointer transition-all text-sm font-medium"
                       :class="paymentMethod === 'cash' ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-gray-200 text-gray-600 hover:bg-gray-50'">
                    <input type="radio" value="cash" x-model="paymentMethod" class="sr-only">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Tunai
                </label>
                <label class="flex-1 flex items-center justify-center gap-2 p-3 border-2 rounded-lg cursor-pointer transition-all text-sm font-medium"
                       :class="paymentMethod === 'qris' ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-gray-200 text-gray-600 hover:bg-gray-50'">
                    <input type="radio" value="qris" x-model="paymentMethod" class="sr-only">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                    QRIS
                </label>
            </div>

            <div x-show="paymentMethod === 'cash'" class="space-y-2">
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Jumlah Uang Customer</label>
                    <input type="number" x-model="cashAmount" @input.debounce="calculateChange"
                           placeholder="Masukkan jumlah uang..."
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-500">Kembalian:</span>
                    <span class="text-lg font-bold" :class="change >= 0 ? 'text-green-600' : 'text-red-600'">
                        Rp <span x-text="formatPrice(change)"></span>
                    </span>
                </div>
            </div>

            <div x-show="paymentMethod === 'qris'" class="text-center py-4">
                <p class="text-sm text-gray-600 font-medium">Scan QRIS untuk membayar</p>
                <p class="text-xs text-gray-400 mt-1">Total pembayaran: Rp <span x-text="formatPrice(total)"></span></p>
            </div>

            <div class="flex justify-between items-center pt-2 border-t border-gray-200">
                <span class="text-lg font-bold text-gray-800">Total</span>
                <span class="text-2xl font-bold text-blue-600">Rp <span x-text="formatPrice(total)"></span></span>
            </div>

            <div class="flex gap-2">
                <button @click="resetCart" class="flex-1 py-2.5 border border-red-300 text-red-600 rounded-lg text-sm font-medium hover:bg-red-50">
                    Batal
                </button>
                <button @click="submitTransaction" :disabled="cart.length === 0 || total === 0"
                    class="flex-1 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed">
                    Bayar
                </button>
            </div>
        </div>
    </div>

    <div id="receipt-modal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" x-show="showReceipt" x-cloak>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6" @click.outside="closeReceipt">
            <div class="text-center mb-4">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800">Pembayaran Berhasil</h3>
            </div>
            <div class="bg-gray-50 rounded-lg p-4 space-y-2 text-sm font-mono" x-show="lastTransaction">
                <p class="text-xs text-gray-400 text-center">--- STRUK PEMBAYARAN ---</p>
                <p class="text-xs text-gray-500" x-text="'ID: ' + lastTransaction.id"></p>
                <p class="text-xs text-gray-500" x-text="'Kasir: ' + lastTransaction.cashier"></p>
                <p class="text-xs text-gray-500" x-text="'Waktu: ' + lastTransaction.created_at"></p>
                <hr class="border-dashed border-gray-300">
                <template x-for="item in lastTransaction.items" :key="item.product">
                    <div class="flex justify-between text-xs">
                        <span x-text="item.product + ' x' + item.quantity"></span>
                        <span x-text="'Rp ' + formatPrice(item.subtotal)"></span>
                    </div>
                </template>
                <hr class="border-dashed border-gray-300">
                <div class="flex justify-between font-bold">
                    <span>TOTAL</span>
                    <span x-text="'Rp ' + formatPrice(lastTransaction.total_price)"></span>
                </div>
                <div class="flex justify-between text-xs">
                    <span>Metode</span>
                    <span x-text="lastPaymentMethod === 'qris' ? 'QRIS' : 'Tunai'"></span>
                </div>
                <div class="flex justify-between text-xs" x-show="lastPaymentMethod === 'cash'">
                    <span>Tunai</span>
                    <span x-text="'Rp ' + formatPrice(lastTransaction.cash_amount)"></span>
                </div>
                <div class="flex justify-between text-xs" x-show="lastPaymentMethod === 'cash' && lastTransaction.change > 0">
                    <span>Kembali</span>
                    <span x-text="'Rp ' + formatPrice(lastTransaction.change)"></span>
                </div>
                <hr class="border-dashed border-gray-300">
                <p class="text-xs text-gray-400 text-center">Terima Kasih Atas Kunjungan Anda!</p>
            </div>
            <div class="flex gap-2 mt-4">
                <button @click="closeReceipt" class="flex-1 py-2.5 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50">Tutup</button>
                <a :href="'/transactions/' + lastTransaction.id + '/pdf'" target="_blank"
                   class="flex-1 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 text-center block">
                    Cetak PDF
                </a>
            </div>
        </div>
    </div>
</div>
@endsection


