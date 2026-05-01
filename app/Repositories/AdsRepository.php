<?php

namespace App\Repositories;

use App\Models\Ad;

class AdsRepository
{
    /**
     * Get all ads
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function all()
    {
        return Ad::all();
    }

    /**
     * Find an ad by ID
     *
     * @param int $id
     * @return Ad
     */
    public function find($id)
    {
        return Ad::findOrFail($id);
    }

    /**
     * Create a new ad
     *
     * @param array $data
     * @return Ad
     */
    public function create(array $data)
    {
        return Ad::create($data);
    }

    /**
     * Update an ad
     *
     * @param int $id
     * @param array $data
     * @return Ad
     */
    public function update($id, array $data)
    {
        $ad = Ad::findOrFail($id);
        $ad->update($data);
        return $ad;
    }

    /**
     * Delete an ad
     *
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        $ad = Ad::findOrFail($id);
        return $ad->delete();
    }
}