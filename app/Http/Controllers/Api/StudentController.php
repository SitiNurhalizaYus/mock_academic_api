<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class StudentController extends Controller
{
    public function index()
    {
        return response()->json([
            [
                "nim" => "2511089003",
                "name" => "Siti",
                "faculty" => "Informatika"
            ],
            [
                "nim" => "2109101013",
                "name" => "Liza",
                "faculty" => "Sistem Informasi"
            ],
            [
                "nim" => "123456789",
                "name" => "Cila",
                "faculty" => "Teknik Komputer"
            ]
        ]);
    }
}
