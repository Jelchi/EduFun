<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //
    public function show($id)
    {
        // Ambil kategori berdasarkan ID
        $category = Category::find($id);
        $categories = Category::all();


        // Ambil semua course yang memiliki category_id sesuai
        $courses = Course::where('category_id', $id)->get();


        return view('category', compact('category', 'courses', 'categories'));
    }
}
