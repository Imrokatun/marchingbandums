<!DOCTYPE html>
<html :class="{ 'theme-dark': dark }" x-data="data()" lang="en">
@include('components.header')
<body>
    <div
        class="flex h-screen bg-gray-50 dark:bg-gray-900"
        :class="{ 'overflow-hidden': isSideMenuOpen }"
    >
    @include('components.sidebar')
    <div class="flex flex-col flex-1 w-full">
        @include('components.navbar')
        <main class="h-full overflow-auto">
            <div class="container px-6 mx-auto grid">
                @yield('content')
            </div>
        </main>
        </div>
    </div>
    @yield('modal')
</body>
{{--
<script>
    window.history.replaceState(null, "", "/#");
</script> --}}
@yield('script')
@include('components.script')
</html>