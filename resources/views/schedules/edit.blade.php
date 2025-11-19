@extends('layouts.app')

@section('title', 'Edit Jadwal Kebersihan')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">
                <i class="fas fa-edit text-purple-600 mr-2"></i>
                Edit Jadwal Kebersihan
            </h1>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6">
            <form action="{{ route('schedules.update', $schedule) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label for="area_id" class="block text-gray-700 text-sm font-bold mb-2">
                        Area <span class="text-red-500">*</span>
                    </label>
                    <select name="area_id" id="area_id" 
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500 @error('area_id') border-red-500 @enderror" 
                        required>
                        <option value="">-- Pilih Area --</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}" {{ old('area_id', $schedule->area_id) == $area->id ? 'selected' : '' }}>
                                {{ $area->name }} ({{ $area->floor }})
                            </option>
                        @endforeach
                    </select>
                    @error('area_id')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="cleaner_id" class="block text-gray-700 text-sm font-bold mb-2">
                        Petugas <span class="text-red-500">*</span>
                    </label>
                    <select name="cleaner_id" id="cleaner_id" 
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500 @error('cleaner_id') border-red-500 @enderror" 
                        required>
                        <option value="">-- Pilih Petugas --</option>
                        @foreach($cleaners as $cleaner)
                            <option value="{{ $cleaner->id }}" {{ old('cleaner_id', $schedule->cleaner_id) == $cleaner->id ? 'selected' : '' }}>
                                {{ $cleaner->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('cleaner_id')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="schedule_date" class="block text-gray-700 text-sm font-bold mb-2">
                        Tanggal <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="schedule_date" id="schedule_date" 
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500 @error('schedule_date') border-red-500 @enderror" 
                        value="{{ old('schedule_date', $schedule->schedule_date->format('Y-m-d')) }}" required>
                    @error('schedule_date')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="start_time" class="block text-gray-700 text-sm font-bold mb-2">
                            Waktu Mulai <span class="text-red-500">*</span>
                        </label>
                        <input type="time" name="start_time" id="start_time" 
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500 @error('start_time') border-red-500 @enderror" 
                            value="{{ old('start_time', $schedule->start_time) }}" required>
                        @error('start_time')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="end_time" class="block text-gray-700 text-sm font-bold mb-2">
                            Waktu Selesai <span class="text-red-500">*</span>
                        </label>
                        <input type="time" name="end_time" id="end_time" 
                            class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500 @error('end_time') border-red-500 @enderror" 
                            value="{{ old('end_time', $schedule->end_time) }}" required>
                        @error('end_time')
                            <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="status" class="block text-gray-700 text-sm font-bold mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select name="status" id="status" 
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500 @error('status') border-red-500 @enderror" 
                        required>
                        <option value="pending" {{ old('status', $schedule->status) === 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="in_progress" {{ old('status', $schedule->status) === 'in_progress' ? 'selected' : '' }}>Sedang Berjalan</option>
                        <option value="completed" {{ old('status', $schedule->status) === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ old('status', $schedule->status) === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="notes" class="block text-gray-700 text-sm font-bold mb-2">
                        Catatan
                    </label>
                    <textarea name="notes" id="notes" rows="4" 
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500 @error('notes') border-red-500 @enderror">{{ old('notes', $schedule->notes) }}</textarea>
                    @error('notes')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <a href="{{ route('schedules.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-200">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                    <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-200">
                        <i class="fas fa-save mr-2"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection