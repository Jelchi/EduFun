<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Writer;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    //
    public function index()
    {
        $courses = Course::orderBy('date', 'desc')
            ->limit(2)
            ->with(['writer', 'category'])
            ->get();
        $categories = Category::all();

        return view('home', compact('courses', 'categories'));
    }

    public function show($id)
    {
        $course = Course::find($id);
        $categories = Category::all();

        return view('course', compact(['course', 'categories']));
    }

    public function about_us()
    {
        $categories = Category::all();
        return view('about', compact('categories'));
    }
}
