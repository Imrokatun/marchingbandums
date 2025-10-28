@extends('layout.dashboardLayout')

@section('content')
  <div class="container px-6 mx-auto grid">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
      Input Nilai Peserta
    </h2>

    <div class="overflow-hidden rounded-lg shadow-xs bg-white dark:bg-gray-700 my-8">
      <div class="p-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- Divisi Dropdown --}}
            <label class="block text-sm">
              <span class="text-gray-700 dark:text-gray-400">Pilih Divisi</span>
              <select name="divisi" id="divisi"
                  class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input">
                  <option value="" disabled selected>Pilih Divisi</option>
                  @foreach ($listDivisi as $divisi)
                      <option value="{{ $divisi->id }}">{{ $divisi->nama }}</option>
                  @endforeach
              </select>
            </label>
            {{-- Search Input --}}
            <label class="block text-sm">
                <span id="searchLabel" class="text-gray-700 dark:text-gray-400" style="display: none">Cari Peserta (Nama atau NIM)</span>
                <input id="searchInput" class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" placeholder="Ketik untuk mencari..." style="display: none;">
            </label>
        </div>
      </div>
      
      <div class="w-full overflow-x-auto">
        <table class="w-full whitespace-no-wrap" id="rekap-table" style="display: none">
            <thead id="rekap-thead"></thead>
            <tbody id="rekap-tbody" class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                {{-- No Results row --}}
                <tr id="no-results" style="display: none;">
                    <td colspan="100%" class="text-center py-4 text-gray-400">Tidak ada peserta yang cocok dengan pencarian Anda.</td>
                </tr>
            </tbody>
        </table>
      </div>

      <div class="flex items-center justify-center space-x-2 h-32" id="div-loading">
          <div class="animate-spin rounded-full h-8 w-8 border-4 border-blue-500 border-t-transparent"></div>
          <span class="dark:text-gray-200 font-medium">Loading...</span>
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

  // Listener untuk Divisi dropdown change
  $('#divisi').on('change', function () {
    const divisiId = $(this).val();
    const searchInput = $('#searchInput');
    const searchLabel = $('#searchLabel');
    if (!divisiId) {
        searchLabel.hide();
        searchInput.hide();
        searchInput.val('');
        $("#rekap-table").hide();
        return;
    };
    $("#rekap-table").hide();
    searchLabel.hide();
    searchInput.hide();
    $("#div-loading").show();

    $.ajax({
      url: `/api/get-data-rekap-nilai/${divisiId}`,
      method: 'GET',
      dataType: 'JSON',
      success: function (response) {
        const listSkor = response.data;
        const pesertaMap = {};
        const categoryMap = {};
        listSkor.forEach(item => {
          pesertaMap[item.peserta.id] = item.peserta;
          categoryMap[item.rate.category.id] = {...item.rate.category, order: item.order};
        });
        const listPeserta = Object.values(pesertaMap);
        let listCategory = Object.values(categoryMap).sort((a, b) => a.order - b.order);

        let theadHTML = `
          <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
            <th class="px-4 py-3 text-center" rowspan="2">No</th>
            <th class="px-4 py-3" rowspan="2">Nama</th>
            <th class="px-4 py-3" rowspan="2">NIM</th>
            <th class="px-4 py-3 text-center" colspan="${listCategory.length}">Kategori Penilaian</th>
            <th class="px-4 py-3 text-center" rowspan="2">Aksi</th>
          </tr>
          <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
        `;
        listCategory.forEach(cat => {
          theadHTML += `<th class="px-4 py-3 text-center" data-id="${cat.id}">${cat.nama}</th>`;
        });
        theadHTML += `</tr>`;
        $('#rekap-thead').html(theadHTML);

        let tbodyHTML = '';
        listPeserta.forEach((peserta, index) => {
          let rowContent = `
            <tr class="peserta-row text-gray-700 dark:text-gray-400" data-peserta-id="${peserta.id}">
              <td class="px-4 py-3 text-sm text-center">${index + 1}</td>
              <td class="nama-peserta px-4 py-3 text-sm">${peserta.nama}</td>
              <td class="nim-peserta px-4 py-3 text-sm">${peserta.nim}</td>
          `;
          listCategory.forEach(cat => {
            const skorObj = listSkor.find(item => item.peserta.id === peserta.id && item.rate.category.id === cat.id);
            const skor = skorObj ? parseInt(skorObj.skor) : 0;
            const inputName = cat.nama.replace(/\s|&/g, '');
            // PERUBAHAN: Menambahkan class warna merah jika skor 0 atau kurang
            const redBgClass = (skor <= 0) ? 'bg-red-500 text-white dark:bg-red-700' : '';
            
            rowContent += `
              <td class="px-4 py-3 text-sm">
                <input type="number" min="0" max="100" value="${skor}" 
                       name="${inputName}"
                       class="skor-input block w-20 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input ${redBgClass}">
              </td>`;
          });
          rowContent += `
              <td class="px-4 py-3 text-sm text-center">
                <button class="btn-simpan px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                  Simpan
                </button>
              </td>
            </tr>
          `;
          tbodyHTML += rowContent;
        });
        $('#rekap-tbody .peserta-row').remove();
        $('#rekap-tbody').prepend(tbodyHTML);
      },
      error: function () { toastr.error('Gagal mengambil data rekap nilai.'); },
      complete: function () {
        $("#div-loading").hide();
        $("#rekap-table").show();
        searchLabel.show();
        searchInput.show().val('');
        $('#no-results').hide();
      }
    });
  });

  $('#searchInput').on('keyup', function() {
    const query = $(this).val().toLowerCase();
    let visibleCount = 0;
    $('#rekap-tbody .peserta-row').each(function() {
      const row = $(this);
      const nama = row.find('.nama-peserta').text().toLowerCase();
      const nim = row.find('.nim-peserta').text().toLowerCase();
      if (nama.includes(query) || nim.includes(query)) {
        row.show();
        visibleCount++;
      } else { row.hide(); }
    });
    if (visibleCount === 0) { $('#no-results').show(); } else { $('#no-results').hide(); }
  });

  $(document).on('keypress', '.skor-input', function(e) {
      let charCode = e.which ? e.which : e.keyCode;
      if (charCode < 48 || charCode > 57) { e.preventDefault(); }
      if ($(this).val() === "0") { e.preventDefault(); }
  });
  
  // PERUBAHAN: Logika pewarnaan ditambahkan di dalam event listener 'input'
  $(document).on('input', '.skor-input', function() {
      const currentInput = $(this);
      let value = currentInput.val();
      
      // Hapus nol di depan
      if (value.length > 1 && value.startsWith("0")) {
          value = value.replace(/^0+/, '');
      }
      
      let number = parseInt(value, 10);
      
      if (isNaN(number)) {
          currentInput.val('');
      } else if (number < 0) {
          currentInput.val(0);
      } else if (number > 100) {
          currentInput.val(100);
      } else {
          currentInput.val(number);
      }
      
      // Logika untuk menambahkan/menghapus class warna merah
      const finalValue = parseInt(currentInput.val());
      if (isNaN(finalValue) || finalValue <= 0) {
          currentInput.addClass('bg-red-500 text-white dark:bg-red-700');
      } else {
          currentInput.removeClass('bg-red-500 text-white dark:bg-red-700');
      }
  });

  $(document).on('wheel', '.skor-input', function(e) { e.preventDefault(); });
  $(document).on('focus', '.skor-input', function() { $(this).select(); });

  $('#rekap-tbody').on('click', '.btn-simpan', function(e) {
    e.preventDefault();
    const button = $(this);
    const row = button.closest('tr');
    
    const formData = {
        _token: '{{ csrf_token() }}',
        peserta: row.data('peserta-id'),
        divisi: $('#divisi').val()
    };

    row.find('.skor-input').each(function() {
        const inputName = $(this).attr('name');
        const inputValue = $(this).val();
        formData[inputName] = inputValue;
    });

    button.prop('disabled', true).text('...');
    
    $.ajax({
      url: `{{ route('dashboardStoreNilai') }}`,
      method: 'POST',
      data: formData,
      success: function(response) {
        toastr.success(response.message || `Nilai berhasil disimpan.`);
      },
      error: function(err) {
        toastr.error(err.responseJSON?.message || 'Gagal menyimpan nilai.');
      },
      complete: function() {
        button.prop('disabled', false).text('Simpan');
      }
    });
  });
</script>

@endsection