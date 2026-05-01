<?php

namespace App\Repositories;

use App\Models\Team;

class TeamRepository
{
    public function all()
    {
        return Team::withCount('purchases')
            ->withSum('purchases as sells_sum', 'total')
            ->get();
    }

    public function find($id)
    {
        return Team::findOrFail($id);
    }

    public function create(array $data)
    {
        $services = array_values($data['services']); // re-index array
        $data['services'] = json_encode(array_map(function ($service) {
            return [
                'title' => $service['title'],
                'details' => $service['details'],
                'button_title' => $service['button_title'] ?? 'Get Started',
                'url' => $service['button_url'] ?? null
            ];
        }, $services));

        $data['service_id'] = implode(',', $data['service_id']);

        return Team::create($data);
    }

    public function duplicate($id)
    {
        $team = Team::findOrFail($id);
        $newTeam = $team->replicate();
        $newTeam->save();
        return $newTeam;
    }

    public function update($id, array $data)
    {
        $team = Team::findOrFail($id);

        $services = array_values($data['services']); // re-index array
        $data['services'] = json_encode(array_map(function ($service) {
            return [
                'title' => $service['title'],
                'details' => $service['details'],
                'button_title' => $service['button_title'] ?? 'Get Started',
                'url' => $service['button_url'] ?? null
            ];
        }, $services));

        $data['service_id'] = implode(',', $data['service_id']);

        $team->update($data);
        return $team;
    }

    public function delete($id)
    {
        $team = Team::findOrFail($id);
        return $team->delete();
    }
}
