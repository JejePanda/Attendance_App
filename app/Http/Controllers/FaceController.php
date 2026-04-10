<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Crypt;
use App\Models\FaceData;

class FaceController extends Controller
{
    /**
     * 📌 REGISTER WAJAH
     */
    public function registerFace(Request $request)
    {
        $request->validate([
            'image' => 'required'
        ]);

        // Kirim ke Python API
        $response = Http::post('http://127.0.0.1:5000/encode', [
            'image' => $request->image
        ]);

        $result = $response->json();

        if (!$result || !$result['embedding']) {
            return response()->json([
                'status' => false,
                'message' => 'Wajah tidak terdeteksi'
            ]);
        }

        // 🔐 Enkripsi embedding
        $encrypted = Crypt::encrypt($result['embedding']);

        // Simpan / update
        FaceData::updateOrCreate(
            ['user_id' => auth()->id()],
            ['embedding' => $encrypted]
        );

        return response()->json([
            'status' => true,
            'message' => 'Wajah berhasil disimpan'
        ]);
    }

    /**
     * 📌 VERIFIKASI WAJAH (LOGIN / ABSEN)
     */
public function verifyFace(Request $request)
{
    $request->validate([
        'image' => 'required'
    ]);

    // Kirim ke Python
    $response = Http::post('http://127.0.0.1:5000/encode', [
        'image' => $request->image
    ]);

    $result = $response->json();

    if (!$result || !$result['embedding']) {
        return response()->json([
            'status' => false,
            'message' => 'Wajah tidak terdeteksi'
        ]);
    }

    $newEmbedding = $result['embedding'];

    // 🔍 Ambil semua user yang punya wajah
    $faces = FaceData::all();

    foreach ($faces as $face) {

        $storedEmbedding = Crypt::decrypt($face->embedding);

        $distance = $this->calculateDistance($storedEmbedding, $newEmbedding);

        if ($distance < 0.5) {

            $user = \App\Models\User::find($face->user_id);

            // 🔥 AUTO LOGIN
            auth()->login($user);

            // 🔥 AUTO ABSEN
            \App\Models\Attendance::create([
                'user_id' => $user->id,
                'check_in' => now(),
                'status' => 'hadir'
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Wajah dikenali, absensi berhasil'
            ]);
        }
    }

    return response()->json([
        'status' => false,
        'message' => 'Wajah tidak dikenali'
    ]);
}
    /**
     * 📌 HITUNG JARAK (EUCLIDEAN DISTANCE)
     */
    private function calculateDistance($emb1, $emb2)
    {
        $sum = 0;

        foreach ($emb1 as $i => $val) {
            $sum += pow($val - $emb2[$i], 2);
        }

        return sqrt($sum);
    }
}