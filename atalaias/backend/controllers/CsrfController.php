<?php

declare(strict_types=1);

namespace Atalaia\Controllers;

use Atalaia\Support\Csrf;
use Atalaia\Support\Response;
use Atalaia\Support\Session;

class CsrfController
{
    public function show(): void
    {
        Session::start();
        Response::json([
            'status' => 'ok',
            'csrf_token' => Csrf::token(),
        ], 200);
    }
}
