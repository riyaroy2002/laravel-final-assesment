<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CategoriesController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Category::class);
        $categories = Category::latest()->paginate(5);
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        $this->authorize('create', Category::class);
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Category::class);
        $validated = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:categories,slug'
        ]);

        if ($validated->fails()) {
            return back()->withErrors($validated)->withInput();
        }

        DB::beginTransaction();

        try {

            Category::create($validated->validated());
            DB::commit();
            return redirect()->route('categories.index')->with('success', 'Category Created Successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong');
        }
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $this->authorize('update', $category);
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $this->authorize('update', $category);

        $validated = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:categories,slug,' .$id
        ]);

        if ($validated->fails()) {
            return back()->withErrors($validated)->withInput();
        }

        DB::beginTransaction();

        try {

            $category->update($validated->validated());
            DB::commit();
            return redirect()->route('categories.index')->with('success', 'Category Updated Successfully');

        } catch (\Exception $e) {

            DB::rollBack();
            return back()->with('error', 'Something went wrong');
        }
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $this->authorize('delete', $category);

        DB::beginTransaction();

        try {

            $category->delete();
            DB::commit();
            return back()->with('success', 'Category Deleted Successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong');
        }
    }
}
