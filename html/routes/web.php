<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Tabuna\Breadcrumbs\Trail;

Route::middleware(['platform'])
    ->prefix('cp')
    ->group(function (): void {
        //  todo
    });
