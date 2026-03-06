@extends('dashboard-layouts.layout')

@section('content')
<div class="max-w-xl mx-auto p-6 bg-white rounded-lg shadow">

    <h1 class="text-2xl font-bold mb-6 text-gray-800">
        Edit Topup
    </h1>

    <form action="{{ route('topups.update', $topup->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- Game Name -->
        <div>
            <label for="name" class="block mb-1 font-medium text-gray-700">
                Game Name
            </label>
            <input
                type="text"
                id="name"
                name="name"
                required
                value="{{ $topup->name }}"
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
                value="{{ $topup->id_game }}"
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
                value="{{ $topup->server }}"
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
                value="{{ $topup->nominal }}"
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
                value="{{ $topup->harga }}"
                placeholder="Harga"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <!-- Topup Select -->
        <div>
            <label for="topup_id" class="block mb-1 font-medium text-gray-700">
                Topup
            </label>
            <select
                id="topup_id"
                name="topup_id"
                required
                class="w-full px-4 py-2 border rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
                @foreach($topups as $top)
                    <option value="{{ $top->id }}"
                        {{ $top->id == $topup->id ? 'selected' : '' }}>
                        {{ $top->name }}
                    </option>
                @endforeach
            </select>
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
                Update Topup
            </button>
        </div>

    </form>
</div>
@endsection
