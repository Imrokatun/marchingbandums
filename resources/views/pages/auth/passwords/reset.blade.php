@include('layout.authLayout')

<body>
    <div class="flex items-center min-h-screen p-6 bg-gray-50 dark:bg-gray-900">
        <div class="flex-1 h-full max-w-lg mx-auto overflow-hidden bg-white rounded-lg shadow-xl dark:bg-gray-800">
            <form class="flex items-center justify-center p-6 sm:p-12 w-full" method="POST"
                action="{{ route('password.update') }}">
                @csrf
                {{-- Input tersembunyi untuk token dan email --}}
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="w-full">
                    <h1 class="mb-4 text-xl font-semibold text-gray-700 dark:text-gray-200">
                        Atur Password Baru
                    </h1>

                    {{-- Menampilkan pesan error jika ada --}}
                    @if (session('error'))
                        <div
                            class="mb-4 p-3 text-sm font-medium text-red-700 bg-red-100 rounded-lg dark:bg-red-700 dark:text-red-100">
                            {{ session('error') }}
                        </div>
                    @endif
                    @error('email')
                        <div
                            class="mb-4 p-3 text-sm font-medium text-red-700 bg-red-100 rounded-lg dark:bg-red-700 dark:text-red-100">
                            {{ $message }}
                        </div>
                    @enderror

                    {{-- Input Email --}}
                    <label class="block text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Email</span>
                        <input name="email" type="email" value="{{ $email ?? old('email') }}" required
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" />
                    </label>

                    {{-- Input Password Baru --}}
                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Password Baru</span>
                        <input name="password" type="password" required
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input @error('password') border-red-500 @enderror" />
                        @error('password')
                            <span class="text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                        @enderror
                    </label>

                    {{-- Input Konfirmasi Password --}}
                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Konfirmasi Password</span>
                        <input name="password_confirmation" type="password" required
                            class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" />
                    </label>

                    {{-- Tombol Submit --}}
                    <button type="submit"
                        class="block w-full px-4 py-2 mt-6 text-sm font-medium leading-5 text-center text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                        Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
