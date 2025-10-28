<?php

namespace App\Http\Controllers;

use App\Mail\RegisterMail;
use App\Models\category;
use App\Models\peserta;
use App\Models\rate;
use App\Models\skor;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PesertaController extends Controller
{
    // public function daftarPeserta(Request $request)
    // {
    //     try {
    //         $credentials = $request->validate([
    //             'nama' => 'required|string|max:255',
    //             'nim' => 'required|string|max:255',
    //             'prodi' => 'required|string|max:255',
    //             'email' => 'required|email',
    //             'nohp' => 'required|string|max:15',
    //             'pengalaman' => 'nullable',
    //             'alat' => $request->pengalaman ? 'required|string' : 'nullable',
    //             'tahun' => $request->pengalaman ? 'required|numeric' : 'nullable',
    //             'jenis_kelamin' => 'required|string',
    //             'tinggi_badan' => 'required|numeric',
    //             'alamat' => 'required|string',
    //             'profil_image' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
    //             'screenshot_ig' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
    //             'screenshot_tiktok' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:2048',
    //         ]);

    //         if (peserta::where('nim', $credentials["nim"])->exists()) {
    //             throw new Exception("NIM Sudah Terdaftar Sebagai Peserta.", 1);
    //         }

    //         // Siapkan data untuk dimasukkan ke database
    //         $dataToCreate = $credentials;

    //         // Proses dan simpan profil_image
    //         if ($request->hasFile('profil_image')) {
    //             $fileName = Str::random(40) . '.' . $request->file('profil_image')->getClientOriginalExtension();
    //             $dataToCreate['profil_image'] = $request->file('profil_image')->storeAs('profile_image', $fileName, 'public');
    //         }

    //         // Proses dan simpan screenshot_ig
    //         if ($request->hasFile('screenshot_ig')) {
    //             $fileName = Str::random(40) . '.' . $request->file('screenshot_ig')->getClientOriginalExtension();
    //             $dataToCreate['screenshot_ig'] = $request->file('screenshot_ig')->storeAs('screenshot_ig', $fileName, 'public');
    //         }

    //         // Proses dan simpan screenshot_tiktok
    //         if ($request->hasFile('screenshot_tiktok')) {
    //             $fileName = Str::random(40) . '.' . $request->file('screenshot_tiktok')->getClientOriginalExtension();
    //             $dataToCreate['screenshot_tiktok'] = $request->file('screenshot_tiktok')->storeAs('screenshot_tiktok', $fileName, 'public');
    //         }

    //         $peserta = peserta::create($dataToCreate);

    //         $rate = rate::pluck('id');
    //         foreach ($rate as $item) {
    //             $peserta->skor()->create([
    //                 'peserta_id' => $peserta->id,
    //                 'rate_id' => $item,
    //                 'skor' => 0,
    //             ]);
    //         }

    //         // Kirim Email Pendaftaran
    //         Mail::to($request->email)->send(new RegisterMail());

    //         return redirect("/success");
    //     } catch (\Throwable $th) {
    //         if (isset($dataToCreate['profil_image'])) {
    //             Storage::disk('public')->delete($dataToCreate['profil_image']);
    //         }
    //         if (isset($dataToCreate['screenshot_ig'])) {
    //             Storage::disk('public')->delete($dataToCreate['screenshot_ig']);
    //         }
    //         if (isset($dataToCreate['screenshot_tiktok'])) {
    //             Storage::disk('public')->delete($dataToCreate['screenshot_tiktok']);
    //         }

    //         session()->flash('error.message', "Gagal Daftar! " . $th->getMessage());
    //         return redirect()->back()->withInput(); // withInput() untuk mengembalikan data inputan sebelumnya
    //     }
    // }
    
    public function daftarPeserta(Request $request)
    {
        try {
            $credentials = $request->validate([
                'nama' => 'required|string|max:255',
                'nim' => 'required|string|max:255',
                'prodi' => 'required|string|max:255',
                'email' => 'required|email',
                'nohp' => 'required|string|max:15',
                'pengalaman' => 'nullable',
                'alat' => $request->pengalaman ? 'required|string' : 'nullable',
                'tahun' => $request->pengalaman ? 'required|numeric' : 'nullable',
                'jenis_kelamin' => 'required|string',
                'tinggi_badan' => 'required|numeric',
                'alamat' => 'required|string',
                'profil_image' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:3048',
                'screenshot_ig' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:3048',
                'screenshot_tiktok' => 'required|image|mimes:jpg,png,jpeg,gif,svg|max:3048',
            ]);

            if (peserta::where('nim', $credentials["nim"])->exists()) {
                throw new Exception("NIM Sudah Terdaftar Sebagai Peserta.", 1);
            }

            // Siapkan data untuk dimasukkan ke database
            $dataToCreate = $credentials;
            $baseUploadPath = base_path('../public_html/uploads');

            // Proses dan pindahkan profil_image
            if ($request->hasFile('profil_image')) {
                $file = $request->file('profil_image');
                $fileName = Str::random(40) . '.' . $file->getClientOriginalExtension();
                $destinationPath = $baseUploadPath . '/profil_image';
                $file->move($destinationPath, $fileName);
                $dataToCreate['profil_image'] = 'uploads/profil_image/' . $fileName;
            }

            // Proses dan pindahkan screenshot_ig
            if ($request->hasFile('screenshot_ig')) {
                $file = $request->file('screenshot_ig');
                $fileName = Str::random(40) . '.' . $file->getClientOriginalExtension();
                $destinationPath = $baseUploadPath . '/screenshot_ig';
                $file->move($destinationPath, $fileName);
                $dataToCreate['screenshot_ig'] = 'uploads/screenshot_ig/' . $fileName;
            }

            // Proses dan pindahkan screenshot_tiktok
            if ($request->hasFile('screenshot_tiktok')) {
                $file = $request->file('screenshot_tiktok');
                $fileName = Str::random(40) . '.' . $file->getClientOriginalExtension();
                $destinationPath = $baseUploadPath . '/screenshot_tiktok';
                $file->move($destinationPath, $fileName);
                $dataToCreate['screenshot_tiktok'] = 'uploads/screenshot_tiktok/' . $fileName;
            }

            $peserta = peserta::create($dataToCreate);

            $rate = rate::pluck('id');
            foreach ($rate as $item) {
                $peserta->skor()->create([
                    'peserta_id' => $peserta->id,
                    'rate_id' => $item,
                    'skor' => 0,
                ]);
            }

            // Kirim Email Pendaftaran
            // Mail::to($request->email)->send(new RegisterMail());

            return redirect("/success");
        } catch (\Throwable $th) {
            session()->flash('error.message', "Gagal Daftar! " . $th->getMessage());
            return redirect()->back()->withInput(); // withInput() untuk mengembalikan data inputan sebelumnya
        }
    }

    public function storeNilai(Request $request)
    {
        try {
            // dd($request->all());
            $dataCategory = category::orderBy('id')->get();

            $rates = rate::where('divisi_id', $request->divisi)
                ->whereIn('category_id', $dataCategory->pluck('id'))
                ->get()
                ->keyBy('category_id');

            foreach ($dataCategory as $category) {
                // Ubah nama kategori jadi format key dari request
                //$normalizedName = str_replace([' '], ['_'], $category->nama);
                $normalizedName = str_replace(' ', '', $category->nama); // hilangkan spasi, tidak ganti underscore


                $dataRate = rate::where('category_id', $category->id)->where('divisi_id', $request->divisi)->first();

                if (isset($request[$normalizedName]) && isset($rates[$category->id])) {
                    $test = skor::where('rate_id', $rates[$category->id]->id)
                        ->where('peserta_id', $request->peserta)
                        ->update(['skor' => $request[$normalizedName]]);
                }
            }
            session()->flash('success.message', "Sukses Input Nilai!");
        } catch (\Throwable $th) {
            session()->flash('error.message', $th->getMessage());
        }
        return response()->json(['success' => true, 'message' => "Sukses Input Nilai!"]);
    }

    public function getPeserta($nim)
    {
        try {
            $peserta = peserta::where('nim', $nim)->first();
            if (!$peserta) {
                throw new Exception("Peserta tidak ditemukan", 1);
            }
            return response()->json([
                'success' => true,
                'message' => "Sukses Get Peserta!",
                'data' => $peserta
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function updatePeserta(Request $request, $nim)
    {
        try {
            $credentials = $request->validate([
                'nama' => 'required|string',
                'prodi' => 'required|string',
                'email' => 'required|string|email',
                'nohp' => 'required|string',
                'alamat' => 'required|string',
                'jenis_kelamin' => 'required|string',
                'tinggi_badan' => 'required|integer',
                'pengalaman' => 'nullable|integer',
                'alat' => $request->pengalaman ? 'required' : 'nullable',
                'tahun' => $request->pengalaman ? 'required|string' : 'nullable',
            ]);
            $peserta = peserta::where('nim', $nim)->first();
            if (!$peserta) {
                throw new Exception("Peserta tidak ditemukan", 1);
            }
            $peserta->update($credentials);
            return response()->json([
                'success' => true,
                'message' => "Sukses Update Peserta!",
                'data' => $peserta
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    // public function deletePeserta($nim)
    // {
    //     try {
    //         $peserta = peserta::where('nim', $nim)->first();

    //         if (!$peserta) {
    //             throw new Exception("Peserta tidak ditemukan.", 404);
    //         }

    //         if ($peserta->profil_image) {
    //             Storage::disk('public')->delete($peserta->profil_image);
    //         }
    //         if ($peserta->screenshot_ig) {
    //             Storage::disk('public')->delete($peserta->screenshot_ig);
    //         }
    //         if ($peserta->screenshot_tiktok) {
    //             Storage::disk('public')->delete($peserta->screenshot_tiktok);
    //         }

    //         $peserta->delete();

    //         return response()->json([
    //             'success' => true,
    //             'message' => "Sukses menghapus data peserta beserta file terkait!"
    //         ]);
    //     } catch (\Throwable $th) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => $th->getMessage()
    //         ], $th->getCode() == 404 ? 404 : 500);
    //     }
    // }
    
    public function deletePeserta($nim)
    {
        try {
            $peserta = peserta::where('nim', $nim)->first();

            if (!$peserta) {
                throw new Exception("Peserta tidak ditemukan.", 404);
            }

            $baseUploadPath = base_path('../public_html/');

            // Hapus file dari folder public_html jika ada
            $profilImagePath = $baseUploadPath . $peserta->profil_image;
            if ($peserta->profil_image && File::exists($profilImagePath)) {
                File::delete($profilImagePath);
            }
            
            $igPath = $baseUploadPath . $peserta->screenshot_ig;
            if ($peserta->screenshot_ig && File::exists($igPath)) {
                File::delete($igPath);
            }

            $tiktokPath = $baseUploadPath . $peserta->screenshot_tiktok;
            if ($peserta->screenshot_tiktok && File::exists($tiktokPath)) {
                File::delete($tiktokPath);
            }

            $peserta->delete();

            return response()->json([
                'success' => true,
                'message' => "Sukses menghapus data peserta beserta file terkait!"
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], $th->getCode() == 404 ? 404 : 500);
        }
    }
}
