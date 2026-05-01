<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('options')->insert([
            'type'          => 'image',
            'src'           => 'logo.png',
            'meta_title'    => 'Visa Verse',
            'address'       => 'Dhaka',
            'phone_number'  => '01700000000',
            'email'         => 'rakibulhasan@notionhive.com',
            'social'        => '{"facebook":"facebook.com"}',
        ]);
    }
}
