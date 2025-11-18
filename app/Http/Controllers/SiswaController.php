<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function handle(Request $request) 
    {
        //
    }

    public function index() {
        $siswa = Siswa::with('kelas')->paginate(10);

        return view('result', [
            'siswa' => $siswa
        ]);
    }

    public function perpage(Request $req)
    {
        // 
    } 

    public function search(Request $req) 
    {
        // 
    }
}
