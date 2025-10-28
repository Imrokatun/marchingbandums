@extends('layout.dashboardLayout')

@section('content')
    <div class="container px-6 mx-auto grid">
        <div class="flex justify-between items-center my-6">
            <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
                Hasil Akhir
            </h2>
            <div class="flex space-x-2">
                {{-- Tombol Export Excel --}}
                <a href="{{ route('hasil.export') }}"
                    class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded">
                    Export Excel
                </a>

                {{-- Tombol Kirim Email --}}
                <form id="formKirimPengumuman" class="m-0">
                    @csrf
                    <button type="submit" id="kirimButton"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded">
                        Kirim Email Pengumuman
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach ($hasil as $namaDivisi => $pesertas)
                <div class="">
                    <h2 class="text-white text-2xl">{{ $namaDivisi }}</h2>
                    <table border="1" cellpadding="5" cellspacing="5" class="w-full whitespace-no-wrap mt-8">
                        <thead>
                            <tr
                                class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                                <th class="px-4 py-3 text-center">No</th>
                                <th class="px-4 py-3 text-center">Nama Peserta</th>
                                <th class="px-4 py-3 text-center">NIM</th>
                                <th class="px-4 py-3 text-center">Skor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pesertas as $i => $p)
                                <tr class="text-gray-700 dark:text-gray-400">
                                    <td class="px-4 py-3">{{ $i + 1 }}</td>
                                    <td class="px-4 py-3">{{ $p['nama'] }}</td>
                                    <td class="px-4 py-3">{{ $p['nim'] }}</td>
                                    <td class="px-4 py-3">{{ $p['skor'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('#formKirimPengumuman').on('submit', function(event) {
                event.preventDefault(); // Mencegah form submit biasa

                const $button = $('#kirimButton');
                $button.prop('disabled', true); // Menonaktifkan tombol
                $button.text('Mengirim...'); // Mengubah teks tombol

                // Mengirim data menggunakan jQuery AJAX
                $.ajax({
                    url: "{{ route('kirimPengumuman') }}",
                    method: "POST",
                    data: {},
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        if (data.success) {
                            toastr.success(data.message); // Alert success
                        }
                    },
                    error: function(xhr, status, error) {
                        // Menangani error
                        toastr.error("Terjadi kesalahan. Silakan coba lagi.");
                    },
                    complete: function() {
                        // Kode yang dijalankan setelah request selesai (sukses atau gagal)
                        $button.prop('disabled', false); // Mengaktifkan tombol kembali
                        $button.text(
                            'Kirim Email Pengumuman'); // Mengembalikan teks tombol ke semula
                        $('#loading').hide(); // Menyembunyikan loading jika ada
                    }
                });
            });
        });
    </script>
@endsection
