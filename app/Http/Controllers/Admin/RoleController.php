<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Bouncer;
use App\Http\Traits\QueryTraits;
use App\Models\Role;
use Illuminate\Support\Str;
use Silber\Bouncer\BouncerFacade;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    use QueryTraits;

    public function index()
    {
        Gate::allows('editor');

        $data['user']           = $this->getUser();
        $data['username']       = $this->getUserName();
        return view('admin.role.index', $data);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function create()
    {
        if (userHasAbility('create', 'App\Models\Role') || userid() == 1) {
        $data['user']           = $this->getUser();
        $data['username']       = $this->getUserName();
        return view('admin.role.create', $data);
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    public function getRoleData()
    {

        $pages          = Datatables::of(Role::all())
            ->editColumn('created_at', function ($request) {
                return $request->created_at->format('F j, Y, g:i a'); // human readable format
            })
            ->addColumn('action', function (Role $Page) {
                return $this->action($Page->id);
            })
            ->make(true);

        return $pages;
    }

    public function store(Request $request)
    {
        if (userHasAbility('create', 'App\Models\Role') || userid() == 1) {

        try {
            // Check if role name already exists
            $roleName = Str::snake($request->get('title'));
            if (Role::where('name', $roleName)->exists()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Role name already exists'
                ], 422);
            }

            $role = new Role;
            $role->title = $request->get('title');
            $role->name = $roleName;
            $role->save();

            $userid = $this->getUserId();

            // Create ability directly using BouncerFacade
            $ability = BouncerFacade::ability()->firstOrCreate([
                'name' => $roleName,
                'title' => $request->get('title'),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Role has been added'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create role: ' . $e->getMessage()
            ], 500);
        }
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    public function show($id)
    {
        if (userHasAbility('edit', 'App\Models\Role') || userid() == 1) {

        $data['user']           = $this->getUser();
        $data['username']       = $this->getUserName();
        $user          = $this->getUser();
        $username      = $this->getUserName();
        $role = Role::find($id);
        return view('admin.role.edit', compact('role', 'user', 'username'));
        } else {
            abort(403, 'Unauthorized action.');
        }
    }



    public function update(Request $request, $id)
    {
        if (userHasAbility('edit', 'App\Models\Role') || userid() == 1) {

        try {
            // Find the role or throw 404
            $role = Role::findOrFail($id);

            // Check if updated name already exists for other roles
            $newName = Str::snake($request->get('title'));
            if (Role::where('name', $newName)->where('id', '!=', $id)->exists()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Role name already exists'
                ], 422);
            }

            $role->title = $request->get('title');
            $role->name = $newName;
            $role->save();

            // Update corresponding ability
            BouncerFacade::ability()->where('name', $role->getOriginal('name'))->update([
                'name' => $newName,
                'title' => $request->get('title')
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Role has been updated'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update role: ' . $e->getMessage()
            ], 500);
        }
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    public function destroy($id)
    {
        if (userHasAbility('delete', 'App\Models\Role') || userid() == 1) {

        $role = Role::find($id);
        $role->delete();

        return response()->json(
            [
                'status' => 'success',
                'message' => 'Role has been deleted'
            ],
            200
        );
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
        // get page slug by id
        $role = Role::where('id', $id)->first();
        $delete = '';


        $delete .= '<a href="' . URL('starlight-bridgetech-249/role', ['id' => $id]) . '" class="btn m-1 btn-danger delete"><i class="fas fa-trash"></i></a>';


        $html = '<div class="btn-group  btn-group-sm">
            <a href="' . URL('starlight-bridgetech-249/role', ['id' => $id]) . '"class="btn m-1 btn-success"><i class="fas fa-eye"></i></a>
            ' . $delete . '
            </div>';

        return $html;
    }
}
