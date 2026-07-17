<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PrediksiController extends Controller
{
    // Fungsi ini yang dicari oleh Laravel untuk menampilkan halaman UI
    public function index()
    {
        return view('prediksi'); 
    }

    // Fungsi ini untuk mengirim data form ke mesin AI Python
    public function prosesPrediksi(Request $request)
    {
        // 1. Validasi 10 data yang masuk dari form
        $data = $request->validate([
            'gender' => 'required|numeric',
            'age' => 'required|numeric',
            'hypertension' => 'required|numeric',
            'heart_disease' => 'required|numeric',
            'ever_married' => 'required|numeric',
            'work_type' => 'required|numeric',
            'residence' => 'required|numeric',
            'glucose' => 'required|numeric',
            'bmi' => 'required|numeric',
            'smoking' => 'required|numeric',
        ]);

        try {
            // 2. Mengirim data ke API Python (Port 5000)
            $response = Http::post('http://127.0.0.1:5000/predict', $data);

            if ($response->successful()) {
                $hasil = $response->json();
                
                if($hasil['status'] == 'success') {
                    return back()->with('success', 'Hasil Analisis: ' . $hasil['prediksi']);
                } else {
                    return back()->with('error', 'Error dari AI: ' . $hasil['message']);
                }
            } else {
                return back()->with('error', 'Gagal mendapatkan respons dari Sistem AI.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Koneksi ke Sistem AI terputus. Pastikan app.py (Flask) sudah berjalan.');
        }
    }
}