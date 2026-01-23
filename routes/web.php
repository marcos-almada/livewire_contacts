<?php

use App\Livewire\MainComponent;
use Illuminate\Support\Facades\Route;

Route::get('/', MainComponent::class)->name('home');

Route::livewire('/confirm-delete/{id}', 'confirm-delete')->name('contacts.delete');
