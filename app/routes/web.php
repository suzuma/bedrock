<?php

use App\Controllers\Dashboard\DashboardController;

// Página de inicio
$router->get('/', [DashboardController::class, 'index']);
