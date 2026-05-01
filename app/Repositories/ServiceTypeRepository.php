<?php

namespace App\Repositories;

use App\Models\ServiceType;

class ServiceTypeRepository
{
    public function all()
    {
        return ServiceType::all();
    }

    public function find($id)
    {
        return ServiceType::findOrFail($id);
    }

    public function create(array $data)
    {
        return ServiceType::create($data);
    }

    public function update($id, array $data)
    {
        $serviceType = ServiceType::findOrFail($id);
        $serviceType->update($data);
        return $serviceType;
    }

    public function delete($id)
    {
        $serviceType = ServiceType::findOrFail($id);
        $serviceType->delete();
        return true;
    }
}
