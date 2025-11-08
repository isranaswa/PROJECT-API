<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = [
            ['id' => 1, 'nama' => 'Isra Naswa', 'email' => 'isra.naswa@example.com'],
            ['id' => 2, 'nama' => 'Zaki Zakaria', 'email' => 'zaki.zakaria@example.com'],
            ['id' => 3, 'nama' => 'Agistha Ardha', 'email' => 'agistha.ardha@example.com'],
            ['id' => 4, 'nama' => 'Jovanda Kelvin', 'email' => 'jovanda.kelvin@example.com'],
            ['id' => 5, 'nama' => 'Jusafa Ido', 'email' => 'jusafa.ido@example.com'],
        ];

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }
}
