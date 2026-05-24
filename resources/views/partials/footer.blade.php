<footer class="full-width bg-surface-container-highest border-t border-outline-variant/20 mt-auto">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-section-gap-mobile md:gap-section-gap-desktop w-full px-container-padding py-16 max-w-7xl mx-auto">
        <!-- Column 1: Brand Info -->
        <div class="md:col-span-1 flex flex-col gap-4">
            <span class="font-headline-md text-headline-md font-bold text-primary tracking-tight">Kos Arcadia</span>
            <p class="font-body-md text-body-md text-on-surface-variant">
                Luxury Managed Boarding in the heart of Lombok. Experience comfort, safety, and modern living in a tropical serenity environment.
            </p>
            <div class="flex gap-4 mt-2">
                <a class="w-10 h-10 rounded-full bg-primary/5 flex items-center justify-center hover:bg-primary/10 text-primary transition-all" href="#">
                    <span class="material-symbols-outlined text-xl">public</span>
                </a>
                <a class="w-10 h-10 rounded-full bg-primary/5 flex items-center justify-center hover:bg-primary/10 text-primary transition-all" href="#">
                    <span class="material-symbols-outlined text-xl">share</span>
                </a>
            </div>
        </div>

        <!-- Column 2: Quick Links -->
        <div>
            <h4 class="font-label-lg text-label-lg text-primary uppercase mb-6 tracking-wider font-bold">Quick Links</h4>
            <ul class="space-y-4">
                <li><a class="font-body-md text-body-md text-on-surface-variant hover:underline decoration-secondary transition-all" href="{{ url('/') }}">About Us</a></li>
                <li><a class="font-body-md text-body-md text-on-surface-variant hover:underline decoration-secondary transition-all" href="{{ Request::is('/') ? '#rooms' : url('/#rooms') }}">Rooms</a></li>
                <li><a class="font-body-md text-body-md text-on-surface-variant hover:underline decoration-secondary transition-all" href="{{ Request::is('/') ? '#amenities' : url('/#amenities') }}">Amenities</a></li>
                <li><a class="font-body-md text-body-md text-on-surface-variant hover:underline decoration-secondary transition-all" href="{{ Request::is('/') ? '#location' : url('/#location') }}">Location</a></li>
            </ul>
        </div>

        <!-- Column 3: Support -->
        <div>
            <h4 class="font-label-lg text-label-lg text-primary uppercase mb-6 tracking-wider font-bold">Support</h4>
            <ul class="space-y-4">
                <li><a class="font-body-md text-body-md text-on-surface-variant hover:underline decoration-secondary transition-all" href="#">Contact Support</a></li>
                <li><a class="font-body-md text-body-md text-on-surface-variant hover:underline decoration-secondary transition-all" href="#">FAQ</a></li>
                <li><a class="font-body-md text-body-md text-on-surface-variant hover:underline decoration-secondary transition-all" href="#">Privacy Policy</a></li>
                <li><a class="font-body-md text-body-md text-on-surface-variant hover:underline decoration-secondary transition-all" href="#">Terms of Service</a></li>
            </ul>
        </div>

        <!-- Column 4: Contact & Newsletter -->
        <div>
            <h4 class="font-label-lg text-label-lg text-primary uppercase mb-6 tracking-wider font-bold">Contact Info</h4>
            <div class="space-y-4 text-on-surface-variant font-body-md text-body-md mb-6">
                <p class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-sm">location_on</span>
                    Mataram, Lombok, NTB
                </p>
                <p class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-sm">call</span>
                    +62 812 3456 7890
                </p>
                <p class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-sm">mail</span>
                    hello@kosarcadia.com
                </p>
            </div>
            
            <h4 class="font-label-lg text-label-lg text-primary uppercase mb-4 tracking-wider font-bold">Newsletter</h4>
            <div class="flex gap-2">
                <input class="bg-surface-container-low border border-outline-variant rounded-lg px-4 py-2 w-full text-label-sm focus:outline-primary focus:ring-1 focus:ring-primary outline-none" placeholder="Enter email" type="email">
                <button class="bg-primary text-on-primary px-4 py-2 rounded-lg font-label-sm hover:opacity-90 active:scale-95 transition-transform duration-100">Join</button>
            </div>
        </div>
    </div>

    <!-- Bottom Copyright -->
    <div class="max-w-7xl mx-auto px-container-padding py-8 border-t border-outline-variant/10 text-center">
        <p class="font-label-sm text-label-sm text-on-surface-variant">© {{ date('Y') }} Kos Arcadia Lombok. Luxury Managed Boarding. All rights reserved.</p>
    </div>
</footer>
