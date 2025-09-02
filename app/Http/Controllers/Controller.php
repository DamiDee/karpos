<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // Make sure this is used
use Illuminate\Foundation\Validation\ValidatesRequests; // Make sure this is used
use Illuminate\Routing\Controller as BaseController; // Make sure this is extended/aliased

class Controller extends BaseController // <--- Make sure it extends BaseController
{
    use AuthorizesRequests, ValidatesRequests; // <--- Make sure these traits are used
}