@extends('layouts.app')

@section('title', 'Login & Register | Kos Arcadia')

@section('content')
<main class="min-h-[calc(100vh-80px)] flex flex-col md:flex-row w-full max-w-[1920px] mx-auto overflow-hidden">
    <!-- Left Side: Split-Screen Image -->
    <section class="hidden md:block w-1/2 relative min-h-[600px]">
        <div class="absolute inset-0 bg-primary/20 z-10"></div>
        <img alt="Luxury Resort Lombok Sunset" class="absolute inset-0 w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDhEWOs7vlH_IraPCDbPpPT8snfBTCXVhpdu52t-t69BAhLsZkEyKhQvjNxCnDgM4IPqtgCY_UD78UOfiwusxm7j3tvOgLTNjANCOq-WxaEnpMWMFmfFriLe4M--R6vZdQJIxZv_CN8dt_rd0N2-MCBo8FUDOivN37o4tEuTAwqD-ohSt0aXMPSLuL4GLvi4J9KFas9EqgijbLwiO3x6UezfamUE0JOHeniiibrBFSHSY6ZfqruXoCf6LM5KqVqDopjGCOPmRTgC9Y">
        <div class="absolute bottom-16 left-16 z-20 max-w-md">
            <h1 class="font-display-lg text-display-lg text-white mb-4">Escape to Tranquility.</h1>
            <p class="font-body-lg text-body-lg text-white/90">Experience the perfect blend of modern minimalist living and organic tropical beauty in the heart of Lombok.</p>
        </div>
    </section>

    <!-- Right Side: Form Content -->
    <section class="w-full md:w-1/2 flex items-center justify-center p-6 md:p-12 lg:p-24 bg-surface-bright">
        <div class="w-full max-w-md">
            <!-- Toggle Tab -->
            <div class="flex mb-12 bg-surface-container rounded-xl p-1 relative">
                <button class="flex-1 py-3 text-center rounded-lg font-label-lg text-label-lg z-10 transition-all duration-300 text-primary font-bold focus:outline-none" id="tab-masuk" type="button" onclick="toggleAuth('masuk')">Masuk</button>
                <button class="flex-1 py-3 text-center rounded-lg font-label-lg text-label-lg z-10 transition-all duration-300 text-on-surface-variant focus:outline-none" id="tab-daftar" type="button" onclick="toggleAuth('daftar')">Daftar</button>
                <div class="absolute top-1 left-1 w-[calc(50%-4px)] h-[calc(100%-8px)] bg-white shadow-sm rounded-lg transition-transform duration-300 transform translate-x-0" id="tab-slider"></div>
            </div>

            <!-- Form Header -->
            <div class="mb-8">
                <h2 class="font-headline-lg text-headline-lg text-primary mb-2" id="form-title">Selamat Datang</h2>
                <p class="font-body-md text-body-md text-on-surface-variant" id="form-subtitle">Masuk untuk mengelola reservasi anda.</p>
            </div>

            <!-- Auth Forms -->
            <form class="space-y-6" id="auth-form" method="POST" action="{{ url('/login') }}">
                @csrf
                
                <!-- Name Field (Daftar Only) -->
                <div class="hidden opacity-0 transform -translate-y-2 transition-all duration-300" id="field-name">
                    <label class="block font-label-lg text-label-lg text-primary mb-2">Nama Lengkap</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant font-normal">person</span>
                        <input class="w-full pl-12 pr-4 py-4 rounded-xl border border-outline-variant bg-surface focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none" placeholder="John Doe" type="text" name="name" id="input-name">
                    </div>
                </div>

                <!-- Email Field -->
                <div>
                    <label class="block font-label-lg text-label-lg text-primary mb-2">Email</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant font-normal">mail</span>
                        <input class="w-full pl-12 pr-4 py-4 rounded-xl border border-outline-variant bg-surface focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none" placeholder="email@arcadia.com" type="email" name="email" required>
                    </div>
                </div>

                <!-- Password Field -->
                <div>
                    <label class="block font-label-lg text-label-lg text-primary mb-2">Kata Sandi</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant font-normal">lock</span>
                        <input class="w-full pl-12 pr-12 py-4 rounded-xl border border-outline-variant bg-surface focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none" placeholder="••••••••" type="password" name="password" id="input-password" required>
                        <button class="absolute right-4 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary focus:outline-none" type="button" onclick="togglePasswordVisibility()">
                            <span class="material-symbols-outlined font-normal" id="password-visibility-icon">visibility</span>
                        </button>
                    </div>
                </div>

                <!-- Phone Field (Daftar Only) -->
                <div class="hidden opacity-0 transform -translate-y-2 transition-all duration-300" id="field-phone">
                    <label class="block font-label-lg text-label-lg text-primary mb-2">Nomor Telepon</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant font-normal">call</span>
                        <input class="w-full pl-12 pr-4 py-4 rounded-xl border border-outline-variant bg-surface focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none" placeholder="+62 812 3456 7890" type="tel" name="phone" id="input-phone">
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="pt-4">
                    <button class="w-full bg-primary text-on-primary py-4 rounded-xl font-label-lg text-label-lg hover:bg-primary-container transition-all shadow-lg shadow-primary/10 active:scale-95 font-bold" id="submit-btn" type="submit">
                        Masuk Sekarang
                    </button>
                    
                    <div class="relative my-8">
                        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-outline-variant/30"></div></div>
                        <div class="relative flex justify-center text-label-sm"><span class="px-4 bg-surface-bright text-on-surface-variant font-semibold">Atau lanjut dengan</span></div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <button class="flex items-center justify-center gap-2 border border-outline-variant py-3 rounded-xl hover:bg-surface-container transition-all focus:outline-none" type="button">
                            <img alt="Google" class="w-5 h-5" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDH8jYFPvLMv99OdzcGLHLVsKXJ9QzTenZp9x-5UkYqirpabhhB3MHLNlC1L2UI8ddMd9lYip1sdqGiHyIGz1SWJbfYPYHpwQtZMqQndW3qTZciIPRaQVWvCjGycIWa6KnDNzVA9ERodlkP98M0E15LKrAs-vHB7s_ToUaLCNRV7jcWDOSJhnN_tSptGPD3Q5tbddLT6zCUQdr27dF4Hr-mrSS-LP6U-CPeiS722Yfef8Wg6DQaXxxoOIsjFaowKxVT0-Cr-YdiARs">
                            <span class="text-label-lg text-primary font-bold">Google</span>
                        </button>
                        <button class="flex items-center justify-center gap-2 border border-outline-variant py-3 rounded-xl hover:bg-surface-container transition-all focus:outline-none" type="button">
                            <img alt="Facebook" class="w-5 h-5" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDGxcVx6R2CpGk01N0rw6PVQlVAbf-vkhIJxA-qbWmvpubC-e2ijTDMVjTECkdPCNu9EMUf4ZHsUoJ5nb3bOE_R_W4oJtDn40eSUQZc-drNaeHnqBj_KNeSXsooPRMe7KF0kfTuUZDNIxb3D7KDTVro6QWyBtzxO1jiIf2koTIHZxezuQ26EeiyJNIL7sTyBvHh6_WaDvUi-8wLdLT77ZImIrPFkkX8W-TgiTkbKNsDgET1zYRd5kH95tTllk0ZKlKAMXtF6WIyDXA">
                            <span class="text-label-lg text-primary font-bold">Facebook</span>
                        </button>
                    </div>
                </div>
            </form>
            
            <p class="mt-8 text-center text-on-surface-variant font-label-sm">
                Lupa kata sandi? <a class="text-primary font-semibold hover:underline" href="#">Klik di sini</a>
            </p>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
    function toggleAuth(mode) {
        const slider = document.getElementById('tab-slider');
        const masukBtn = document.getElementById('tab-masuk');
        const daftarBtn = document.getElementById('tab-daftar');
        const fieldName = document.getElementById('field-name');
        const fieldPhone = document.getElementById('field-phone');
        const formTitle = document.getElementById('form-title');
        const formSubtitle = document.getElementById('form-subtitle');
        const submitBtn = document.getElementById('submit-btn');
        const form = document.getElementById('auth-form');
        
        const inputName = document.getElementById('input-name');
        const inputPhone = document.getElementById('input-phone');

        if (mode === 'daftar') {
            slider.style.transform = 'translateX(100%)';
            masukBtn.classList.remove('text-primary', 'font-bold');
            masukBtn.classList.add('text-on-surface-variant');
            daftarBtn.classList.add('text-primary', 'font-bold');
            daftarBtn.classList.remove('text-on-surface-variant');

            fieldName.classList.remove('hidden');
            fieldPhone.classList.remove('hidden');
            
            // Require these fields only when registering
            inputName.required = true;
            inputPhone.required = true;
            
            setTimeout(() => {
                fieldName.classList.add('opacity-100', 'translate-y-0');
                fieldPhone.classList.add('opacity-100', 'translate-y-0');
            }, 10);

            formTitle.innerText = 'Daftar Akun Baru';
            formSubtitle.innerText = 'Mulai perjalanan anda bersama Kos Arcadia.';
            submitBtn.innerText = 'Daftar Sekarang';
            form.action = "{{ url('/register') }}";
        } else {
            slider.style.transform = 'translateX(0)';
            daftarBtn.classList.remove('text-primary', 'font-bold');
            daftarBtn.classList.add('text-on-surface-variant');
            masukBtn.classList.add('text-primary', 'font-bold');
            masukBtn.classList.remove('text-on-surface-variant');

            fieldName.classList.remove('opacity-100', 'translate-y-0');
            fieldPhone.classList.remove('opacity-100', 'translate-y-0');
            
            // Do not require these fields when logging in
            inputName.required = false;
            inputPhone.required = false;
            
            setTimeout(() => {
                fieldName.classList.add('hidden');
                fieldPhone.classList.add('hidden');
            }, 300);

            formTitle.innerText = 'Selamat Datang';
            formSubtitle.innerText = 'Masuk untuk mengelola reservasi anda.';
            submitBtn.innerText = 'Masuk Sekarang';
            form.action = "{{ url('/login') }}";
        }
    }

    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('input-password');
        const icon = document.getElementById('password-visibility-icon');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.innerText = 'visibility_off';
        } else {
            passwordInput.type = 'password';
            icon.innerText = 'visibility';
        }
    }
</script>
@endpush
