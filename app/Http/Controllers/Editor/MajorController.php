<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\College;
use Illuminate\Http\Request;

class MajorController extends Controller
{
    public function index(College $college)
    {
        return response()->json(
            $college->majors()
                ->orderBy('name')
                ->get(['id', 'name'])
        );
    }
}
