@extends('dashboard-layouts.layout')

@section('content')
<div class="p-6">

    <h1 class="text-3xl font-bold mb-6 text-gray-800">
        Topups List
    </h1>

    <a href="{{ route('topups.create') }}"
       class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
        + Create New Topup
    </a>

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 border text-left">No</th>
                    <th class="px-4 py-3 border text-left">Name</th>
                    <th class="px-4 py-3 border text-left">ID Game</th>
                    <th class="px-4 py-3 border text-left">Server</th>
                    <th class="px-4 py-3 border text-left">Nominal</th>
                    <th class="px-4 py-3 border text-left">Harga</th>
                    <th class="px-4 py-3 border text-left">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($topups as $topup)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border">{{ $loop->iteration }}</td>
                    <td class="px-4 py-2 border">{{ $topup->nama_game }}</td>
                    <td class="px-4 py-2 border">{{ $topup->id_game }}</td>
                    <td class="px-4 py-2 border">{{ $topup->server }}</td>
                    <td class="px-4 py-2 border">{{ $topup->nominal }}</td>
                    <td class="px-4 py-2 border">
                        Rp {{ number_format($topup->harga, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-2 border flex gap-2">
                        <a href="{{ route('topups.edit', $topup->id) }}"
                           class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 transition">
                            Edit
                        </a>

                        <form action="{{ route('topups.destroy', $topup->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Yakin mau hapus topup ini?')"
                                class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection
