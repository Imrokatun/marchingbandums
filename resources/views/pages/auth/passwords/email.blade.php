@include('layout.authLayout')

<body>
    <div class="flex items-center min-h-screen p-6 bg-gray-50 dark:bg-gray-900">
        <div class="flex-1 h-full max-w-lg mx-auto overflow-hidden bg-white rounded-lg shadow-xl dark:bg-gray-800">
            <form class="flex items-center justify-center p-6 sm:p-12 w-full" method="POST"
                action="{{ route('password.email') }}">
                @csrf
                <div class="w-full">
                    <h1 class="mb-4 text-xl font-semibold text-gray-700 dark:text-gray-200">
                        Reset Password
                    </h1>

                    @if (session('message'))
                        <div
                            class="mb-4 p-3 text-sm font-medium text-green-700 bg-green-100 rounded-lg dark:bg-green-700 dark:text-green-100">
                            {{ session('message') }}
                        </div>
                    @endif

                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Alamat Email</span>
                        <input name="email" type="email" required autofocus
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input"
                            placeholder="email@example.com" />
                    </label>

                    <button type="submit"
                        class="block w-full px-4 py-2 mt-6 text-sm font-medium leading-5 text-center text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                        Kirim Link Reset
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
