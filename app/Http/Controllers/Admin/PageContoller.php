<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;
use App\Models\Categories;
use Illuminate\Support\Str;
use App\Http\Traits\QueryTraits;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PageContoller extends Controller
{
    use QueryTraits;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user          = $this->getUser();
        $username      = $this->getUserName();
        return view('admin.page.index', compact('user', 'username'));
    }


    public function getPageData()
    {

        $pages          = Datatables::of(Page::with('user')->orderBy('id', 'desc'))
            ->editColumn('created_at', function ($request) {
                return $request->created_at->format('F j, Y, g:i a'); // human readable format
            })
            ->addColumn('action', function (Page $Page) {
                return $this->action($Page->id);
            })
            ->make(true);

        return $pages;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (userHasAbility('create', 'App\Models\Page') || userid() == 1) {

            $categories = Categories::whereNotNull('parent_id')->where('parent_id', 9)->get();
            $insights = Categories::whereNotNull('parent_id')->where('parent_id', 8)->get();
            $user          = $this->getUser();
            $username      = $this->getUserName();
            return view('admin.page.create', compact('user', 'username', 'categories', 'insights'));
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StorePageRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StorePageRequest $request)
    {

        if (userHasAbility('create', 'App\Models\Page') || userid() == 1) {
            try {
                $page = new Page;
                $page->title            = $request->input('title');
                $page->description      = $request->input('description');
                $page->date             = $request->input('date');
                // Convert quotes within HTML tags to entities
                $content = preg_replace_callback('/<(p|h[1-6]|span|a|strong|em|ul|ol|li)([^>]*)>(.*?)<\/\1>/is', function ($matches) {
                    return '<' . $matches[1] . $matches[2] . '>' .
                        str_replace(["'", '"'], ["&#39;", "&quot;"], $matches[3]) .
                        '</' . $matches[1] . '>';
                }, $request->content);

                $page->content = trim(strip_tags($content, '<span><br><p><a><strong><em><ul><ol><li><h1><h2><h3><h4><h5><h6>'));
                $page->content_html     = trim($request->content);
                $page->slug             = Str::of($request->title)->slug('-');
                $page->status           = $request->input('status');
                $page->type             = $request->input('type');
                $page->sub_category     = $request->sub_category;
                // $page->lang             = $request->input('lang');
                $page->user_id          = $this->getUserId();
                $page->thumbnail        = $request->thumbnail;

                $page->meta_title       = $request->input('meta_title');
                $page->meta_description = $request->input('meta_description');
                $page->meta_keywords    = $request->input('meta_keywords');
                $page->h1_tag           = $request->input('h1_tag');


                // if ($request->hasFile('thumbnail')) {
                //     $file = $request->file('thumbnail');
                //     $path = $file->storeAs('images/page/thumbnail', $this->generateUniqueFileName($file, 'images/page/thumbnail'));
                //     $page->thumbnail   = $path;
                // }

                $page->save();

                return response()->json([
                    'status'    => 'success',
                    'message'   => 'Page has been added!',
                ]);
            } catch (\Throwable $e) {
                return response()->json([
                    'status'    => 'error',
                    'message'   => $e->getMessage(),
                ]);
            }
        } else {
            abort(403, 'Unauthorized action.');
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Page  $page
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (userHasAbility('edit', 'App\Models\Page') || userid() == 1) {

            $categories = Categories::whereNotNull('parent_id')->where('parent_id', 9)->get();
            $insights = Categories::whereNotNull('parent_id')->where('parent_id', 8)->get();

            $user          = $this->getUser();
            $username      = $this->getUserName();
            $page          = Page::find($id);
            $selectedStatus = Page::first()->status;
            return view('admin.page.edit', compact('user', 'username', 'categories', 'page', 'selectedStatus', 'insights'));
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Page  $page
     * @return \Illuminate\Http\Response
     */
    public function edit($id) {}

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdatePageRequest  $request
     * @param  \App\Models\Page  $page
     * @return \Illuminate\Http\Response
     */
    public function update(UpdatePageRequest $request, $id)
    {

        // dd($request->all());

        if (userHasAbility('edit', 'App\Models\Page') || userid() == 1) {
            try {
                $page = Page::findOrFail($id);
                $page->title            = $request->title;
                $page->description      = $request->description;
                $page->date             = $request->date;
                // Convert quotes within HTML tags to entities
                $content = preg_replace_callback('/<(p|h[1-6]|span|a|strong|em|ul|ol|li)([^>]*)>(.*?)<\/\1>/is', function ($matches) {
                    return '<' . $matches[1] . $matches[2] . '>' .
                        str_replace(["'", '"'], ["&#39;", "&quot;"], $matches[3]) .
                        '</' . $matches[1] . '>';
                }, $request->content);

                $page->content = trim(strip_tags($content, '<span><br><p><a><strong><em><ul><ol><li><h1><h2><h3><h4><h5><h6>'));
                $page->content_html     = trim($request->content);
                $page->slug             = Str::of($request->title)->slug('-');
                $page->status           = $request->status;
                $page->type             = $request->type;
                // $page->lang             = $request->lang;
                $page->sub_category     = $request->sub_category;
                $page->user_id          = $this->getUserId();
                $page->thumbnail        = $request->thumbnail;
                $page->meta_title       = $request->input('meta_title');
                $page->meta_description = $request->input('meta_description');
                $page->meta_keywords    = $request->input('meta_keywords');
                $page->h1_tag           = $request->input('h1_tag');


                // if ($request->hasFile('thumbnail')) {

                //     // delete previous one

                //     if ($page->thumbnail) {
                //         Storage::delete($page->thumbnail);
                //     }

                //     $file = $request->file('thumbnail');
                //     $path = $file->storeAs('images/page/thumbnail', $this->generateUniqueFileName($file, 'images/page/thumbnail'));
                //     $page->thumbnail   = $path;
                // }
                $page->save();

                return response()->json([
                    'status'    => 'success',
                    'message'   => 'Page has been updated!',
                ]);
            } catch (\Throwable $e) {
                return response()->json([
                    'status'    => 'error',
                    'message'   => $e->getMessage(),
                ]);
            }
        } else {
            abort(403, 'Unauthorized action.');
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Page  $page
     * @return \Illuminate\Http\Response
     */
    public function destroy(Page $page)
    {
        if (userHasAbility('delete', 'App\Models\Page') || userid() == 1) {

            if ($page->thumbnail) {
                Storage::delete($page->thumbnail);
            }

            $page->delete();

            return response()->json([
                'status'    => 'success',
                'message'   => 'Page has been deleted!',
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'success' => false,
                'message' => 'Unauthorized action.',
            ], 403);
        }
    }

    public function copy($id)
    {
        $page = page::findOrFail($id);

        $newPage = $page->replicate();
        $newPage->title = $page->title . ' (copy)';
        $newPage->slug = Str::slug($newPage->title);
        // $newPage->thumbnail = null;
        $newPage->save();

        return redirect()->route('page.index')->with('success', 'Page copied');
    }

    public function ajaxList(Request $request)
    {
        $category = $request->query('category', 'all');
        $page = (int) $request->query('page', 1);
        $perPage = 9;

        $query = Page::with('category')->where('type', 8)->orderBy('date', 'desc');
        if ($category !== 'all') {
            $query->where('sub_category', $category);
        }

        $insights = $query->skip(($page - 1) * $perPage)->take($perPage + 1)->get();

        $hasMore = $insights->count() > $perPage;
        $insights = $insights->take($perPage);

        $result = $insights->map(function ($insight) {
            return [
                'slug' => $insight->slug,
                'category_id' => $insight->category_id,
                'thumbnail' => asset($insight->thumbnail),
                'title' => $insight->title,
                'category_name' => $insight->category->name ?? '',
                'date' => date('jS M, Y', strtotime($insight->date)),
            ];
        });

        return response()->json([
            'insights' => $result,
            'hasMore' => $hasMore,
        ]);
    }


    private function action($id)
    {
        // get page slug by id
        $slug = Page::where('id', $id)->first()->slug;
        $delete = '';

        if (Auth::user()->isA('admin') || Auth::user()->isA('super_admin')) {
            $delete .= '<a href="' . URL('starlight-bridgetech-249/page', ['id' => $id]) . '" class="btn m-1 btn-danger delete"><i class="fas fa-trash"></i></a>';
        }

        $html = '<div class="btn-group  btn-group-sm">
            <a href="' . URL('/' . $slug) . '"class="btn m-1 btn-success"><i class="fas fa-eye"></i></a>

            <a href="' . URL('starlight-bridgetech-249/page', ['id' => $id]) . '"class="btn m-1 btn-info"><i class="fas fa-edit"></i></a>
            <a href="' . URL('starlight-bridgetech-249/page/copy', ['id' => $id]) . '" class="btn m-1 btn-warning"><i class="fas fa-copy"></i></a>

            ' . $delete . '
            </div>';

        return $html;
    }
}
