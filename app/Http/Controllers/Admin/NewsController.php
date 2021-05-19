<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\NewsPostRequest;
use App\Models\News;
use Illuminate\Http\Request;
use Spatie\DbDumper\DbDumper;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.news.index')
            ->with(['all_news' => News::where('status','publish')
            ->get()]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.news.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(NewsPostRequest $request)
    {
        $data=$request->all();
        $data['user_id'] = auth()->id();
        $data['slug'] = \Str::slug($data['title']);
        $newNews = News::create($data);
        if (isset($request['news_ntags']) && $newNews) {
            $newNews->createTags($request['news_ntags']);
            return redirect()->route('admin.news.index');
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
    public function edit(News $news)
    {
        return view('admin.news.edit')->with(['news' => $news]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(NewsPostRequest $request,News $news)
    {
        $data=$request->except(['_token','_method','submit','news_ntags']);
        $data['slug'] =  \Str::slug($data['title']);
        if (isset($request["news_ntags"]) && News::where('id', $news->id)->update($data)) {
            $news->createTags($request["news_ntags"]);
            return redirect()->route('admin.news.index');
        }
        return redirect()->back()->withInput();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(News $news)
    {
        $news->delete();
        return redirect()->route('admin.news.index');
    }
}
