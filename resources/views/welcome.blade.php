<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Gift — Bouquet Blitar | Gift &amp; Hampers | Buket Wisuda Blitar</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="grain-bg">

    <!-- Navbar -->
    <header id="navbar" class="fixed top-0 inset-x-0 z-40 py-3 sm:py-4 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div
                class="flex items-center justify-between px-4 sm:px-7 py-2.5 sm:py-3 rounded-full bg-white/85 backdrop-blur-md border border-brand-dark/5 shadow-[0_8px_30px_rgb(61,43,76,0.06)] transition-all duration-300">
                <a href="#hero" class="flex items-center gap-2.5 sm:gap-3 group">
                    <img src="{{ asset('images/Logo Request Gift.png') }}" alt="Request Gift"
                        class="h-8 sm:h-9 w-auto object-contain transition duration-500 group-hover:scale-105">
                    <div class="leading-none">
                        <span
                            class="font-serif text-lg sm:text-xl font-semibold tracking-wide text-brand-dark block">Request
                            Gift</span>
                        <span
                            class="hidden sm:block text-[9px] tracking-[0.22em] uppercase text-brand-gold mt-0.5">Bouquet
                            Blitar</span>
                    </div>
                </a>

                <nav
                    class="hidden md:flex items-center gap-8 text-[12px] tracking-[0.14em] uppercase font-medium text-brand-dark/70">
                    <a href="#hero" class="hover:text-brand-purple transition">Home</a>
                    <a href="#occasions" class="hover:text-brand-purple transition">Curations</a>
                    <a href="#collection" class="hover:text-brand-purple transition">Bouquets</a>
                    <a href="#story" class="hover:text-brand-purple transition">Delivery</a>
                    <a href="#footer" class="hover:text-brand-purple transition">Contact</a>
                </nav>

                <div class="flex items-center gap-2 sm:gap-3">
                    <button type="button" onclick="openCart()"
                        class="flex items-center gap-2 bg-brand-dark text-white text-[10px] sm:text-[11px] tracking-[0.14em] uppercase px-3.5 sm:px-4 py-2 rounded-full hover:bg-brand-purple transition duration-300 shadow-sm">
                        <span>Bag</span>
                        <span id="cart-count"
                            class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-brand-gold text-brand-dark font-semibold text-[10px] transition-transform duration-300">0</span>
                    </button>

                    <button type="button" id="mobile-menu-btn" onclick="toggleMobileMenu()" aria-label="Menu"
                        class="md:hidden w-9 h-9 rounded-full border border-brand-dark/15 flex items-center justify-center text-brand-dark hover:bg-brand-lavender transition">
                        <svg id="icon-open" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                        <svg id="icon-close" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <div id="mobile-menu"
                class="hidden md:hidden mt-2 rounded-3xl bg-white/95 backdrop-blur-lg border border-brand-dark/10 shadow-xl overflow-hidden">
                <nav
                    class="flex flex-col p-5 space-y-3 text-xs tracking-[0.18em] uppercase font-medium text-brand-dark/80">
                    <a href="#hero" onclick="toggleMobileMenu()"
                        class="py-2 border-b border-brand-dark/5 hover:text-brand-purple">Home</a>
                    <a href="#occasions" onclick="toggleMobileMenu()"
                        class="py-2 border-b border-brand-dark/5 hover:text-brand-purple">Curations</a>
                    <a href="#collection" onclick="toggleMobileMenu()"
                        class="py-2 border-b border-brand-dark/5 hover:text-brand-purple">Bouquets</a>
                    <a href="#story" onclick="toggleMobileMenu()"
                        class="py-2 border-b border-brand-dark/5 hover:text-brand-purple">Delivery</a>
                    <a href="#footer" onclick="toggleMobileMenu()" class="py-2 hover:text-brand-purple">Contact</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- 1. Editorial Hero Section -->
    <section id="hero"
        class="relative min-h-[92vh] sm:min-h-screen pt-28 sm:pt-32 pb-16 sm:pb-20 flex items-center bg-brand-cream overflow-hidden">
        <div
            class="pointer-events-none absolute top-20 -left-24 w-72 sm:w-96 h-72 sm:h-96 rounded-full bg-brand-lavender blur-3xl opacity-80">
        </div>
        <div
            class="pointer-events-none absolute bottom-10 right-0 w-80 sm:w-[30rem] h-80 sm:h-[30rem] rounded-full bg-brand-gold/15 blur-3xl">
        </div>

        <div class="max-w-7xl mx-auto px-5 sm:px-8 w-full relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">
                <div class="lg:col-span-6 space-y-5 sm:space-y-7 text-center lg:text-left order-2 lg:order-1">
                    <div
                        class="hero-enter inline-flex items-center gap-3 text-[10px] sm:text-[11px] tracking-[0.22em] uppercase text-brand-gold font-medium">
                        <span class="w-6 sm:w-8 h-px bg-brand-gold"></span>
                        Bouquet Blitar · Gift &amp; Hampers
                        <span class="w-6 sm:hidden h-px bg-brand-gold"></span>
                    </div>

                    <h1 class="hero-enter font-serif text-4xl sm:text-6xl xl:text-7xl font-medium text-brand-dark leading-[1.05] tracking-tight"
                        style="animation-delay: 0.1s">
                        Quiet luxury <br>
                        in every <span class="italic font-normal text-brand-purple">petal</span> <br>
                        you send.
                    </h1>

                    <p class="hero-enter text-sm sm:text-base text-brand-dark/70 leading-relaxed max-w-md mx-auto lg:mx-0 font-light"
                        style="animation-delay: 0.25s">
                        <strong>#Bouquet Blitar | Gift &amp; Hampers | Buket Wisuda Blitar 🎓</strong> — Rangkaian buket
                        &amp; hampers eksklusif untuk momen spesial di Blitar, dikirim segar di hari yang sama.
                    </p>

                    <div class="hero-enter flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 sm:gap-5 pt-2"
                        style="animation-delay: 0.4s">
                        <a href="#collection"
                            class="w-full sm:w-auto justify-center group inline-flex items-center gap-3 bg-brand-dark text-white text-xs tracking-[0.18em] uppercase px-8 py-4 rounded-full hover:bg-brand-purple transition duration-300 shadow-lg shadow-brand-dark/10">
                            Explore Collection
                            <span
                                class="inline-block transition-transform duration-300 group-hover:translate-x-1.5">→</span>
                        </a>
                        <a href="#occasions"
                            class="text-xs tracking-[0.16em] uppercase font-medium text-brand-dark/80 border-b border-brand-dark/30 pb-1 hover:text-brand-purple hover:border-brand-purple transition">
                            Shop by Occasion
                        </a>
                    </div>

                    <div class="hero-enter pt-6 sm:pt-8 border-t border-brand-dark/10 grid grid-cols-3 gap-4 sm:gap-6 max-w-md mx-auto lg:mx-0"
                        style="animation-delay: 0.55s">
                        <div>
                            <p class="font-serif text-xl sm:text-3xl font-semibold text-brand-dark">100%</p>
                            <p class="text-[9px] sm:text-[10px] tracking-[0.14em] uppercase text-brand-dark/60 mt-0.5">
                                Fresh Blooms</p>
                        </div>
                        <div>
                            <p class="font-serif text-xl sm:text-3xl font-semibold text-brand-dark">Same Day</p>
                            <p class="text-[9px] sm:text-[10px] tracking-[0.14em] uppercase text-brand-dark/60 mt-0.5">
                                Blitar Delivery</p>
                        </div>
                        <div>
                            <p class="font-serif text-xl sm:text-3xl font-semibold text-brand-dark">4.9★</p>
                            <p class="text-[9px] sm:text-[10px] tracking-[0.14em] uppercase text-brand-dark/60 mt-0.5">
                                Happy Gifters</p>
                        </div>
                    </div>
                </div>

                <!-- FIX: typo "justif`y`-center" diperbaiki jadi "justify-center" -->
                <div class="lg:col-span-6 relative flex justify-center order-1 lg:order-2">
                    <div class="relative w-full max-w-[300px] sm:max-w-md lg:max-w-lg">
                        <!--
                            FIX: buket terpotong karena foto landscape + "bg-center".
                            Sekarang posisi background digeser ke kanan (100% 50%)
                            sehingga buket berada tepat di tengah bingkai lengkung.
                            Posisi dipasang lewat style inline supaya pasti menang
                            dari class Tailwind.
                        -->
                        <div class="arch-frame overflow-hidden border border-brand-gold/30 shadow-2xl shadow-brand-dark/10 aspect-[4/5] bg-cover bg-no-repeat"
                            style="background-image: url('{{ asset('images/Background Bucket.jpeg') }}'); background-size: cover; background-position: 100% 50%;">
                            <div
                                class="w-full h-full bg-gradient-to-t from-brand-dark/20 via-transparent to-transparent">
                            </div>
                        </div>

                        <div
                            class="hidden sm:block absolute -left-8 lg:-left-12 bottom-8 lg:bottom-10 w-40 lg:w-44 bg-white/90 backdrop-blur-md p-3 rounded-2xl shadow-xl border border-brand-dark/5 animate-float-slow">
                            <img src="{{ asset('images/Bucket 5.png') }}" alt="Signature Bouquet"
                                class="w-full h-32 lg:h-36 object-contain drop-shadow-md">
                            <div class="mt-2 pt-2 border-t border-brand-dark/5 flex items-center justify-between">
                                <div>
                                    <p class="font-serif text-sm font-semibold text-brand-dark leading-none">Classic
                                        Dark Roses</p>
                                    <p class="text-[10px] text-brand-purple font-medium mt-1">Rp 299.000</p>
                                </div>
                                <span class="text-xs text-brand-gold">✦</span>
                            </div>
                        </div>

                        <div
                            class="absolute -top-3 -right-3 sm:-top-5 sm:-right-5 w-20 h-20 sm:w-24 sm:h-24 p-2 rounded-full bg-brand-lavender border border-brand-dark/10 flex flex-col items-center justify-center text-center shadow-md">
                            <span
                                class="text-[8px] sm:text-[9px] tracking-[0.18em] uppercase text-brand-purple font-semibold">Est.
                                2026</span>
                            <span class="font-serif italic text-xs sm:text-sm text-brand-dark mt-0.5">Blitar</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Marquee -->
    <div class="bg-brand-dark text-brand-cream py-3.5 sm:py-4 border-y border-brand-gold/30 overflow-hidden">
        <div
            class="animate-marquee flex items-center gap-8 sm:gap-12 text-[10px] sm:text-xs tracking-[0.2em] uppercase font-light">
            <span>#BouquetBlitar</span>
            <span class="text-brand-gold">✦</span>
            <span>Gift &amp; Hampers Blitar</span>
            <span class="text-brand-gold">✦</span>
            <span>Buket Wisuda Blitar 🎓</span>
            <span class="text-brand-gold">✦</span>
            <span>Same Day Delivery Blitar</span>
            <span class="text-brand-gold">✦</span>
            <span>#BouquetBlitar</span>
            <span class="text-brand-gold">✦</span>
            <span>Gift &amp; Hampers Blitar</span>
            <span class="text-brand-gold">✦</span>
            <span>Buket Wisuda Blitar 🎓</span>
            <span class="text-brand-gold">✦</span>
            <span>Same Day Delivery Blitar</span>
            <span class="text-brand-gold">✦</span>
        </div>
    </div>

    <!-- 2. Occasions -->
    @php
        $occasionMap = [
            'Wisuda' => 0,
            'Birthday' => 1,
            'Gift & Hampers' => 2,
            'Anniversary' => 3,
            'Love & Romance' => 4,
            'Just Because' => 5,
        ];
    @endphp
    <section id="occasions" class="py-16 sm:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 sm:mb-14 gap-4 reveal">
                <div>
                    <p
                        class="text-[10px] sm:text-[11px] tracking-[0.26em] uppercase text-brand-gold font-medium mb-2 sm:mb-3">
                        Curated By Moment</p>
                    <h2 class="font-serif text-3xl sm:text-5xl font-medium text-brand-dark leading-tight">
                        Flowers for <span class="italic text-brand-accent">Every Chapter</span>
                    </h2>
                </div>
                <p class="text-xs sm:text-sm text-brand-dark/60 max-w-sm font-light leading-relaxed">
                    Dari buket wisuda, ulang tahun, hingga hampers spesial di Blitar—pilih sesuai momen berharga Anda.
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 sm:gap-5">
                @foreach($occasions as $index => $occasion)
                    @php
                        $targetSlide = $occasionMap[$occasion['name']] ?? $index;
                    @endphp
                    <a href="#collection"
                        onclick="selectOccasion({{ $targetSlide }}, '{{ addslashes($occasion['name']) }}')"
                        class="group reveal block" style="transition-delay: {{ $index * 60 }}ms">
                        <!-- FIX: nama file "Backgorund" (typo) diperbaiki jadi "Background" -->
                        <div class="relative arch-frame aspect-[3/4] overflow-hidden bg-cover bg-center flex items-end justify-center border border-brand-dark/10 transition duration-500 group-hover:shadow-2xl group-hover:-translate-y-1.5"
                            style="background-image: url('{{ asset('images/Background Bucket.jpeg') }}');">
                            <div
                                class="pointer-events-none absolute inset-0 bg-gradient-to-t from-brand-dark/25 via-transparent to-white/10">
                            </div>
                            <img src="{{ asset('images/' . $occasion['image']) }}" alt="{{ $occasion['name'] }}"
                                class="relative z-10 w-[96%] h-[96%] object-contain object-bottom translate-y-2 scale-110 transition duration-700 ease-out group-hover:scale-125 drop-shadow-[0_18px_24px_rgba(33,27,39,0.28)]">
                        </div>
                        <div class="mt-3 sm:mt-4 flex items-center justify-between border-b border-brand-dark/10 pb-2">
                            <span
                                class="font-serif text-sm sm:text-base font-medium text-brand-dark group-hover:text-brand-purple transition">{{ $occasion['name'] }}</span>
                            <span
                                class="text-xs text-brand-gold transition-transform duration-300 group-hover:translate-x-1">↗</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. Signature Collection (Smooth Persistent Orbit Carousel) -->
    <section id="collection" class="py-16 sm:py-24 bg-brand-lavender relative overflow-hidden">
        <div
            class="pointer-events-none absolute top-0 right-0 w-72 sm:w-96 h-72 sm:h-96 bg-white/40 rounded-full blur-3xl">
        </div>

        <div class="max-w-7xl mx-auto px-5 sm:px-8 relative z-10">
            <div class="text-center max-w-xl mx-auto mb-8 sm:mb-12 reveal">
                <p
                    class="text-[10px] sm:text-[11px] tracking-[0.26em] uppercase text-brand-gold font-medium mb-2 sm:mb-3">
                    Signature Collection</p>
                <h2 class="font-serif text-3xl sm:text-5xl font-medium text-brand-dark">
                    Our Most <span class="italic text-brand-purple">Cherished</span> Bouquets
                </h2>
                <p class="text-xs text-brand-dark/60 mt-3 font-light">Geser, klik kartu di samping, atau gunakan panah
                    kiri/kanan untuk memutar koleksi.</p>
                <div class="w-12 h-px bg-brand-gold mx-auto mt-5"></div>
            </div>

            <div id="active-occasion-bar" class="hidden items-center justify-center gap-2 mb-5">
                <span
                    class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/90 border border-brand-dark/10 text-xs text-brand-dark shadow-sm">
                    <span class="text-brand-gold">✦</span>
                    <span>Occasion: <strong id="active-occasion-label" class="text-brand-purple font-semibold"></strong></span>
                    <button type="button" onclick="clearOccasionFilter()"
                        class="ml-1 text-brand-dark/50 hover:text-brand-dark bg-transparent border-0 p-0 text-xs">✕</button>
                </span>
            </div>

            <div class="relative flex items-center justify-center">
                <button type="button" onclick="rotateCarousel(-1)" aria-label="Sebelumnya"
                    class="orbit-nav-btn absolute left-0 sm:left-2 z-40 w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-white/95 text-brand-dark border border-brand-dark/10 shadow-lg flex items-center justify-center hover:bg-brand-dark hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <div id="orbit-stage" class="orbit-stage w-full"></div>

                <button type="button" onclick="rotateCarousel(1)" aria-label="Berikutnya"
                    class="orbit-nav-btn absolute right-0 sm:right-2 z-40 w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-white/95 text-brand-dark border border-brand-dark/10 shadow-lg flex items-center justify-center hover:bg-brand-dark hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

            <div id="carousel-dots" class="flex items-center justify-center gap-2.5 mt-4"></div>
        </div>
    </section>

    <!-- 4. Story & Delivery Banner -->
    <section id="story" class="bg-brand-cream py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div
                class="reveal grid grid-cols-1 lg:grid-cols-12 rounded-[32px] overflow-hidden shadow-[0_24px_70px_rgba(33,27,39,0.16)] bg-brand-footer border border-brand-gold/20">
                <!-- Foto dengan clean vignette & status chip -->
                <div
                    class="lg:col-span-7 relative min-h-[280px] sm:min-h-[400px] lg:min-h-[480px] overflow-hidden group">
                    <img src="{{ asset('images/Banner.jpeg') }}" alt="Same Day Delivery Request Gift Blitar"
                        class="w-full h-full object-cover object-left transition duration-1000 ease-out group-hover:scale-105">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-brand-footer/75 via-brand-footer/15 to-transparent">
                    </div>
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-transparent via-transparent to-brand-footer/45 hidden lg:block">
                    </div>

                    <div class="absolute bottom-5 left-5 right-5 flex flex-wrap items-center justify-between gap-3">
                        <span
                            class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/90 backdrop-blur-md text-brand-dark text-[11px] font-medium tracking-wide shadow">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Cutoff Order: 15.00 WIB
                        </span>
                        <span
                            class="text-[11px] tracking-[0.2em] uppercase text-white/90 bg-brand-footer/60 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-white/15">
                            Blitar &amp; Sekitarnya
                        </span>
                    </div>
                </div>

                <!-- Panel copy -->
                <div class="lg:col-span-5 p-8 sm:p-12 xl:p-14 flex flex-col justify-center text-brand-cream relative">
                    <div
                        class="pointer-events-none -top-20 -right-20 w-64 h-64 rounded-full bg-brand-purple/25 blur-3xl absolute">
                    </div>

                    <div class="relative space-y-5">
                        <div
                            class="flex items-center gap-3 text-[10px] sm:text-[11px] tracking-[0.26em] uppercase text-brand-gold font-medium">
                            <span>Express Floristry</span>
                            <span class="h-px w-8 bg-brand-gold/60"></span>
                            <span>Blitar</span>
                        </div>

                        <h2 class="font-serif text-4xl sm:text-5xl font-medium leading-[1.06] text-white">
                            Same Day <br>
                            <span class="italic font-normal text-[#C8D2E6]">Delivery</span>
                        </h2>

                        <p class="text-sm text-gray-300/90 font-light leading-relaxed">
                            Karena momen wisuda, ulang tahun, dan kejutan manis tidak bisa menunggu. Kurir khusus
                            menjaga bentuk wrapping dan kesegaran bunga hingga tiba di tangan.
                        </p>

                        <div class="grid grid-cols-2 gap-3 pt-1 text-xs">
                            <div class="rounded-2xl bg-white/5 border border-white/10 px-3.5 py-2.5">
                                <p class="text-brand-gold font-medium mb-0.5">08.00 – 21.00</p>
                                <p class="text-gray-400 text-[11px] mb-0">Jam layanan studio</p>
                            </div>
                            <div class="rounded-2xl bg-white/5 border border-white/10 px-3.5 py-2.5">
                                <p class="text-brand-gold font-medium mb-0.5">Free Card</p>
                                <p class="text-gray-400 text-[11px] mb-0">Pita satin &amp; ucapan</p>
                            </div>
                        </div>

                        <div class="pt-2 flex flex-wrap items-center gap-3">
                            <a href="#collection"
                                class="group inline-flex items-center gap-3 bg-brand-cream text-brand-dark text-xs tracking-[0.18em] uppercase font-semibold px-7 py-3.5 rounded-full hover:bg-brand-gold hover:text-white transition duration-300 no-underline">
                                Order Today
                                <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                            </a>
                            <a href="https://wa.me/6287917675545?text=Halo%20Request%20Gift%20Blitar%2C%20saya%20mau%20tanya%20same%20day%20delivery"
                                target="_blank"
                                class="inline-flex items-center gap-2 px-5 py-3.5 rounded-full border border-white/20 text-xs tracking-[0.14em] uppercase text-white/85 hover:border-brand-gold hover:text-brand-gold transition no-underline">
                                Chat WA
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Aesthetic Footer -->
    <footer id="footer" class="bg-brand-footer text-gray-300 relative overflow-hidden">
        <div class="h-[2px] w-full bg-gradient-to-r from-brand-purple via-brand-gold to-brand-accent"></div>

        <div class="max-w-7xl mx-auto px-5 sm:px-8 pt-14 sm:pt-20 pb-10 relative z-10">
            <div
                class="border-b border-white/10 pb-10 sm:pb-12 mb-10 sm:mb-12 flex flex-col md:flex-row md:items-end justify-between gap-5 reveal">
                <div>
                    <p class="text-[10px] tracking-[0.26em] uppercase text-brand-gold mb-2">Blitar · East Java</p>
                    <h2 class="font-serif text-4xl sm:text-6xl font-medium text-white tracking-tight">
                        Request <span class="italic text-brand-gold font-normal">Gift</span>
                    </h2>
                </div>
                <p class="text-xs sm:text-sm text-gray-400 max-w-sm font-light leading-relaxed">
                    #Bouquet Blitar | Gift &amp; Hampers | Buket Wisuda Blitar 🎓 — Merangkai cerita dan kenangan indah
                    melalui bunga pilihan.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-12 gap-8 sm:gap-10 pb-12 border-b border-white/10">
                <div class="md:col-span-3 space-y-3">
                    <h3 class="text-[11px] tracking-[0.22em] uppercase text-brand-gold font-semibold mb-3">Navigation
                    </h3>
                    <ul class="space-y-2 text-sm font-light text-gray-300">
                        <li><a href="#hero" class="hover:text-brand-gold transition">Home</a></li>
                        <li><a href="#occasions" class="hover:text-brand-gold transition">Curated Occasions</a></li>
                        <li><a href="#collection" class="hover:text-brand-gold transition">Signature Bouquets</a></li>
                        <li><a href="#story" class="hover:text-brand-gold transition">Same Day Delivery</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4 space-y-3">
                    <h3 class="text-[11px] tracking-[0.22em] uppercase text-brand-gold font-semibold mb-3">Studio &amp;
                        Contact</h3>
                    <ul class="space-y-2 text-sm font-light text-gray-300">
                        <li>Blitar, Jawa Timur, Indonesia</li>
                        <li><a href="https://wa.me/6287917675545" target="_blank"
                                class="hover:text-brand-gold transition">WhatsApp: 0879-1767-5545</a></li>
                        <li><a href="https://instagram.com/request.gift" target="_blank"
                                class="hover:text-brand-gold transition">Instagram: @request.gift</a></li>
                        <li>Setiap Hari · 08.00 – 21.00 WIB</li>
                    </ul>
                </div>

                <div class="sm:col-span-2 md:col-span-5 space-y-3">
                    <h3 class="text-[11px] tracking-[0.22em] uppercase text-brand-gold font-semibold">Private Letter
                    </h3>
                    <p class="text-xs text-gray-400 font-light">
                        Dapatkan info edisi musiman &amp; promo buket wisuda Blitar lebih awal.
                    </p>
                    <form onsubmit="handleSubscribe(event)"
                        class="flex items-center border-b border-white/25 focus-within:border-brand-gold pb-2 transition">
                        <input type="email" required placeholder="Masukkan email Anda..."
                            class="w-full bg-transparent text-sm text-white placeholder-gray-500 focus:outline-none">
                        <button type="submit"
                            class="text-[11px] tracking-[0.2em] uppercase text-brand-gold hover:text-white transition whitespace-nowrap pl-4">
                            Join →
                        </button>
                    </form>
                    <p id="subscribe-msg" class="text-[11px] text-brand-gold hidden">Terima kasih telah bergabung dengan
                        Request Gift.</p>
                </div>
            </div>

            <div
                class="pt-7 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] tracking-wider text-gray-500 text-center sm:text-left">
                <p>&copy; {{ date('Y') }} Request Gift · Bouquet Blitar. Crafted with intention.</p>
                <div class="flex items-center gap-6">
                    <a href="https://instagram.com/request.gift" target="_blank"
                        class="hover:text-brand-gold transition">Instagram</a>
                    <a href="https://wa.me/6287917675545" target="_blank"
                        class="hover:text-brand-gold transition">WhatsApp</a>
                    <a href="#" class="hover:text-brand-gold transition">TikTok</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Slide-Over Shopping Bag Drawer -->
    <div id="cart-backdrop" onclick="closeCart()"
        class="fixed inset-0 bg-black/50 backdrop-blur-xs z-50 opacity-0 pointer-events-none transition-opacity duration-300">
    </div>
    <aside id="cart-drawer"
        class="fixed top-0 right-0 h-full w-full max-w-sm bg-brand-cream z-50 shadow-2xl translate-x-full transition-transform duration-300 flex flex-col">
        <div class="p-5 sm:p-6 border-b border-brand-dark/10 flex items-center justify-between bg-white">
            <div>
                <h2 class="font-serif text-2xl font-semibold text-brand-dark">Your Bag</h2>
                <p class="text-[10px] tracking-[0.2em] uppercase text-brand-gold">Request Gift · Blitar</p>
            </div>
            <button type="button" onclick="closeCart()" aria-label="Tutup"
                class="w-9 h-9 rounded-full border border-brand-dark/15 flex items-center justify-center text-brand-dark hover:bg-brand-lavender transition">
                ✕
            </button>
        </div>

        <div id="cart-items" class="flex-1 overflow-y-auto p-5 sm:p-6 space-y-4">
            <p class="text-sm text-brand-dark/50 text-center py-12 font-light">Bag Anda masih kosong.<br>Pilih buket
                favorit Anda dulu ya!</p>
        </div>

        <div class="p-5 sm:p-6 border-t border-brand-dark/10 bg-white space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-xs tracking-[0.18em] uppercase text-brand-dark/60">Total</span>
                <span id="cart-total" class="font-serif text-2xl font-semibold text-brand-purple">Rp 0</span>
            </div>
            <button type="button" onclick="checkoutWhatsApp()"
                class="w-full py-3.5 rounded-full bg-brand-dark text-white text-xs tracking-[0.18em] uppercase font-medium hover:bg-brand-purple transition duration-300 flex items-center justify-center gap-2">
                Checkout via WhatsApp →
            </button>
        </div>
    </aside>

    <!-- Toast -->
    <div id="toast"
        class="fixed bottom-5 left-1/2 -translate-x-1/2 sm:left-auto sm:translate-x-0 sm:right-6 z-50 translate-y-20 opacity-0 pointer-events-none transition-all duration-400 bg-brand-dark text-white px-5 py-3 rounded-full shadow-2xl border border-brand-gold/30 flex items-center gap-2.5 text-xs whitespace-nowrap">
        <span class="text-brand-gold">✦</span>
        <span id="toast-text">Item ditambahkan ke bag</span>
    </div>

    @php
        $carouselProducts = collect($bestSellers)->map(function ($p, $i) {
            return [
                'id' => $i,
                'name' => $p['name'],
                'priceText' => $p['price'],
                'price' => (int) preg_replace('/[^0-9]/', '', $p['price']),
                'rating' => $p['rating'],
                'reviews' => $p['reviews'],
                'image' => asset('images/' . $p['image']),
                'edition' => '0' . ($i + 1) . ' / Edition',
            ];
        })->values();
    @endphp

    <script>
        window.REQUEST_GIFT_PRODUCTS = @json($carouselProducts);
    </script>
</body>

</html>