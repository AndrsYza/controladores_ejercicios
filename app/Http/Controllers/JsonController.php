<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Usuario;
use App\Models\Producto;
use App\Models\Comentario;
use App\Models\Articulo;
use Illuminate\Http\Request;

class JsonController extends Controller
{
    public function index()
    {
        $datos = [

            'productos' => Producto::all(),
            'usuarios' => Usuario::all(),
            'comentarios' => Comentario::all(),
            'categorias' => Categoria::all(),
            'articulos' => Articulo::all(),
        ];
        return response()->json($datos);

    }
}
