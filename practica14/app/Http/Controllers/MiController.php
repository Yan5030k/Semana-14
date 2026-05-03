<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MiController extends Controller
{
    public function index()
    {
        $nombre = "Jhoan Ortega";
        $fechaNacimiento = "2005-10-31";
        $comidasFavoritas = ["Pizza", "Hamburguesa", "Lasaña"];

        return view('pagina', compact('nombre', 'fechaNacimiento', 'comidasFavoritas'));
    }

    public function cereales()
    {
        $cereales = [
            ['id' => 1, 'nombre' => 'Corn Flakes', 'marca' => 'Kellogg\'s', 'precio' => 3.99],
            ['id' => 2, 'nombre' => 'Frosted Flakes', 'marca' => 'Kellogg\'s', 'precio' => 4.49],
            ['id' => 3, 'nombre' => 'Cheerios', 'marca' => 'General Mills', 'precio' => 3.49],
            ['id' => 4, 'nombre' => 'Rice Krispies', 'marca' => 'Kellogg\'s', 'precio' => 3.79],
            ['id' => 5, 'nombre' => 'Cocoa Puffs', 'marca' => 'General Mills', 'precio' => 4.29],
        ];

        return view('cereales', compact('cereales'));
    }

    public function mariscos()
    {
        $mariscos = [
            ['id' => 1, 'nombre' => 'Camarones', 'tipo' => 'Marisco', 'precio' => 12.99],
            ['id' => 2, 'nombre' => 'Langosta', 'tipo' => 'Marisco', 'precio' => 24.99],
            ['id' => 3, 'nombre' => 'Mejillones', 'tipo' => 'Marisco', 'precio' => 9.99],
            ['id' => 4, 'nombre' => 'Almejas', 'tipo' => 'Marisco', 'precio' => 8.99],
            ['id' => 5, 'nombre' => 'Pulpo', 'tipo' => 'Marisco', 'precio' => 14.99],
        ];

        return view('mariscos', compact('mariscos'));
    }
}