<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EquivalencyRequest;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function analyze(EquivalencyRequest $request)
        {
            dd($request);
        }
}
