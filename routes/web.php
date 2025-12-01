<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AprendizController;
// Si quieres que la raíz lleve a /aprendices solo para autenticados:
Route::redirect('/', '/aprendices')->middleware('auth');
Route::resource('aprendices', AprendizController::class)
->parameters(['aprendices' => 'aprendiz']);
Route::get('/dashboard', function () {
// Puedes redirigir al listado de aprendices
return redirect()->route('aprendices.index');
})->middleware(['auth', 'verified'])->name('dashboard');
// Rutas protegidas
Route::middleware(['auth'])->group(function () {
Route::resource('aprendices', AprendizController::class);
});
// ¡Importante para Breeze!
require __DIR__.'/auth.php';