<?php

namespace App\Http\Controllers\Admin;

use App\Models\Menu;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Traits\QueryTraits;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\UpdateMenuRequest;

class MenuController extends Controller
{
    use QueryTraits;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        Gate::allows('editor');

        $user          = $this->getUser();
        $username      = $this->getUserName();
        $menus         = Menu::latest('id')->get();

        return view('admin.menu.index', compact('user', 'username', 'menus'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (userHasAbility('create', 'App\Models\Menu') || userid() == 1) {

            $user          = $this->getUser();
            $username      = $this->getUserName();

            return view('admin.menu.create', compact('user', 'username'));
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreMenuRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreMenuRequest $request)
    {
        if (userHasAbility('create', 'App\Models\Menu') || userid() == 1) {

            $menu = new Menu();
            $slug               = Str::of($request->input('title'))->slug('-');
            $menu->name         = $slug;
            $menu->description  = $request->input('description');
            $menu->save();
        } else {
            abort(403, 'Unauthorized action.');
        }
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Menu  $menu
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (userHasAbility('edit', 'App\Models\Menu') || userid() == 1) {

            $data          = Menu::find($id);
            $user          = $this->getUser();
            $username      = $this->getUserName();

            return view('admin.menu.edit', compact('user', 'username', 'data'));
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateMenuRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateMenuRequest $request, $id)
    {
        if (userHasAbility('edit', 'App\Models\Menu') || userid() == 1) {

            $menu               = Menu::findOrFail($id);
            $slug               = Str::of($request->title)->slug('-');
            $menu->name         =  $slug;
            $menu->description  = $request->input('description');
            $menu->save();
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Menu  $menu
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (userHasAbility('delete', 'App\Models\Menu') || userid() == 1) {
            $Menu           = Menu::findOrFail($id);
            $Menu->delete();
        } else {
            return response()->json([
                'status' => 'error',
                'success' => false,
                'message' => 'Unauthorized action.',
            ], 403);
        }
    }

    private function action($id)
    {
        $delete = '';

        if (Auth::user()->isA('admin')) {
            $delete .= '<a href="#" class="btn btn-danger"><i class="fas fa-trash"></i></a>';
        }

        $html = '<div class="btn-group btn-group-sm">
            <a href="' . URL('starlight-bridgetech-249/page', ['id' => $id]) . '"class="btn btn-info"><i class="fas fa-eye"></i></a>
            ' . $delete . '

            </div>';

        return $html;
    }
}
