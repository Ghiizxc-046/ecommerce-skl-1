@extends('dashboard-layouts.layout')

@section('content')
<div class="max-w-xl mx-auto p-6 bg-white rounded-lg shadow">

    <h1 class="text-2xl font-bold mb-6 text-gray-800">
        Edit Game
    </h1>

    <form action="{{ route('game.update', $game->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- Title -->
        <div>
            <label for="title" class="block mb-1 font-medium text-gray-700">
                Title
            </label>
            <input
                type="text"
                id="title"
                name="title"
                required
                value="{{ $game->title }}"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Game title"
            >
        </div>

        <!-- Description -->
        <div>
            <label for="description" class="block mb-1 font-medium text-gray-700">
                Description
            </label>
            <input
                type="text"
                id="description"
                name="description"
                required
                value="{{ $game->description }}"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Game description"
            >
        </div>

        <!-- Release Date -->
        <div>
            <label for="release_date" class="block mb-1 font-medium text-gray-700">
                Release Date
            </label>
            <input
                type="date"
                id="release_date"
                name="release_date"
                required
                value="{{ $game->release_date }}"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <!-- Genre -->
        <div>
            <label for="genre" class="block mb-1 font-medium text-gray-700">
                Genre
            </label>
            <input
                type="text"
                id="genre"
                name="genre"
                required
                value="{{ $game->genre }}"
                class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Action, RPG, Adventure..."
            >
        </div>

        <!-- Game Select -->
        <div>
            <label for="game_id" class="block mb-1 font-medium text-gray-700">
                Game
            </label>
            <select
                id="game_id"
                name="game_id"
                required
                class="w-full px-4 py-2 border rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
                @foreach($games as $g)
                    <option value="{{ $g->id }}" {{ $g->id == $game->id ? 'selected' : '' }}>
                        {{ $g->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Buttons -->
        <div class="flex justify-between items-center pt-4">
            <a href="{{ route('game.index') }}"
               class="text-gray-600 hover:text-gray-800">
                ← Back
            </a>

            <button
                type="submit"
                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Update Game
            </button>
        </div>

    </form>
</div>
@endsection
