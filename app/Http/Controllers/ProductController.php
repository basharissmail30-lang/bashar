<?php

namespace App\Http\Controllers;

use App\Models\catergorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    // Display Products Page
    public function index()
    {
        $res = catergorie::all();
        return view('products.index', ['res' => $res]);
    }
    public function create()
    {
        return view('create');
    }
    public function store(Request $request)
    {
        $data = [
            'id' => $request->id,
            'name' => $request->name,
            'imagepath' => $request->imagepath,

        ];
        catergorie::create($data);
        return redirect()->route('products.index');
    }
}
