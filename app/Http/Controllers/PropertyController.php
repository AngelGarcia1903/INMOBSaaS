<?php

namespace App\Http\Controllers;


use App\Models\Property; // Importamos el modelo
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index()
    {
        // El ORM Eloquent en acción: Trae todas las propiedades
        $properties = Property::all();

        // Retornamos una vista llamada 'catalog' y le pasamos los datos
        return view('properties.catalog', compact('properties'));
    }
}
