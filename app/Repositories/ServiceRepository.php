<?php

namespace App\Repositories;

use App\Models\Service;

class ServiceRepository
{
    public function all()
    {
        return Service::with('serviceType')->get();
    }

    public function parents()
    {
        return Service::with('serviceType')->where('parent_id', null)->get();
    }

    public function find($id)
    {
        return Service::with('serviceType')->findOrFail($id);
    }

    public function create(array $data)
    {
        return Service::create($data);
    }

    public function update($id, array $data)
    {
        $service = Service::findOrFail($id);
        $service->update($data);
        return $service;
    }

    public function delete($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();
        return true;
    }
}
