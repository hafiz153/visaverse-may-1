<?php

namespace App\Repositories;

use App\Models\FormBuilder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FormBuilderRepository
{
    /**
     * Get all form builders
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function all()
    {
        return FormBuilder::leftJoin('services', 'form_builders.slug', '=', 'services.formurl')
            ->leftJoin('purchases', 'services.id', '=', 'purchases.services')
            ->select(
                'form_builders.*',
                DB::raw('COUNT(DISTINCT purchases.id) as purchase_count')
            )
            ->groupBy(
                'form_builders.id',
                'form_builders.name',
                'form_builders.slug', 
                'form_builders.steps',
                'form_builders.description',
                'form_builders.active',
                'form_builders.created_at',
                'form_builders.updated_at'
            )
            ->get();
    }

    /**
     * Find a form builder by ID
     *
     * @param int $id
     * @return FormBuilder
     */
    public function find($id)
    {
        return FormBuilder::findOrFail($id);
    }

    /**
     * Find a form builder by slug
     *
     * @param string $slug
     * @return FormBuilder
     */
    public function findBySlug($slug)
    {
        return FormBuilder::where('slug', $slug)->firstOrFail();
    }

    /**
     * Create a new form builder
     *
     * @param array $data
     * @return FormBuilder
     */
    public function create(array $data)
    {
        if (!isset($data['slug']) || empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        
        return FormBuilder::create($data);
    }

    /**
     * Update a form builder
     *
     * @param int $id
     * @param array $data
     * @return FormBuilder
     */
    public function update($id, array $data)
    {
        try {
            $formBuilder = FormBuilder::findOrFail($id);
            
            if (!isset($data['slug']) || empty($data['slug'])) {
                $data['slug'] = Str::slug($data['name']);
            }
            
            $formBuilder->update($data);
            return response()->json([
                'success' => true,
                'data' => $formBuilder,
                'message' => 'Form builder updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update form builder: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a form builder
     *
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        try {
            $formBuilder = FormBuilder::findOrFail($id);
            $formBuilder->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Form builder deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete form builder: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle the active status of a form builder
     *
     * @param int $id
     * @return FormBuilder
     */
    public function toggleActive($id)
    {
        $formBuilder = FormBuilder::findOrFail($id);
        $formBuilder->active = !$formBuilder->active;
        $formBuilder->save();
        
        return $formBuilder;
    }
}