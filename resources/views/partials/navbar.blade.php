<header class="docked full-width top-0 sticky z-50 bg-surface/80 backdrop-blur-md border-b border-outline-variant/30 shadow-sm shadow-primary/5">
    <nav class="flex justify-between items-center w-full px-container-padding py-4 max-w-7xl mx-auto">
        <div class="font-display-lg text-display-lg font-bold text-primary tracking-tight">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <img alt="Kos Arcadia Logo" class="h-10 w-auto object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCM7oFxFTRr7WgXfi_bedyDRx8oa3q__UYVdM58oaVgpQ23gM_LE2Eh6DaqRFfM56_djfzRTgNeb6NmJmnUbr5B4sodRFY_PVBlbE4_wYadWU3TwD3Yj2X8fjCQS-7yE-yuiuZLl23wGFyHp0F7-Ziv3IE4asWD9PWmTrQnTz1zzIBsXr4MR_Efd1LMDnLxKuTv_zCOVppCVGf5XBaaLT4I-Og--rawNAPRU0_6pz8BrzuUKvpK9Snw7nqOUwdgpkAUlXjV37MVzUc"/>
                <span>Kos Arcadia</span>
            </a>
        </div>

        <div class="hidden md:flex items-center gap-8">
            <a class="{{ Request::is('/') ? 'text-primary border-b-2 border-primary pb-1 font-bold' : 'text-on-surface-variant hover:text-primary transition-colors' }} font-label-lg text-label-lg" href="{{ Request::is('/') ? '#home' : url('/#home') }}">Home</a>
            <a class="text-on-surface-variant hover:text-primary transition-colors font-label-lg text-label-lg" href="{{ Request::is('/') ? '#rooms' : url('/#rooms') }}">Rooms</a>
            <a class="text-on-surface-variant hover:text-primary transition-colors font-label-lg text-label-lg" href="{{ Request::is('/') ? '#amenities' : url('/#amenities') }}">Amenities</a>
            <a class="text-on-surface-variant hover:text-primary transition-colors font-label-lg text-label-lg" href="{{ Request::is('/') ? '#location' : url('/#location') }}">Location</a>
        </div>

        <div class="flex items-center gap-4">
            @auth
                <!-- Shown when user is logged in -->
                <a href="{{ url('/dashboard') }}" class="hidden md:flex px-6 py-2 bg-primary text-on-primary font-label-lg text-label-lg rounded-full hover:bg-primary-container transition-all active:scale-95">
                    Dashboard
                </a>
                <div class="w-10 h-10 rounded-full bg-surface-container overflow-hidden border border-outline-variant/30 cursor-pointer" onclick="window.location.href='{{ url('/dashboard') }}'">
                    <img alt="User Profile" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCNKXgNg9NtG6iJ_UAubNJx80Z8BgFlt0HjzkFD2qTWjqIv-aDeA6Gx3Evt6kdDSBXSiHFT6kHIo9zlNEniP-0OeoTaoHI5mLKqeaEsQXbq6z21r7HrpB9BI7Ah9c7dhELUaRbS4kxHIO_sEX0nmZ7xXcXaNCc5VfEp3fUAaHpC1iVUAw3BdJNNpYRWnOfI-FCd5MoxqLF9XLMPTfgyoUivXMzO9d6uQ75vNEvXPBdg-UkqH09vj93KxH1wSDiad0lNY0Lbr7OBPAU">
                </div>
            @else
                <!-- Shown when user is a guest -->
                <a href="{{ url('/login') }}" class="text-on-surface-variant hover:text-primary transition-colors font-label-lg text-label-lg font-semibold mr-2">
                    Masuk
                </a>
                <a href="{{ url('/booking') }}" class="hidden md:block bg-primary text-on-primary px-6 py-2.5 rounded-full font-label-lg text-label-lg active:scale-95 transition-all hover:bg-primary-container hover:shadow-lg">
                    Book Now
                </a>
            @endauth
            
            <div class="md:hidden flex items-center">
                <span class="material-symbols-outlined text-primary cursor-pointer" id="mobile-menu-toggle">menu</span>
            </div>
        </div>
    </nav>

    <!-- Mobile Navigation Drawer (Hidden by default) -->
    <div id="mobile-menu" class="hidden md:hidden bg-surface border-t border-outline-variant/20 py-4 px-6 absolute top-full left-0 w-full shadow-lg z-50">
        <div class="flex flex-col gap-4">
            <a class="text-primary font-bold font-label-lg text-label-lg" href="{{ Request::is('/') ? '#home' : url('/#home') }}" onclick="toggleMobileMenu()">Home</a>
            <a class="text-on-surface-variant hover:text-primary transition-colors font-label-lg text-label-lg" href="{{ Request::is('/') ? '#rooms' : url('/#rooms') }}" onclick="toggleMobileMenu()">Rooms</a>
            <a class="text-on-surface-variant hover:text-primary transition-colors font-label-lg text-label-lg" href="{{ Request::is('/') ? '#amenities' : url('/#amenities') }}" onclick="toggleMobileMenu()">Amenities</a>
            <a class="text-on-surface-variant hover:text-primary transition-colors font-label-lg text-label-lg" href="{{ Request::is('/') ? '#location' : url('/#location') }}" onclick="toggleMobileMenu()">Location</a>
            @auth
                <a href="{{ url('/dashboard') }}" class="bg-primary text-on-primary py-3 rounded-xl font-label-lg text-label-lg text-center block" onclick="toggleMobileMenu()">
                    Dashboard
                </a>
            @else
                <div class="grid grid-cols-2 gap-4 pt-2">
                    <a href="{{ url('/login') }}" class="border border-outline py-3 rounded-xl font-label-lg text-label-lg text-center block text-primary" onclick="toggleMobileMenu()">
                        Masuk
                    </a>
                    <a href="{{ url('/booking') }}" class="bg-primary text-on-primary py-3 rounded-xl font-label-lg text-label-lg text-center block" onclick="toggleMobileMenu()">
                        Book Now
                    </a>
                </div>
            @endauth
        </div>
    </div>
</header>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    }
    
    document.getElementById('mobile-menu-toggle')?.addEventListener('click', toggleMobileMenu);
</script>
