<?php
namespace App\Modules\TrackFin\Controllers;

use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    public function index()
    {
        return response()->json([
            'project' => 'TrackFin',
            'message' => 'Controller working'
        ]);
    }
}
