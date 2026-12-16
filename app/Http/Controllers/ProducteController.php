<?php

namespace App\Http\Controllers;

use App\Models\Producte;
use App\Models\Categoria;
use App\Enums\Plataforma;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProducteController extends Controller
{
    public function index()
    {
        $productes = Producte::orderBy('nom')->get();
        $plataformes = Plataforma::cases();
        return view('productes.index', compact('productes', 'plataformes'));
    }

    public function perPlataforma(Plataforma $plataforma)
    {
        $productes = Producte::where('plataforma', $plataforma)->orderBy('nom')->get();
        $plataformes = Plataforma::cases();

        return view('productes.index', compact('productes', 'plataformes', 'plataforma'));
    }

    public function create() {
        $plataformes = Plataforma::cases();
        $categories = Categoria::all();
        return view('productes.create', compact('plataformes', 'categories'));
    }

    public function store(Request $request) {
        $request->merge(['sku' => strtoupper($request->sku)]);
        $validated = $request->validate([
            'sku' => 'required|max:12|regex:/-\d{4}$/|unique:productes,sku',
            'nom' => 'required|max:100',
            'plataforma' => ['required',
                Rule::enum(Plataforma::class)],
            'preu_venda' => 'required|numeric|decimal:0,2|min:10',
            'categoria_id' => 'required|exists:categories,id',
        ], [
            'sku.regex' => 'SKU no compleix el format requerit'
        ]);
        Producte::create($validated);
        return redirect()->route('productes.index')
            ->with('success', 'Producte creat');
    }
}
