@extends('layouts.app')

@section('title', 'Secure Checkout | Kos Arcadia Payment')

@section('content')
<main class="max-w-7xl mx-auto px-container-padding py-12 md:py-16">
    <form action="{{ url('/payment/process') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Payment Column -->
            <div class="lg:col-span-7 space-y-8">
                <div>
                    <h1 class="font-headline-lg text-headline-lg text-primary mb-2">Secure Checkout</h1>
                    <p class="text-on-surface-variant">Complete your reservation for a tropical luxury experience.</p>
                </div>
                
                <!-- Payment Methods Selector -->
                <section class="bg-surface-container-lowest rounded-xl p-6 custom-shadow border border-outline-variant/10">
                    <h2 class="font-headline-md text-headline-md text-primary mb-6">Payment Method</h2>
                    <div class="space-y-4">
                        <!-- Credit Card Radio -->
                        <label class="relative flex items-center p-4 border border-outline-variant rounded-xl cursor-pointer hover:bg-primary/5 transition-all group has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                            <input checked class="hidden peer" name="payment_method" type="radio" value="credit_card" onchange="switchPaymentMethod('credit_card')">
                            <span class="material-symbols-outlined text-primary mr-4 font-normal" data-icon="credit_card">credit_card</span>
                            <div class="flex-grow">
                                <span class="font-label-lg text-label-lg text-on-surface block font-bold">Credit / Debit Card</span>
                                <span class="text-label-sm text-on-surface-variant">Visa, Mastercard, JCB</span>
                            </div>
                            <div class="w-5 h-5 border-2 border-outline rounded-full flex items-center justify-center peer-checked:border-primary peer-checked:bg-primary">
                                <div class="w-2 h-2 bg-white rounded-full"></div>
                            </div>
                        </label>
                        
                        <!-- E-Wallet Radio -->
                        <label class="relative flex items-center p-4 border border-outline-variant rounded-xl cursor-pointer hover:bg-primary/5 transition-all group has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                            <input class="hidden peer" name="payment_method" type="radio" value="ewallet" onchange="switchPaymentMethod('ewallet')">
                            <span class="material-symbols-outlined text-primary mr-4 font-normal" data-icon="account_balance_wallet">account_balance_wallet</span>
                            <div class="flex-grow">
                                <span class="font-label-lg text-label-lg text-on-surface block font-bold">E-Wallet</span>
                                <span class="text-label-sm text-on-surface-variant">OVO, GoPay, ShopeePay</span>
                            </div>
                            <div class="w-5 h-5 border-2 border-outline rounded-full flex items-center justify-center peer-checked:border-primary peer-checked:bg-primary">
                                <div class="w-2 h-2 bg-white rounded-full"></div>
                            </div>
                        </label>
                        
                        <!-- Bank Transfer Radio -->
                        <label class="relative flex items-center p-4 border border-outline-variant rounded-xl cursor-pointer hover:bg-primary/5 transition-all group has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                            <input class="hidden peer" name="payment_method" type="radio" value="bank_transfer" onchange="switchPaymentMethod('bank_transfer')">
                            <span class="material-symbols-outlined text-primary mr-4 font-normal" data-icon="account_balance">account_balance</span>
                            <div class="flex-grow">
                                <span class="font-label-lg text-label-lg text-on-surface block font-bold">Bank Transfer</span>
                                <span class="text-label-sm text-on-surface-variant">BCA, Mandiri, BNI (Manual Verification)</span>
                            </div>
                            <div class="w-5 h-5 border-2 border-outline rounded-full flex items-center justify-center peer-checked:border-primary peer-checked:bg-primary">
                                <div class="w-2 h-2 bg-white rounded-full"></div>
                            </div>
                        </label>
                    </div>

                    <!-- Payment Form (Credit Card Fields - Active by Default) -->
                    <div class="mt-8 space-y-4 transition-all duration-300" id="cc-details">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-label-sm font-semibold text-on-surface-variant px-1">Card Number</label>
                                <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg p-3 focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all" placeholder="0000 0000 0000 0000" type="text" name="card_number" id="cc-number">
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="text-label-sm font-semibold text-on-surface-variant px-1">Card Holder Name</label>
                                <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg p-3 focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all" placeholder="John Doe" type="text" name="card_name" id="cc-name">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-label-sm font-semibold text-on-surface-variant px-1">Expiry Date</label>
                                <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg p-3 focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all" placeholder="MM/YY" type="text" name="card_expiry" id="cc-expiry">
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="text-label-sm font-semibold text-on-surface-variant px-1">CVV</label>
                                <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg p-3 focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all" placeholder="***" type="password" name="card_cvv" id="cc-cvv">
                            </div>
                        </div>
                    </div>
                    
                    <!-- E-Wallet Guide (Hidden by default) -->
                    <div class="mt-8 p-4 bg-surface-container rounded-xl text-on-surface-variant text-label-sm hidden" id="ewallet-details">
                        <p class="font-bold text-primary mb-2">Instruksi Pembayaran E-Wallet:</p>
                        <ul class="list-disc pl-5 space-y-1">
                            <li>Masukkan nomor HP terdaftar e-wallet Anda saat checkout.</li>
                            <li>Notifikasi pembayaran akan dikirimkan ke aplikasi OVO/GoPay/ShopeePay Anda.</li>
                            <li>Selesaikan pembayaran dalam waktu 5 menit.</li>
                        </ul>
                        <div class="mt-4 flex flex-col gap-1.5">
                            <label class="text-label-sm font-semibold text-primary px-1">Nomor Handphone E-Wallet</label>
                            <input class="w-full bg-surface-container-low border border-outline-variant rounded-lg p-3 focus:ring-1 focus:ring-primary focus:border-primary outline-none transition-all" placeholder="0812XXXXXXXX" type="tel" name="ewallet_phone" id="input-ewallet-phone">
                        </div>
                    </div>
                </section>

                <!-- Proof of Payment Upload Card (Hidden by default, shown if Bank Transfer selected) -->
                <section class="bg-surface-container-lowest rounded-xl p-8 border-2 border-dashed border-outline-variant/50 flex flex-col items-center justify-center text-center hidden" id="proof-section">
                    <span class="material-symbols-outlined text-primary text-4xl mb-2 font-normal" data-icon="cloud_upload">cloud_upload</span>
                    <p class="font-label-lg text-label-lg text-on-surface font-bold">Upload Proof of Payment</p>
                    <p class="text-label-sm text-on-surface-variant mt-1">Silakan transfer ke rekening BCA 123-456-7890 a/n Kos Arcadia, lalu upload bukti transfer di bawah ini.</p>
                    
                    <label class="mt-4 text-primary font-bold hover:underline cursor-pointer">
                        Choose File
                        <input type="file" name="payment_proof" class="hidden" id="proof-file" onchange="displayFileName(this)">
                    </label>
                    <span id="file-name-display" class="text-label-sm text-secondary font-bold mt-2"></span>
                </section>
            </div>

            <!-- Summary Column -->
            <aside class="lg:col-span-5 space-y-6">
                <!-- Unit visual details card -->
                <div class="bg-primary-container text-on-primary-fixed-dim rounded-2xl overflow-hidden custom-shadow">
                    <div class="relative h-48">
                        <img class="w-full h-full object-cover" alt="Minimalist Resort Loft Room" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCYSdAP2lpPqXLqHSKui0wJV-SY-gJwfhvowlb6X1x1kkdwsKZGijzQbfe9o1XfjApgkO3auPaZqZZi_eRHWR1488OfOrPgPUxUbYhgffIhtLrTgjBf_ghEMDP1w4TuWa9kujOGsCOHcCx3B9uAKNQGIQXg0xle4VriOsX3tae2uNN6cInCjdP3KSyHySZJaYzp0NzoHPCWk7SoGwfBEh383ydOJdtcLIkWAdEAdB9vQ1tfSOUi2xnVcm35o5EhWa51uhJvuRAdO7U">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent"></div>
                        <div class="absolute bottom-4 left-6">
                            <span class="bg-secondary text-on-secondary text-label-sm px-3 py-1 rounded-full uppercase tracking-wider font-bold">Premium Suite</span>
                            <h3 class="font-headline-md text-headline-md text-white mt-1">The Azure Loft</h3>
                        </div>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex justify-between items-center text-surface-bright/80 border-b border-white/10 pb-4">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-sm font-normal" data-icon="calendar_today">calendar_today</span>
                                <span class="font-label-lg font-bold">Duration</span>
                            </div>
                            <span class="font-bold text-white text-lg">6 Months</span>
                        </div>
                        <div class="space-y-3 pt-2">
                            <div class="flex justify-between items-center text-surface-bright/70">
                                <span class="font-medium">Monthly Rent</span>
                                <span class="font-semibold text-white">Rp 8.500.000</span>
                            </div>
                            <div class="flex justify-between items-center text-surface-bright/70">
                                <span class="font-medium">Security Deposit</span>
                                <span class="font-semibold text-white">Rp 2.000.000</span>
                            </div>
                            <div class="flex justify-between items-center text-surface-bright/70">
                                <span class="font-medium">Service Fee</span>
                                <span class="font-semibold text-white">Rp 150.000</span>
                            </div>
                            <div class="pt-4 border-t border-white/20 flex justify-between items-end">
                                <div>
                                    <p class="text-label-sm text-surface-bright/60 uppercase font-semibold">Total Amount</p>
                                    <p class="font-headline-lg text-headline-lg text-white">Rp 53.150.000</p>
                                </div>
                                <span class="text-label-sm text-primary-fixed-dim font-bold">Inc. Taxes</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Trust Signals -->
                <div class="bg-surface-container-high rounded-xl p-6 space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary font-normal" style="font-variation-settings: 'FILL' 1;">verified_user</span>
                        <div>
                            <p class="font-label-lg text-on-surface font-bold">Secure SSL Encryption</p>
                            <p class="text-label-sm text-on-surface-variant">Your transaction is protected by industry-leading 256-bit encryption.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-secondary font-normal" style="font-variation-settings: 'FILL' 1;">shield</span>
                        <div>
                            <p class="font-label-lg text-on-surface font-bold">Managed Protection</p>
                            <p class="text-label-sm text-on-surface-variant">Payments are escrowed until move-in for your peace of mind.</p>
                        </div>
                    </div>
                </div>

                <!-- Checkout action button -->
                <button type="submit" class="w-full bg-primary text-on-primary py-4 rounded-xl font-headline-md text-headline-md hover:shadow-lg hover:shadow-primary/20 transition-all active:scale-[0.98] font-bold">
                    Complete Payment
                </button>
                
                <p class="text-center text-label-sm text-on-surface-variant">
                    By clicking "Complete Payment", you agree to Kos Arcadia's 
                    <a class="underline" href="#">Rental Terms</a> and <a class="underline" href="#">Privacy Policy</a>.
                </p>
            </aside>
        </div>
    </form>
