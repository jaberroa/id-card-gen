<?php

use App\Military\MilitaryModuleRegistry;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'dashboard')->name('dashboard');
Route::livewire('/studio', 'studio.card-designer')->name('studio.designer');
Route::livewire('/organizations', 'organizations.organization-manager')->name('organizations.index');
Route::livewire('/contacts', 'contacts.contact-directory')->name('contacts.index');
Route::livewire('/contacts/nuevo', 'contacts.contact-editor')->name('contacts.create');
Route::livewire('/contacts/{contact}/editar', 'contacts.contact-editor')->name('contacts.edit');
Route::livewire('/contacts/importar', 'contacts.csv-importer')->name('contacts.import');

Route::livewire('/militar/personal', 'military.personal-manager')->name('military.personal');
Route::livewire('/militar/personal/{id}', 'military.personal-show')->name('military.personal.show');
Route::livewire('/militar/modulo/{slug}', 'military.module-crud')
    ->whereIn('slug', MilitaryModuleRegistry::slugs())
    ->name('military.module');
