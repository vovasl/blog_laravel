<?php

namespace App\Http\Controllers\Blog\Admin;

use \App\Http\Controllers\Blog\BaseController as GuestBaseController;

abstract class BaseController extends GuestBaseController
{
    public function __construct()
    {
        parent::__construct();

        $this->middleware('auth');
    }
}
