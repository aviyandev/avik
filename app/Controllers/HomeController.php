<?php

namespace App\Controllers;

use Avik\Flow\Http\Response;

final class HomeController
{
    public function index(): Response
    {
        return Response::make(
            view('home', [
                'title' => 'Welcome to Avik Framework'
            ])
        );
    }
}