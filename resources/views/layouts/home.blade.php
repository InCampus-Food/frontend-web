@extends('layouts.app')

@section('slot')
    <header class="bg-primary-container pt-12 pb-8 px-6 rounded-b-[40px] shadow-lg relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16 blur-2xl"></div>
        <div class="flex justify-between items-start relative z-10">
            <div class="flex flex-col">
                <span class="text-[10px] font-semibold text-white/80 uppercase tracking-wider">Antar ke 📍</span>
                <div class="flex items-center gap-1">
                    <span class="text-white font-headline font-bold text-base">Gedung A - Ruang 201</span>
                    <span class="material-symbols-outlined text-white text-lg">expand_more</span>
                </div>
            </div>
            <div class="relative w-10 h-10 flex items-center justify-center bg-white/20 rounded-full backdrop-blur-md">
                <span class="material-symbols-outlined text-white" data-icon="notifications">notifications</span>
                <div class="absolute top-2 right-2 w-2.5 h-2.5 bg-white border-2 border-primary-container rounded-full">
                </div>
            </div>
        </div>
        <!-- Search Bar -->
        <div class="mt-6 relative z-10">
            <div class="flex items-center bg-surface-container-lowest h-12 px-4 rounded-xl shadow-sm">
                <span class="material-symbols-outlined text-on-surface-variant mr-3" data-icon="search">search</span>
                <input
                    class="bg-transparent border-none focus:ring-0 text-sm font-medium w-full placeholder:text-on-surface-variant/60"
                    placeholder="Cari menu atau kantin..." type="text" />
            </div>
        </div>
    </header>

    <main class="">
        @yield('content')
    </main>
@endsection