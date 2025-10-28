@extends('layout.dashboardLayout')

@section('content')
    <div class="flex justify-between items-center my-6">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Peserta
        </h2>
        <div class="flex space-x-2">
            {{-- Tombol Export Excel --}}
            <a href="{{ route('peserta.export') }}"
                class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded">
                Export Excel
            </a>
        </div>
    </div>

    {{-- Table Peserta --}}
    <div class="w-full overflow-hidden rounded-lg shadow-xs bg-white dark:bg-gray-700">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap" data-table="dataTable">
                <thead>
                    <tr
                        class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">NIM</th>
                        <th class="px-4 py-3">Profile Image</th>
                        <th class="px-4 py-3">Screenshot IG</th>
                        <th class="px-4 py-3">Screenshot Tiktok</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Prodi</th>
                        <th class="px-4 py-3">No HP</th>
                        <th class="px-4 py-3">Pengalaman</th>
                        <th class="px-4 py-3">Alat</th>
                        <th class="px-4 py-3">Tahun</th>
                        <th class="px-4 py-3">Join Date</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    <?php $i = 1; ?>
                    @foreach ($listPeserta as $peserta)
                        <tr class="text-gray-700 dark:text-gray-400">
                            <td class="px-4 py-3">{{ $i++ }}</td>
                            <td class="px-4 py-3">{{ $peserta->nama }}</td>
                            <td class="px-4 py-3">{{ $peserta->nim }}</td>
                             <td class="px-4 py-3">
                                <a href="#"
                                    class="text-purple-600 dark:text-purple-400 hover:underline btn-view-image"
                                    data-modal="#modalLihatFoto"
                                    data-image-url="{{ asset($peserta->profil_image) }}">
                                    Lihat foto
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <a href="#"
                                    class="text-purple-600 dark:text-purple-400 hover:underline btn-view-image"
                                    data-modal="#modalLihatFoto"
                                    data-image-url="{{ asset($peserta->screenshot_ig) }}">
                                    Lihat foto
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <a href="#"
                                    class="text-purple-600 dark:text-purple-400 hover:underline btn-view-image"
                                    data-modal="#modalLihatFoto"
                                    data-image-url="{{ asset($peserta->screenshot_tiktok) }}">
                                    Lihat foto
                                </a>
                            </td>
                            <td class="px-4 py-3">{{ $peserta->email }}</td>
                            <td class="px-4 py-3">{{ $peserta->prodi }}</td>
                            <td class="px-4 py-3">{{ $peserta->nohp }}</td>
                            <td class="px-4 py-3">
                                <p class="@if ($peserta->pengalaman != 0) text-blue-500 @else text-red-600 @endif">
                                    {{ $peserta->pengalaman != 0 ? 'Berpengalaman' : 'Tanpa Penglaman' }}
                                </p>
                            </td>
                            <td class="px-4 py-3">{{ $peserta->alat ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $peserta->tahun ?? '-' }}</td>
                            <td class="px-4 py-3">{{ date('d F Y', strtotime($peserta->created_at)) }}</td>
                            <td class="flex">
                                <button data-modal='#modalUpdatePeserta' button-modal="{{ $peserta->nim }}"
                                    class="block w-full px-4 py-2 mt-4 text-sm font-medium leading-5 text-center text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                                    {{-- Icon Pensil (Edit) --}}
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                                        fill="currentColor">
                                        <path
                                            d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.7 15.7-7.4 21.9-13.5L437.7 172.3 339.7 74.3 172.4 241.7zM96 64C43 64 0 107 0 160V416c0 53 43 96 96 96H352c53 0 96-43 96-96V320c0-17.7-14.3-32-32-32s-32 14.3-32 32v96c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V160c0-17.7 14.3-32 32-32h96c17.7 0 32-14.3 32-32s-14.3-32-32-32H96z" />
                                    </svg>
                                </button>

                                <button data-nim="{{ $peserta->nim }}"
                                    class="btn-delete block w-full px-4 py-2 mt-4 text-sm font-medium leading-5 text-center text-white transition-colors duration-150 bg-red-600 border border-transparent rounded-lg active:bg-red-600 hover:bg-red-700 focus:outline-none focus:shadow-outline-red">
                                    {{-- Icon Tong Sampah (Delete) --}}
                                    <svg class="w-5 h-5" xmlns="http://www.w.org/2000/svg" viewBox="0 0 448 512"
                                        fill="currentColor">
                                        <path
                                            d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('modal')
    <x-modal modalId='modalUpdatePeserta' modalTitle='Update Data Peserta'>
        {{-- Konten form di sini... (tidak saya sertakan ulang agar ringkas) --}}
        <form method="POST">
            @csrf
            {{-- Menggunakan space-y-4 untuk jarak vertikal yang konsisten antar grup --}}
            <div class="space-y-4 text-sm text-gray-700 dark:text-gray-400">
                {{-- --- KELOMPOK DATA DIRI --- --}}
                <div class="p-4 border rounded-lg dark:border-gray-600">
                    <p class="mb-3 font-semibold">Data Diri</p>
                    <div class="space-y-4 h-55 pr-3 overflow-y-auto">
                        <div class="grid grid-cols-1 gap-2 md:grid-cols-3 md:gap-4 md:items-center">
                            <label for="nim" class="font-medium">NIM</label>
                            <input type="text" name="nim" id="nim" readonly disabled
                                class="col-span-2 mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600">
                        </div>
                        <div class="grid grid-cols-1 gap-2 md:grid-cols-3 md:gap-4 md:items-center">
                            <label for="nama" class="font-medium">Nama</label>
                            <input type="text" name="nama" id="nama"
                                class="col-span-2 mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring focus:ring-purple-300 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600">
                        </div>
                        <div class="grid grid-cols-1 gap-2 md:grid-cols-3 md:gap-4 md:items-center">
                            <label for="email" class="font-medium">Email</label>
                            <input type="email" name="email" id="email"
                                class="col-span-2 mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring focus:ring-purple-300 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600">
                        </div>
                        <div class="grid grid-cols-1 gap-2 md:grid-cols-3 md:gap-4 md:items-center">
                            <label for="prodi" class="font-medium">Prodi</label>
                            <input type="text" name="prodi" id="prodi"
                                class="col-span-2 mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring focus:ring-purple-300 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600">
                        </div>
                        <div class="grid grid-cols-1 gap-2 md:grid-cols-3 md:gap-4 md:items-center">
                            <label for="nohp" class="font-medium">No HP</label>
                            <input type="text" name="nohp" id="nohp"
                                class="col-span-2 mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring focus:ring-purple-300 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600">
                        </div>
                        <div class="grid grid-cols-1 gap-2 md:grid-cols-3 md:gap-4 md:items-center">
                            <label for="alamat" class="font-medium">Alamat</label>
                            <input type="text" name="alamat" id="alamat"
                                class="col-span-2 mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring focus:ring-purple-300 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600">
                        </div>
                        <div class="grid grid-cols-1 gap-2 md:grid-cols-3 md:gap-4 md:items-center">
                            <label for="tinggi_badan" class="font-medium">Tinggi badan</label>
                            <input type="number" name="tinggi_badan" id="tinggi_badan"
                                class="col-span-2 mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring focus:ring-purple-300 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600">
                        </div>
                        <div class="grid grid-cols-1 gap-2 md:grid-cols-3 md:gap-4 md:items-center">
                            <label for="jenis_kelamin" class="font-medium">Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="jenis_kelamin"
                                class="col-span-2 mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring focus:ring-purple-300 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600">
                                <option value="" disabled>Pilih Jenis Kelamin</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                    </div>
                </div>
                {{-- --- KELOMPOK PENGALAMAN --- --}}
                <div class="p-4 border rounded-lg dark:border-gray-600">
                    <p class="mb-3 font-semibold">Pengalaman Marching Band</p>
                    <div class="flex items-center gap-x-3">
                        <input type="checkbox" name="pengalaman" id="pengalaman" class="form-checkbox text-purple-600">
                        <label for="pengalaman">Memiliki Pengalaman</label>
                        <p id="status_pengalaman" class="font-semibold"></p>
                    </div>
                    <div class="formPengalaman mt-4 space-y-4" style="display: none;">
                        <div class="grid grid-cols-1 gap-2 md:grid-cols-3 md:gap-4 md:items-center">
                            <label for="alat" class="font-medium">Alat Dikuasai</label>
                            <input type="text" name="alat" id="alat"
                                class="col-span-2 mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring focus:ring-purple-300 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600">
                        </div>
                        <div class="grid grid-cols-1 gap-2 md:grid-cols-3 md:gap-4 md:items-center">
                            <label for="tahun" class="font-medium">Tahun Terakhir</label>
                            <input type="number" name="tahun" id="tahun"
                                class="col-span-2 mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring focus:ring-purple-300 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600">
                        </div>
                    </div>
                </div>
                {{-- --- KELOMPOK INFO LAIN --- --}}
                <div class="grid grid-cols-1 gap-2 md:grid-cols-3 md:gap-4 md:items-center pt-2">
                    <label for="join_date" class="font-medium">Tanggal Bergabung</label>
                    <input type="date" name="join_date" id="join_date" readonly disabled
                        class="col-span-2 mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600">
                </div>
            </div>
        </form>
    </x-modal>
     <x-modal modalId='modalLihatFoto' modalTitle='Preview Gambar' :hidden-button="true">
        <div class="p-4 flex justify-center items-center">
            <img id="imagePreview" src="" alt="Image Preview"
                class="max-w-full max-h-[80vh] h-auto mx-auto rounded-lg">
        </div>
    </x-modal>
