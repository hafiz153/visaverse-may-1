<?php

namespace App\Http\Controllers\Admin;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use App\Http\Traits\QueryTraits;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\StoreMenuBuilderRequest;
use App\Http\Requests\UpdateMenuBuilderRequest;

class MenuBuliderController extends Controller
{
    use QueryTraits;

    /**
     * Show the Menu Builder
     *
     * @param [init] $id
     * @return void
     */
    public function index($id)
    {
        Gate::allows('editor');

        $menu          = Menu::findOrFail($id);
        $user          = $this->getUser();
        $username      = $this->getUserName();


        return view('admin.menu.builder', compact('user', 'username', 'menu', 'id'));
    }

    /**
     * Get menu order request and decode to json
     *
     * @param Request $request
     * @return void
     */
    public function order(Request $request)
    {
        $menuItemOrder = json_decode($request->get('order'));
        $this->orderMenu($menuItemOrder, null);
    }
    /**
     * Save menu item order
     * @param array $menuItems
     * @param $parentId
     */
    private function orderMenu(array $menuItems, $parentId)
    {
        foreach ($menuItems as $index => $menuItem) {
            $item               = MenuItem::findOrFail($menuItem->id);
            $item->order        = $index + 1;
            $item->parent_id    = $parentId;
            $item->save();

            if (isset($menuItem->children)) {
                $this->orderMenu($menuItem->children, $item->id);
            }
        }
    }

    /**
     * Add Menu Items
     *
     * @param [type] $id
     * @return void
     */
    public function create($id)
    {
        Gate::allows('editor');
        $user          = $this->getUser();
        $username      = $this->getUserName();

        return view('admin.menu.items.index', compact('user', 'username', 'id'));
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreMenuBuilderRequest  $request
     * @return \Illuminate\Http\Response
     */

    public function store(StoreMenuBuilderRequest $request, $id)
    {
        $menuItem               =  new MenuItem();
        $menuItem->menu_id      = $id;
        $menuItem->title        = $request->input('title');
        $menuItem->custom_class = $request->input('custom_class');
        $menuItem->url          = $request->input('url');
        $menuItem->target       = $request->input('target');
        $menuItem->order        = $menuItem::count() + 1;
        $menuItem->save();
    }

    public function edit($id)
    {
        Gate::allows('editor');

        $data          = MenuItem::find($id);
        $user          = $this->getUser();
        $username      = $this->getUserName();

        return view('admin.menu.items.edit', compact('user', 'username', 'id', 'data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateMenuBuilderRequest  $request
     * @return \Illuminate\Http\Response
     */

    public function update(UpdateMenuBuilderRequest $request, $id)
    {
        $menuItem           = MenuItem::find($id);
        $menuItem->title    = $request->input('title');
        $menuItem->custom_class    = $request->input('custom_class');
        $menuItem->url      = $request->input('url');
        $menuItem->target   = $request->input('target');
        $menuItem->save();
    }

    public function delete($id)
    {
        $menuItem  = MenuItem::find($id);
        $menuItem->delete();
    }
}
