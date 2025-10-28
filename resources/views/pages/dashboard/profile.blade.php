@extends('layout.dashboardLayout')

@section('content')
    <div class="container px-6 mx-auto grid">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Profile
        </h2>
        <div class="w-full max-w-[50em] mx-auto bg-gray-700 p-3 rounded-lg">
            <img src="{{ $userLog->image ?? "https://images.unsplash.com/photo-1502378735452-bc7d86632805?ixlib=rb-0.3.5&q=80&fm=jpg&crop=entropy&cs=tinysrgb&w=200&fit=max&s=aa3a807e1bbdfd4364d1f449eaa96d82" }}"
                class="size-20 mx-auto rounded-full object-cover" />
            <form class="mt-8 grid grid-cols-1 gap-4" id="formProfile">
                <div>
                    <label class="block text-sm">
                        <span class="text-white">Name</span>
                        <input type="text" name="name" value="{{ $userLog->name }}" disabled
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input cursor-not-allowed"
                            placeholder="Your Name" />
                    </label>
                </div>
                <div>
                    <label class="block text-sm">
                        <span class="text-white">Email</span>
                        <input type="text" name="name" value="{{ $userLog->email }}" disabled
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input cursor-not-allowed"
                            placeholder="Your Name" />
                    </label>
                </div>
                <hr class="my-4 border-gray-600" />
                <div>
                    <label class="block text-sm">
                        <span class="text-white">New Password</span>
                        <input type="password" name="newPass"
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            placeholder="New Password" required />
                    </label>
                </div>
                <div>
                    <label class="block text-sm">
                        <span class="text-white">Konfirmasi Password</span>
                        <input type="password" name="confrimPass"
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            placeholder="Konfirmasi Password" required />
                    </label>
                </div>
                <div>
                    <label class="block text-sm">
                        <span class="text-white">Old Password</span>
                        <input type="password" name="oldPass"
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            placeholder="Old Password" required />
                    </label>
                </div>
                <button type="submit"
                    class="block w-full px-4 py-2 mt-4 text-sm font-medium leading-5 text-center text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    Update Password
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            // Handle form submission
            $('form#formProfile').on('submit', function(e) {
                e.preventDefault();
                // Add your AJAX call here to update the password
                $.ajax({
                    url: "{{ route('apiUpdateProlfile') }}",
                    type: 'PUT',
                    data: {
                        _token: '{{ csrf_token() }}',
                        newPass: $('input[name="newPass"]').val(),
                        confrimPass: $('input[name="confrimPass"]').val(),
                        oldPass: $('input[name="oldPass"]').val(),
                    },
                    success: function(response) {
                        // Handle success response
                        if(response.success) {
                            toastr.success(response.message);
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr) {
                        // Handle error response
                        toastr.success('Error updating password: ' + xhr.responseText);
                    }
                });
            });
        });
    </script>
@endsection