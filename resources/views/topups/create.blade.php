@extends('dashboard-layouts.layout')

@section('content')
<div class="max-w-xl mx-auto p-6 bg-white rounded-lg shadow">

    <h1 class="text-2xl font-bold mb-6 text-gray-800">
        Create Topup
    </h1>

    <form action="{{ route('topups.store') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Name Game -->
        <div>
            <label for="nama_game" class="block mb-1 font-medium text-gray-700">
                Game Name
            </label>
            <input
                type="text"
                id="nama_game"
                name="nama_game"
                required
                placeholder="Nama game"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <!-- ID Game -->
        <div>
            <label for="id_game" class="block mb-1 font-medium text-gray-700">
                Game ID
            </label>
            <input
                type="text"
                id="id_game"
                name="id_game"
                required
                placeholder="ID game"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <!-- Server -->
        <div>
            <label for="server" class="block mb-1 font-medium text-gray-700">
                Server
            </label>
            <input
                type="text"
                id="server"
                name="server"
                required
                placeholder="Server"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <!-- Nominal -->
        <div>
            <label for="nominal" class="block mb-1 font-medium text-gray-700">
                Nominal
            </label>
            <input
                type="text"
                id="nominal"
                name="nominal"
                required
                placeholder="Contoh: 86 Diamonds"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <!-- Harga -->
        <div>
            <label for="harga" class="block mb-1 font-medium text-gray-700">
                Harga
            </label>
            <input
                type="number"
                id="harga"
                name="harga"
                required
                placeholder="Harga"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <!-- Buttons -->
        <div class="flex justify-between items-center pt-4">
            <a href="{{ route('topups.index') }}"
               class="text-gray-600 hover:text-gray-800">
                ← Back
            </a>

            <button
                type="submit"
                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Create Topup
            </button>
        </div>

    </form>
</div>
@endsection
