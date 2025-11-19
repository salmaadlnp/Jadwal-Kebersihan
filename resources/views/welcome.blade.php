@extends('layouts.app')

@section('title', 'Beranda - Manajemen Jadwal Kebersihan')

@section('content')
<div class="px-4 py-6 sm:px-0">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-lg shadow-xl p-8 mb-8 text-white">
        <h1 class="text-4xl font-bold mb-4">
            <i class="fas fa-broom mr-3"></i>
            Sistem Manajemen Jadwal Kebersihan Gedung
        </h1>
        <p class="text-xl opacity-90">Kelola jadwal pembersihan gedung dengan mudah dan efisien</p>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total Area</p>
                    <p class="text-3xl font-bold text-gray-800">{{ \App\Models\Area::count() }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-4">
                    <i class="fas fa-map-marker-alt text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Petugas Aktif</p>
                    <p class="text-3xl font-bold text-gray-800">{{ \App\Models\Cleaner::where('status', 'active')->count() }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-4">
                    <i class="fas fa-users text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Jadwal Aktif</p>
                    <p class="text-3xl font-bold text-gray-800">{{ \App\Models\Schedule::whereIn('status', ['pending', 'in_progress'])->count() }}</p>
                </div>
                <div class="bg-purple-100 rounded-full p-4">
                    <i class="fas fa-calendar-alt text-purple-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            <i class="fas fa-bolt text-yellow-500 mr-2"></i>
            Aksi Cepat
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('schedules.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 px-6 rounded-lg text-center transition duration-200 shadow-md">
                <i class="fas fa-plus-circle mr-2"></i>
                Buat Jadwal Baru
            </a>
            <a href="{{ route('areas.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-4 px-6 rounded-lg text-center transition duration-200 shadow-md">
                <i class="fas fa-map-marked-alt mr-2"></i>
                Tambah Area
            </a>
            <a href="{{ route('cleaners.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-4 px-6 rounded-lg text-center transition duration-200 shadow-md">
                <i class="fas fa-user-plus mr-2"></i>
                Tambah Petugas
            </a>
        </div>
    </div>
</div>
@endsection