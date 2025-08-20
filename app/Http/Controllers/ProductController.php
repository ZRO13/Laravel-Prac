<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(): string
    {
        $Productos = Producto::All();
        return response()->json($Productos, 200);
    }
    public function store(Request $request)
    {

        $validated = $request->validate([
            'name' => 'required|max:200',
            'precio' => 'required|max:20',
            'email_company' => 'required|max:200',
            'image_url' => 'required|max:200',
            'is_active' => 'required|in:True,False',
        ]);
        $producto = new Producto();
        $producto->name = $validated['name'];
        $producto->precio = $validated['precio'];
        $producto->email_company = $validated['email_company'];
        $producto->is_active = (bool) $validated['is_active'];
        $producto->image_url = $validated['image_url'];
        $producto->save();

        return response()->json([
            'msg' => "Product created successfully " . $producto,
        ], 200);
    }

       public function destroy($id)
    {
        $producto = Producto::find($id);
        if ($producto) {
            $producto->is_active=False;
            $producto->save();
            return response()->json("Player with id ".$id." was deleted successfully", 200);
        } else {
            $data = [
                'msg' => "producto not fount with id:" . $id,
            ];
            return response()->json($data, 404);
        }
    }
}
