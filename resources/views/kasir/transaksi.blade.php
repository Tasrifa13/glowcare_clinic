<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir GlowCare Clinic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>

<body class="bg-pink-50 min-h-screen">

<div class="flex">

    <aside class="w-64 bg-white min-h-screen shadow-lg p-6">
        <h2 class="text-2xl font-bold text-pink-600 mb-8">GlowCare</h2>

        <nav class="space-y-3">
            <a href="#" class="block bg-pink-500 text-white px-4 py-3 rounded-xl">Input Transaksi</a>
            <!-- <a href="{{ route('kasir.customer.create') }}" class="block text-gray-700 hover:bg-pink-100 px-4 py-3 rounded-xl">Tambah Customer</a>
            <a href="#" class="block text-gray-700 hover:bg-pink-100 px-4 py-3 rounded-xl">Riwayat Transaksi</a>
            <a href="#" class="block text-gray-700 hover:bg-pink-100 px-4 py-3 rounded-xl">Cetak Struk</a> -->
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="mt-10">
            @csrf
            <button class="w-full bg-red-500 text-white py-3 rounded-xl">
                Logout
            </button>
        </form>
    </aside>

    <main class="flex-1 p-8">

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">
                Kasir {{ $branch->branch_name ?? '-' }}
            </h1>
            <p class="text-gray-500">
                Input transaksi dan pelayanan customer cabang {{ $branch->city ?? '-' }}.
            </p>
        </div>

        <div class="grid grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-5 rounded-2xl shadow">
                <p class="text-gray-500">Transaksi Hari Ini</p>
                <h3 class="text-2xl font-bold text-pink-600">{{ $todayTransactions ?? 0 }}</h3>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow">
                <p class="text-gray-500">Pendapatan Hari Ini</p>
                <h3 class="text-2xl font-bold text-pink-600">
                    Rp {{ number_format($todayRevenue ?? 0, 0, ',', '.') }}
                </h3>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow">
                <p class="text-gray-500">Customer Hari Ini</p>
                <h3 class="text-2xl font-bold text-pink-600">{{ $todayCustomers ?? 0 }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Input Transaksi Treatment</h2>

            <form method="POST" action="{{ route('kasir.transaksi.store') }}">
                @csrf

                <div class="grid grid-cols-2 gap-6">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Customer</label>
                        <select id="customerSelect" name="customer_id" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                            <option value="">Cari Customer...</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">
                                    {{ $customer->customer_code }} - {{ $customer->customer_name }} -
                                    {{ \Carbon\Carbon::parse($customer->birth_date)->format('d M Y') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-600 mb-2">Metode Pembayaran</label>
                        <select name="payment_method" class="w-full border rounded-xl px-4 py-3">
                            <option value="cash">Cash</option>
                            <option value="transfer">Transfer</option>
                            <option value="ewallet">E-Wallet / QRIS</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-600 mb-2">Treatment</label>
                        <select id="treatment" class="w-full border rounded-xl px-4 py-3">
                            <option value="" data-price="0" data-name="">Pilih Treatment</option>
                            @foreach ($treatments as $treatment)
                                <option value="{{ $treatment->id }}"
                                        data-name="{{ $treatment->treatment_name }}"
                                        data-price="{{ $treatment->price }}">
                                    {{ $treatment->treatment_name }} - Rp {{ number_format($treatment->price, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-600 mb-2">Qty</label>
                        <input id="qty" type="number" min="1" class="w-full border rounded-xl px-4 py-3" value="1">
                    </div>

                    <div>
                        <label class="block text-gray-600 mb-2">Harga</label>
                        <input id="price" type="text" class="w-full border rounded-xl px-4 py-3 bg-gray-50" value="0" readonly>
                    </div>

                    <div>
                        <label class="block text-gray-600 mb-2">Diskon</label>
                        <input id="discount" name="discount" type="number" min="0" class="w-full border rounded-xl px-4 py-3" value="0">
                    </div>

                </div>

                <div class="mt-6">
                    <button type="button" id="addTreatmentBtn" class="bg-pink-500 text-white px-6 py-3 rounded-xl">
                        + Tambah Treatment
                    </button>
                </div>

                <div class="mt-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-3">Daftar Treatment Dipilih</h3>

                    <table class="w-full border rounded-xl overflow-hidden">
                        <thead class="bg-pink-100">
                            <tr class="text-left">
                                <th class="p-3">Treatment</th>
                                <th class="p-3">Qty</th>
                                <th class="p-3">Harga</th>
                                <th class="p-3">Subtotal</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cartBody">
                            <tr id="emptyCart">
                                <td colspan="5" class="p-4 text-center text-gray-500">
                                    Belum ada treatment dipilih
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div id="hiddenInputs"></div>

                <div class="mt-6 bg-pink-50 p-5 rounded-xl">
                    <div class="flex justify-between mb-2">
                        <span>Subtotal</span>
                        <strong id="subtotalText">Rp 0</strong>
                    </div>

                    <div class="flex justify-between mb-2">
                        <span>Diskon</span>
                        <strong id="discountText">Rp 0</strong>
                    </div>

                    <div class="flex justify-between text-xl text-pink-600">
                        <span>Grand Total</span>
                        <strong id="grandTotalText">Rp 0</strong>
                    </div>
                </div>

                <div class="flex gap-4 mt-6">
                    <button type="submit" class="bg-pink-500 text-white px-6 py-3 rounded-xl">
                        Simpan Transaksi
                    </button>

                    <button type="button" onclick="resetCart()" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-xl">
                        Reset
                    </button>

                    <button type="button" class="bg-purple-500 text-white px-6 py-3 rounded-xl">
                        Cetak Struk
                    </button>
                </div>
                <input type="hidden" name="total" id="totalInput">
                <input type="hidden" name="grand_total" id="grandTotalInput">
            </form>
        </div>

    </main>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $('#customerSelect').select2({
        placeholder: "Cari customer...",
        allowClear: true,
        width: '100%'
    });

    const treatmentSelect = document.getElementById('treatment');
    const priceInput = document.getElementById('price');
    const qtyInput = document.getElementById('qty');
    const discountInput = document.getElementById('discount');

    const cartBody = document.getElementById('cartBody');
    const hiddenInputs = document.getElementById('hiddenInputs');

    const subtotalText = document.getElementById('subtotalText');
    const discountText = document.getElementById('discountText');
    const grandTotalText = document.getElementById('grandTotalText');

    let cart = [];

    function formatRupiah(value) {
        return 'Rp ' + Number(value).toLocaleString('id-ID');
    }

    function updatePrice() {
        const selectedOption = treatmentSelect.options[treatmentSelect.selectedIndex];
        const price = Number(selectedOption.getAttribute('data-price')) || 0;
        priceInput.value = price;
    }

    function addTreatment() {
        const selectedOption = treatmentSelect.options[treatmentSelect.selectedIndex];

        const treatmentId = treatmentSelect.value;
        const treatmentName = selectedOption.getAttribute('data-name');
        const price = Number(selectedOption.getAttribute('data-price')) || 0;
        const qty = Number(qtyInput.value) || 1;

        if (!treatmentId) {
            alert('Pilih treatment dulu.');
            return;
        }

        const existingIndex = cart.findIndex(item => item.treatment_id === treatmentId);

        if (existingIndex !== -1) {
            cart[existingIndex].qty += qty;
            cart[existingIndex].subtotal = cart[existingIndex].qty * cart[existingIndex].price;
        } else {
            cart.push({
                treatment_id: treatmentId,
                treatment_name: treatmentName,
                qty: qty,
                price: price,
                subtotal: price * qty
            });
        }

        treatmentSelect.value = '';
        qtyInput.value = 1;
        priceInput.value = 0;

        renderCart();
    }

    function removeTreatment(index) {
        cart.splice(index, 1);
        renderCart();
    }

    function renderCart() {
        cartBody.innerHTML = '';
        hiddenInputs.innerHTML = '';

        if (cart.length === 0) {
            cartBody.innerHTML = `
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">
                        Belum ada treatment dipilih
                    </td>
                </tr>
            `;
        }

        cart.forEach((item, index) => {
            cartBody.innerHTML += `
                <tr class="border-b">
                    <td class="p-3">${item.treatment_name}</td>
                    <td class="p-3">${item.qty}</td>
                    <td class="p-3">${formatRupiah(item.price)}</td>
                    <td class="p-3 font-bold text-pink-600">${formatRupiah(item.subtotal)}</td>
                    <td class="p-3">
                        <button type="button" onclick="removeTreatment(${index})" class="text-red-500 font-semibold">
                            Hapus
                        </button>
                    </td>
                </tr>
            `;

            hiddenInputs.innerHTML += `
                <input type="hidden" name="treatments[${index}][treatment_id]" value="${item.treatment_id}">
                <input type="hidden" name="treatments[${index}][qty]" value="${item.qty}">
                <input type="hidden" name="treatments[${index}][price]" value="${item.price}">
                <input type="hidden" name="treatments[${index}][subtotal]" value="${item.subtotal}">
            `;
        });

        calculateTotal();
    }

    function calculateTotal() {
        const subtotal = cart.reduce((total, item) => total + item.subtotal, 0);
        const discount = Number(discountInput.value) || 0;
        const grandTotal = Math.max(subtotal - discount, 0);

        subtotalText.innerText = formatRupiah(subtotal);
        discountText.innerText = formatRupiah(discount);
        grandTotalText.innerText = formatRupiah(grandTotal);

        document.getElementById('totalInput').value = subtotal;
        document.getElementById('grandTotalInput').value = grandTotal;
    }

    function resetCart() {
        cart = [];
        discountInput.value = 0;
        treatmentSelect.value = '';
        qtyInput.value = 1;
        priceInput.value = 0;
        renderCart();
    }

    treatmentSelect.addEventListener('change', updatePrice);
    discountInput.addEventListener('input', calculateTotal);
    document.getElementById('addTreatmentBtn').addEventListener('click', addTreatment);

    updatePrice();
    renderCart();
</script>

</body>
</html>