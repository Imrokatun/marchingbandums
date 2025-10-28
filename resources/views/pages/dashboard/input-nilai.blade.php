@extends('layout.dashboardLayout')

@section('content')
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Input Nilai Peserta
        </h2>

        <div class="w-full overflow-hidden rounded-lg shadow-xs bg-white dark:bg-gray-700">
            <div class="w-full overflow-x-auto">
                <form class="flex items-center justify-center p-6 sm:p-12 w-full" id="formNilai" method="POST"
                    action="{{ route('dashboardStoreNilai') }}">
                    @csrf
                    <div class="w-full">
                        <label class="block text-sm">
                            <span class="text-gray-700 dark:text-gray-400">Peserta</span>
                            <select name="peserta" id="peserta"
                                class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input">
                                <option value="" disabled selected>Pilih Peserta</option>
                                @foreach ($listPeserta as $peserta)
                                    <option value="{{ $peserta->id }}" data-nim="{{ $peserta->nim }}">{{ $peserta->nim }} -
                                        {{ $peserta->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block text-sm mt-4 ">
                            <span class="text-gray-700 dark:text-gray-400">Divisi</span>
                            <select name="divisi" id="divisi"
                                class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input">
                                <option value="" disabled selected>Pilih Divisi</option>
                                @foreach ($listDivisi as $divisi)
                                    <option value="{{ $divisi->id }}" data-id="{{ $divisi->id }}">{{ $divisi->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <div class="grid md:grid-cols-4 sm:grid-cols-2 grid-cols-1 gap-4" id="input-skor" style="display: none">
                        </div>
                        <div class="flex items-center justify-center space-x-2 h-32" id="div-loading">
                            <div class="animate-spin rounded-full h-6 w-6 border-4 border-blue-500 border-t-transparent">
                            </div>
                            <span class="text-white font-medium">Loading...</span>
                        </div>
                        <button type="submit" id="btn-submit"
                            class="block w-full px-4 py-2 mt-4 text-sm font-medium leading-5 text-center text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                            Submit Nilai
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
      $(document).ready(function() {
          $('#peserta').select2({
              placeholder: "Pilih Peserta",
              allowClear: true,
              width: '100%' 
          });
      });
      $(document).ready(function() {
          $('#divisi').select2({
              placeholder: "Pilih Divisi",
              allowClear: true,
              width: '100%' 
          });
      });
    </script>
    <script>
        $("#div-loading").hide()
        $(document).ready(function () {
            // Cegah input karakter minus dan non-digit
            $('.input-skor').on('keypress', function (e) {
                let charCode = e.which ? e.which : e.keyCode;

                // Hanya izinkan angka (0–9)
                if (charCode < 48 || charCode > 57) {
                    e.preventDefault();
                }

                // Cegah input "0" di awal kecuali angka itu satu-satunya digit
                const currentVal = $(this).val();
                if (currentVal === "0") {
                    e.preventDefault();
                }
            });

            // Batasi nilai input di antara 0–100
            $('.input-skor').on('input', function () {
                let value = $(this).val();

                // Hapus nol di depan
                if (value.length > 1 && value.startsWith("0")) {
                    value = value.replace(/^0+/, '');
                }

                let number = parseInt(value, 10);

                if (isNaN(number)) {
                    $(this).val('');
                } else if (number < 0) {
                    $(this).val(0);
                } else if (number > 100) {
                    $(this).val(100);
                } else {
                    $(this).val(number);
                }
            });

            // Cegah scroll (step up/down dengan mouse wheel)
            $('.input-skor').on('wheel', function (e) {
                e.preventDefault();
            });

            // Auto Select
            $('.input-skor').on('focus', function(){
                $(this).select()
            })

            function loadNilaiPeserta() {
                const pesertaId = $("#peserta").val();
                const divisiId = $("#divisi").val();

                if (!pesertaId || !divisiId) return;

                const nim = $("#peserta").find("option:checked").data("nim");
                if (!nim) return toastr.error("NIM tidak ditemukan");

                $("#div-loading").show();
                $("#input-skor").hide();
                $("#btn-submit").hide();

                $.ajax({
                    url: `/api/nilai-peserta/${nim}/${divisiId}`,
                    method: "GET",
                    dataType: "JSON",
                    success: (data) => {
                        data?.data?.map((el, i) => {
                            $(`input[type!='hidden']`).eq(i).val(el.skor);
                        });

                        const datas = data?.data || [];

                        $("#input-skor").empty();

                        if (datas.length === 0) {
                            toastr.warning("Tidak ada skor tersedia untuk peserta ini.");
                            $("#div-loading").hide();
                            return;
                        }

                        datas.forEach((item, index) => {
                            const label = $('<label>', {
                                class: 'mt-4 text-sm'
                            });

                            const span = $('<span>', {
                                class: 'text-gray-700 dark:text-gray-400',
                                text: item.rate.category.nama
                            });

                            const input = $('<input>', {
                                type: 'number',
                                class: 'block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input input-skor',
                                name: item.rate.category.nama,
                                id: item.rate.category.nama.replace(/\s|&/g, ''),
                                placeholder: '0',
                                min: 0,
                                max: 100,
                                value: item.skor ?? ''
                            });

                            label.append(span).append(input);
                            $('#input-skor').append(label);
                        });

                        $("#div-loading").hide();
                        $("#input-skor").show();
                        $("#btn-submit").show();
                    },
                    error: (err) => {
                        toastr.error("Error Get Nilai Peserta");
                        $("#div-loading").hide();
                        $("#input-skor").show();
                        $("#btn-submit").show();
                    }
                });
            }

            // Trigger saat peserta berubah
            $("#peserta").on('change', loadNilaiPeserta);

            // Trigger saat divisi berubah
            $("#divisi").on('change', loadNilaiPeserta);
        });

        // Submit Nilai
        $("#formNilai").submit(function(e) {
            e.preventDefault();

            const formData = $(this).serialize();

            $("#btn-submit").prop('disabled', true);
            $("#div-loading").show();
            $("#input-skor").hide();

            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: formData,
                success: function(res) {
                    toastr.success(res.message || "Sukses Input Nilai!");
                },
                error: function(err) {
                    toastr.error(err.responseJSON?.message || "Gagal Input Nilai");
                },
                complete: function() {
                    $("#btn-submit").prop('disabled', false);
                    $("#input-skor").show();
                    $("#div-loading").hide();
                }
            });
        });
    </script>
@endsection