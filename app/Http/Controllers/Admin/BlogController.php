<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlogPostRequest;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use function React\Promise\all;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $all_blogs = Blog::with('category')->get();
        $blog_category = BlogCategory::where(['status' => 'on'])->get();

        return view('admin.blog.index')->with(['all_blogs' => $all_blogs, 'blog_category' => $blog_category]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $blog_category = BlogCategory::where('status', 'on')->pluck('name', 'id')->all();

        return view('admin.blog.create')->with(['blog_category' => $blog_category]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(BlogPostRequest $request)
    {
        //dd($request);
        $data=$request->all();
        $data['user_id'] = auth()->id();
        $data['published_at'] = Carbon::now();
        $data['is_approved'] = 0;
        $data['slug'] = !empty($data['slug']) ? \Str::slug($data['slug']) : \Str::slug($data['title']);

        $newBlog = Blog::create($data);

        if (isset($request["blog_tags"]) && $newBlog) {
            $newBlog->createTags($request["blog_tags"]);
            return redirect()->route('admin.blog.index');
        }
        return redirect()->back()->withInput();
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Blog $blog)
    {
        $blog_category = BlogCategory::where('status', 'on')->pluck('name', 'id')->all();
        //dd($blog->tags->pluck('name'));
        //dd($blog->tags()->pluck('name')->all());
        return view('admin.blog.edit')->with(['blog_category' => $blog_category, 'blog' => $blog]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(BlogPostRequest $request, Blog $blog)
    {

        $data=$request->except(['_token','_method','submit','blog_tags']);
        $data['published_at'] = Carbon::now();
        $data['is_approved'] = 0;
        $data['slug'] = !empty($data['slug']) ? \Str::slug($data['slug']) : \Str::slug($data['title']);

        Blog::where('id', $blog->id)->update($data);
        if (isset($request["blog_tags"]) && $blog) {
            $blog->createTags($request["blog_tags"]);
            return redirect()->route('admin.blog.index');
        }
        return redirect()->back()->withInput();

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Blog $blog)
    {
        $blog->delete();
        return redirect()->route('admin.blog.index');
    }
}
