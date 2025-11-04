<?php

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard\Dashboard;
use App\Livewire\Produto\ProdutoCreate;
use App\Livewire\Produto\ProdutoEdit;
use App\Livewire\Produto\ProdutoIndex;
use App\Livewire\Usuario\UsuarioCreate;
use Illuminate\Support\Facades\Route;

Route::get('/usuarios', UsuarioCreate::class, 'store');
Route::get('/login', Login::class);

Route::get('/dash', Dashboard::class)->name('dashboard');

Route::get('/produtos', ProdutoCreate::class, 'store')->name('produto.create');
Route::get('/produtos/index', ProdutoIndex::class, 'index')->name('produto.index');
Route::get('/produtos/edit/{id}', ProdutoEdit::class, 'edit')->name('produto.edit');