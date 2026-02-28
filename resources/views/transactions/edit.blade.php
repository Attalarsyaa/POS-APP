<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight">
            Edit Transaksi
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-900 border border-red-700 text-red-300 rounded">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('transactions.update', $transaction) }}" method="POST" id="transactionForm" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Left Column: Items -->
                    <div class="lg:col-span-2">
                        <!-- Product Selection -->
                        <div class="bg-gray-800 rounded-lg overflow-hidden mb-6">
                            <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                                <h3 class="text-lg font-semibold text-white">Tambah/Edit Produk</h3>
                            </div>
                            <div class="p-6 space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Produk *</label>
                                    <select id="productSelect" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500">
                                        <option value="">-- Pilih Produk --</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock }}">
                                                {{ $product->name }} (Stok: {{ $product->stock }}) - Rp {{ number_format($product->price, 0, ',', '.') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">Jumlah</label>
                                        <input type="number" id="quantity" min="1" value="1" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">Harga Unit</label>
                                        <input type="number" id="price" min="0" step="0.01" readonly class="w-full px-4 py-2 bg-gray-600 border border-gray-600 text-gray-400 rounded">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-300 mb-2">Diskon</label>
                                        <input type="number" id="discount" min="0" step="0.01" value="0" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded">
                                    </div>
                                </div>

                                <button type="button" id="addItemBtn" class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-medium">
                                    ➕ Tambah Barang
                                </button>
                            </div>
                        </div>

                        <!-- Items List -->
                        <div class="bg-gray-800 rounded-lg overflow-hidden">
                            <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                                <h3 class="text-lg font-semibold text-white">Barang yang Ditambahkan</h3>
                            </div>
                            <div id="itemsList" class="p-6 min-h-24">
                                <p class="text-gray-400 text-center py-8">Belum ada barang ditambahkan</p>
                            </div>
                            <input type="hidden" name="items" id="itemsInput" value="[]">
                        </div>
                    </div>

                    <!-- Right Column: Transaction Summary -->
                    <div class="lg:col-span-1">
                        <!-- Customer -->
                        <div class="bg-gray-800 rounded-lg overflow-hidden mb-6">
                            <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                                <h3 class="text-lg font-semibold text-white">Pelanggan</h3>
                            </div>
                            <div class="p-6">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Pelanggan (Opsional)</label>
                                <select name="customer_id" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500">
                                    <option value="">-- Walk-in Customer --</option>
                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ $transaction->customer_id == $customer->id ? 'selected' : '' }}>{{ $customer->name }} - {{ $customer->phone }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Summary -->
                        <div class="bg-gray-800 rounded-lg overflow-hidden mb-6">
                            <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                                <h3 class="text-lg font-semibold text-white">Ringkasan</h3>
                            </div>
                            <div class="p-6 space-y-3">
                                <div class="flex justify-between text-gray-300">
                                    <span>Subtotal:</span>
                                    <span id="subtotal" class="text-white font-semibold">Rp 0</span>
                                </div>
                                <div class="flex justify-between text-gray-300">
                                    <span>Diskon Total:</span>
                                    <input type="number" name="discount_total" id="discountTotal" min="0" step="0.01" value="{{ $transaction->discount }}" class="w-20 px-2 py-1 bg-gray-700 border border-gray-600 text-white rounded text-right" onchange="calculateTotal()">
                                </div>
                                <div class="flex justify-between text-gray-300">
                                    <span>Pajak (%):</span>
                                    <input type="number" name="tax_percent" id="taxPercent" min="0" max="100" step="0.01" value="{{ $transaction->tax > 0 ? (($transaction->tax / $transaction->subtotal) * 100) : 0 }}" class="w-20 px-2 py-1 bg-gray-700 border border-gray-600 text-white rounded text-right" onchange="calculateTotal()">
                                </div>
                                <div class="flex justify-between text-gray-300 border-t border-gray-600 pt-3">
                                    <span>Total:</span>
                                    <span id="totalAmount" class="text-white text-xl font-bold">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        <!-- Payment -->
                        <div class="bg-gray-800 rounded-lg overflow-hidden mb-6">
                            <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                                <h3 class="text-lg font-semibold text-white">Pembayaran</h3>
                            </div>
                            <div class="p-6 space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Metode Pembayaran *</label>
                                    <select name="payment_method" required class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500">
                                        <option value="">-- Pilih Metode --</option>
                                        <option value="cash" {{ $transaction->payment_method == 'cash' ? 'selected' : '' }}>Tunai</option>
                                        <option value="credit_card" {{ $transaction->payment_method == 'credit_card' ? 'selected' : '' }}>Kartu Kredit</option>
                                        <option value="debit_card" {{ $transaction->payment_method == 'debit_card' ? 'selected' : '' }}>Kartu Debit</option>
                                        <option value="check" {{ $transaction->payment_method == 'check' ? 'selected' : '' }}>Cek</option>
                                        <option value="transfer" {{ $transaction->payment_method == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-300 mb-2">Jumlah Bayar (Rp) *</label>
                                    <input type="number" name="amount_paid" id="amountPaid" min="0" step="0.01" value="{{ $transaction->amount_paid }}" required class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500" onchange="calculateTotal()">
                                </div>

                                <div class="bg-gray-700 px-4 py-3 rounded">
                                    <div class="flex justify-between text-white">
                                        <span>Kembalian:</span>
                                        <span id="change" class="text-lg font-bold text-green-400">Rp 0</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="bg-gray-800 rounded-lg overflow-hidden mb-6">
                            <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                                <h3 class="text-lg font-semibold text-white">Catatan</h3>
                            </div>
                            <div class="p-6">
                                <textarea name="notes" rows="3" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500" placeholder="Catatan tambahan (opsional)">{{ $transaction->notes }}</textarea>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="bg-gray-800 rounded-lg overflow-hidden mb-6">
                            <div class="px-6 py-4 bg-gray-700 border-b border-gray-600">
                                <h3 class="text-lg font-semibold text-white">Status</h3>
                            </div>
                            <div class="p-6">
                                <select name="status" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 text-white rounded focus:outline-none focus:border-blue-500">
                                    <option value="draft" {{ $transaction->status == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="completed" {{ $transaction->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Buttons -->
                <div class="flex space-x-4 pt-6">
                    <button type="submit" class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded font-medium">
                        ✓ Perbarui Transaksi
                    </button>
                    <a href="{{ route('transactions.show', $transaction) }}" class="px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded font-medium">
                        ✕ Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        let items = [];

        function formatCurrency(value) {
            return 'Rp ' + parseInt(value).toLocaleString('id-ID');
        }

        function parseNumber(value) {
            return parseInt(value.toString().replace(/\D/g, '')) || 0;
        }

        // Load existing items
        function initializeItems() {
            @foreach ($transaction->details as $detail)
                items.push({
                    product_id: {{ $detail->product_id }},
                    product_name: '{{ $detail->product->name }}',
                    quantity: {{ $detail->quantity }},
                    price: {{ $detail->unit_price }},
                    discount: {{ $detail->discount_per_item }}
                });
            @endforeach
            renderItems();
            calculateTotal();
        }

        document.getElementById('productSelect').addEventListener('change', function() {
            const option = this.options[this.selectedIndex];
            document.getElementById('price').value = option.dataset.price || 0;
            document.getElementById('quantity').value = 1;
            document.getElementById('discount').value = 0;
        });

        document.getElementById('addItemBtn').addEventListener('click', function() {
            const productSelect = document.getElementById('productSelect');
            const productId = productSelect.value;
            const productName = productSelect.options[productSelect.selectedIndex].text.split(' (')[0];
            const quantity = parseInt(document.getElementById('quantity').value);
            const price = parseFloat(document.getElementById('price').value);
            const discount = parseFloat(document.getElementById('discount').value);

            if (!productId) {
                alert('Pilih produk terlebih dahulu');
                return;
            }

            if (quantity <= 0) {
                alert('Jumlah harus lebih dari 0');
                return;
            }

            const item = {
                product_id: productId,
                product_name: productName,
                quantity: quantity,
                price: price,
                discount: discount
            };

            items.push(item);
            renderItems();
            calculateTotal();

            // Reset form
            productSelect.value = '';
            document.getElementById('price').value = 0;
            document.getElementById('quantity').value = 1;
            document.getElementById('discount').value = 0;
        });

        function removeItem(index) {
            items.splice(index, 1);
            renderItems();
            calculateTotal();
        }

        function renderItems() {
            const itemsList = document.getElementById('itemsList');
            
            if (items.length === 0) {
                itemsList.innerHTML = '<p class="text-gray-400 text-center py-8">Belum ada barang ditambahkan</p>';
                return;
            }

            let html = '<div class="space-y-3">';
            items.forEach((item, index) => {
                const lineTotal = (item.quantity * item.price) - item.discount;
                html += `
                    <div class="bg-gray-700 p-4 rounded flex justify-between items-start">
                        <div>
                            <p class="text-white font-medium">${item.product_name}</p>
                            <p class="text-gray-400 text-sm">${item.quantity} x Rp ${parseInt(item.price).toLocaleString('id-ID')}</p>
                            ${item.discount > 0 ? `<p class="text-red-400 text-sm">Diskon: Rp ${parseInt(item.discount).toLocaleString('id-ID')}</p>` : ''}
                        </div>
                        <div class="text-right">
                            <p class="text-white font-semibold">Rp ${parseInt(lineTotal).toLocaleString('id-ID')}</p>
                            <button type="button" class="text-red-400 text-sm mt-2 hover:text-red-300" onclick="removeItem(${index})">Hapus</button>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            
            itemsList.innerHTML = html;
            document.getElementById('itemsInput').value = JSON.stringify(items);
        }

        function calculateTotal() {
            let subtotal = 0;
            items.forEach(item => {
                subtotal += (item.quantity * item.price) - item.discount;
            });

            const taxPercent = parseFloat(document.getElementById('taxPercent').value) || 0;
            const discountTotal = parseFloat(document.getElementById('discountTotal').value) || 0;
            const tax = (subtotal * taxPercent) / 100;
            const total = subtotal + tax - discountTotal;
            const amountPaid = parseFloat(document.getElementById('amountPaid').value) || 0;
            const change = amountPaid - total;

            document.getElementById('subtotal').textContent = formatCurrency(subtotal);
            document.getElementById('totalAmount').textContent = formatCurrency(total);

            if (change < 0) {
                document.getElementById('change').textContent = 'Rp ' + Math.abs(parseInt(change)).toLocaleString('id-ID');
                document.getElementById('change').className = 'text-lg font-bold text-red-400';
            } else {
                document.getElementById('change').textContent = formatCurrency(change);
                document.getElementById('change').className = 'text-lg font-bold text-green-400';
            }
        }

        // Validate form before submit
        document.getElementById('transactionForm').addEventListener('submit', function(e) {
            if (items.length === 0) {
                e.preventDefault();
                alert('Tambahkan minimal satu barang');
                return false;
            }
        });

        // Initialize
        window.addEventListener('load', initializeItems);
    </script>
</x-app-layout>
