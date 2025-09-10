<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use function PHPSTORM_META\type;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::latest('id')->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category = new Category();
        return view('admin.categories.create',compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $request->validate([
            'name_en'=>'required',
            'name_ar'=>'required',
            // 'description'=>'required',
        ]);

        $data = $request->except('_token','image');
        // $name = [
        //     'en'=>$request->name_en,
        //     'ar'=>$request->name_ar,

        // ];

        $desc = [
            'en'=>$request->description_en,
            'ar'=>$request->description_ar,
        ];




        // $category = Category::create($data);//because create method return category object
        $category = Category::create([
            // 'name'=>json_encode($name,JSON_UNESCAPED_UNICODE),
            'name'=> '',
            'description'=>json_encode($desc,JSON_UNESCAPED_UNICODE),
        ]);
        $img_name = rand().time().$request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('images'),$img_name);

        $category->image()->create([
            'path'=>$img_name
        ]);


        return redirect()
        ->route('admin.categories.index')
        ->with('msg','Category created successfuly')
        ->with('type','success');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name_en'=>'required',
            'name_ar'=>'required',
            // 'description'=>'required',
        ]);

        $data = $request->except('_token');


        $desc = [
            'en'=>$request->description_en,
            'ar'=>$request->description_ar,
        ];
        $category->update([
            'name'=>'',
            'description'=>json_encode($desc,JSON_UNESCAPED_UNICODE),
        ]);

        $data = $request->except('__token');
        $category->update($data);
        return redirect()->route('admin.categories.index')
        ->with('msg','Category updted successfully')
        ->with('typr','info');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
                return redirect()->route('admin.categories.index')
                ->with('msg','Category deleted successfully')
                ->with('typr','danger');

    }
}
