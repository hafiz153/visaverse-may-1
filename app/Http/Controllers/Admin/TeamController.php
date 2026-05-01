<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeamRequest;
use App\Repositories\TeamRepository;
use Illuminate\Support\Str;
use App\Http\Traits\QueryTraits;
use App\Models\Categories;
use App\Models\Service;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    use QueryTraits;
    protected $teamRepository;

    public function __construct(TeamRepository $teamRepository)
    {
        $this->teamRepository = $teamRepository;
    }

    public function index()
    {
        $user          = $this->getUser();
        $username      = $this->getUserName();
        $datas = $this->teamRepository->all();

        // dd($datas);
        return view('admin.teams.index', compact('user', 'username', 'datas'));
    }

    public function create()
    {
        $user          = $this->getUser();
        $username      = $this->getUserName();
        $types = Categories::where('parent_id', 12)->get();
       $services = Service::select('services.*', 'parent.name as parent_name')
            ->leftJoin('services as parent', 'services.parent_id', '=', 'parent.id')
            ->get()
            ->map(function($service) {
                $service->name = $service->parent_name ? $service->parent_name . ' - ' . $service->name . ' ($' . $service->price . ')' : $service->name . ' ($' . $service->price . ')';
                return $service;
            });
        return view('admin.teams.create', compact('user', 'username', 'types', 'services'));
    }

    public function store(TeamRequest $request)
    {
        // dd($request->all());
        try {
            $team = $this->teamRepository->create($request->validated());
            return response()->json([
                'status' => 'success',
                'message' => 'Team member created successfully',
                'data' => $team
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create team member',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function edit($id)
    {
        $user = $this->getUser();
        $username = $this->getUserName();
        $types = Categories::where('parent_id', 12)->get();
        $data = $this->teamRepository->find($id);
        $services = Service::select('services.*', 'parent.name as parent_name')
            ->leftJoin('services as parent', 'services.parent_id', '=', 'parent.id')
            ->get()
            ->map(function($service) {
                $service->name = $service->parent_name ? $service->parent_name . ' - ' . $service->name . ' ($' . $service->price . ')' : $service->name . ' ($' . $service->price . ')';
                return $service;
            });
        return view('admin.teams.edit', compact('user', 'username', 'data', 'types', 'services'));
    }

    public function duplicate($id)
    {
        $new = $this->teamRepository->duplicate($id);
        return redirect()->route('teams.index')->with('success', 'Team member duplicated successfully');
    }

    public function update(TeamRequest $request, $id)
    {
        try {
            $team = $this->teamRepository->update($id, $request->validated());
            return response()->json([
                'status' => 'success',
                'message' => 'Team member updated successfully',
                'data' => $team
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update team member',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function ajaxMembers(Request $request)
    {
        $query = Team::query();

        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
            $query->where('category_id', '=', 25);
        }
        $query->where('category_id', '=', 25);
        $members = $query->paginate(9);

        $data = [
            'members' => $members->map(function ($member) {
                return [
                    'name' => $member->name,
                    'position' => $member->position,
                    'photo' => asset($member->photo),
                    'message' => \Illuminate\Support\Str::limit(strip_tags($member->message), 115),
                    'slug' => \Illuminate\Support\Str::slug($member->name),
                ];
            }),
            'hasMore' => $members->hasMorePages(),
        ];
        return response()->json($data);
    }

    public function destroy($id)
    {
        try {
            $this->teamRepository->delete($id);
            return response()->json([
                'status' => 'success',
                'message' => 'Team member deleted successfully'
            ], 204);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete team member',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
