<?php

use App\Models\Area;
use App\Models\Cleaner;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ==================== HOME ====================
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ==================== AREAS ====================
// Index - Tampilkan semua area
Route::get('/areas', function () {
    $areas = Area::latest()->get();
    return view('areas.index', compact('areas'));
})->name('areas.index');

// Create - Form tambah area
Route::get('/areas/create', function () {
    return view('areas.create');
})->name('areas.create');

// Store - Simpan area baru
Route::post('/areas', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'floor' => 'required|string|max:255',
        'description' => 'nullable|string',
    ]);

    Area::create($validated);

    return redirect()->route('areas.index')
        ->with('success', 'Area berhasil ditambahkan!');
})->name('areas.store');

// Edit - Form edit area
Route::get('/areas/{area}/edit', function (Area $area) {
    return view('areas.edit', compact('area'));
})->name('areas.edit');

// Update - Update area
Route::put('/areas/{area}', function (Request $request, Area $area) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'floor' => 'required|string|max:255',
        'description' => 'nullable|string',
    ]);

    $area->update($validated);

    return redirect()->route('areas.index')
        ->with('success', 'Area berhasil diperbarui!');
})->name('areas.update');

// Delete - Hapus area
Route::delete('/areas/{area}', function (Area $area) {
    $area->delete();

    return redirect()->route('areas.index')
        ->with('success', 'Area berhasil dihapus!');
})->name('areas.destroy');

// ==================== CLEANERS ====================
// Index - Tampilkan semua petugas
Route::get('/cleaners', function () {
    $cleaners = Cleaner::latest()->get();
    return view('cleaners.index', compact('cleaners'));
})->name('cleaners.index');

// Create - Form tambah petugas
Route::get('/cleaners/create', function () {
    return view('cleaners.create');
})->name('cleaners.create');

// Store - Simpan petugas baru
Route::post('/cleaners', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:255',
        'email' => 'required|email|unique:cleaners,email',
        'status' => 'required|in:active,inactive',
    ]);

    Cleaner::create($validated);

    return redirect()->route('cleaners.index')
        ->with('success', 'Petugas kebersihan berhasil ditambahkan!');
})->name('cleaners.store');

// Edit - Form edit petugas
Route::get('/cleaners/{cleaner}/edit', function (Cleaner $cleaner) {
    return view('cleaners.edit', compact('cleaner'));
})->name('cleaners.edit');

// Update - Update petugas
Route::put('/cleaners/{cleaner}', function (Request $request, Cleaner $cleaner) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:255',
        'email' => 'required|email|unique:cleaners,email,' . $cleaner->id,
        'status' => 'required|in:active,inactive',
    ]);

    $cleaner->update($validated);

    return redirect()->route('cleaners.index')
        ->with('success', 'Petugas kebersihan berhasil diperbarui!');
})->name('cleaners.update');

// Delete - Hapus petugas
Route::delete('/cleaners/{cleaner}', function (Cleaner $cleaner) {
    $cleaner->delete();

    return redirect()->route('cleaners.index')
        ->with('success', 'Petugas kebersihan berhasil dihapus!');
})->name('cleaners.destroy');

// ==================== SCHEDULES ====================
// Index - Tampilkan semua jadwal
Route::get('/schedules', function () {
    $schedules = Schedule::with(['area', 'cleaner'])->latest()->get();
    return view('schedules.index', compact('schedules'));
})->name('schedules.index');

// Create - Form tambah jadwal
Route::get('/schedules/create', function () {
    $areas = Area::all();
    $cleaners = Cleaner::where('status', 'active')->get();
    return view('schedules.create', compact('areas', 'cleaners'));
})->name('schedules.create');

// Store - Simpan jadwal baru
Route::post('/schedules', function (Request $request) {
    $validated = $request->validate([
        'area_id' => 'required|exists:areas,id',
        'cleaner_id' => 'required|exists:cleaners,id',
        'schedule_date' => 'required|date',
        'start_time' => 'required|date_format:H:i',
        'end_time' => 'required|date_format:H:i|after:start_time',
        'status' => 'required|in:pending,in_progress,completed,cancelled',
        'notes' => 'nullable|string',
    ]);

    Schedule::create($validated);

    return redirect()->route('schedules.index')
        ->with('success', 'Jadwal kebersihan berhasil ditambahkan!');
})->name('schedules.store');

// Edit - Form edit jadwal
Route::get('/schedules/{schedule}/edit', function (Schedule $schedule) {
    $areas = Area::all();
    $cleaners = Cleaner::where('status', 'active')->get();
    return view('schedules.edit', compact('schedule', 'areas', 'cleaners'));
})->name('schedules.edit');

// Update - Update jadwal
Route::put('/schedules/{schedule}', function (Request $request, Schedule $schedule) {
    $validated = $request->validate([
        'area_id' => 'required|exists:areas,id',
        'cleaner_id' => 'required|exists:cleaners,id',
        'schedule_date' => 'required|date',
        'start_time' => 'required|date_format:H:i',
        'end_time' => 'required|date_format:H:i|after:start_time',
        'status' => 'required|in:pending,in_progress,completed,cancelled',
        'notes' => 'nullable|string',
    ]);

    $schedule->update($validated);

    return redirect()->route('schedules.index')
        ->with('success', 'Jadwal kebersihan berhasil diperbarui!');
})->name('schedules.update');

// Delete - Hapus jadwal
Route::delete('/schedules/{schedule}', function (Schedule $schedule) {
    $schedule->delete();

    return redirect()->route('schedules.index')
        ->with('success', 'Jadwal kebersihan berhasil dihapus!');
})->name('schedules.destroy');