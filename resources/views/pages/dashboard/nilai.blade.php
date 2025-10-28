@extends('layout.dashboardLayout')

@section('content')
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Rekapitulasi Nilai
        </h2>

        <div class="overflow-hidden rounded-lg shadow-xs bg-white dark:bg-gray-700 my-8">
            <div class="">
                <label class="block text-sm mt-4 mb-4 mx-[20px] w-full md:w-1/3">
                    <span class="text-gray-700 dark:text-gray-400">Divisi</span>
                    <select name="divisi" id="divisi"
                        class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input">
                        <option value="" disabled selected>Pilih Divisi</option>
                        @foreach ($listDivisi as $divisi)
                            <option value="{{ $divisi->id }}" data-id="{{ $divisi->id }}">{{ $divisi->nama }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="w-full overflow-x-auto">
                    <table class="w-full whitespace-no-wrap" id="rekap-table" style="display: none">
                        <thead id="rekap-thead"></thead>
                        <tbody id="rekap-tbody" class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800"></tbody>
                    </table>
                </div>
                <div class="flex items-center justify-center space-x-2 h-32" id="div-loading">
                    <div class="animate-spin rounded-full h-6 w-6 border-4 border-blue-500 border-t-transparent"></div>
                    <span class="text-white font-medium">Loading...</span>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('#divisi').select2({
                placeholder: "Pilih Divisi",
                allowClear: true,
                width: '100%'
            });
            $("#div-loading").hide();
        });

        let rekapTableInstance = null;

        $('#divisi').on('change', function() {
            const divisiId = $(this).val();
            if (!divisiId) return;

            $("#rekap-table").hide();
            $("#div-loading").show();

            $.ajax({
                url: `/api/get-data-rekap-nilai/${divisiId}`,
                method: 'GET',
                dataType: 'JSON',
                success: function(response) {
                    const listSkor = response.data;
                    const pesertaMap = {};
                    const categoryMap = {};

                    if (!listSkor || listSkor.length === 0) {
                        toastr.info('Tidak ada data skor untuk divisi ini.');
                        $("#div-loading").hide();
                        // Hancurkan tabel lama jika ada dan sembunyikan
                        if (rekapTableInstance) {
                            rekapTableInstance.destroy();
                            $('#rekap-thead').empty();
                            $('#rekap-tbody').empty();
                        }
                        $("#rekap-table").hide();
                        return;
                    }

                    listSkor.forEach(item => {
                        pesertaMap[item.peserta.id] = item.peserta;
                        const category = item.rate.category;
                        categoryMap[category.id] = {
                            ...category,
                            order: item.rate.order, // Memastikan order diambil dari rate
                            bobot: item.rate.bobot
                        };
                    });

                    const listPeserta = Object.values(pesertaMap);
                    let listCategory = Object.values(categoryMap).sort((a, b) => a.order - b.order);

                    if (rekapTableInstance) {
                        rekapTableInstance.destroy();
                        $('#rekap-thead').empty();
                        $('#rekap-tbody').empty();
                    }

                    let theadHTML = `
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                        <th class="px-4 py-3 text-center" rowspan="2">No</th>
                        <th class="px-4 py-3" rowspan="2">Nama</th>
                        <th class="px-4 py-3" rowspan="2">NIM</th>
                        <th class="px-4 py-3 text-center" colspan="${listCategory.length}">Kategori</th>
                        <th class="px-4 py-3 text-center" rowspan="2">Total Nilai</th>
                        <th class="px-4 py-3 text-center" rowspan="2">Nilai Bobot</th>
                    </tr>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                    `;
                    listCategory.forEach(cat => {
                        theadHTML += `<th class="px-4 py-3 text-center" data-id="${cat.id}">
                                        ${cat.nama}<br><span class="font-normal normal-case text-gray-400">(${cat.bobot}%)</span>
                                     </th>`;
                    });
                    theadHTML += `</tr>`;
                    $('#rekap-thead').html(theadHTML);

                    let tbodyHTML = '';
                    listPeserta.forEach((peserta, index) => {
                        let totalSkor = 0;
                        let totalSkorBobot = 0;

                        tbodyHTML += `
                        <tr class="text-sm text-gray-700 dark:text-gray-400">
                            <td class="px-4 py-3 text-center">${index + 1}</td>
                            <td class="px-4 py-3">${peserta.nama}</td>
                            <td class="px-4 py-3">${peserta.nim}</td>
                        `;

                        listCategory.forEach(cat => {
                            const skorObj = listSkor.find(item =>
                                item.peserta.id === peserta.id &&
                                item.rate.category.id === cat.id
                            );
                            const skor = skorObj ? skorObj.skor : 0;
                            const skorBobot = (parseInt(skor) * parseInt(cat.bobot)) /
                                100;

                            totalSkor += parseInt(skor) || 0;
                            totalSkorBobot += skorBobot || 0;

                            // Menggunakan kelas Tailwind untuk background
                            const skorBgClass = skor < 1 ? 'bg-red-600 text-white' : '';
                            tbodyHTML +=
                                `<td class="w-auto px-4 py-3 text-center ${skorBgClass}">${skor}</td>`;
                        });

                        tbodyHTML += `
                            <td class="w-auto px-4 py-3 text-center font-semibold">${totalSkor}</td>
                            <td class="w-auto px-4 py-3 text-center font-bold text-purple-400">${totalSkorBobot.toFixed(2)}</td>
                        </tr>`;
                    });

                    $('#rekap-tbody').html(tbodyHTML);

                    // Menghitung indeks kolom Nilai Bobot secara dinamis
                    const nilaiBobotColumnIndex = 3 + listCategory.length + 1;

                    rekapTableInstance = $('#rekap-table').DataTable({
                        responsive: true,
                        paging: true,
                        searching: true,
                        ordering: true,
                        // Menggunakan indeks dinamis untuk pengurutan
                        order: [
                            [nilaiBobotColumnIndex, "desc"]
                        ]
                    });
                },
                error: function() {
                    toastr.error('Gagal mengambil data peserta');
                },
                complete: function() {
                    $("#div-loading").hide();
                    $("#rekap-table").show();
                }
            });
        });
    </script>
@endsection
