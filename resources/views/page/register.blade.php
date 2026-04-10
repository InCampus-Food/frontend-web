@extends('layouts.app')

@section('slot')
    <section class="flex items-center min-h-screen bg-surface-container-lowest relative pb-12">
        <div class="w-1/3 mx-auto">
            <!-- Progress Indicator -->
            <!-- <div class="w-full h-1.5 bg-surface-container overflow-hidden">
                <div class="h-full primary-gradient w-[60%]"></div>
            </div> -->
            <div class="px-8 pt-8 pb-4">
                <h2 class="text-on-secondary-fixed font-headline font-bold text-2xl leading-tight">Buat Akun Baru </h2>
                <p class="text-on-surface-variant text-sm mt-1">Isi data diri kamu untuk mulai memesan</p>
            </div>
            <!-- Form Content -->
            <form class="px-8 space-y-4">
                <!-- Nama Lengkap -->
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider ml-1">Nama
                        Lengkap</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-4 text-on-surface-variant/60">person</span>
                        <input
                            class="w-full h-14 pl-12 pr-12 bg-surface rounded-2xl border-0 ring-1 ring-primary-container/20 focus:ring-2 focus:ring-primary transition-all text-on-surface"
                            type="text" value="Budi Santoso" />
                        <span class="material-symbols-outlined absolute right-4 text-emerald-500"
                            style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    </div>
                </div>
                <!-- Email (Invalid State) -->
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider ml-1">Email</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-4 text-on-surface-variant/60">mail</span>
                        <input
                            class="w-full h-14 pl-12 pr-4 bg-surface rounded-2xl border-2 border-error/20 focus:border-error focus:ring-0 transition-all text-on-surface"
                            type="email" value="invalidemail@gmail.com" />
                    </div>
                    <span class="text-xs text-error font-medium flex items-center gap-1 ml-1">
                        Format email tidak valid
                    </span>
                </div>
                <!-- Nomor HP -->
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider ml-1">Nomor
                        HP</label>
                    <div class="relative flex items-center">
                        <span
                            class="material-symbols-outlined absolute left-4 text-on-surface-variant/60">phone_iphone</span>
                        <div class="absolute left-11 flex items-center gap-1 border-r border-surface-variant pr-2">
                            <span class="text-sm font-bold text-on-surface-variant">+62</span>
                        </div>  
                        <input
                            class="w-full h-14 pl-24 pr-4 bg-surface rounded-2xl border-0 ring-1 ring-surface-variant focus:ring-2 focus:ring-primary transition-all text-on-surface"
                            placeholder="812 3456 7890" type="tel" />
                    </div>
                </div>
                <!-- Password -->
                <div class="space-y-1.5">
                    <label
                        class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider ml-1">Password</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-4 text-on-surface-variant/60">lock</span>
                        <input
                            class="w-full h-14 pl-12 pr-12 bg-surface rounded-2xl border-0 ring-1 ring-surface-variant focus:ring-2 focus:ring-primary transition-all text-on-surface"
                            type="password" value="password123" />
                        <button class="absolute right-4 text-on-surface-variant/40" type="button">
                            <span class="material-symbols-outlined">visibility</span>
                        </button>
                    </div>
                </div>
                <!-- Konfirmasi Password -->
                <div class="space-y-1.5">
                    <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider ml-1">Konfirmasi
                        Password</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-4 text-on-surface-variant/60">lock</span>
                        <input
                            class="w-full h-14 pl-12 pr-12 bg-surface rounded-2xl border-0 ring-1 ring-surface-variant focus:ring-2 focus:ring-primary transition-all text-on-surface"
                            type="password" value="password123" />
                        <button class="absolute right-4 text-on-surface-variant/40" type="button">
                            <span class="material-symbols-outlined">visibility</span>
                        </button>
                    </div>
                </div>
                <!-- Terms -->
                <div class="flex items-center gap-2 ps-0.5 pt-2">
                    <div class="relative flex items-center">
                        <input checked=""
                            class="w-3 h-3 rounded border-surface-variant text-primary focus:ring-primary-container"
                            type="checkbox" />
                    </div>
                    <p class="text-xs text-on-surface-variant leading-relaxed">
                        Saya setuju dengan <span class="underline text-primary font-medium">Syarat &amp; Ketentuan</span>
                        dan
                        <span class="underline text-primary font-medium">Kebijakan Privasi</span>
                    </p>
                </div>
                <!-- CTA -->
                <div class="pt-4">
                    <button
                        class="w-full h-[52px] primary-gradient text-white font-headline font-bold rounded-2xl shadow-[0_8px_24px_rgba(171,53,0,0.15)] active:scale-95 transition-transform">
                        Daftar Sekarang
                    </button>
                </div>
                <!-- Footer Link -->
                <div class="text-center pt-4">
                    <p class="text-sm text-on-surface-variant">
                        Sudah punya akun? <span class="text-primary font-bold ml-1">Masuk</span>
                    </p>
                </div>
            </form>
        </div>
    </section>
@endsection