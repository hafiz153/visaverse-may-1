<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Http\Requests\StoreCategoriesRequest;
use App\Http\Requests\UpdateCategoriesRequest;
use App\Models\Categories;
use App\Http\Traits\QueryTraits;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;

class CategoryController extends Controller
{
    use QueryTraits;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['user']           = $this->getUser();
        $data['username']       = $this->getUserName();
        $data['categories']     = Categories::with('ancestors')->orderBy('id', 'desc')->get();
        return view('admin.cateogory.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        if (userHasAbility('create', 'App\Models\Categories') || userid() == 1) {

            $data['categories']     = Categories::get();
            $data['user']           = $this->getUser();
            $data['username']       = $this->getUserName();
            return view('admin.cateogory.create', $data);
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreCategoriesRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CategoryRequest $request)
    {
        if (userHasAbility('create', 'App\Models\Categories') || userid() == 1) {

            try {
                $categories = Categories::create([
                    'name'  => $request->input('name'),
                    'slug'  => Str::of($request->name)->slug('-'),
                    'parent_id' => $request->input('parent') != 'none' ? $request->input('parent') : null,
                    'status'  => true,
                ]);

                return response()->json([
                    'status' => 'success',
                    'success' => true,
                    'message' => 'Category created successfully',
                    'data' => $categories
                ], 201);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create category',
                    'error' => $e->getMessage()
                ], 500);
            }
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Categories  $categories
     * @return \Illuminate\Http\Response
     */
    public function show(Categories $categories, $id)
    {
        if (userHasAbility('edit', 'App\Models\Categories') || userid() == 1) {

            $data['value']          = Categories::find($id);
            $data['categories']     = Categories::get();
            $data['user']           = $this->getUser();
            $data['username']       = $this->getUserName();

            // dd($data);
            return view('admin.cateogory.edit', $data);
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Categories  $categories
     * @return \Illuminate\Http\Response
     */
    public function edit(Categories $categories) {}

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateCategoriesRequest  $request
     * @param  \App\Models\Categories  $categories
     * @return \Illuminate\Http\Response
     */
    public function update(CategoryRequest $request, Categories $categories, $id)
    {

        if (!userHasAbility('edit', 'App\Models\Categories') && userid() != 1) {
            abort(403, 'Unauthorized action.');
        }
        try {
            $categories = Categories::findOrFail($id);
            $categories->name = $request->input('name');
            $categories->slug = Str::of($request->name)->slug('-');
            // Convert 'none' to null for parent_id
            $parentId = $request->input('parent');
            $categories->parent_id = ($parentId === 'none') ? null : $parentId;
            $categories->status = $request->boolean('status', true);
            $categories->save();

            return response()->json([
                'status' => 'success',
                'success' => true,
                'message' => 'Category updated successfully',
                'data' => $categories
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update category',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Categories  $categories
     * @return \Illuminate\Http\Response
     */
    public function destroy(Categories $categories, $id)
    {
        if (userHasAbility('delete', 'App\Models\Categories') || userid() == 1) {

            try {
                $category = Categories::findOrFail($id);
                $category->delete();

                return response()->json([
                    'status' => 'success',
                    'success' => true,
                    'message' => 'Category deleted successfully'
                ], 200);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete category',
                    'error' => $e->getMessage()
                ], 500);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'success' => false,
                'message' => 'Unauthorized action.',
            ], 403);
        }
    }

    /**
     * Duplicate the specified category.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function duplicate($id)
    {
        if (userHasAbility('create', 'App\Models\Categories') || userid() == 1) {
            try {
                $originalCategory = Categories::findOrFail($id);

                $newCategory = $originalCategory->replicate();
                $newCategory->name = $originalCategory->name . ' (Copy)';
                $newCategory->slug = Str::of($newCategory->name)->slug('-');
                $newCategory->save();

                return response()->json([
                    'success' => true,
                    'message' => 'Category duplicated successfully',
                    'data' => $newCategory
                ], 201);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to duplicate category',
                    'error' => $e->getMessage()
                ], 500);
            }
        } else {
            abort(403, 'Unauthorized action.');
        }
    }
}
