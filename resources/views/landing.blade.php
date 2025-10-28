@extends('layout.landingLayout')

@section('content')
    <link rel="stylesheet" href="{{ asset('/css/landing.css') }}" />

    <!-- Navbar -->
    <header x-data="{ open: false }" class="top-0 w-full py-4 z-50 sticky bg-white">
        <div class="container mx-auto flex justify-between md:justify-start items-center gap-[6.25em]">
            <div class="navbar-header">
                <a class="navbar-brand" href="">
                    <img class="w-23" alt="Brand Logo" src="/images/logombums.png" data-loaded="true" />
                </a>
            </div>
            <button @click="open = !open" class="md:hidden focus:outline-none text-black">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path x-show="!open" d="M4 6h16M4 12h16M4 18h16" />
                    <path x-show="open" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <nav :class="{ 'block': open, 'hidden': !open }"
                class="md:flex md:items-center md:gap-6 absolute md:static top-full left-0 w-full md:w-auto bg-white md:bg-transparent p-4 md:p-0 rounded-b-lg md:rounded-none hidden font-bold">
                <a href="/" class="block py-2 text-lg text-black md:py-0 ">Beranda</a>
                <a href="#divisi" class="block py-2 text-lg text-black md:py-0 ">Divisi</a>
                <a href="#langkah" class="block py-2 text-lg text-black md:py-0 ">Langkah</a>
                <a href="#event" class="block py-2 text-lg text-black md:py-0 ">Event dan Trofi</a>
                <a href="#gallery" class="block py-2 text-lg text-black md:py-0 ">Galeri</a>
                <a href="#kontak" class="block py-2 text-lg text-black md:py-0 ">Kontak Kami</a>

            </nav>
        </div>
    </header>

    <section class="relative bg-white py-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row justify-between gap-8">
                <div class="flex flex-col gap-4">
                    <h2 class="text-primary text-lg lg:text-xl">Memperkenalkan <span class="font-bold">Marching Band
                            UMS</span></h2>
                    <h1 class="text-3xl sm:text-4xl lg:text-[2.5em] font-bold text-primary leading-tight">
                        Fighting <span class="text-secondary">Never Ending</span><br>
                        Music, Step Up, <span class="text-secondary">& Make Your Mark</span>
                    </h1>
                </div>
                <p class="text-gray max-w-full lg:max-w-sm text-base mt-4 lg:mt-0">
                    Bergabunglah dengan MB UMS yang penuh semangat dan jadilah bagian dari perjalanan yang menginspirasi,
                    dipenuhi dengan pengalaman, penampilan, dan kreativitas dalam bermusik.
                </p>
            </div>
            <div class="flex flex-col-reverse lg:flex-row items-center mt-[10em] relative">
                <form class="bg-primary p-8 w-full lg:max-w-lg z-10 relative rounded-lg shadow-lg"
                    action="{{ route('register') }}" method="GET">
                    <h3 class="text-2xl font-bold text-white">Gabung dan Eksplor Sekarang</h3>
                    <div class="mt-6 flex flex-col gap-5">
                        <input class="text-base px-4 h-12 bg-[#0D2C4A] text-white placeholder-white w-full rounded-md"
                            placeholder="Nama" type="text" name="nama" required />
                        <input class="text-base px-4 h-12 bg-[#0D2C4A] text-white placeholder-white w-full rounded-md"
                            placeholder="Email" type="email" name="email" required />
                        <input class="text-base px-4 h-12 bg-[#0D2C4A] text-white placeholder-white w-full rounded-md"
                            placeholder="Prodi" type="text" name="prodi" required />
                        {{-- <select class="text-[1em] px-[1em] h-[4em] bg-[#0D2C4A] text-white w-full" placeholder="Prodi"
                            name="prodi" required>
                            <option value="" disabled selected hidden>Prodi</option>
                            <option value="Teknik Informatika">Teknik Informatika</option>
                            <option value="Sistem Informasi">Sistem Informasi</option>
                            <option value="Teknik Mesin">Teknik Mesin</option>
                            <option value="Teknik Elektro">Teknik Elektro</option>
                        </select> --}}
                        <button
                            class="bg-secondary text-lg py-3 rounded-md text-center font-bold text-white hover:bg-secondary/90 transition">
                            Register Now
                        </button>
                         <p class="text-m text-gray-300 mt-8 leading-relaxed text-justify">
                                        <span class="font-semibold text-white">Catatan:</span> 
                                        Peserta yang telah melakukan registrasi namun tidak mengikuti seluruh tahapan proses rekrutmen 
                                        akan dianggap <span class="font-bold italic">Gugur secara administratif</span>. 
                                        Mohon memastikan kehadiran dan partisipasi aktif pada setiap tahap seleksi yang telah dijadwalkan.
                                    </p>
                                </div>
                            </form>
                         <div class="mb-8 lg:mb-0 lg:mt-0 lg:absolute  lg:right-[-5em]">
                            <img src="{{ asset('/images/head-banner.png') }}" alt="Banner Image"
                        class="w-full max-w-3xl  lg:w-[60em] object-cover scale-125" />
                </div>
            </div>
        </div>
    </section>

    <section class="py-[5em] bg-white" id="divisi">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row justify-start gap-8">
                <div class="flex flex-col gap-4">
                    <h1 class="text-3xl sm:text-4xl font-bold text-primary leading-tight">
                        Divisi Kami
                    </h1>
                </div>
                <p class="text-gray max-w-full lg:max-w-xl text-base">
                    Divisi adalah pembagian kelompok yang memiliki peran unik dan saling melengkapi untuk menciptakan harmoni dalam gerak dan musik di setiap pertunjukan.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center">
                    <img src="{{ asset('/images/div1.png') }}"
                        class="w-full h-50 lg:h-full lg:max-h-[25.625em] object-cover rounded-md shadow-sm" />
                    <p class="font-bold text-lg mt-4">Brass</p>
                </div>
                <div class="text-center">
                    <img src="{{ asset('/images/div2.png') }}"
                        class="w-full h-50 lg:h-full lg:max-h-[25.625em] object-cover rounded-md shadow-sm" />
                    <p class="font-bold text-lg mt-4">Battery</p>
                </div>
                <div class="text-center">
                    <img src="{{ asset('/images/div3.png') }}"
                        class="w-full h-50 lg:h-full lg:max-h-[25.625em] object-cover rounded-md shadow-sm" />
                    <p class="font-bold text-lg mt-4">Color Guard</p>
                </div>
                <div class="text-center">
                    <img src="{{ asset('/images/div4.png') }}"
                        class="w-full h-50 lg:h-full lg:max-h-[25.625em] object-cover rounded-md shadow-sm" />
                    <p class="font-bold text-lg mt-4">Pits Instrument</p>
                </div>
            </div>
        </div>
    </section>

    <section class="relative bg-white py-16" id="langkah">
        <div class="container mx-auto flex flex-col lg:flex-row gap-10 px-4">
            <div class="flex flex-col gap-6 lg:w-1/2 px-4 shrink-0 grow-0">
                <h1 class="text-3xl sm:text-4xl font-bold text-primary leading-tight">
                    Gabung ke dalam Unit MB UMS
                </h1>
                <div class="mt-[2em] flex flex-wrap md:flex-nowrap items-center gap-3">
                    <div class="relative shrink-0 text-center">
                        <div
                            class="w-12 h-12 sm:w-14 sm:h-14 rounded-full flex items-center justify-center text-white bg-primary text-base sm:text-lg">
                            1
                        </div>
                        <p
                            class="w-[6rem] sm:w-[8rem] absolute left-1/2 -translate-x-1/2 top-full mt-2 text-sm sm:text-base text-gray leading-snug">
                            Klik<br />Register Now
                        </p>
                    </div>
                    <div class="flex-grow h-1 bg-primary rounded-full"></div>
                    <div class="relative shrink-0 text-center">
                        <div
                            class="w-12 h-12 sm:w-14 sm:h-14 rounded-full flex items-center justify-center text-white bg-primary text-base sm:text-lg">
                            2
                        </div>
                        <p
                            class="w-[6rem] sm:w-[8rem] absolute left-1/2 -translate-x-1/2 top-full mt-2 text-sm sm:text-base text-gray leading-snug">
                            Isi Form<br />Pendaftaran
                        </p>
                    </div>
                    <div class="flex-grow h-1 bg-primary rounded-full"></div>
                    <div class="relative shrink-0 text-center">
                        <div
                            class="w-12 h-12 sm:w-14 sm:h-14 rounded-full flex items-center justify-center text-white bg-primary text-base sm:text-lg">
                            3
                        </div>
                        <p
                            class="w-[6rem] sm:w-[8rem] absolute left-1/2 -translate-x-1/2 top-full mt-2 text-sm sm:text-base text-gray leading-snug">
                            Submit
                        </p>
                    </div>
                </div>

                <div class="mt-[7em] flex flex-wrap md:flex-nowrap items-center gap-3">
                    <div class="relative shrink-0 text-center">
                        <div
                            class="w-12 h-12 sm:w-14 sm:h-14 rounded-full flex items-center justify-center text-white bg-primary text-base sm:text-lg">
                            4
                        </div>
                        <p
                            class="w-[6rem] sm:w-[8rem] absolute left-1/2 -translate-x-1/2 top-full mt-2 text-sm sm:text-base text-gray leading-snug">
                            Ikuti<br />Temu Perdana
                        </p>
                    </div>
                    <div class="flex-grow h-1 bg-primary rounded-full"></div>
                    <div class="relative shrink-0 text-center">
                        <div
                            class="w-12 h-12 sm:w-14 sm:h-14 rounded-full flex items-center justify-center text-white bg-primary text-base sm:text-lg">
                            5
                        </div>
                        <p
                            class="w-[6rem] sm:w-[8rem] absolute left-1/2 -translate-x-1/2 top-full mt-2 text-sm sm:text-base text-gray leading-snug">
                            Ikuti<br />Placement
                        </p>
                    </div>
                    <div class="flex-grow h-1 bg-primary rounded-full"></div>
                    <div class="relative shrink-0 text-center">
                        <div
                            class="w-12 h-12 sm:w-14 sm:h-14 rounded-full flex items-center justify-center text-white bg-primary text-base sm:text-lg">
                            6
                        </div>
                        <p
                            class="w-[6rem] sm:w-[8rem] absolute left-1/2 -translate-x-1/2 top-full mt-2 text-sm sm:text-base text-gray leading-snug">
                            Tunggu Hasil<br />Pengumuman
                        </p>
                    </div>
                </div>
                <div class="mt-16 mx-auto">
                    <a href="{{ route('register') }}" class=" bg-secondary text-white text-lg py-2 px-4 rounded-lg">
                        Register Now
                    </a>
                </div>
            </div>

            <div class="lg:w-1/2 p-6 sm:p-10 flex flex-col gap-4 text-white bg-primary rounded-xl">
                <div class="flex gap-2 items-center">
                    <p class="text-base sm:text-lg">Siapa MB UMS</p>
                    <div class="h-[1px] bg-white w-20"></div>
                </div>
                <p class="text-2xl sm:text-3xl font-bold leading-snug">MB UMS bukan sekedar marching band</p>
                <p class="text-base sm:text-lg font-medium leading-relaxed">
                    Berdiri sejak 1 April 1990,MB UMS merupakan Unit Kegiatan Mahasiswa di bawah naungan Universitas Muhammadiyah Surakarta 
                    yang berkomitmen mencetak musisi dan performer berbakat. Selama lebih dari tiga dekade, 
                    MB UMS menjadi wadah bagi mahasiswa untuk mengembangkan potensi di bidang musik, disiplin, dan kerja tim. 
                    Dengan dukungan pelatih profesional dan lingkungan yang solid, 
                    setiap anggota dibina untuk tampil percaya diri, kreatif, dan kompetitif di berbagai ajang. 
                    Tidak hanya berprestasi di tingkat regional dan nasional, MB UMS juga aktif berkontribusi dalam kegiatan kampus dan sosial masyarakat.
                </p>
            </div>
        </div>
    </section>

    <section class="relative bg-white py-16" id="event">
        <div class="container px-4">
            <div class="flex flex-col lg:flex-row justify-between gap-8 lg:gap-[4em]">
                <div class="flex flex-col gap-4 max-w-full lg:max-w-[42.375em]">
                    <h2 class="text-primary text-lg sm:text-xl">Event & Trofi Kami</h2>
                    <h1 class="text-2xl sm:text-3xl lg:text-[2.5em] font-bold text-primary leading-snug">
                        Buat setiap langkah kita berarti dan bermakna—bersama!
                    </h1>
                </div>
            </div>

            <div class="mt-12 flex flex-col-reverse lg:flex-row items-start gap-8 lg:gap-[3em]">
                <div class="w-full lg:w-[40%] max-w-full">
                    <div class="flex flex-col gap-4">
                        <div class="tab-item rounded-xl active">
                            <p class="text-base sm:text-lg lg:text-[1.25em]">Hamengkubuwono CUP 2024</p>
                        </div>
                        <div class="tab-item rounded-xl">
                            <p class="text-base sm:text-lg lg:text-[1.25em]"> EXPO UKM Universitas 2023</p>
                        </div>
                        <div class="tab-item rounded-xl">
                            <p class="text-base sm:text-lg lg:text-[1.25em]">Langgam Indonesia 2022</p>
                        </div>
                        <div class="tab-item rounded-xl">
                            <p class="text-base sm:text-lg lg:text-[1.25em]"> Muktamar Muhammadiyah 2022</p>
                        </div>
                        <div class="tab-item rounded-xl">
                            <p class="text-base sm:text-lg lg:text-[1.25em]">Grand Prix Marching Band 2019</p>
                        </div>
                    </div>
                </div>
                <div id="tab-content" class="flex-1 w-full lg:w-[60%]">
                    <div class="tab-content active">
                        <img src="{{ asset('/images/hbcupp.JPG ') }}" alt="Trofi 1"
                            class="w-full h-[200px] lg:h-[400px] object-cover rounded-lg shadow" />
                    </div>
                    <div class="tab-content hidden">
                        <img src="{{ asset('/images/expo1.JPG') }}" alt="Trofi 2"
                            class="w-full h-[200px] lg:h-[400px] object-cover rounded-lg shadow" />
                    </div>
                    <div class="tab-content hidden">
                        <img src="{{ asset('/images/trofi.png') }}" alt="Trofi 3"
                            class="w-full h-[200px] lg:h-[400px] object-cover rounded-lg shadow" />
                    </div>
                    <div class="tab-content hidden">
                        <img src="{{ asset('/images/muktamar1.JPG') }}" alt="Trofi 4"
                            class="w-full h-[200px] lg:h-[400px] object-cover rounded-lg shadow" />
                    </div>
                    <div class="tab-content hidden">
                        <img src="{{ asset('/images/gpmb1.jpg') }}" alt="Trofi 5"
                            class="w-full h-[200px] lg:h-[400px] object-cover rounded-lg shadow" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="relative bg-white py-16" id="gallery">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row justify-between gap-8">
                <div class="flex flex-col gap-4 max-w-3xl">
                    <h2 class="text-primary text-base sm:text-lg">MB UMS galeri</h2>
                    <h1 class="text-2xl sm:text-3xl lg:text-[2.5em] font-bold text-primary leading-tight">
                        Gema perjalanan kami,<br class="hidden sm:block" /> tahun-tahun penuh kenangan tak terlupakan
                    </h1>
                </div>
            </div>
            <div class="owl-carousel mt-12" id="gallery-slide" data-owl-center="true">
                <div class="item gallery-item">
                    <img src="{{ asset('/images/gallery1.png') }}" alt="Gallery 1"
                        class="w-full h-full object-cover rounded-xl shadow" />
                </div>
                <div class="item gallery-item">
                    <img src="{{ asset('/images/gallery2.png') }}" alt="Gallery 2"
                        class="w-full h-full object-cover rounded-xl shadow" />
                </div>
                <div class="item gallery-item">
                    <img src="{{ asset('/images/gallery3.png') }}" alt="Gallery 3"
                        class="w-full h-full object-cover rounded-xl shadow" />
                </div>
                <div class="item gallery-item">
                    <img src="{{ asset('/images/gallery4.png') }}" alt="Gallery 4"
                        class="w-full h-full object-cover rounded-xl shadow" />
                </div>
            </div>
        </div>
    </section>

    <section class="relative bg-white py-16" id="kontak">
        <div class="container mx-auto px-4">
            <div class="flex justify-center">
                <div class="flex flex-col gap-4 text-center max-w-4xl">
                    <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-[2.5em] font-bold text-primary leading-tight">
                        Siap menjadi bagian dari perjalanan Marching Band UMS?
                    </h1>
                    <h2 class="text-sm sm:text-base md:text-lg text-primary">
                        Punya pertanyaan atau ingin tau lebih banyak tentang MB UMS? Ayo ngobrol dan
                        jangan ragu menghubungi kami lewat Whatsapp!
                    </h2>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-primary py-[2em] text-white">
        <div class="container">
            <h1 class="text-lg lg:text-3xl font-bold">MBUMS</h1>
            <p class="text-[#f8f8f8] text-md">Kami menawarkan pengalaman berlatih yang seru, lingkungan yang solid,
                pelatih
                berpengalaman, serta kesempatan tampil di berbagai kompetisi bergengsi. </p>
            <div class="mt-[2em] flex gap-[1em]">
                <a href="https://www.instagram.com/mbumsyes?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw=="
                    class="text-white hover:text-secondary size-3 lg:size-8">
                    <svg class="size-full" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M12 2C16.1913 2 18.2867 2.00043 19.7324 3.05078C20.1993 3.39002 20.61 3.80066 20.9492 4.26758C21.9996 5.71334 22 7.80871 22 12C22 16.1913 21.9996 18.2867 20.9492 19.7324C20.61 20.1993 20.1993 20.61 19.7324 20.9492C18.2867 21.9996 16.1913 22 12 22C7.80871 22 5.71334 21.9996 4.26758 20.9492C3.80066 20.61 3.39002 20.1993 3.05078 19.7324C2.00043 18.2867 2 16.1913 2 12C2 7.80871 2.00043 5.71334 3.05078 4.26758C3.39002 3.80066 3.80066 3.39002 4.26758 3.05078C5.71334 2.00043 7.80871 2 12 2ZM12 6.70605C9.07632 6.70605 6.70605 9.07632 6.70605 12C6.70605 14.9237 9.07632 17.2939 12 17.2939C14.9237 17.2939 17.2939 14.9237 17.2939 12C17.2939 9.07632 14.9237 6.70605 12 6.70605ZM12 8.69141C13.8238 8.69141 15.3086 10.1749 15.3086 12C15.3086 13.8238 13.8238 15.3086 12 15.3086C10.1762 15.3086 8.69141 13.8238 8.69141 12C8.69141 10.1749 10.1762 8.69141 12 8.69141ZM17.6914 5.60352C17.3019 5.60352 16.9855 5.9191 16.9854 6.30859C16.9854 6.6982 17.3018 7.01465 17.6914 7.01465C18.0809 7.01453 18.3965 6.69812 18.3965 6.30859C18.3964 5.91917 18.0808 5.60363 17.6914 5.60352Z"
                            fill="currentColor" />
                    </svg>
                </a>
                <a href="https://www.youtube.com/@marchingbandums8418"
                    class="text-white hover:text-secondary size-3 lg:size-8">
                    <svg class="size-full" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M12 3.6001C12.048 3.6001 19.5186 3.60145 21.3906 4.11377C22.4183 4.39065 23.2291 5.20112 23.5059 6.229C24.02 8.10692 24 12.022 24 12.022C24 12.051 23.9982 15.9234 23.5059 17.7944C23.229 18.8223 22.4186 19.6329 21.3906 19.9097C19.5153 20.4033 12.0222 20.4038 12 20.4038C12 20.4038 4.50707 20.4041 2.60938 19.8901C1.58142 19.6133 0.77105 18.8027 0.494141 17.7749C0.00285944 15.9275 1.71327e-05 12.0482 0 12.0024C0 12.0024 -5.89928e-05 8.10692 0.494141 6.229C0.770927 5.20125 1.60134 4.37087 2.60938 4.09424C4.4875 3.59986 12 3.6001 12 3.6001ZM9.60742 15.6001L15.8545 12.0024L9.60742 8.40381V15.6001Z"
                            fill="currentColor" />
                    </svg>

                </a>
                <a href="https://www.facebook.com/share/15Xzu34oPb/"
                    class="text-white hover:text-secondary size-3 lg:size-8">
                    <svg class="size-full" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M17.5629 1.00458L14.7857 1C11.6655 1 9.64911 3.12509 9.64911 6.41423V8.91055H6.8567C6.6154 8.91055 6.42 9.1115 6.42 9.35937V12.9763C6.42 13.2241 6.61562 13.4249 6.8567 13.4249H9.64911V22.5514C9.64911 22.7993 9.84451 23 10.0858 23H13.7291C13.9704 23 14.1658 22.799 14.1658 22.5514V13.4249H17.4308C17.6721 13.4249 17.8675 13.2241 17.8675 12.9763L17.8688 9.35937C17.8688 9.24036 17.8227 9.12638 17.7409 9.04215C17.6592 8.95793 17.5478 8.91055 17.4319 8.91055H14.1658V6.79439C14.1658 5.77727 14.4018 5.26094 15.6916 5.26094L17.5625 5.26025C17.8035 5.26025 17.9989 5.0593 17.9989 4.81166V1.45317C17.9989 1.20576 17.8038 1.00504 17.5629 1.00458Z"
                            fill="currentColor" />
                    </svg>
                </a>
                <a href="https://www.tiktok.com/@mb_ums?_t=ZS-8whvRdL5uRL&_r=1"
                    class="text-white hover:text-secondary size-3 lg:size-8">
                    <svg class="size-full" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M17.0725 0H13.0278V16.3478C13.0278 18.2957 11.4722 19.8957 9.53623 19.8957C7.60031 19.8957 6.04466 18.2957 6.04466 16.3478C6.04466 14.4348 7.56574 12.8695 9.43254 12.8V8.69567C5.31869 8.7652 1.99997 12.1391 1.99997 16.3478C1.99997 20.5913 5.38783 24 9.57082 24C13.7537 24 17.1416 20.5565 17.1416 16.3478V7.9652C18.6627 9.07827 20.5295 9.73913 22.5 9.77393V5.66957C19.4578 5.56522 17.0725 3.06087 17.0725 0Z"
                            fill="currentColor" />
                    </svg>
                </a>
                <a href="https://x.com/mb_ums?s=21" class="text-white hover:text-secondary size-3 lg:size-8">
                    <svg class="size-full" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M18.3263 1.90479H21.6998L14.3298 10.3283L23.0001 21.7908H16.2113L10.8941 14.8388L4.81001 21.7908H1.43449L9.3175 12.7809L1.00006 1.90479H7.96117L12.7675 8.25912L18.3263 1.90479ZM17.1424 19.7716H19.0117L6.94546 3.81792H4.93952L17.1424 19.7716Z"
                            fill="currentColor" />
                    </svg>
                </a>
            </div>
            <div class="mt-[2em]">
                <p class="text-md opacity-[.5]">Kontak Kami</p>
                <div class="flex flex-col">
                    <a href="mailto:mbumsyes@gmail.com">E. mbumsyes@gmail.com</a>
                    <a href="https://maps.app.goo.gl/QjKC61R9xxLdHoGH6">A. Office MB UMS<br />Griya Mahasiswa Lantai 1 sisi barat<br />Kampus 1 Universitas
                        Muhammadiyah Surakarta</a>
                    <a href="https://wa.me/6281215451810">CP Mutiara. (+62) 81215451810</a>
                    <a href="https://wa.me/6282134115454">CP Syifa. (+62) 82134115454</a>
                    <div class="mt-8 flex items-center justify-center gap-2 text-m text-gray-400">
                        <span class="sr-only">Create with love</span>
                        <span>Create with 🤍 from <a href="mailto:padilbaruuu@gmail.com" class="underline hover:text-white">Fadhillah</a></span>
                      </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
@endsection

@section('script')
    <script>
        $(".owl-carousel").owlCarousel({
            items: 4,
            autoWidth: true,
            dots: true,
            center: true,
            loop: true,
            margin: 10,
            autoplay: true,
            autoplayTimeout: 3000,
            autoplayHoverPause: true,
            responsive: {
                0: {
                    items: 1,
                },
                600: {
                    items: 2,
                },
                1000: {
                    items: 4,
                }
            }
        });

        $(".tab-item").on('click', function() {
            $(".tab-item").removeClass('active');
            $(this).addClass('active');
            let index = $(this).index();
            $(".tab-content").removeClass('active');
            $(".tab-content").eq(index).addClass('active');
        })
    </script>
@endsection
