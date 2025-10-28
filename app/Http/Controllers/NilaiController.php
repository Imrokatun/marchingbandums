<?php

namespace App\Http\Controllers;

use App\Models\peserta;
use App\Models\skor;
use Exception;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
  public function getNilaiPeserta($nim, $divisi)
  {

    try {
      $dataPeserta = skor::with(['rate.category', 'rate.divisi', 'peserta'])
        ->whereHas('peserta', function ($query) use ($nim) {
          $query->where('nim', 'like', '%' . $nim . '%');
        })
        ->whereHas('rate.divisi', function ($query) use ($divisi) {
          $query->where('id', 'like', '%' . $divisi . '%');
        })
        ->get();

      return response()->json(['success' => true, 'message' => 'Sukses Get Nilai Peserta!', 'data' => $dataPeserta]);
    } catch (\Throwable $th) {
      return response()->json(['success' => false, 'message' => $th->getMessage()]);
    }
  }
}
