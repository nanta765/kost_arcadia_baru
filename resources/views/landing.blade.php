@extends('layouts.app')

@section('title', 'Kos Arcadia | Premium Boarding & Serene Living in Lombok')

@section('content')
<main>
    <!-- Hero Section -->
    <section class="relative min-h-[850px] flex items-center overflow-hidden" id="home">
        <div class="absolute inset-0 z-0">
            <img class="w-full h-full object-cover" alt="Breathtaking luxury villa in Lombok" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCXnAZzqwYH4PSUlKu5dXRIYGvjbtk-0CRSPeBNa399DL4kI2zlrW1gR2qseM1N0pswvBNAlilW1Q3zTdmmK7ZcxKykdS3nyoUdwtTcUps30N4jv3p6MwG-EQ8_sNCR1-qg3oAfBjGZfyAcncYlMGImuWS0fgH1dZ_G2gaFXuFJ4wsJiQVI2xM6cAYQbudKD62bm39wlwB1Xs9NWVEnQY3DGtGGTBfQqoux9Yk-OhTP31JRcx_nEliAdbQFDwgXVEvO3lL6Oa7hSIM"/>
            <div class="absolute inset-0 bg-gradient-to-r from-primary/60 to-transparent"></div>
        </div>
        <div class="relative z-10 w-full max-w-7xl mx-auto px-container-padding py-section-gap-mobile md:py-section-gap-desktop">
            <div class="max-w-2xl">
                <span class="inline-block px-4 py-1.5 bg-secondary-container text-on-secondary-container rounded-full font-label-lg text-label-lg mb-6 uppercase tracking-widest">Premium Living in Lombok</span>
                <h1 class="font-display-lg text-display-lg text-on-primary mb-8 leading-tight">Kos Eksklusif di Jantung Lombok</h1>
                <p class="font-body-lg text-body-lg text-surface-bright/90 mb-10 max-w-lg">
                    Nikmati kenyamanan hunian modern dengan nuansa resort tropis. Terletak strategis untuk gaya hidup produktif dan relaksasi total.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ url('/booking') }}" class="bg-primary text-on-primary px-10 py-4 rounded-xl font-label-lg text-label-lg shadow-xl hover:shadow-primary/20 transition-all active:scale-95 text-center">
                        Booking Sekarang
                    </a>
                    <a href="#rooms" class="bg-surface/10 backdrop-blur-md border border-surface/30 text-surface-bright px-10 py-4 rounded-xl font-label-lg text-label-lg hover:bg-surface/20 transition-all text-center">
                        Lihat Kamar
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Amenities Section -->
    <section class="py-section-gap-mobile md:py-section-gap-desktop bg-surface" id="amenities">
        <div class="max-w-7xl mx-auto px-container-padding">
            <div class="text-center mb-16">
                <h2 class="font-headline-lg text-headline-lg text-primary mb-4">Fasilitas Lengkap & Modern</h2>
                <p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mx-auto">Standar kenyamanan bintang lima untuk mendukung produktivitas dan istirahat Anda setiap hari.</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <!-- AC Card -->
                <div class="bg-surface-container-low p-6 rounded-2xl flex flex-col items-center text-center hover:bg-secondary-container transition-colors group">
                    <div class="w-12 h-12 bg-primary/5 rounded-full flex items-center justify-center mb-4 group-hover:bg-primary/10 transition-colors">
                        <span class="material-symbols-outlined text-primary text-3xl">ac_unit</span>
                    </div>
                    <span class="font-label-lg text-label-lg text-primary">Air Conditioner</span>
                </div>
                <!-- WiFi Card -->
                <div class="bg-surface-container-low p-6 rounded-2xl flex flex-col items-center text-center hover:bg-secondary-container transition-colors group">
                    <div class="w-12 h-12 bg-primary/5 rounded-full flex items-center justify-center mb-4 group-hover:bg-primary/10 transition-colors">
                        <span class="material-symbols-outlined text-primary text-3xl">wifi</span>
                    </div>
                    <span class="font-label-lg text-label-lg text-primary">High Speed WiFi</span>
                </div>
                <!-- Water Heater Card -->
                <div class="bg-surface-container-low p-6 rounded-2xl flex flex-col items-center text-center hover:bg-secondary-container transition-colors group">
                    <div class="w-12 h-12 bg-primary/5 rounded-full flex items-center justify-center mb-4 group-hover:bg-primary/10 transition-colors">
                        <span class="material-symbols-outlined text-primary text-3xl">thermometer</span>
                    </div>
                    <span class="font-label-lg text-label-lg text-primary">Water Heater</span>
                </div>
                <!-- Kitchen Card -->
                <div class="bg-surface-container-low p-6 rounded-2xl flex flex-col items-center text-center hover:bg-secondary-container transition-colors group">
                    <div class="w-12 h-12 bg-primary/5 rounded-full flex items-center justify-center mb-4 group-hover:bg-primary/10 transition-colors">
                        <span class="material-symbols-outlined text-primary text-3xl">cooking</span>
                    </div>
                    <span class="font-label-lg text-label-lg text-primary">Shared Kitchen</span>
                </div>
                <!-- Parking Card -->
                <div class="bg-surface-container-low p-6 rounded-2xl flex flex-col items-center text-center hover:bg-secondary-container transition-colors group">
                    <div class="w-12 h-12 bg-primary/5 rounded-full flex items-center justify-center mb-4 group-hover:bg-primary/10 transition-colors">
                        <span class="material-symbols-outlined text-primary text-3xl">local_parking</span>
                    </div>
                    <span class="font-label-lg text-label-lg text-primary">Large Parking</span>
                </div>
                <!-- CCTV Card -->
                <div class="bg-surface-container-low p-6 rounded-2xl flex flex-col items-center text-center hover:bg-secondary-container transition-colors group">
                    <div class="w-12 h-12 bg-primary/5 rounded-full flex items-center justify-center mb-4 group-hover:bg-primary/10 transition-colors">
                        <span class="material-symbols-outlined text-primary text-3xl">videocam</span>
                    </div>
                    <span class="font-label-lg text-label-lg text-primary">24/7 CCTV</span>
                </div>
                <!-- Security Card -->
                <div class="bg-surface-container-low p-6 rounded-2xl flex flex-col items-center text-center hover:bg-secondary-container transition-colors group">
                    <div class="w-12 h-12 bg-primary/5 rounded-full flex items-center justify-center mb-4 group-hover:bg-primary/10 transition-colors">
                        <span class="material-symbols-outlined text-primary text-3xl">shield</span>
                    </div>
                    <span class="font-label-lg text-label-lg text-primary">Security Guard</span>
                </div>
                <!-- Cleaning Card -->
                <div class="bg-surface-container-low p-6 rounded-2xl flex flex-col items-center text-center hover:bg-secondary-container transition-colors group">
                    <div class="w-12 h-12 bg-primary/5 rounded-full flex items-center justify-center mb-4 group-hover:bg-primary/10 transition-colors">
                        <span class="material-symbols-outlined text-primary text-3xl">cleaning_services</span>
                    </div>
                    <span class="font-label-lg text-label-lg text-primary">Daily Cleaning</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Room Showcase Section -->
    <section class="py-section-gap-mobile md:py-section-gap-desktop bg-surface-bright" id="rooms">
        <div class="max-w-7xl mx-auto px-container-padding">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-primary mb-2">Pilihan Kamar</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">Tersedia unit eksklusif dengan desain minimalis tropis.</p>
                </div>
                <div class="flex gap-2">
                    <button class="w-12 h-12 rounded-full border border-outline-variant flex items-center justify-center hover:bg-primary hover:text-on-primary transition-all">
                        <span class="material-symbols-outlined">arrow_back</span>
                    </button>
                    <button class="w-12 h-12 rounded-full border border-outline-variant flex items-center justify-center hover:bg-primary hover:text-on-primary transition-all">
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </div>
            </div>
            
            <div class="max-w-4xl mx-auto">
                <div class="room-card group cursor-pointer bg-surface-container-low rounded-[32px] overflow-hidden flex flex-col md:flex-row shadow-sm hover:shadow-xl transition-all duration-300">
                    <div class="relative overflow-hidden md:w-1/2 aspect-square md:aspect-auto">
                        <img alt="Deluxe Arcadia Room" class="room-image w-full h-full object-cover transition-transform duration-500" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAaL9Z0DMnmOI5XkoZ1Gpd3UdTSOjSqOj_Hr2LdFXQOnwD0rdeUgYuOvyd6duuwls5JWql4e5xxbdiGLKZp4rSCMEXw91Rv-G2_FG_68XzTny6tBejj6zpavtDIW60h9fujrdcUgjJQYaU2-PapvZzJQG36HZu9gvA-bXMjqjTbV2YQ7xblC0gJbreWe7TvTJX2WBIHYTW-u1Cj7cdfoy4OW4kF_Gl58zwaMN_WBR_zDGF6pwd9Ldr-JE2r4W7TAVtuiapcRelKPEc"/>
                        <div class="absolute top-6 left-6 bg-primary text-on-primary px-5 py-2.5 rounded-full font-label-lg text-label-lg shadow-lg">Rp 3.500.000/bln</div>
                    </div>
                    <div class="p-8 md:p-12 md:w-1/2 flex flex-col justify-center">
                        <div>
                            <span class="inline-block px-3 py-1 bg-secondary/10 text-secondary rounded-full font-label-sm text-label-sm mb-4">Tersedia 18 Unit</span>
                            <h3 class="font-display-lg text-headline-lg text-primary mb-4">Deluxe Arcadia Room</h3>
                            <p class="font-body-md text-on-surface-variant mb-8 font-normal">Nikmati pengalaman tinggal eksklusif dengan desain minimalis tropis yang menenangkan. Setiap unit dirancang untuk memberikan kenyamanan maksimal.</p>
                            <div class="flex flex-wrap gap-6 text-on-surface-variant">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined">square_foot</span>
                                    <span class="font-label-lg text-label-sm">24 m²</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined">bed</span>
                                    <span class="font-label-lg text-label-sm">King Size</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined">apartment</span>
                                    <span class="font-label-lg text-label-sm">18 Kamar Tersedia</span>
                                </div>
                            </div>
                            <a href="{{ url('/booking') }}" class="mt-10 bg-primary text-on-primary px-8 py-3 rounded-full font-label-lg hover:bg-primary-container transition-colors w-full md:w-fit inline-block text-center active:scale-95">
                                Booking Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Location Section -->
    <section class="py-section-gap-mobile md:py-section-gap-desktop overflow-hidden bg-surface" id="location">
        <div class="max-w-7xl mx-auto px-container-padding">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-primary mb-6">Lokasi Strategis</h2>
                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary">distance</span>
                            </div>
                            <div>
                                <h4 class="font-label-lg text-label-lg text-primary">5 Menit ke Pusat Kota</h4>
                                <p class="font-body-md text-body-md text-on-surface-variant">Akses mudah ke perkantoran, bank, dan pusat perbelanjaan utama di Mataram.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary">restaurant</span>
                            </div>
                            <div>
                                <h4 class="font-label-lg text-label-lg text-primary">Dikelilingi Pusat Kuliner</h4>
                                <p class="font-body-md text-body-md text-on-surface-variant">Beragam pilihan cafe dan restoran populer hanya dalam jangkauan berjalan kaki.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary">flight</span>
                            </div>
                            <div>
                                <h4 class="font-label-lg text-label-lg text-primary">30 Menit ke Bandara Internasional</h4>
                                <p class="font-body-md text-body-md text-on-surface-variant">Kemudahan akses transportasi bagi Anda yang sering bepergian keluar kota.</p>
                            </div>
                        </div>
                    </div>
                    <a href="https://maps.google.com" target="_blank" class="mt-10 flex items-center gap-2 text-primary font-bold hover:gap-4 transition-all w-fit">
                        <span>Buka di Google Maps</span>
                        <span class="material-symbols-outlined font-normal">arrow_right_alt</span>
                    </a>
                </div>
                
                <div class="relative h-[400px] rounded-3xl overflow-hidden shadow-2xl border-4 border-surface shadow-primary/10">
                    <img class="w-full h-full object-cover" alt="Minimalist city map highlighting Kos Arcadia" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD6G3HkKeATGfc3xJpGwiAr_Wm9LGD9oKX4g6h8vRYutimnNViZjO5ufM3Jg1MSojxQzepI8Miy7dm5xgCgrfhuQ5xdvpfHSh-xTLCqarlVszb4rdbN9gXJ87dCzng_097gWkyEQTCBL7XCaLWd-DzhqO_Cxk7VCqFQ5_pXslNC_VWyMae52cWgZ64LO0k5v-p6rQFLIyNQAMSgTvqQ9ecvAVIvysPiQQknAZ5Q2xCW9Esm8c8aEk--iTWXzZOP1loAbCjXQg-2o2s"/>
                    <div class="absolute bottom-6 left-6 right-6 bg-surface/90 backdrop-blur-md p-6 rounded-2xl border border-outline-variant/30">
                        <p class="font-label-lg text-label-lg text-primary mb-1">Jl. Arcadia Residence No. 18</p>
                        <p class="font-body-md text-body-md text-on-surface-variant">Mataram, Nusa Tenggara Barat</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-section-gap-mobile md:py-section-gap-desktop bg-primary text-on-primary">
        <div class="max-w-4xl mx-auto px-container-padding text-center">
            <h2 class="font-headline-lg text-headline-lg mb-6">Siap Pindah ke Hunian Impian Anda?</h2>
            <p class="font-body-lg text-body-lg text-primary-fixed-dim mb-10">Unit terbatas! Jangan lewatkan kesempatan untuk tinggal di lingkungan eksklusif dengan fasilitas lengkap di Lombok.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ url('/booking') }}" class="bg-primary-fixed text-on-primary-fixed px-10 py-5 rounded-full font-label-lg text-xl hover:bg-white transition-all shadow-lg active:scale-95 text-center">
                    Booking Sekarang
                </a>
                <a href="https://wa.me/6281234567890" target="_blank" class="border-2 border-primary-fixed-dim text-primary-fixed-dim px-10 py-5 rounded-full font-label-lg text-label-lg hover:bg-primary-fixed-dim hover:text-primary transition-all text-center">
                    Hubungi WhatsApp
                </a>
            </div>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
    // Smooth scroll interaction for hashes
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId !== '#') {
                e.preventDefault();
                document.querySelector(targetId).scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });

    // Sticky header background state adjustment
    window.addEventListener('scroll', function() {
        const header = document.querySelector('header');
        if (header) {
            if (window.scrollY > 50) {
                header.classList.add('shadow-md');
            } else {
                header.classList.remove('shadow-md');
            }
        }
    });
</script>
@endpush
