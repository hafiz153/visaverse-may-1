<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceTypeRequest;
use App\Repositories\ServiceTypeRepository;
use Illuminate\Support\Str;
use App\Http\Traits\QueryTraits;
use Illuminate\Http\Request;

class ServiceTypeController extends Controller
{
    use QueryTraits;
    protected $serviceTypeRepository;

    public function __construct(ServiceTypeRepository $serviceTypeRepository)
    {
        $this->serviceTypeRepository = $serviceTypeRepository;
    }

    public function index()
    {
        $user          = $this->getUser();
        $username      = $this->getUserName();
        $datas = $this->serviceTypeRepository->all();
        return view('admin.serviceType.index', compact('user', 'username', 'datas'));
    }

    public function create()
    {
        $user          = $this->getUser();
        $username      = $this->getUserName();
        return view('admin.serviceType.create', compact('user', 'username'));
    }

    public function store(StoreServiceTypeRequest $request)
    {
        try {
            $serviceType = $this->serviceTypeRepository->create($request->validated());
            return response()->json([
                'status' => 'success',
                'message' => 'Service type created successfully',
                'data' => $serviceType
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create service type',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function edit($id)
    {
        $user = $this->getUser();
        $username = $this->getUserName();
        $data = $this->serviceTypeRepository->find($id);
        return view('admin.serviceType.edit', compact('user', 'username', 'data'));
    }

    public function update(StoreServiceTypeRequest $request, $id)
    {
        try {
            $serviceType = $this->serviceTypeRepository->update($id, $request->validated());
            return response()->json([
                'status' => 'success',
                'message' => 'Service type updated successfully',
                'data' => $serviceType
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update service type',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $this->serviceTypeRepository->delete($id);
            return response()->json([
                'status' => 'success',
                'message' => 'Service type deleted successfully'
            ], 204);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete service type',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
