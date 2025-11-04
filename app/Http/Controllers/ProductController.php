<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Intructor;
use App\Models\Menu;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(){
        $product = Product::all();

       return response()->json(
            $product
        );
    }
    public function menu(){
        $menu = Menu::all();
        return response()->json(
            $menu
        );
    }
    public function course(){
        $course = Course::all();
        return response()->json(
            $course
        );
    }
    public function intructor(){
        $intructor = Intructor::all();
        return response()->json(
            $intructor
        );
    }
    public function show($id){
        $product = Product::find($id);
        return response()->json(
            $product
        );

    }
}
