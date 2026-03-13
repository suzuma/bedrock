<?php

declare(strict_types=1);

namespace App\Controllers\Dashboard;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function __construct() {}

    public function index(): string
    {
         return "Hola Mundo";
       /* return $this->render('welcome.twig', [
            'empresa' => _EMPRESA_,
        ]);
       */
    }
}