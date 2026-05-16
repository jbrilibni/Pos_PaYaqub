@extends('layouts.app')

@section('content')
<div class="flex flex-col lg:flex-row gap-6 h-[calc(100vh-6rem)]" x-data="posSystem()">
    
    <!-- Bagian Kiri: Produk -->
    <div class="flex-1 flex flex-col glass-panel overflow-hidden">
        <div class="p-4 border-b border-white/10 flex flex-col sm:flex-row gap-4">
            <!-- Pencarian -->
            <div class="flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" x-model="searchQuery" @input="filterProducts" placeholder="Cari nama atau SKU produk..." class="input-glass w-full rounded-lg pl-10 pr-4 py-2.5 text-sm focus:ring-0">
            </div>
            <!-- Kategori Filter -->
            <div class="w-full sm:w-48">
                <select x-model="selectedCategory" @change="filterProducts" class="input-glass w-full rounded-lg px-4 py-2.5 text-sm bg-[rgba(15,23,42,0.9)] focus:ring-0">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Grid Produk -->
        <div class="flex-1 overflow-y-auto p-4 custom-scrollbar">
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <template x-for="product in filteredProducts" :key="product.id">
                    <button @click="addToCart(product)" 
                            class="relative text-left glass-panel p-3 border border-white/5 hover:border-blue-500/50 hover:bg-white/5 transition-all group flex flex-col items-center text-center h-full focus:outline-none"
                            :class="{'opacity-50 cursor-not-allowed': product.stock <= 0}"
                            :disabled="product.stock <= 0">
                        
                        <div class="w-16 h-16 mb-3 rounded shadow-lg overflow-hidden border border-white/10 bg-slate-800 flex items-center justify-center relative">
                            <template x-if="product.image_url">
                                <img :src="product.image_url" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!product.image_url">
                                <svg class="w-8 h-8 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </template>
                            
                            <!-- Stok Habis Overlay -->
                            <template x-if="product.stock <= 0">
                                <div class="absolute inset-0 bg-rose-500/80 flex items-center justify-center">
                                    <span class="text-[10px] font-bold text-white tracking-wider">HABIS</span>
                                </div>
                            </template>
                        </div>
                        
                        <p class="text-white text-xs font-bold line-clamp-2 leading-tight mb-1" x-text="product.name"></p>
                        <p class="text-emerald-400 text-xs font-bold mb-1 mt-auto" x-text="formatRupiah(product.price)"></p>
                        <p class="text-[10px] text-slate-400 font-medium">Stok: <span x-text="product.stock" :class="product.stock <= 5 ? 'text-rose-400' : ''"></span></p>
                    </button>
                </template>
                
                <!-- Empty State -->
                <div x-show="filteredProducts.length === 0" class="col-span-full py-10 flex flex-col items-center justify-center text-slate-500">
                    <svg class="w-12 h-12 mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="font-medium text-sm">Produk tidak ditemukan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bagian Kanan: Keranjang/Cart -->
    <div class="w-full lg:w-96 glass-panel flex flex-col h-full overflow-hidden">
        <div class="p-4 border-b border-white/10 bg-black/20 flex justify-between items-center">
            <h3 class="text-white font-bold flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                Pesanan Saat Ini
            </h3>
            <span class="bg-blue-500/20 text-blue-400 text-xs px-2 py-1 rounded-md font-bold block" x-text="cart.length + ' item'"></span>
        </div>

        <!-- Scroll Area Cart -->
        <div class="flex-1 overflow-y-auto p-4 custom-scrollbar space-y-3">
            <template x-for="(item, index) in cart" :key="item.id">
                <div class="bg-white/5 border border-white/5 rounded-lg p-3 relative group">
                    <div class="flex justify-between items-start mb-2 pr-6">
                        <div>
                            <p class="text-white text-sm font-bold truncate pr-2 w-48" x-text="item.name"></p>
                            <p class="text-emerald-400 text-xs font-semibold" x-text="formatRupiah(item.price)"></p>
                        </div>
                        <button @click="removeFromCart(index)" class="absolute top-3 right-3 text-rose-400 opacity-50 hover:opacity-100 hover:bg-rose-500/20 rounded-md p-1 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    
                    <div class="flex justify-between items-center mt-3">
                        <div class="flex items-center bg-black/30 rounded-lg overflow-hidden border border-white/10">
                            <button @click="decreaseQuantity(index)" class="px-3 py-1 text-slate-300 hover:bg-white/10 transition-colors" :class="item.quantity <= 1 ? 'opacity-50 cursor-not-allowed' : ''" :disabled="item.quantity <= 1">-</button>
                            <div class="px-3 py-1 text-sm font-bold text-white bg-white/5 w-10 text-center" x-text="item.quantity"></div>
                            <button @click="increaseQuantity(index)" class="px-3 py-1 text-slate-300 hover:bg-white/10 transition-colors" :class="item.quantity >= item.stock ? 'opacity-50 cursor-not-allowed' : ''" :disabled="item.quantity >= item.stock">+</button>
                        </div>
                        <p class="text-white font-bold text-sm" x-text="formatRupiah(item.price * item.quantity)"></p>
                    </div>
                </div>
            </template>
            
            <div x-show="cart.length === 0" class="h-100 flex flex-col items-center justify-center text-slate-500 opacity-70 h-full mt-10">
                <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <p class="text-sm font-medium">Keranjang masih kosong</p>
                <p class="text-xs mt-1">Pilih produk di sebelah kiri</p>
            </div>
        </div>

        <!-- Summary & Checkout Area -->
        <div class="border-t border-white/10 bg-black/40 p-4">
            <div class="flex justify-between items-center mb-2">
                <span class="text-slate-400 text-sm">Subtotal</span>
                <span class="text-white font-semibold" x-text="formatRupiah(subtotal)"></span>
            </div>
            <div class="flex justify-between items-center mb-4">
                <span class="text-slate-400 text-sm">Pajak (0%)</span>
                <span class="text-white font-semibold">Rp 0</span>
            </div>
            
            <div class="flex justify-between items-center border-t border-white/10 pt-3 mb-4">
                <span class="text-slate-200 font-bold">TOTAL</span>
                <span class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-green-300" x-text="formatRupiah(subtotal)"></span>
            </div>

            <!-- Payment Input -->
            <div class="mb-4 relative">
                <label class="text-xs text-slate-400 mb-1 block">Uang Dibayar</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-medium">Rp</span>
                    <input type="number" x-model.number="paidAmount" class="input-glass w-full rounded-lg pl-10 pr-4 py-3 text-lg font-bold text-emerald-400 focus:ring-0 text-right" placeholder="0">
                </div>
                
                <!-- Quick Amount Buttons -->
                <div class="grid grid-cols-4 gap-2 mt-2">
                    <button @click="setExactAmount" class="bg-white/5 hover:bg-white/10 text-slate-300 text-xs py-1.5 rounded transition-colors font-medium">Pas</button>
                    <button @click="addAmount(50000)" class="bg-white/5 hover:bg-white/10 text-slate-300 text-xs py-1.5 rounded transition-colors font-medium">50K</button>
                    <button @click="addAmount(100000)" class="bg-white/5 hover:bg-white/10 text-slate-300 text-xs py-1.5 rounded transition-colors font-medium">100K</button>
                    <button @click="paidAmount = 0" class="bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 text-xs py-1.5 rounded transition-colors font-medium border border-rose-500/20">C</button>
                </div>
            </div>
            
            <div x-show="paidAmount >= subtotal && subtotal > 0" class="flex justify-between items-center mb-4 bg-emerald-500/10 border border-emerald-500/30 px-3 py-2 rounded-lg">
                <span class="text-emerald-400 text-sm font-semibold">Kembalian:</span>
                <span class="text-emerald-400 font-bold" x-text="formatRupiah(paidAmount - subtotal)"></span>
            </div>

            <button @click="processTransaction" 
                    class="w-full btn-primary py-3.5 rounded-xl font-bold flex items-center justify-center gap-2 shadow-lg shadow-blue-500/20 disabled:opacity-50 disabled:cursor-not-allowed"
                    :disabled="cart.length === 0 || isLoading || (paidAmount < subtotal)">
                <svg x-show="!isLoading" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span x-show="!isLoading" x-text="paidAmount >= subtotal ? 'PROSES PEMBAYARAN' : 'UANG KURANG'"></span>
                
                <!-- Loading Spinner -->
                <svg x-show="isLoading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span x-show="isLoading">Memproses...</span>
            </button>
        </div>
    </div>
    
    <!-- Receipt Modal -->
    <div x-show="showReceipt" 
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm p-4 animate-fade-in"
         style="display: none;">
        <div class="bg-white w-full max-w-sm rounded-xl overflow-hidden shadow-2xl" @click.away="closeReceipt">
            <!-- Receipt Content for Printing -->
            <div id="print-area" class="p-6 text-black bg-white">
                <div class="text-center mb-6 border-b border-dashed border-gray-400 pb-4">
                    <h2 class="text-2xl font-bold font-mono">POS STORE</h2>
                    <p class="text-xs text-gray-500 font-mono mt-1">Jl. Contoh Alamat No. 123</p>
                    <p class="text-xs text-gray-500 font-mono">Telp: 08123456789</p>
                </div>
                
                <div class="mb-4 border-b border-dashed border-gray-400 pb-4 font-mono text-xs">
                    <div class="flex justify-between mb-1">
                        <span class="text-gray-500">Kasir:</span>
                        <span class="font-bold whitespace-nowrap" x-text="receiptData?.cashier"></span>
                    </div>
                    <div class="flex justify-between mb-1">
                        <span class="text-gray-500">Invoice:</span>
                        <span class="font-bold whitespace-nowrap" x-text="receiptData?.invoice_number"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Waktu:</span>
                        <span class="font-bold whitespace-nowrap" x-text="receiptData?.date"></span>
                    </div>
                </div>

                <div class="mb-4 border-b border-dashed border-gray-400 pb-4 space-y-2 font-mono text-sm">
                    <template x-for="item in receiptData?.items" :key="item.product_id">
                        <div>
                            <div class="font-bold block" x-text="item.product_name"></div>
                            <div class="flex justify-between text-xs mt-1">
                                <span><span x-text="item.quantity"></span> x <span x-text="formatRupiah(item.price)"></span></span>
                                <span class="font-bold" x-text="formatRupiah(item.subtotal)"></span>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="space-y-1 font-mono text-sm border-b border-dashed border-gray-400 pb-4 mb-4">
                    <div class="flex justify-between font-bold text-lg">
                        <span>TOTAL</span>
                        <span x-text="receiptData ? formatRupiah(receiptData.total_amount) : 0"></span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Tunai</span>
                        <span x-text="receiptData ? formatRupiah(receiptData.paid_amount) : 0"></span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Kembali</span>
                        <span x-text="receiptData ? formatRupiah(receiptData.change_amount) : 0"></span>
                    </div>
                </div>
                
                <div class="text-center font-mono text-xs text-gray-500 pt-2">
                    <p>Terima kasih atas kunjungan Anda.</p>
                    <p>Barang yang sudah dibeli tidak dapat ditukar.</p>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="bg-gray-100 p-4 flex gap-3">
                <button @click="printReceipt" class="flex-1 bg-gray-800 hover:bg-black text-white py-2.5 rounded-lg font-bold text-sm transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Cetak Struk
                </button>
                <button @click="closeReceipt" class="flex-1 bg-white border border-gray-300 text-gray-700 py-2.5 rounded-lg font-bold text-sm hover:bg-gray-50 transition-colors">
                    Selesai (X)
                </button>
            </div>
        </div>
    </div>
