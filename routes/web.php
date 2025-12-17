<?php

use Illuminate\Support\Facades\Route;
use App\Models\sppd;
use App\Http\Controllers\SppdPdfController;

/*
|--------------------------------------------------------------------------
| LOGIN (BYPASS AUTH – DEMO MODE)
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {

    return redirect('/sppd');
})->name('login.store');



// ======================
// INDEX – TAMPIL DATA
// ======================
Route::get('/sppd', function () {
    $data = sppd::all();
    return view('sppd.index', compact('data'));
})->name('sppd.index');

// ======================
// CREATE – FORM INPUT
// ======================
Route::get('/sppd/create', function () {
    return view('sppd.create');
})->name('sppd.create');

// ======================
// STORE – SIMPAN DATA
// ======================
Route::post('/sppd', function () {
    sppd::create(request()->all());
    return redirect()->route('sppd.index');
})->name('sppd.store');


Route::get('/sppd/{id}/edit', function ($id) {
    $sppd = sppd::findOrFail($id);
    return view('sppd.edit', compact('sppd'));
})->name('sppd.edit');


Route::put('/sppd/{id}', function ($id) {
    $sppd = sppd::findOrFail($id);
    $sppd->update(request()->all());
    return redirect()->route('sppd.index');
})->name('sppd.update');


Route::delete('/sppd/{id}', function ($id) {
    sppd::destroy($id);
    return redirect()->route('sppd.index');
})->name('sppd.destroy');




Route::get('/sppd/{sppd}/conclusion.pdf', [SppdPdfController::class, 'download'])
    ->name('sppd.conclusion.pdf');


Route::get('/sppd/{sppd}/conclusion/preview', [SppdPdfController::class, 'stream'])
    ->name('sppd.conclusion.preview');
