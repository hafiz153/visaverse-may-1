<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FormBuilderRequest;
use App\Http\Traits\QueryTraits;
use App\Models\FormBuilder;
use App\Repositories\FormBuilderRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class FormBuilderController extends Controller
{
    use QueryTraits;

    protected $formBuilderRepository;

    /**
     * Constructor
     *
     * @param FormBuilderRepository $formBuilderRepository
     */
    public function __construct(FormBuilderRepository $formBuilderRepository)
    {
        $this->formBuilderRepository = $formBuilderRepository;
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
        $formBuilders = $this->formBuilderRepository->all();

        // dd($formBuilders);

        return view('admin.form-builders.index', compact('user', 'username', 'formBuilders'));
    }

    /**
     * Get form builder data for DataTables
     *
     * @return mixed
     */
    public function getFormBuilderData()
    {
        $formBuilders = DataTables::of(FormBuilder::orderBy('id', 'desc'))
            ->editColumn('created_at', function ($formBuilder) {
                return $formBuilder->created_at->format('F j, Y, g:i a');
            })
            ->addColumn('action', function (FormBuilder $formBuilder) {
                return $this->action($formBuilder->id);
            })
            ->make(true);

        return $formBuilders;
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

        return view('admin.form-builders.create', compact('user', 'username'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\FormBuilderRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(FormBuilderRequest $request)
    {
        // dd($request->all());
        try {
            $data = $request->validated();

            if (empty($data['slug'])) {
                $data['slug'] = Str::slug($data['name']);
            }

            // dd($data);

            $formBuilder = $this->formBuilderRepository->create($data);

            return response()->json([
                'status' => 'success',
                'message' => 'Form builder created successfully',
                'data' => $formBuilder
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create form builder',
                'error' => $e->getMessage()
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
        $formBuilder = $this->formBuilderRepository->find($id);
        // if (is_string($formBuilder->steps)) {
        //     $formBuilder->steps = json_decode($formBuilder->steps, true);
        // }

        // dd($formBuilder->steps);

        return view('admin.form-builders.edit', compact('user', 'username', 'formBuilder'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\FormBuilderRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(FormBuilderRequest $request, $id)
    {
        // dd($request->steps);
        try {
            $data = $request->validated();

             $data['active'] = $request->has('active');

            if (empty($data['slug'])) {
                $data['slug'] = Str::slug($data['name']);
            }

            $formBuilder = $this->formBuilderRepository->update($id, $data);

            return response()->json([
                'status' => 'success',
                'message' => 'Form builder updated successfully',
                'data' => $formBuilder
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update form builder',
                'error' => $e->getMessage()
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
            $this->formBuilderRepository->delete($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Form builder deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete form builder',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle the active status of the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function toggleActive($id)
    {
        try {
            $formBuilder = $this->formBuilderRepository->toggleActive($id);

            return response()->json([
                'status' => 'success',
                'success' => true,
                'message' => 'Form builder status updated successfully',
                'active' => $formBuilder->active
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'success' => false,
                'message' => 'Failed to update form builder status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Preview the form builder.
     *
     * @param  string  $slug
     * @return \Illuminate\Http\Response
     */
    public function preview($slug)
    {
        $user = $this->getUser();
        $username = $this->getUserName();
        $formBuilder = $this->formBuilderRepository->findBySlug($slug);

        return view('admin.form-builders.preview', compact('user', 'username', 'formBuilder'));
    }

    /**
     * Generate action buttons for DataTables
     * 
     * @param int $id Form builder ID
     * @return string HTML string containing action buttons
     */
    private function action($id)
    {
        // Get form builder slug
        $slug = FormBuilder::where('id', $id)->first()->slug;
        $delete = '';

        // Only show delete button for admin/super_admin users
        if (Auth::user()->isA('admin') || Auth::user()->isA('super_admin')) {
            $delete .= '<a href="' . route('form-builders.destroy', ['form_builder' => $id]) . '" class="btn m-1 btn-danger delete"><i class="fas fa-trash"></i></a>';
        }

        $html = '<div class="btn-group btn-group-sm">
        <a href="' . route('form-builders.edit', ['form_builder' => $id]) . '" class="btn m-1 btn-info"><i class="fas fa-edit"></i></a>

        ' . $delete . '
        </div>';

        return $html;
    }
}
