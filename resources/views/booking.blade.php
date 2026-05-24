@extends('layouts.app')

@section('title', 'Select Sanctuary | Kos Arcadia Booking')

@section('content')
<main class="max-w-7xl mx-auto px-container-padding py-12 md:py-16">
    <!-- Booking Progress Bar -->
    <div class="mb-12">
        <div class="flex items-center justify-between max-w-3xl mx-auto relative">
            <div class="absolute top-1/2 left-0 w-full h-0.5 bg-surface-container-highest -translate-y-1/2 -z-10"></div>
            <div class="absolute top-1/2 left-0 w-1/3 h-0.5 bg-primary -translate-y-1/2 -z-10 transition-all duration-500"></div>
            <!-- Step 1 -->
            <div class="flex flex-col items-center gap-2">
                <div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold shadow-lg shadow-primary/20">1</div>
                <span class="font-label-lg text-label-lg text-primary">Select Room</span>
            </div>
            <!-- Step 2 -->
            <div class="flex flex-col items-center gap-2">
                <div class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold">2</div>
                <span class="font-label-lg text-label-lg text-on-surface-variant">Details</span>
            </div>
            <!-- Step 3 -->
            <div class="flex flex-col items-center gap-2">
                <div class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold">3</div>
                <span class="font-label-lg text-label-lg text-on-surface-variant">Payment</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        <!-- Main Content Area: Room Selection -->
        <div class="lg:col-span-8 space-y-10">
            <!-- Date Selection -->
            <section class="bg-surface-container-low p-8 rounded-xl border border-outline-variant/20 shadow-sm shadow-primary/5">
                <div class="flex flex-col md:flex-row md:items-end gap-6">
                    <div class="flex-1 space-y-2">
                        <label class="font-label-lg text-label-lg text-on-surface-variant flex items-center gap-2">
                            <span class="material-symbols-outlined text-[20px] font-normal">calendar_today</span>
                            Check-in Date
                        </label>
                        <input class="w-full bg-surface p-3 border-b-2 border-outline-variant focus:border-primary transition-colors font-body-md text-on-surface outline-none" type="date" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="flex-1 space-y-2">
                        <label class="font-label-lg text-label-lg text-on-surface-variant flex items-center gap-2">
                            <span class="material-symbols-outlined text-[20px] font-normal">event_busy</span>
                            Duration
                        </label>
                        <select class="w-full bg-surface p-3 border-b-2 border-outline-variant focus:border-primary transition-colors font-body-md text-on-surface outline-none">
                            <option>1 Month</option>
                            <option>3 Months</option>
                            <option>6 Months</option>
                            <option>1 Year</option>
                        </select>
                    </div>
                    <button class="bg-primary-container text-on-primary-container px-8 py-3 rounded-lg font-label-lg text-label-lg hover:brightness-110 transition-all flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-sm font-normal">search</span>
                        Update
                    </button>
                </div>
            </section>

            <!-- Room Grid -->
            <section>
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-headline-lg text-headline-lg text-primary">Available Sanctuaries</h2>
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="w-3 h-3 rounded-full bg-secondary"></span>
                        <span class="font-label-sm text-label-sm">Available</span>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                    <!-- Room Card A-101 -->
                    <div class="room-card group cursor-pointer relative bg-white border border-outline-variant/30 rounded-xl p-6 transition-all duration-300 hover:shadow-xl hover:shadow-primary/5 hover:border-primary/50" onclick="selectRoom('A-101', '4.500.000')">
                        <div class="absolute top-3 right-3 opacity-0 transition-opacity">
                            <span class="material-symbols-outlined text-secondary fill-current font-normal" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        </div>
                        <div class="flex flex-col items-center text-center gap-3">
                            <span class="font-label-sm text-label-sm text-on-surface-variant tracking-widest uppercase">Room</span>
                            <span class="font-display-lg text-headline-lg text-primary">A-101</span>
                            <div class="w-full h-px bg-outline-variant/20 my-1"></div>
                            <span class="font-label-lg text-label-lg text-secondary">IDR 4.5M<span class="text-[10px] text-on-surface-variant">/mo</span></span>
                        </div>
                    </div>

                    <!-- Room Card A-102 (Selected by default) -->
                    <div class="room-card selected group cursor-pointer relative bg-white border-2 border-primary rounded-xl p-6 shadow-xl shadow-primary/5" onclick="selectRoom('A-102', '4.500.000')">
                        <div class="absolute top-3 right-3 opacity-100">
                            <span class="material-symbols-outlined text-secondary font-normal" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        </div>
                        <div class="flex flex-col items-center text-center gap-3">
                            <span class="font-label-sm text-label-sm text-on-surface-variant tracking-widest uppercase">Room</span>
                            <span class="font-display-lg text-headline-lg text-primary">A-102</span>
                            <div class="w-full h-px bg-outline-variant/20 my-1"></div>
                            <span class="font-label-lg text-label-lg text-secondary">IDR 4.5M<span class="text-[10px] text-on-surface-variant">/mo</span></span>
                        </div>
                    </div>

                    <!-- Room Card A-103 -->
                    <div class="room-card group cursor-pointer relative bg-white border border-outline-variant/30 rounded-xl p-6 transition-all duration-300 hover:shadow-xl hover:shadow-primary/5 hover:border-primary/50" onclick="selectRoom('A-103', '4.500.000')">
                        <div class="absolute top-3 right-3 opacity-0 transition-opacity">
                            <span class="material-symbols-outlined text-secondary fill-current font-normal" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        </div>
                        <div class="flex flex-col items-center text-center gap-3">
                            <span class="font-label-sm text-label-sm text-on-surface-variant tracking-widest uppercase">Room</span>
                            <span class="font-display-lg text-headline-lg text-primary">A-103</span>
                            <div class="w-full h-px bg-outline-variant/20 my-1"></div>
                            <span class="font-label-lg text-label-lg text-secondary">IDR 4.5M<span class="text-[10px] text-on-surface-variant">/mo</span></span>
                        </div>
                    </div>

                    <!-- Room Card B-201 (Occupied) -->
                    <div class="relative bg-surface-container-highest/50 border border-outline-variant/10 rounded-xl p-6 flex flex-col items-center text-center gap-3 opacity-60 cursor-not-allowed">
                        <span class="font-label-sm text-label-sm text-on-surface-variant tracking-widest uppercase">Room</span>
                        <span class="font-display-lg text-headline-lg text-on-surface-variant">B-201</span>
                        <div class="w-full h-px bg-outline-variant/20 my-1"></div>
                        <span class="font-label-sm text-label-sm text-error">Occupied</span>
                    </div>

                    <!-- Room Card B-202 -->
                    <div class="room-card group cursor-pointer relative bg-white border border-outline-variant/30 rounded-xl p-6 transition-all duration-300 hover:shadow-xl hover:shadow-primary/5 hover:border-primary/50" onclick="selectRoom('B-202', '5.200.000')">
                        <div class="absolute top-3 right-3 opacity-0 transition-opacity">
                            <span class="material-symbols-outlined text-secondary fill-current font-normal" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        </div>
                        <div class="flex flex-col items-center text-center gap-3">
                            <span class="font-label-sm text-label-sm text-on-surface-variant tracking-widest uppercase">Room</span>
                            <span class="font-display-lg text-headline-lg text-primary">B-202</span>
                            <div class="w-full h-px bg-outline-variant/20 my-1"></div>
                            <span class="font-label-lg text-label-lg text-secondary">IDR 5.2M<span class="text-[10px] text-on-surface-variant">/mo</span></span>
                        </div>
                    </div>

                    <!-- Room Card B-203 -->
                    <div class="room-card group cursor-pointer relative bg-white border border-outline-variant/30 rounded-xl p-6 transition-all duration-300 hover:shadow-xl hover:shadow-primary/5 hover:border-primary/50" onclick="selectRoom('B-203', '5.200.000')">
                        <div class="absolute top-3 right-3 opacity-0 transition-opacity">
                            <span class="material-symbols-outlined text-secondary fill-current font-normal" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        </div>
                        <div class="flex flex-col items-center text-center gap-3">
                            <span class="font-label-sm text-label-sm text-on-surface-variant tracking-widest uppercase">Room</span>
                            <span class="font-display-lg text-headline-lg text-primary">B-203</span>
                            <div class="w-full h-px bg-outline-variant/20 my-1"></div>
                            <span class="font-label-lg text-label-lg text-secondary">IDR 5.2M<span class="text-[10px] text-on-surface-variant">/mo</span></span>
                        </div>
                    </div>

                    <!-- Room Card C-101 -->
                    <div class="room-card group cursor-pointer relative bg-white border border-outline-variant/30 rounded-xl p-6 transition-all duration-300 hover:shadow-xl hover:shadow-primary/5 hover:border-primary/50" onclick="selectRoom('C-101', '4.800.000')">
                        <div class="absolute top-3 right-3 opacity-0 transition-opacity">
                            <span class="material-symbols-outlined text-secondary fill-current font-normal" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        </div>
                        <div class="flex flex-col items-center text-center gap-3">
                            <span class="font-label-sm text-label-sm text-on-surface-variant tracking-widest uppercase">Room</span>
                            <span class="font-display-lg text-headline-lg text-primary">C-101</span>
                            <div class="w-full h-px bg-outline-variant/20 my-1"></div>
                            <span class="font-label-lg text-label-lg text-secondary">IDR 4.8M<span class="text-[10px] text-on-surface-variant">/mo</span></span>
                        </div>
                    </div>

                    <!-- Room Card C-102 -->
                    <div class="room-card group cursor-pointer relative bg-white border border-outline-variant/30 rounded-xl p-6 transition-all duration-300 hover:shadow-xl hover:shadow-primary/5 hover:border-primary/50" onclick="selectRoom('C-102', '4.800.000')">
                        <div class="absolute top-3 right-3 opacity-0 transition-opacity">
                            <span class="material-symbols-outlined text-secondary fill-current font-normal" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        </div>
                        <div class="flex flex-col items-center text-center gap-3">
                            <span class="font-label-sm text-label-sm text-on-surface-variant tracking-widest uppercase">Room</span>
                            <span class="font-display-lg text-headline-lg text-primary">C-102</span>
                            <div class="w-full h-px bg-outline-variant/20 my-1"></div>
                            <span class="font-label-lg text-label-lg text-secondary">IDR 4.8M<span class="text-[10px] text-on-surface-variant">/mo</span></span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Amenities Preview Section -->
            <section class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6">
                <div class="p-6 bg-surface-container-lowest border border-outline-variant/20 rounded-xl">
                    <h3 class="font-label-lg text-label-lg text-primary mb-4 uppercase tracking-wider">Premium In-Room Amenities</h3>
                    <div class="flex flex-wrap gap-3">
                        <div class="flex items-center gap-2 px-3 py-1.5 bg-surface-container-high rounded-full">
                            <span class="material-symbols-outlined text-[18px] text-secondary font-normal">ac_unit</span>
                            <span class="font-label-sm text-label-sm">Climate Control</span>
                        </div>
                        <div class="flex items-center gap-2 px-3 py-1.5 bg-surface-container-high rounded-full">
                            <span class="material-symbols-outlined text-[18px] text-secondary font-normal">wifi</span>
                            <span class="font-label-sm text-label-sm">High-Speed Fiber</span>
                        </div>
                        <div class="flex items-center gap-2 px-3 py-1.5 bg-surface-container-high rounded-full">
                            <span class="material-symbols-outlined text-[18px] text-secondary font-normal">hot_tub</span>
                            <span class="font-label-sm text-label-sm">Water Heater</span>
                        </div>
                    </div>
                </div>
                <div class="p-6 bg-surface-container-lowest border border-outline-variant/20 rounded-xl">
                    <h3 class="font-label-lg text-label-lg text-primary mb-4 uppercase tracking-wider">Managed Excellence</h3>
                    <div class="flex flex-wrap gap-3">
                        <div class="flex items-center gap-2 px-3 py-1.5 bg-surface-container-high rounded-full">
                            <span class="material-symbols-outlined text-[18px] text-secondary font-normal">security</span>
                            <span class="font-label-sm text-label-sm">24/7 Security</span>
                        </div>
                        <div class="flex items-center gap-2 px-3 py-1.5 bg-surface-container-high rounded-full">
                            <span class="material-symbols-outlined text-[18px] text-secondary font-normal">cleaning_services</span>
                            <span class="font-label-sm text-label-sm">Weekly Cleaning</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Booking Summary Sidebar -->
        <aside class="lg:col-span-4">
            <div class="sticky top-28 bg-white rounded-2xl border border-outline-variant/30 shadow-xl shadow-primary/5 overflow-hidden">
                <div class="h-48 relative">
                    <img class="w-full h-full object-cover" alt="Luxury minimal resort bedroom" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAenxRA0jmgLmTPIuaLeAq_HHgAK6VLLq4t5B5bgC61LoH5Lm3GaruaB_5miK_usrZMwol3nZHLn-ChohRBmV5BDy1NVdc6xPe4M0gKBZGBKn25vMQiuD5Uk35H1IxeTf_fAJhg8VmwmYHoZQNZsitCY7HHnfmydN6y3pr0dj43nBt2h8A4W7ofWWlKQSdiNd0eyb7I_mke1x5zXmiRSMgF0zabccSK2EdjNsSsfk3ge1zla3Pg7sTJFyJ98U7C088GNJi92zcSjxs">
                    <div class="absolute top-4 right-4 bg-primary text-on-primary px-3 py-1 rounded-lg font-label-lg text-label-lg">Premium Managed</div>
                </div>
                <div class="p-8 space-y-6">
                    <div>
                        <h3 class="font-headline-md text-headline-md text-primary mb-1">Reservation Summary</h3>
                        <p class="font-body-md text-on-surface-variant font-normal">Lombok's Premier Living Experience</p>
                    </div>
                    <div class="space-y-4 py-6 border-y border-outline-variant/20">
                        <div class="flex justify-between items-center">
                            <span class="text-on-surface-variant font-label-lg text-label-lg">Selected Room</span>
                            <span class="text-primary font-bold font-headline-md text-headline-md" id="summary-room-id">A-102</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-on-surface-variant font-label-lg text-label-lg">Check-in</span>
                            <span class="text-on-surface font-body-md font-semibold">Nov 20, 2024</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-on-surface-variant font-label-lg text-label-lg">Duration</span>
                            <span class="text-on-surface font-body-md font-semibold">1 Month</span>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between items-center text-on-surface-variant">
                            <span class="font-body-md">Monthly Rate</span>
                            <span class="font-body-md" id="summary-price">IDR 4.500.000</span>
                        </div>
                        <div class="flex justify-between items-center text-on-surface-variant">
                            <span class="font-body-md">Security Deposit</span>
                            <span class="font-body-md">IDR 1.000.000</span>
                        </div>
                        <div class="flex justify-between items-center pt-4">
                            <span class="font-headline-md text-headline-md text-primary">Total Payable</span>
                            <span class="font-headline-md text-headline-md text-secondary" id="summary-total">IDR 5.500.000</span>
                        </div>
                    </div>
                    
                    <a href="{{ url('/payment') }}" class="w-full bg-primary text-on-primary py-4 rounded-xl font-headline-md text-headline-md hover:brightness-110 active:scale-95 transition-all shadow-lg shadow-primary/20 text-center block font-bold">
                        Continue to Payment
                    </a>
                    
                    <div class="flex items-center justify-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-[16px] font-normal">lock</span>
                        <span class="font-label-sm text-label-sm">Secure Booking Encryption</span>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</main>
