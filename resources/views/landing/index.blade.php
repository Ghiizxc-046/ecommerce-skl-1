@extends('dashboard-layouts.layout')

@section('content')

<div class="min-h-screen bg-gray-50">
    <!-- PEMISAH -->
<div class="bg-gray-100 py-8">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <h2 class="text-2xl font-bold mb-4">Kenapa Harus Topup di Sini?</h2>

        <div class="grid md:grid-cols-3 gap-6 mt-6">
            <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
                <h3 class="font-bold text-blue-600 mb-2">⚡ Super Cepat</h3>
                <p class="text-sm text-gray-600">Proses otomatis 24 jam nonstop.</p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
                <h3 class="font-bold text-blue-600 mb-2">🔒 Aman</h3>
                <p class="text-sm text-gray-600">Tanpa perlu password akun game.</p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
                <h3 class="font-bold text-blue-600 mb-2">💎 Murah</h3>
                <p class="text-sm text-gray-600">Harga lebih hemat dari kompetitor.</p>
            </div>
        </div>
    </div>
</div>


    <!-- HERO -->
    <section class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white py-24">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h1 class="text-5xl font-extrabold mb-6">
                Topup Game Cepat & Aman ⚡
            </h1>
            <p class="text-lg mb-8 opacity-90">
                Proses instan, harga termurah, dan terpercaya ribuan gamer Indonesia.
            </p>
            <a href="#produk"
               class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-200 transition">
                Lihat Produk
            </a>
        </div>
    </section>

    <!-- PRODUK -->
    <section id="produk" class="py-20">
        <div class="max-w-6xl mx-auto px-6">

            <h2 class="text-3xl font-bold text-center mb-12">
                🔥 Produk Populer
            </h2>

            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-8">

                @foreach ($topups as $item)
                <div class="bg-white rounded-xl shadow-lg hover:scale-105 transition transform p-6 relative">

                    <span class="absolute top-3 right-3 bg-red-500 text-white text-xs px-3 py-1 rounded-full">
                        POPULER
                    </span>
                    <span class="absolute top-3 left-3 bg-green-500 text-white text-xs px-2 py-0 rounded">
                        DISKON
                    </span>


                    <h3 class="text-xl font-bold mb-2">
                        {{ $item->nama_game }}
                    </h3>

                    <p class="text-gray-500 text-sm mb-1">
                        Nominal : {{ $item->nominal }}
                    </p>

                    <p class="text-gray-500 text-sm mb-4">
                        Server : {{ $item->server }}
                    </p>

                    <p class="text-blue-600 font-bold text-2xl mb-4">
                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                    </p>

                    <button 
                        type="button"
                        onclick="openModal('{{ $item->id }}','{{ $item->nama_game }}','{{ $item->nominal }}','{{ $item->harga }}')" 
                        class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 hover:shadow-lg transition duration-300">
                        
                        Beli Sekarang
                    </button>

                </div>
                @endforeach

            </div>
        </div>
    </section>

</div>


<!-- ================= MODAL ================= -->
<div id="orderModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-6 relative">

        <h2 class="text-xl font-bold mb-4 text-center">
            Form Order
        </h2>

    <form method="POST" action="{{ route('orders.make') }}">
            @csrf

            <!-- WAJIB ADA -->
            <input type="hidden" id="product_id" name="topup_id">

            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1">Game</label>
                <input type="text" id="product_name"
                    class="w-full border rounded-lg px-3 py-2 bg-gray-100"
                    readonly>
            </div>

            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1">Nominal</label>
                <input type="text" id="product_nominal"
                    class="w-full border rounded-lg px-3 py-2 bg-gray-100"
                    readonly>
            </div>

            <div class="mb-3">
                <label class="block text-sm font-semibold mb-1">Harga</label>
                <input type="text" id="product_price"
                    class="w-full border rounded-lg px-3 py-2 bg-gray-100"
                    readonly>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold mb-1">Jumlah</label>
                <input type="number" 
                    name="qty"
                    min="1" 
                    value="1"
                    class="w-full border rounded-lg px-3 py-2">
            </div>

            <!-- PAYMENT (WAJIB karena enum) -->
            <div class="mb-4">
                <label class="block text-sm font-semibold mb-1">Metode Pembayaran</label>
                <select name="payment"
                        class="w-full border rounded-lg px-3 py-2">
                    <option value="qris">QRIS</option>
                    <option value="transfer">Transfer</option>
                    <option value="cod">COD</option>
                </select>
            </div>

            <div class="flex justify-between">
                <button type="button"
                        onclick="closeModal()"
                        class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500">
                    Batal
                </button>

                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    Pesan
                </button>
            </div>
        </form>


        <button onclick="closeModal()" 
                class="absolute top-3 right-3 text-gray-500 hover:text-black">
            ✕
        </button>

    </div>
</div>


<script>
function openModal(id, name, nominal, harga) {
    const modal = document.getElementById('orderModal');

    modal.classList.remove('hidden');
    modal.classList.add('flex');

    document.getElementById('product_id').value = id;
    document.getElementById('product_name').value = name;
    document.getElementById('product_nominal').value = nominal;
    document.getElementById('product_price').value =
        "Rp " + new Intl.NumberFormat('id-ID').format(harga);
}

function closeModal() {
    const modal = document.getElementById('orderModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>

@endsection
