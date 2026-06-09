<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class BlockedDevice extends BaseController
{
    protected $v;
    protected $p;
    protected $r;

    function __construct()
    {
        $this->r = service('request');
        $this->v = \Config\Services::validation();
    }

    public function index()
    {
        $data = [
            'title' => 'Blocked'
        ];
        return view('blocked_device', $data);
    }
}
