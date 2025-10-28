@extends('layout.landingLayout')

@section('content')
  <section class="w-full h-svh flex flex-col gap-[1em] items-center justify-center">
    <lottie-player src="{{ asset("/lottie/register.json") }}" background="transparent" speed="1"
    style="width: 300px; height: 300px;" loop autoplay>

    </lottie-player>
    <h1 class="text-[1.5em] md:text-[3em] font-bold">Terima Kasih Sudah Mendaftar</h1>
    <a href="https://chat.whatsapp.com/BaNSpWMf8GM76wVDn0PhGC?mode=ac_t" class="bg-green-600 py-2 px-4 text-white rounded-[.5em]">Join Group Whatsapp</a>
    {{-- <p>Silahkan Cek Email Untuk Informasi Lebih Lanjut</p> --}}
    <a href="{{ route('landing') }}" class="bg-blue-600 py-2 px-4 text-white rounded-[.5em]">Kembali</a>
  </section>
@endsection