<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Repositories\ServiceRepository;
use Illuminate\Support\Str;
use App\Http\Traits\QueryTraits;
use App\Models\Service;
use App\Repositories\ServiceTypeRepository;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ServiceController extends Controller
{
    use QueryTraits;
    protected $serviceRepository;

    public function __construct(ServiceRepository $serviceRepository)
    {
        $this->serviceRepository = $serviceRepository;
    }

    public function index(Request $request)
    {
        // This handles the AJAX request from DataTables
        if ($request->ajax()) {
            $query = Service::with(['parent', 'serviceType'])->select('services.*');

            // Apply the parent filter if it's provided and not 'all'
            if ($request->filled('parent_filter') && $request->parent_filter != 'all') {
                $query->where('parent_id', $request->parent_filter);
            }

            return DataTables::of($query)
                ->addColumn('parent', function ($service) {
                    return $service->parent ? $service->parent->name : '—';
                })
                ->addColumn('type', function ($service) {
                    return $service->serviceType->name;
                })
                ->addColumn('action', function ($row) {
                    $editBtn = '<a href="' . route('services.edit', $row->id) . '" class="btn btn-sm btn-primary mr-1"><i class="fas fa-edit"></i></a>';
                    $duplicateBtn = '<a href="' . route('services.duplicate', $row->id) . '" class="btn btn-sm btn-info mr-1"><i class="fas fa-copy"></i></a>';
                    $deleteBtn = '<a href="' . route('services.destroy', $row->id) . '" class="btn btn-sm btn-danger delete"><i class="fas fa-trash"></i></a>';
                    return '<div class="d-flex">' . $editBtn . $duplicateBtn . $deleteBtn . '</div>';
                })
                ->rawColumns(['action']) // Tells DataTables that the 'action' column contains HTML
                ->make(true);
        }

        // For the initial page load, we just need the services for the filter dropdown
        $servicesForFilter = Service::whereNull('parent_id')->orWhere('parent_id', 0)->get(); // Or however you get main services

        $user = $this->getUser();
        $username = $this->getUserName();

        return view('admin.services.index', compact('user', 'username', 'servicesForFilter'));
    }

    public function create()
    {
        $user = $this->getUser();
        $username = $this->getUserName();
        $servicetyperepository = new ServiceTypeRepository();
        $serviceTypes = $servicetyperepository->all();
        $services = $this->serviceRepository->parents();
        return view('admin.services.create', compact('user', 'username', 'serviceTypes', 'services'));
    }

    public function duplicate($id)
    {
        $service = $this->serviceRepository->find($id);

        $newService = $service->replicate();
        $newService->name = $service->name . ' (copy)';
        $newService->save();

        return redirect()->route('services.index')->with('success', 'Service copied successfully');
    }



    public function store(StoreServiceRequest $request)
    {
        // dd($request->all());
        try {
            $service = $this->serviceRepository->create($request->validated());
            return response()->json([
                'status' => 'success',
                'message' => 'Service created successfully',
                'data' => $service
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create service',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function edit($id)
    {
        $user          = $this->getUser();
        $username      = $this->getUserName();
        $data      = $this->serviceRepository->find($id);
        $servicetyperepository = new ServiceTypeRepository();
        $serviceTypes = $servicetyperepository->all();
        $services = $this->serviceRepository->parents();
        return view('admin.services.edit', compact('user', 'username', 'data', 'serviceTypes', 'services'));
    }

    public function update(StoreServiceRequest $request, $id)
    {
        try {
            $service = $this->serviceRepository->update($id, $request->validated());
            return response()->json([
                'status' => 'success',
                'message' => 'Service updated successfully',
                'data' => $service
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update service',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $this->serviceRepository->delete($id);
            return response()->json([
                'status' => 'success',
                'message' => 'Service deleted successfully'
            ], 204);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete service type',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function checkPreArrivalServices()
    {
        $result = checkPreArrivalServices();
        return response()->json(['preArrival' => $result]);
    }

    public function checkPostArrivalServices()
    {
        $result = checkPostArrivalServices();
        return response()->json(['postArrival' => $result]);
    }
}
