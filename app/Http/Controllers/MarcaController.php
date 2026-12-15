<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Http\Request;

class MarcaController extends Controller
{
    /**
     * Muestra el listado de marcas.
     */
    public function index()
    {
        $marcas = Marca::orderBy('nombre')->get();

        return view('marcas.index', compact('marcas'));
    }
}
