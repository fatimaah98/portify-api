<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class TestController extends Controller
{
    public function __invoke()
    {
        $path = base_path("database/seeders/json/users.json");
        if (!File::exists($path)) {
            return "NOT FOUND";
        }
        $json = File::get($path);
        $data = json_decode($json, true);
        foreach ($data as $datum) {

        }
        return $data;
    }
}
