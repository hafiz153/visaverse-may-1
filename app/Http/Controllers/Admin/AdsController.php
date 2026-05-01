<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdsRequest;
use App\Http\Traits\QueryTraits;
use App\Models\Ad;
use App\Repositories\AdsRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class AdsController extends Controller
{
    use QueryTraits;

    protected $adsRepository;

    /**
     * Constructor
     *
     * @param AdsRepository $adsRepository
     */
    public function __construct(AdsRepository $adsRepository)
    {
        $this->adsRepository = $adsRepository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = $this->getUser();
        $username = $this->getUserName();
        $ads = $this->adsRepository->all();

        return view('admin.ads.index', compact('user', 'username', 'ads'));
    }

    /**
     * Get ads data for DataTables
     *
     * @return mixed
     */
    public function getAdsData()
    {
        $ads = DataTables::of(Ad::orderBy('id', 'desc'))
            ->editColumn('created_at', function ($ad) {
                return $ad->created_at->format('F j, Y, g:i a');
            })
            ->addColumn('action', function (Ad $ad) {
                return $this->action($ad->id);
            })
            ->make(true);

        return $ads;
    }

    /**
     * Generate action buttons for DataTables
     *
     * @param int $id
     * @return string
     */
    private function action($id)
    {
        $editRoute = route('ads.edit', $id);
        $deleteRoute = route('ads.destroy', $id);

        return '<div class="btn-group">
                    <a href="' . $editRoute . '" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                    <button type="button" class="btn btn-sm btn-danger delete-item" data-id="' . $id . '" data-url="' . $deleteRoute . '"><i class="fas fa-trash"></i></button>
                </div>';
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = $this->getUser();
        $username = $this->getUserName();

        return view('admin.ads.create', compact('user', 'username'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\AdsRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AdsRequest $request)
    {
        try {
            $data = $request->validated();
            $ad = $this->adsRepository->create($data);

            return response()->json([
                'status' => 'success',
                'message' => 'Ad created successfully',
                'data' => $ad
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create ad: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = $this->getUser();
        $username = $this->getUserName();
        $ad = $this->adsRepository->find($id);

        return view('admin.ads.edit', compact('user', 'username', 'ad'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\AdsRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(AdsRequest $request, $id)
    {
        try {
            $data = $request->validated();
            $ad = $this->adsRepository->update($id, $data);

            return response()->json([
                'status' => 'success',
                'message' => 'Ad updated successfully',
                'data' => $ad
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update ad: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $this->adsRepository->delete($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Ad deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete ad: ' . $e->getMessage()
            ], 500);
        }
    }
}
