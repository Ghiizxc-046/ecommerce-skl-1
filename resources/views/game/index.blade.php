@extends('dashboard-layouts.layout')

@section('content')
<div class="p-6">

    <h1 class="text-3xl font-bold mb-6 text-gray-800">
        Games List
    </h1>

    <a href="{{ route('game.create') }}"
       class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
        + Create New Game
    </a>

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 border text-left">Title</th>
                    <th class="px-4 py-3 border text-left">Description</th>
                    <th class="px-4 py-3 border text-left">Release Date</th>
                    <th class="px-4 py-3 border text-left">Genre</th>
                    <th class="px-4 py-3 border text-left">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($game as $gm)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border">{{ $gm->title }}</td>
                    <td class="px-4 py-2 border">{{ $gm->description }}</td>
                    <td class="px-4 py-2 border">{{ $gm->release_date }}</td>
                    <td class="px-4 py-2 border">{{ $gm->genre }}</td>
                    <td class="px-4 py-2 border flex gap-2">
                        <a href="{{ route('game.edit', $gm->id) }}"
                           class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 transition">
                            Edit
                        </a>

                        <form action="{{ route('game.destroy', $gm->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition"
                                onclick="return confirm('Yakin mau hapus game ini?')">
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
