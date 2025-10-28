<!DOCTYPE html>
<html :class="{ 'theme-dark': dark }" x-data="data()" lang="en">
@include('components.header')

<body class="bg-gray-100 font-sans">
    @yield('content')
</body>
@yield('script')

</html>
@include('components.script')
