<?php

use App\Livewire\Folder;
use App\Livewire\FolderContainer;
use App\Livewire\Setup;
use Illuminate\Support\Facades\Route;
use App\Livewire\Welcome;

Route::get('/', Welcome::class)->name('welcome');
Route::get('/setup', Setup::class)->name('setup');
Route::get('/folder/{id}', Folder::class)->name('folder');
