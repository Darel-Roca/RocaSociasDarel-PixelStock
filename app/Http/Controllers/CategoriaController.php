<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producte;
use App\Enums\Plataforma;

class CategoriaController extends Controller
{
    public function index()
    {
        $categories = Categoria::orderBy('nom')->get();
        $productes = Producte::withCount('categoria')->get();
        return view('categories.index', compact('categories', 'productes'));
    }
}
