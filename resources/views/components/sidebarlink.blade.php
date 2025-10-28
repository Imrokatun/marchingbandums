<li class="relative px-6 py-3">
    @if(Route::is($link))
        <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg" aria-hidden="true"></span>
    @endif
    <a class="inline-flex items-center w-full text-sm font-semibold @if(Route::is($link)) text-gray-800 dark:text-gray-100 @endif transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"
        href="{{ $link ? route($link) : "#" }}">
        {{ $slot }}
        <span class="ml-4">{{ $name }}</span>
    </a>
</li>