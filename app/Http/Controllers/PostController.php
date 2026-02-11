<?php

namespace App\Http\Controllers;

use App\Models\{Category,Post};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Post::class);
        $user = Auth::user();
        if ($user->hasRole('Admin')) {
            $posts = Post::with('category')->latest()->paginate(5);
        } else {
            $posts = Post::with('category')
                ->where('user_id', $user->id)
                ->latest()
                ->paginate(5);
        }
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $this->authorize('create', Post::class);
        $categories = Category::all();
        return view('posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Post::class);
        $validated = Validator::make($request->all(), [
            'category_id'  => 'required',
            'title'        => 'required',
            'slug'         => 'required',
            'text_content' => 'required',
            'image'        => 'nullable|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($validated->fails()) {
            return redirect()->back()->withErrors($validated)->withInput();
        }

        DB::beginTransaction();
        try {

            $validated = $validated->validated();
            $validated['user_id'] = Auth::user()->id;
            if ($request->hasFile('image')) {
                $validated['image'] = $this->customSaveImage($request->file('image'), 'post/post_image');
            }
            Post::create($validated);
            DB::commit();
            return redirect()->route('posts.index')->with('success', 'Post created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('posts.index')->with('error', 'Something went wrong. Please try again later.' . $e)->withInput();
        }
    }

    public function edit($id)
    {
        $post = Post::with('category')->findOrFail($id);
        $this->authorize('update', $post);
        $categories = Category::all();
        return view('posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $validated = Validator::make($request->all(), [
            'category_id'  => 'required',
            'title'        => 'required',
            'slug'         => 'required|unique:posts,slug,' . $id,
            'text_content' => 'required',
            'image'        => 'nullable|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($validated->fails()) {
            return redirect()->back()->withErrors($validated)->withInput();
        }

        DB::beginTransaction();
        try {

            $post = Post::with('category')->findOrFail($id);
            $this->authorize('update', $post);
            $validated = $validated->validated();

            if ($request->hasFile('image')) {
                $oldImage = $post->image;
                if (file_exists($oldImage)) @unlink($oldImage);
                $validated['image'] = $this->customSaveImage($request->file('image'), 'post/post_image');
            }

            $post->update($validated);
            DB::commit();
            return redirect()->route('posts.index')->with('success', 'Post updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('posts.index')->with('error', 'Something went wrong. Please try again later.')->withInput();
        }
    }

    public function destroy($id)
    {
        $post = Post::with('category')->findOrFail($id);
        $this->authorize('delete', $post);
        DB::beginTransaction();
        try {
            $post->delete();
            DB::commit();
            return redirect()->back()->with('success', 'Post deleted Successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Something went wrong. Please try again later.')->withInput();
        }
    }

    private function customSaveImage($file, $path)
    {
        $filename = uniqid() . time() . rand(10, 1000000) . '.' . $file->getClientOriginalExtension();
        Storage::disk('public')->putFileAs($path, $file, $filename);
        $fileUrl = 'storage/' . $path . '/' . $filename;
        return $fileUrl;
    }
}