@endsection

@push('scripts')
<script>
    function selectRoom(roomId, priceStr) {
        // Remove selection state from all cards
        document.querySelectorAll('.room-card').forEach(card => {
            card.classList.remove('selected', 'border-2', 'border-primary', 'shadow-xl', 'shadow-primary/5');
            card.classList.add('border', 'border-outline-variant/30');
            const check = card.querySelector('.absolute .material-symbols-outlined');
            if (check) {
                check.parentElement.classList.add('opacity-0');
                check.parentElement.classList.remove('opacity-100');
            }
        });

        // Add selection state to clicked card
        const selectedCard = event.currentTarget;
        selectedCard.classList.add('selected', 'border-2', 'border-primary', 'shadow-xl', 'shadow-primary/5');
        selectedCard.classList.remove('border', 'border-outline-variant/30');
        
        const check = selectedCard.querySelector('.absolute .material-symbols-outlined');
        if (check) {
            check.parentElement.classList.remove('opacity-0');
            check.parentElement.classList.add('opacity-100');
        }

        // Update Summary Sidebar
        document.getElementById('summary-room-id').innerText = roomId;
        document.getElementById('summary-price').innerText = 'IDR ' + priceStr;
        
        // Calculate Total Payable
        const priceNum = parseInt(priceStr.replace(/\./g, ''));
        const deposit = 1000000;
        const total = priceNum + deposit;
        
        document.getElementById('summary-total').innerText = 'IDR ' + total.toLocaleString('id-ID');

        // Visual Interaction Feedback
        selectedCard.classList.add('scale-95');
        setTimeout(() => selectedCard.classList.remove('scale-95'), 150);
    }
</script>
@endpush
