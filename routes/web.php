<?php

use App\Http\Controllers\SuperAdmin\AdminController;


Route::middleware(['auth'])
    ->prefix('super-admin')
    ->name('super-admin.')
    ->group(function()
    {

        Route::resource(
            'admins',
            AdminController::class
        );

    });