</main>
@endsection

@push('scripts')
<script>
    function switchPaymentMethod(method) {
        const ccDetails = document.getElementById('cc-details');
        const ewalletDetails = document.getElementById('ewallet-details');
        const proofSection = document.getElementById('proof-section');
        
        const ccNumber = document.getElementById('cc-number');
        const ccName = document.getElementById('cc-name');
        const ccExpiry = document.getElementById('cc-expiry');
        const ccCvv = document.getElementById('cc-cvv');
        const proofFile = document.getElementById('proof-file');
        const ewalletPhone = document.getElementById('input-ewallet-phone');

        // Reset display
        ccDetails.classList.add('hidden');
        ewalletDetails.classList.add('hidden');
        proofSection.classList.add('hidden');
        
        // Remove validation constraints by default
        ccNumber.required = false;
        ccName.required = false;
        ccExpiry.required = false;
        ccCvv.required = false;
        proofFile.required = false;
        ewalletPhone.required = false;

        if (method === 'credit_card') {
            ccDetails.classList.remove('hidden');
            ccNumber.required = true;
            ccName.required = true;
            ccExpiry.required = true;
            ccCvv.required = true;
        } else if (method === 'ewallet') {
            ewalletDetails.classList.remove('hidden');
            ewalletPhone.required = true;
        } else if (method === 'bank_transfer') {
            proofSection.classList.remove('hidden');
            proofFile.required = true;
        }
    }

    function displayFileName(input) {
        const nameDisplay = document.getElementById('file-name-display');
        if (input.files && input.files.length > 0) {
            nameDisplay.innerText = "Selected file: " + input.files[0].name;
        } else {
            nameDisplay.innerText = "";
        }
    }
</script>
@endpush
