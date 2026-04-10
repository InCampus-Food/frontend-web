@extends('layouts.app')

@section('slot')
    <section class="relative bg-white rounded-t-4xl px-6 pt-8 pb-12 min-h-screen flex items-center">
        <div class="w-1/3 mx-auto">
            <!-- Header Text -->
            <div class="mb-8">
                <h2 class="text-on-secondary-fixed text-2xl font-bold font-jakarta mb-1">Selamat Datang! </h2>
                <p class="text-slate-500 text-sm font-body">Masuk ke akun inCampus kamu</p>
            </div>
            <!-- Login Form -->
            <form class="space-y-6">
                <!-- Email Field with Validation Error Example -->
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-on-secondary-fixed/80 px-1 font-jakarta">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-slate-400 text-[20px]">mail</span>
                        </div>
                        <input
                            class="w-full h-14 pl-12 pr-4 bg-surface-container-low border-2 border-error/50 rounded-2xl text-on-surface focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary-container/20 transition-all font-body text-sm placeholder:text-slate-400"
                            placeholder="contoh@student.univ.ac.id" type="email" value="invalidemail@gmail.com" />
                    </div>
                    <p class="text-error text-xs px-1 mt-1 font-medium">Format email tidak valid</p>
                </div>
                <!-- Password Field -->
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-on-secondary-fixed/80 px-1 font-jakarta">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-slate-400 text-[20px]">lock</span>
                        </div>
                        <input
                            class="w-full h-14 pl-12 pr-12 bg-surface-container-low border-2 border-outline-variant/15 rounded-2xl text-on-surface focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary-container/20 transition-all font-body text-sm placeholder:text-slate-400"
                            placeholder="Masukkan password" type="password" />
                        <button
                            class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-primary transition-colors"
                            type="button">
                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                        </button>
                    </div>
                    <div class="flex justify-end">
                        <a class="text-primary font-bold text-sm hover:underline font-jakarta" href="#">Lupa Password?</a>
                    </div>
                </div>
                <!-- Action Button -->
                <button
                    class="signature-gradient w-full h-[52px] rounded-2xl text-white font-bold text-base shadow-[0_8px_24px_rgba(171,53,0,0.15)] active:scale-[0.98] transition-transform duration-150 mt-2 font-jakarta"
                    type="submit">
                    Masuk
                </button>
                <!-- Divider -->
                <div class="relative flex py-2 items-center">
                    <div class="grow border-t border-slate-200"></div>
                    <span
                        class="shrink mx-4 text-slate-400 text-xs font-medium uppercase tracking-widest font-body">atau</span>
                    <div class="grow border-t border-slate-200"></div>
                </div>
                <!-- Google Sign In -->
                <button
                    class="w-full h-14 bg-white border border-slate-200 rounded-2xl flex items-center justify-center gap-3 active:bg-slate-50 active:scale-[0.98] transition-all duration-150"
                    type="button">
                    <img alt="Google Logo" class="w-5 h-5"
                        data-alt="Official Google G logo with clean white background for authentication button"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBTTaUkpaZ3ibr987uMPk03G8knL8pIjyPtBWSX7ZZWSv5gvEz9ld31x-S1uWTqGqT1AxOIAuXKqIOUaG0V_Fv2DeMJj3SftVSrIRahEVSWw-1iZTs7xvlyo035eizENvo6wrVb2PknV6hLnJVMGsxMzjYMFYVba1x_MxXk06cy50hfJN-6dYrjS5nFBmRjpJMvJYnJp-LLFisUcycHD0ly4Jum72z9y18EcOgW3Lju9I7YVGE-fVGhm7WFRA-60nYNJvD7hO8dSKwz" />
                    <span class="text-on-secondary-fixed font-semibold text-sm font-jakarta">Masuk dengan Google</span>
                </button>
            </form>
            <!-- Footer -->
            <div class="mt-8 text-center pb-4">
                <p class="text-slate-500 text-sm font-body">
                    Belum punya akun?
                    <a class="text-primary font-bold hover:underline font-jakarta ml-1" href="#">Daftar Sekarang</a>
                </p>
            </div>
        </div>
    </section>

@endsection