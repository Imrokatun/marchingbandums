<!DOCTYPE html>
<html :class="{ 'dark': dark, 'dark': dark }" x-data="data()" lang="en">
@include('components.header')
<body>
    @yield('content')
</body>
@yield('script')
</html>
@include('components.script')