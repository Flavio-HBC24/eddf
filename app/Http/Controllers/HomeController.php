<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Garante que só usuários logados acessem este controller
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Mostra a dashboard
     */
    public function index()
    {
        $user = Auth::user(); // pega o usuário logado
        return view('home', compact('user'));
    }
}
