@extends('layouts.app')

@section('title', 'Resident Dashboard | Kos Arcadia')

@section('content')
<main class="max-w-7xl mx-auto px-container-padding py-8 flex flex-col md:flex-row gap-8 min-h-screen">
    <!-- Sidebar Navigation -->
    <aside class="w-full md:w-64 flex flex-col gap-2">
        <nav class="flex flex-row md:flex-col overflow-x-auto scrollbar-hide md:overflow-visible gap-1 bg-surface-container-low p-2 rounded-xl">
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg bg-primary-container text-on-primary-container font-semibold transition-all w-full min-w-[120px]" href="#">
                <span class="material-symbols-outlined font-normal" style="font-variation-settings: 'FILL' 1;">dashboard</span>
                <span class="font-label-lg text-label-lg">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:bg-primary/5 transition-all w-full min-w-[120px]" href="{{ url('/payment') }}">
                <span class="material-symbols-outlined font-normal">payments</span>
                <span class="font-label-lg text-label-lg">Payments</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:bg-primary/5 transition-all w-full min-w-[120px]" href="#">
                <span class="material-symbols-outlined font-normal">support_agent</span>
                <span class="font-label-lg text-label-lg">Support</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:bg-primary/5 transition-all w-full min-w-[120px]" href="#">
                <span class="material-symbols-outlined font-normal">settings</span>
                <span class="font-label-lg text-label-lg">Settings</span>
            </a>
        </nav>
        
        <!-- Resident Profile Quick Info -->
        <div class="hidden md:flex flex-col items-center p-6 mt-4 bg-surface-container-high rounded-2xl border border-outline-variant/20">
            <div class="w-20 h-20 rounded-full bg-primary-fixed mb-4 overflow-hidden shadow-inner ring-4 ring-background">
                <img alt="Budi Setiawan Profile" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDzqnVqzn1TWvjwpxSKFC_dCPhDCvD7EuMh9Al0KBCcG2LAHz1WY-aKhzqGenKWjB6KX5QSj2TTC-uTPgKAlRF9SI12_z0Qq0k79FUM8Nr1mSt2rKugOj8JVFi7YXjBPLvbAWLQ2YXFHaAdaOxQP4yg9-CeBcZAFYUh3M7XOyooyvkqA57dhfaftqi61twzDKwKdNk7Ky9fGOXIu7poyBx-9hF88qvIJgCL1iJ8PLbyIRTWeqj2jjodTYGVTPVQMaBtNljGJ7MF0MA">
            </div>
            <h3 class="font-headline-md text-headline-md text-primary mb-1">Budi Setiawan</h3>
            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest">Unit 204 • Premium Deluxe</p>
        </div>
    </aside>

    <!-- Main Content Area -->
    <section class="flex-1 space-y-8">
        <!-- Welcome Header -->
        <header class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="font-headline-lg text-headline-lg md:text-headline-lg text-primary">Selamat Datang, Budi</h1>
                <p class="font-body-md text-body-md text-on-surface-variant mt-2">Check your property status and manage your stay in Lombok.</p>
            </div>
            <div class="flex items-center gap-2 px-4 py-2 bg-secondary-container text-on-secondary-container rounded-full w-fit">
                <span class="material-symbols-outlined text-[18px] font-normal" style="font-variation-settings: 'FILL' 1;">verified</span>
                <span class="font-label-sm text-label-sm">Active Resident</span>
            </div>
        </header>

        <!-- Overview Bento Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Monthly Bill Card -->
            <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/30 shadow-sm hover:shadow-md transition-shadow group">
                <div class="flex justify-between items-start mb-6">
                    <div class="p-3 rounded-xl bg-error-container/10 text-error">
                        <span class="material-symbols-outlined text-[32px] font-normal">receipt_long</span>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm font-semibold">Due in 3 days</span>
                </div>
                <p class="font-label-lg text-label-lg text-on-surface-variant mb-1">Monthly Bill</p>
                <h2 class="font-headline-lg text-headline-lg text-primary">Rp 4.500.000</h2>
                <a href="{{ url('/payment') }}" class="mt-6 w-full py-3 bg-primary text-on-primary rounded-xl font-label-lg text-label-lg flex items-center justify-center gap-2 active:scale-95 transition-transform font-bold text-center">
                    Bayar Tagihan
                    <span class="material-symbols-outlined text-[18px] font-normal">arrow_forward</span>
                </a>
            </div>

            <!-- Wi-Fi Card -->
            <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/30 shadow-sm">
                <div class="flex justify-between items-start mb-6">
                    <div class="p-3 rounded-xl bg-primary-fixed-dim/20 text-primary">
                        <span class="material-symbols-outlined text-[32px] font-normal">wifi</span>
                    </div>
                </div>
                <p class="font-label-lg text-label-lg text-on-surface-variant mb-1">Active Wi-Fi Password</p>
                <div class="flex items-center justify-between bg-surface-container-low px-4 py-3 rounded-xl border border-dashed border-outline mt-2">
                    <code class="font-bold text-primary tracking-widest" id="wifi-pass">ARCADIA_2024_RES</code>
                    <button class="text-primary-container hover:text-primary transition-colors focus:outline-none" id="copy-wifi-btn">
                        <span class="material-symbols-outlined font-normal">content_copy</span>
                    </button>
                </div>
                <p class="font-label-sm text-label-sm text-on-surface-variant mt-4 flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px] font-normal">speed</span>
                    Up to 100 Mbps Unlimited
                </p>
            </div>

            <!-- Booking/Unit Status -->
            <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/30 shadow-sm overflow-hidden relative">
                <div class="relative z-10">
                    <div class="flex justify-between items-start mb-6">
                        <div class="p-3 rounded-xl bg-secondary-container/30 text-secondary">
                            <span class="material-symbols-outlined text-[32px] font-normal">apartment</span>
                        </div>
                    </div>
                    <p class="font-label-lg text-label-lg text-on-surface-variant mb-1">Booking Status</p>
                    <h2 class="font-headline-md text-headline-md text-primary">Confirmed</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-1 font-semibold">Check-in: 12 Jan 2024</p>
                    <p class="font-body-md text-body-md text-on-surface-variant font-semibold">Contract ends: 12 Jan 2025</p>
                </div>
                <!-- Aesthetic leaf pattern backdrop -->
                <div class="absolute -bottom-4 -right-4 opacity-5 text-primary">
                    <span class="material-symbols-outlined text-[120px] font-normal" style="font-variation-settings: 'FILL' 1;">eco</span>
                </div>
            </div>
        </div>

        <!-- Quick Actions Section -->
        <section>
            <h3 class="font-headline-md text-headline-md text-primary mb-6">Quick Actions</h3>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                <button class="flex items-center gap-4 p-4 bg-surface-container-high rounded-2xl hover:bg-primary-fixed transition-colors text-left group">
                    <div class="p-3 bg-background rounded-xl text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                        <span class="material-symbols-outlined font-normal">handyman</span>
                    </div>
                    <span class="font-label-lg text-label-lg font-bold text-primary group-hover:text-primary">Lapor Kerusakan</span>
                </button>
                <button class="flex items-center gap-4 p-4 bg-surface-container-high rounded-2xl hover:bg-primary-fixed transition-colors text-left group">
                    <div class="p-3 bg-background rounded-xl text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                        <span class="material-symbols-outlined font-normal">person_edit</span>
                    </div>
                    <span class="font-label-lg text-label-lg font-bold text-primary group-hover:text-primary">Ubah Profil</span>
                </button>
                <button class="hidden md:flex items-center gap-4 p-4 bg-surface-container-high rounded-2xl hover:bg-primary-fixed transition-colors text-left group">
                    <div class="p-3 bg-background rounded-xl text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                        <span class="material-symbols-outlined font-normal">local_laundry_service</span>
                    </div>
                    <span class="font-label-lg text-label-lg font-bold text-primary group-hover:text-primary">Request Laundry</span>
                </button>
            </div>
        </section>

        <!-- Recent Payment History -->
        <section class="bg-surface-container-lowest rounded-3xl border border-outline-variant/30 shadow-sm overflow-hidden">
            <div class="px-8 py-6 border-b border-outline-variant/20 flex justify-between items-center">
                <h3 class="font-headline-md text-headline-md text-primary">Recent Activity</h3>
                <button class="text-primary font-label-lg text-label-lg hover:underline transition-all">View All History</button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-outline-variant/10">
                            <th class="px-8 py-4 font-label-lg text-label-lg text-on-surface-variant font-semibold">Description</th>
                            <th class="px-8 py-4 font-label-lg text-label-lg text-on-surface-variant font-semibold">Date</th>
                            <th class="px-8 py-4 font-label-lg text-label-lg text-on-surface-variant font-semibold">Amount</th>
                            <th class="px-8 py-4 font-label-lg text-label-lg text-on-surface-variant font-semibold text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/10">
                        <tr class="hover:bg-surface-container/50 transition-colors">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-secondary font-normal" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                    <span class="font-label-lg text-label-lg text-primary font-bold">Monthly Rent - February</span>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-on-surface-variant font-medium">01 Feb 2024</td>
                            <td class="px-8 py-5 font-bold text-primary">Rp 4.500.000</td>
                            <td class="px-8 py-5 text-right">
                                <span class="px-3 py-1 bg-secondary-container text-on-secondary-container rounded-full text-xs font-bold">Successful</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-surface-container/50 transition-colors">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-secondary font-normal" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                    <span class="font-label-lg text-label-lg text-primary font-bold">Electricity Excess Fee</span>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-on-surface-variant font-medium">25 Jan 2024</td>
                            <td class="px-8 py-5 font-bold text-primary">Rp 125.000</td>
                            <td class="px-8 py-5 text-right">
                                <span class="px-3 py-1 bg-secondary-container text-on-secondary-container rounded-full text-xs font-bold">Successful</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-surface-container/50 transition-colors">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-primary-fixed-dim font-normal">pending</span>
                                    <span class="font-label-lg text-label-lg text-primary font-bold">Maintenance Request - AC Service</span>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-on-surface-variant font-medium">18 Jan 2024</td>
                            <td class="px-8 py-5 font-bold text-primary">-</td>
                            <td class="px-8 py-5 text-right">
                                <span class="px-3 py-1 bg-surface-container-high text-on-surface-variant rounded-full text-xs font-bold">Completed</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </section>
</main>
@endsection

@push('scripts')
<script>
    document.getElementById('copy-wifi-btn')?.addEventListener('click', function() {
        const code = document.getElementById('wifi-pass').innerText;
        navigator.clipboard.writeText(code).then(() => {
            const icon = this.querySelector('.material-symbols-outlined');
            icon.innerText = 'check';
            icon.style.color = '#456554'; // Lush Palm Green
            setTimeout(() => {
                icon.innerText = 'content_copy';
                icon.style.color = '';
            }, 2000);
        });
    });
</script>
@endpush
