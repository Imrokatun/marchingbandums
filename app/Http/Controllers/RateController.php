<?php

namespace App\Http\Controllers;

use App\Models\rate;
use Exception;
use Illuminate\Http\Request;

class RateController extends Controller
{
  public function updateRate(Request $request){
    try {
      $credentials = $request->validate([
        'divisi' => 'required',
        'order' => 'required',
      ]);
      $divisi = $credentials["divisi"];
      $order = $credentials["order"];

      foreach($order as $key => $value){
        $updateResult = rate::where('divisi_id', $divisi)->where('category_id', $value)->update(['order' => $key+1]);
        if($updateResult == 0){
          throw new Exception("Gagal Update Order", 1);
        }
      }
      return response()->json(['success' => true, 'message' => 'Sukses Update Rate!']);
    } catch (\Throwable $th) {
      return response()->json(['success' => false, 'message' => $th->getMessage()]);
    }
  }
}