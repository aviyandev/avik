<?php

namespace App\Controllers;

use Avik\Flow\Http\Response;
use Avik\Canvas\View\Factory;

final class HomeController
{
    public function index(Factory $view): Response
    {
        return new Response(
            $view->make('home', [
                'title' => 'Welcome to Avik'
            ])->render()
        );
    }
}
