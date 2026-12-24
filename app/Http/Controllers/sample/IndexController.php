<?php

namespace App\Http\Controllers\sample;

use App\Http\Controllers\Controller;

class IndexController extends Controller
{
    public function show()
    {
        return 'Hello';
    }

    public function showID($id)
    {
        return "Hello {$id}";
    }
}