@endsection

@section('script')
    <script>
        $("[button-modal]").on('click', function() {
            var nim = $(this).attr('button-modal');
            $.ajax({
                url: `/api/peserta/${nim}`,
                dataType: "json",
                type: "GET",
                success: function(data) {
                    $('#nim').val(data.data.nim);
                    $('#email').val(data.data.email);
                    $('#nama').val(data.data.nama);
                    $('#prodi').val(data.data.prodi);
                    $('#nohp').val(data.data.nohp);
                    $('#alamat').val(data.data.alamat);
                    $('#tinggi_badan').val(data.data.tinggi_badan);
                    $('#jenis_kelamin').val(data.data.jenis_kelamin);
                    $('#pengalaman').prop('checked', data.data.pengalaman == 1);
                    if ($('#pengalaman').is(':checked')) {
                        $('#pengalaman~p').text('Berpengalaman').css('color', 'blue');
                        $('.formPengalaman').show();
                    } else {
                        $('#pengalaman~p').text('Tanpa Pengalaman').css('color', 'red');
                        $('.formPengalaman').hide();
                    }
                    $('#alat').val(data.data.alat);
                    $('#tahun').val(data.data.tahun);

                    let createdAt = new Date(data.data.created_at);
                    let formattedDate = createdAt.toISOString().split('T')[
                        0]; // results in 'YYYY-MM-DD'

                    $('#join_date').val(formattedDate);
                }
            });
        });

        $('#pengalaman').on('change', function() {
            if ($(this).is(':checked')) {
                $('.formPengalaman').show();
            } else {
                $('.formPengalaman').hide();
            }
        });

        $("#modalUpdatePesertaBtnSave").on('click', function() {
            var nim = $('#nim').val();
            var email = $('#email').val();
            var nama = $('#nama').val();
            var prodi = $('#prodi').val();
            var nohp = $('#nohp').val();
            var alamat = $('#alamat').val();
            var tinggi_badan = $('#tinggi_badan').val();
            var jenis_kelamin = $('#jenis_kelamin').val();
            var pengalaman = $('#pengalaman').is(':checked') ? 1 : 0;
            var alat = $('#alat').val();
            var tahun = $('#tahun').val();

            $.ajax({
                url: `/api/peserta/${nim}`,
                dataType: "json",
                type: "PUT",
                data: {
                    _token: "{{ csrf_token() }}",
                    email: email,
                    nama: nama,
                    prodi: prodi,
                    nohp: nohp,
                    alamat: alamat,
                    tinggi_badan: tinggi_badan,
                    jenis_kelamin: jenis_kelamin,
                    pengalaman: pengalaman,
                    alat: alat,
                    tahun: tahun,
                },
                success: function(data) {
                    if (data?.success) {
                        toastr.success(data.message);
                    } else {
                        toastr.error(data.message);
                    }
                    closeModal('#modalUpdatePeserta');

                },
                error: function(data) {
                    toastr.error("Opps, something went wrong!");
                    closeModal('#modalUpdatePeserta');
                }
            });
        });

        $(document).ready(function() {
            if ($('#pengalaman').is(':checked')) {
                $('.formPengalaman').show();
            } else {
                $('.formPengalaman').hide();
            }
        });
    </script>
    {{-- SCRIPT BARU UNTUK FITUR HAPUS LANGSUNG --}}
    <script>
        $(document).on('click', '.btn-delete', function(e) {
            e.preventDefault();
            const button = $(this);
            const nim = button.data('nim');
            Swal.fire({
                title: 'Anda Yakin?',
                text: `Data peserta dengan NIM ${nim} akan dihapus.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/api/peserta/${nim}`,
                        type: 'DELETE',
                        data: {
                            "_token": "{{ csrf_token() }}"
                        },
                        beforeSend: function() {
                            button.prop('disabled', true);
                        },
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.message);
                                button.closest('tr').fadeOut('slow', function() {
                                    $(this).remove();
                                });
                            } else {
                                toastr.error(response.message || "Gagal.");
                                button.prop('disabled', false);
                            }
                        },
                        error: function(xhr) {
                            toastr.error("Terjadi kesalahan.");
                            button.prop('disabled', false);
                        }
                    });
                }
            });
        });
    </script>
    <script>
        $(document).on('click', '.btn-view-image', function(e) {
            e.preventDefault();

            // 1. Ambil URL gambar dari atribut data
            const imageUrl = $(this).data('image-url');

            // 2. Set atribut 'src' pada tag <img> di dalam modal foto
            $('#imagePreview').attr('src', imageUrl);

            // 3. Buka modal foto (menggunakan fungsi dari template Anda)
            const modalId = $(this).data('modal');
            openModal(modalId);
        });
    </script>
@endsection
