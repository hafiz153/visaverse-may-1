<?php

use Illuminate\Database\Seeder;
use Silber\Bouncer\BouncerFacade as Bouncer;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $models = ['user', 'post', 'page', 'category', 'product']; // Add your models here

        foreach ($models as $model) {
            Bouncer::ability()->firstOrCreate([
                'name' => "create-{$model}",
                'title' => "Create {$model}"
            ]);
            Bouncer::ability()->firstOrCreate([
                'name' => "edit-{$model}",
                'title' => "Edit {$model}"
            ]);
            Bouncer::ability()->firstOrCreate([
                'name' => "delete-{$model}",
                'title' => "Delete {$model}"
            ]);
        }

        // Assign abilities to roles
        $admin = \App\Models\Role::where('title', 'admin')->first();
        if ($admin) {
            foreach ($models as $model) {
                Bouncer::allow($admin)->to("create-{$model}");
                Bouncer::allow($admin)->to("edit-{$model}");
                Bouncer::allow($admin)->to("delete-{$model}");
            }
        }
    }
}
