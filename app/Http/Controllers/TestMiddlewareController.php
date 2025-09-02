<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class TestMiddlewareController extends Controller
{
    /**
     * Test method protected by 'permission' middleware.
     */
    public function testPermission(): string
    {
        return "You have the 'view members' permission!";
    }
}