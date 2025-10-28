@extends('layout.dashboardLayout')

@section('content')
  <div class="container px-6 mx-auto">
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
    Rate
    </h2>

    {{-- <button class="w-auto px-4 py-2 mt-4 text-sm font-medium leading-5 text-center text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">Tambah Rate</button> --}}

    {{-- Table Peserta --}}
    <div class="w-full overflow-hidden rounded-lg shadow-xs bg-white dark:bg-gray-700 my-8">
    <div class="w-full overflow-x-auto">
      <table class="w-full whitespace-no-wrap">
      <thead>
        <tr
        class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
        <th class="px-4 py-3" rowspan="2">No</th>
        <th class="px-4 py-3" rowspan="2">Divisi</th>
        <th class="px-4 py-3 text-center" colspan="5">Rate</th>
        {{-- <th class="text-center max-w-[8rem]" rowspan="2">Aksi</th> --}}
        </tr>
        <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
        <th class="px-4 py-3 text-center">35%</th>
        <th class="px-4 py-3 text-center">25%</th>
        <th class="px-4 py-3 text-center">20%</th>
        <th class="px-4 py-3 text-center">10%</th>
        <th class="px-4 py-3 text-center">10%</th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
        <?php $i=1; ?>
        @foreach (array_keys($customRate) as $rate)
        <tr class="text-gray-700 dark:text-gray-400">
          <td class="px-4 py-3">{{ $i++ }}</td>
          <td class="px-4 py-3">{{ explode("/", $rate)[0] }}</td>
          <td colspan="5">
            <div class="rate-container grid grid-cols-5" data-row="{{ explode("/", $rate)[1] }}">
              @foreach ($customRate[$rate] as $category)
                <div class="draggable px-4 py-3 rounded-md cursor-pointer text-center" draggable="true" data-value={{ $category["id"] }}>
                  {{ $category["nama"] }}
                </div>
              @endforeach
            </div>
          </td>
          {{-- <td class="px-4 py-3" data-percent="{{ $rate->percent }}">{{ $rate->percent }}%</td> --}}
          {{-- <td class="flex justify-content-start">
            <button
            class="block w-auto px-4 py-2 mt-4 text-sm font-medium leading-5 text-center text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" fill="currentColor">
            <path accesskey=""
            d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z" />
            </svg>
            </button>
            <button
            class="block w-auto px-4 py-2 mt-4 text-sm font-medium leading-5 text-center text-white transition-colors duration-150 bg-blue-500 border border-transparent rounded-lg">
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" fill="currentColor">
            <path
            d="M192 0c-41.8 0-77.4 26.7-90.5 64L64 64C28.7 64 0 92.7 0 128L0 448c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-320c0-35.3-28.7-64-64-64l-37.5 0C269.4 26.7 233.8 0 192 0zm0 64a32 32 0 1 1 0 64 32 32 0 1 1 0-64zM112 192l160 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-160 0c-8.8 0-16-7.2-16-16s7.2-16 16-16z" />
            </svg>
            </button>
          </td> --}}
        </tr>
        @endforeach
      </tbody>
      </table>
    </div>
    </div>
  </div>
@endsection

@section('script')
  {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
  <script>
    const updateRate = (divisi, order) => {
      $.ajax({
        url: "{{ route('updateRate') }}",
        type: "POST",
        data: {
          divisi: divisi,
          order: order,
          _token: "{{ csrf_token() }}"
        },
        success: function (response) {
          if (response.success) {
            // Optionally, you can show a success message or update the UI
            toastr.success(response.message);
          } else {
            // Handle error response
            toastr.error(response.message);
          }
        },
        error: function (xhr, status, error) {
          console.error(xhr.responseText);
        }
      });
    };

    $(document).ready(function () {
      $(".rate-container").sortable({
        items: ".draggable",
        cursor: "move",
        opacity: 0.7,
        update: function (event, ui) {
          let order = $(this).sortable("toArray", { attribute: "data-value" });
          let divisi = $(event.target).data("row");
          updateRate(divisi, order);
        }
      }).disableSelection();
    });
  </script>
@endsection