</div>

<!-- AlpineJS & Custom Script -->
@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
    // Prepare product data from server
    const allProductsRaw = {!! json_encode($products->map(function($p) {
        $p->image_url = $p->image ? Storage::url($p->image) : null;
        return $p;
    })) !!};

    document.addEventListener('alpine:init', () => {
        Alpine.data('posSystem', () => ({
            products: allProductsRaw,
            filteredProducts: allProductsRaw,
            searchQuery: '',
            selectedCategory: '',
            
            cart: [],
            paidAmount: '',
            isLoading: false,
            
            showReceipt: false,
            receiptData: null,

            init() {
                // Initial filter if needed
                this.filterProducts();
            },

            // Filter
            filterProducts() {
                let result = this.products;
                
                if (this.selectedCategory) {
                    result = result.filter(p => p.category_id == this.selectedCategory);
                }
                
                if (this.searchQuery) {
                    const q = this.searchQuery.toLowerCase();
                    result = result.filter(p => 
                        p.name.toLowerCase().includes(q) || 
                        p.sku.toLowerCase().includes(q)
                    );
                }
                
                this.filteredProducts = result;
            },

            // Cart Actions
            addToCart(product) {
                if (product.stock <= 0) return;
                
                const existingIndex = this.cart.findIndex(item => item.product_id === product.id);
                
                if (existingIndex > -1) {
                    if (this.cart[existingIndex].quantity < product.stock) {
                        this.cart[existingIndex].quantity++;
                    }
                } else {
                    this.cart.push({
                        product_id: product.id,
                        name: product.name,
                        price: product.price,
                        stock: product.stock,
                        quantity: 1
                    });
                }
            },
            
            removeFromCart(index) {
                this.cart.splice(index, 1);
            },
            
            increaseQuantity(index) {
                if (this.cart[index].quantity < this.cart[index].stock) {
                    this.cart[index].quantity++;
                }
            },
            
            decreaseQuantity(index) {
                if (this.cart[index].quantity > 1) {
                    this.cart[index].quantity--;
                } else {
                    this.removeFromCart(index);
                }
            },

            // Payment Input Actions
            setExactAmount() {
                this.paidAmount = this.subtotal;
            },
            
            addAmount(amount) {
                if (!this.paidAmount) this.paidAmount = 0;
                this.paidAmount += amount;
            },

            // Computeds
            get subtotal() {
                return this.cart.reduce((total, item) => total + (item.price * item.quantity), 0);
            },

            // Formatting
            formatRupiah(number) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(number);
            },

            // Transaction Process
            async processTransaction() {
                if (this.cart.length === 0 || this.paidAmount < this.subtotal) return;
                
                this.isLoading = true;
                
                try {
                    const response = await fetch("{{ route('pos.store') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            items: this.cart.map(item => ({
                                product_id: item.product_id,
                                quantity: item.quantity
                            })),
                            paid_amount: this.paidAmount
                        })
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        // Tampilkan struk
                        this.receiptData = result.data;
                        this.showReceipt = true;
                    } else {
                        alert('Gagal: ' + (result.message || 'Terjadi kesalahan sistem.'));
                    }
                } catch (error) {
                    alert('Error koneksi jaringan.');
                    console.error('POS Error:', error);
                } finally {
                    this.isLoading = false;
                }
            },

            // Receipt Actions
            closeReceipt() {
                this.showReceipt = false;
                this.receiptData = null;
                this.cart = [];
                this.paidAmount = '';
                
                // Refresh data produk secara paksa agar stok ter-update
                window.location.reload(); 
            },
            
            printReceipt() {
                const printContent = document.getElementById('print-area').innerHTML;
                const originalContent = document.body.innerHTML;
                
                // Temporarily replace body with receipt content for print
                const printWindow = document.createElement('div');
                printWindow.innerHTML = printContent;
                printWindow.style.position = 'absolute';
                printWindow.style.left = '0';
                printWindow.style.top = '0';
                printWindow.style.width = '100%';
                printWindow.style.backgroundColor = 'white';
                printWindow.style.zIndex = '99999';
                document.body.appendChild(printWindow);
                
                // Hide all other elements
                const children = document.body.children;
                for(let i=0; i<children.length; i++){
                    if(children[i] !== printWindow) {
                        children[i].style.display = 'none';
                    }
                }
                
                window.print();
                
                // Restore
                for(let i=0; i<children.length; i++){
                    if(children[i] !== printWindow) {
                        children[i].style.display = '';
                    }
                }
                document.body.removeChild(printWindow);
            }
        }));
    });
</script>
@endpush

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }
    
    @media print {
        @page { size: 58mm auto; margin: 0; }
        body { margin: 0; padding: 10px; font-family: monospace; background: white; color: black; }
    }
</style>
@endsection
