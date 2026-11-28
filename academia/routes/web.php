<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\AulaController;
use App\Http\Controllers\CadastroProfessorController;
use App\Http\Controllers\ImcController;
use App\Http\Controllers\ModalidadeController;
use App\Http\Controllers\PlanoController;
use App\Http\Controllers\ProfessorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/imc', [ImcController::class, 'show'])->name('imc');
Route::post('/imc', [ImcController::class, 'calculate'])->name('imc.calculate');
Route::get('/alunos', [AlunoController::class, 'index'])->name('alunos.index');
Route::post('/alunos', [AlunoController::class, 'store'])->name('alunos.store');
Route::get('/login', [AlunoController::class, 'loginForm'])->name('alunos.login');
Route::post('/login', [AlunoController::class, 'login'])->middleware('throttle:5,1')->name('alunos.login.store');
Route::middleware('aluno.auth')->group(function (): void {
    Route::get('/minha-area', [AlunoController::class, 'minhaArea'])->name('alunos.area');
    Route::post('/logout', [AlunoController::class, 'logout'])->name('alunos.logout');
});
Route::get('/cadastro-professores', [CadastroProfessorController::class, 'index'])->name('professores.cadastro');
Route::post('/cadastro-professores', [CadastroProfessorController::class, 'store'])->name('professores.cadastro.store');
Route::post('/agendamentos', [AgendamentoController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('agendamentos.store');

Route::get('/professores', [ProfessorController::class, 'index'])->name('professores.index');
Route::get('/professores/{professor}', [ProfessorController::class, 'show'])->whereNumber('professor')->name('professores.show');
Route::get('/planos', [PlanoController::class, 'index'])->name('planos.index');
Route::get('/planos/{plano}', [PlanoController::class, 'show'])->whereNumber('plano')->name('planos.show');
Route::get('/modalidades', [ModalidadeController::class, 'index'])->name('modalidades.index');
Route::get('/modalidades/{modalidade}', [ModalidadeController::class, 'show'])->whereNumber('modalidade')->name('modalidades.show');
Route::get('/aulas', [AulaController::class, 'index'])->name('aulas.index');
Route::post('/aulas/reservas', [AulaController::class, 'store'])->middleware('throttle:10,1')->name('aulas.store');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/{recurso}', [AdminController::class, 'index'])->whereIn('recurso', ['professores', 'planos', 'modalidades', 'aulas'])->name('resources.index');
    Route::get('/{recurso}/novo', [AdminController::class, 'create'])->whereIn('recurso', ['professores', 'planos', 'modalidades', 'aulas'])->name('resources.create');
    Route::post('/{recurso}', [AdminController::class, 'store'])->whereIn('recurso', ['professores', 'planos', 'modalidades', 'aulas'])->name('resources.store');
    Route::get('/{recurso}/{id}/editar', [AdminController::class, 'edit'])->whereIn('recurso', ['professores', 'planos', 'modalidades', 'aulas'])->whereNumber('id')->name('resources.edit');
    Route::put('/{recurso}/{id}', [AdminController::class, 'update'])->whereIn('recurso', ['professores', 'planos', 'modalidades', 'aulas'])->whereNumber('id')->name('resources.update');
    Route::delete('/{recurso}/{id}', [AdminController::class, 'destroy'])->whereIn('recurso', ['professores', 'planos', 'modalidades', 'aulas'])->whereNumber('id')->name('resources.destroy');
});
