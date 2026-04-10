@extends('layouts.home')

@section('content')

    <!-- Greeting Section -->
    <section class="px-6 pt-8 pb-4">
        <h3 class="font-headline font-bold text-2xl text-on-secondary-fixed">Halo, Ihsan! 👋</h3>
        <p class="text-on-surface-variant text-sm mt-1">Mau makan apa hari ini?</p>
    </section>

    <!-- PROMO BANNER (Horizontal Scroll) -->
    <section class="mt-2">
        <div class="flex overflow-x-auto hide-scrollbar gap-4 px-6 snap-x">
            <!-- Card 1 -->
            <div class="snap-center min-w-[280px] h-36 signature-gradient rounded-2xl p-5 flex relative overflow-hidden">
                <div class="flex-1 flex flex-col justify-between z-10">
                    <div>
                        <h4 class="text-white font-headline font-extrabold text-xl leading-tight">Gratis Ongkir<br />hari
                            ini!</h4>
                        <p class="text-white/80 text-[10px] mt-1 font-semibold uppercase tracking-tighter">Berlaku s/d 23:59
                        </p>
                    </div>
                    <button class="bg-white text-primary font-bold text-[10px] px-3 py-1.5 rounded-full self-start">Klaim
                        Sekarang</button>
                </div>
                <div class="absolute -right-4 -bottom-4 w-32 h-32 opacity-20">
                    <img alt="" class="w-full h-full object-cover rounded-full"
                        data-alt="Close-up of a colorful healthy poke bowl with vibrant vegetables and fish, high-end food photography style"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBiqd7CWoYUaSk05Mt9uIf0gscn5wNDmCM9zk-QBWOtqPaBpSWMI9YO8IUqhD0dErw-VRJ7-Lnjle1Hv9vrbzTK2RkuDnM0qa0iWyH8NweJulK8hPzno4bnlWCOZN0LPxeHMgHaGLgRZETrTlYKXOmgn6C8GtAL9IX2S-c1YA6slUwhbqaKtm_6KGai9Tl-YyaHycGH4E0udP7IIWoitZyqAIGqBezMrHkeYdAQesvj-3vG0x0l1PiWubNPYEz8MxvFZ2jIbHGarsmJ" />
                </div>
            </div>
            <!-- Card 2 -->
            <div
                class="snap-center min-w-[280px] h-36 bg-linear-to-br from-tertiary to-tertiary-fixed-dim rounded-2xl p-5 flex relative overflow-hidden">
                <div class="flex-1 flex flex-col justify-between z-10">
                    <div>
                        <h4 class="text-white font-headline font-extrabold text-xl leading-tight">Promo Ramadan<br />20% off
                        </h4>
                        <p class="text-white/80 text-[10px] mt-1 font-semibold uppercase tracking-tighter">Menu Spesial
                            Berbuka</p>
                    </div>
                    <button class="bg-white text-tertiary font-bold text-[10px] px-3 py-1.5 rounded-full self-start">Lihat
                        Menu</button>
                </div>
                <div class="absolute -right-4 -bottom-4 w-32 h-32 opacity-20">
                    <img alt="" class="w-full h-full object-cover rounded-full"
                        data-alt="Traditional Indonesian festive food arrangement with rich textures and warm ambient lighting"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAXyX_VcAXzq-rDwa-pRkFIijWHiYvu7tGqdRkDUchD69I1GK1rVaUQKOnNO5GeSRrqhFRlg7hkW_BWBtMe_i8u2xil2QEP85TJcSu0kJfEFcl0OeJAntfgL6qnmTZ17v4jgTvSOURo23Ccy7LPFFF9TuhP2cw70XZ4zHfuDLTMwYAPLNumTGED0ESefineqHjoy43d5vAOYkxoakFGdHQqvfXoXgMNwfs7BJM5g6p62NGbJ_Le-_y4W6ag28bgwWuuyicnpuLegUiw" />
                </div>
            </div>
            <!-- Card 3 -->
            <div
                class="snap-center min-w-[280px] h-36 bg-linear-to-br from-tertiary to-tertiary-fixed-dim rounded-2xl p-5 flex relative overflow-hidden">
                <div class="flex-1 flex flex-col justify-between z-10">
                    <div>
                        <h4 class="text-white font-headline font-extrabold text-xl leading-tight">Promo Ramadan<br />20% off
                        </h4>
                        <p class="text-white/80 text-[10px] mt-1 font-semibold uppercase tracking-tighter">Menu Spesial
                            Berbuka</p>
                    </div>
                    <button class="bg-white text-tertiary font-bold text-[10px] px-3 py-1.5 rounded-full self-start">Lihat
                        Menu</button>
                </div>
                <div class="absolute -right-4 -bottom-4 w-32 h-32 opacity-20">
                    <img alt="" class="w-full h-full object-cover rounded-full"
                        data-alt="Traditional Indonesian festive food arrangement with rich textures and warm ambient lighting"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAXyX_VcAXzq-rDwa-pRkFIijWHiYvu7tGqdRkDUchD69I1GK1rVaUQKOnNO5GeSRrqhFRlg7hkW_BWBtMe_i8u2xil2QEP85TJcSu0kJfEFcl0OeJAntfgL6qnmTZ17v4jgTvSOURo23Ccy7LPFFF9TuhP2cw70XZ4zHfuDLTMwYAPLNumTGED0ESefineqHjoy43d5vAOYkxoakFGdHQqvfXoXgMNwfs7BJM5g6p62NGbJ_Le-_y4W6ag28bgwWuuyicnpuLegUiw" />
                </div>
            </div>
            <!-- Card 4 -->
            <div
                class="snap-center min-w-[280px] h-36 bg-linear-to-br from-tertiary to-tertiary-fixed-dim rounded-2xl p-5 flex relative overflow-hidden">
                <div class="flex-1 flex flex-col justify-between z-10">
                    <div>
                        <h4 class="text-white font-headline font-extrabold text-xl leading-tight">Promo Ramadan<br />20% off
                        </h4>
                        <p class="text-white/80 text-[10px] mt-1 font-semibold uppercase tracking-tighter">Menu Spesial
                            Berbuka</p>
                    </div>
                    <button class="bg-white text-tertiary font-bold text-[10px] px-3 py-1.5 rounded-full self-start">Lihat
                        Menu</button>
                </div>
                <div class="absolute -right-4 -bottom-4 w-32 h-32 opacity-20">
                    <img alt="" class="w-full h-full object-cover rounded-full"
                        data-alt="Traditional Indonesian festive food arrangement with rich textures and warm ambient lighting"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAXyX_VcAXzq-rDwa-pRkFIijWHiYvu7tGqdRkDUchD69I1GK1rVaUQKOnNO5GeSRrqhFRlg7hkW_BWBtMe_i8u2xil2QEP85TJcSu0kJfEFcl0OeJAntfgL6qnmTZ17v4jgTvSOURo23Ccy7LPFFF9TuhP2cw70XZ4zHfuDLTMwYAPLNumTGED0ESefineqHjoy43d5vAOYkxoakFGdHQqvfXoXgMNwfs7BJM5g6p62NGbJ_Le-_y4W6ag28bgwWuuyicnpuLegUiw" />
                </div>
            </div>
        </div>
        <div class="flex justify-center gap-1.5 mt-4">
            <div class="w-4 h-1.5 bg-primary rounded-full"></div>
            <div class="w-1.5 h-1.5 bg-outline-variant rounded-full"></div>
            <div class="w-1.5 h-1.5 bg-outline-variant rounded-full"></div>
        </div>
    </section>

    <!-- CATEGORY FILTER -->
    <section class="mt-8">
        <div class="flex overflow-x-auto hide-scrollbar gap-3 px-6">
            <button class="bg-primary text-white px-6 py-2 rounded-full text-sm font-bold whitespace-nowrap">Semua</button>
            <button
                class="bg-surface-container text-on-surface-variant px-5 py-2 rounded-full text-sm font-medium whitespace-nowrap">🍚
                Nasi</button>
            <button
                class="bg-surface-container text-on-surface-variant px-5 py-2 rounded-full text-sm font-medium whitespace-nowrap">🍜
                Mie &amp; Bakso</button>
            <button
                class="bg-surface-container text-on-surface-variant px-5 py-2 rounded-full text-sm font-medium whitespace-nowrap">🍗
                Ayam</button>
            <button
                class="bg-surface-container text-on-surface-variant px-5 py-2 rounded-full text-sm font-medium whitespace-nowrap">🥤
                Minuman</button>
            <button
                class="bg-surface-container text-on-surface-variant px-5 py-2 rounded-full text-sm font-medium whitespace-nowrap">🍿
                Snack</button>
        </div>
    </section>

    <!-- KANTIN SECTION -->
    <section class="mt-10 px-6">
        <div class="flex justify-between items-end mb-5">
            <h2 class="font-headline font-bold text-lg text-on-secondary-fixed">Kantin Buka Sekarang</h2>
            <a class="text-primary font-bold text-sm" href="#">Lihat Semua</a>
        </div>
        <div class="grid grid-cols-4 gap-4">
            <!-- Canteen Card 1 -->
            <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(0,0,0,0.04)] group">
                <div class="relative h-40">
                    <img alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        data-alt="Interior of a modern well-lit university cafeteria with wooden tables and clean design"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuA0mO8xdmZJ-w014-C0SeHZGqt0_1ulNCgIb8X_XHd-0KI-9ScTUjP0CJDUbRPr9sW-XFqXuruP2Gr-y1TFI7-UL_RyW_pEnHcHac3MNqBdwsskmGBUtU8l_Nb8oOrpodO3TtxwEXGSlMCqC8EPgJEKLWnQqHIJzSqCk4JLE6Bm6WUKYaRi1TerX2T99vplJ1wv_KvfQrdBF_CTGRnmmbbMeEwbj653VDVgCxL69UU0U0fz0zK1Fdn2NYjr13_vD3TE6Rkyb1UuWxqE" />
                    <div
                        class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full flex items-center gap-1">
                        <span class="material-symbols-outlined text-yellow-500 text-sm"
                            style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="text-xs font-bold">4.8</span>
                    </div>
                    <div class="absolute bottom-3 left-3 flex gap-1.5">
                        <span
                            class="bg-emerald-500 text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-tighter">Buka</span>
                    </div>
                </div>
                <div class="p-4">
                    <div class="flex justify-between items-start">
                        <h3 class="font-headline font-bold text-base text-on-secondary-fixed">Kantin Teknik - Bu Endang</h3>
                        <span class="text-[10px] font-medium text-on-surface-variant">07:00 - 17:00</span>
                    </div>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-on-surface-variant text-[11px] font-medium">~15 mnt</span>
                        <span class="text-on-surface-variant/40">•</span>
                        <span class="text-on-surface-variant text-[11px] font-medium">Rp 2.000</span>
                    </div>
                    <div class="flex gap-2 mt-3">
                        <span
                            class="text-[10px] font-semibold text-primary px-2 py-0.5 bg-primary/5 rounded-md">#Nasi</span>
                        <span
                            class="text-[10px] font-semibold text-primary px-2 py-0.5 bg-primary/5 rounded-md">#Ayam</span>
                        <span
                            class="text-[10px] font-semibold text-primary px-2 py-0.5 bg-primary/5 rounded-md">#Minuman</span>
                    </div>
                </div>
            </div>
            <!-- Canteen Card 2 -->
            <div
                class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-[0_4px_20px_rgba(0,0,0,0.04)] group opacity-90">
                <div class="relative h-40">
                    <img alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        data-alt="An array of delicious Indonesian food platters on a rustic wooden table with moody lighting"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAQAc--16It5NIxnw9KbpovxUsilqk0LDI41xN7-6HDWH9N3bRQ2o0WPo7q1qChoXsnpe3JzNmtL_3QLOgvV4Plc86hXGbggOjLbko0Jh6P_tbwWzDMzQ0MTvpLfbqm7K8f1VJYg4Fic5ZFhdMIdTbACHIdLsx2-l8UTxFe6FhOaDP1yYyRJ52ycvoUcs7KaG-bwWOt-LWZqegI1iM2XDmtWH1fUbrz1Jz8t6ToCKC89OWjTEClH3y3Lr3bq3tXWCs0lxmOXBebt-s1" />
                    <div
                        class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full flex items-center gap-1">
                        <span class="material-symbols-outlined text-yellow-500 text-sm"
                            style="font-variation-settings: 'FILL' 1;">star</span>
                        <span class="text-xs font-bold">4.7</span>
                    </div>
                </div>
                <div class="p-4">
                    <div class="flex justify-between items-start">
                        <h3 class="font-headline font-bold text-base text-on-secondary-fixed">Warteg Kharisma Bahari</h3>
                        <span class="text-[10px] font-medium text-on-surface-variant">24 Jam</span>
                    </div>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-on-surface-variant text-[11px] font-medium">~10 mnt</span>
                        <span class="text-on-surface-variant/40">•</span>
                        <span class="text-on-surface-variant text-[11px] font-medium">Rp 1.000</span>
                    </div>
                    <div class="flex gap-2 mt-3">
                        <span
                            class="text-[10px] font-semibold text-primary px-2 py-0.5 bg-primary/5 rounded-md">#Murah</span>
                        <span
                            class="text-[10px] font-semibold text-primary px-2 py-0.5 bg-primary/5 rounded-md">#Lengkap</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- POPULAR MENU SECTION -->
    <section class="mt-10 mb-10">
        <div class="px-6 flex justify-between items-end mb-5">
            <h2 class="font-headline font-bold text-lg text-on-secondary-fixed">Menu Terlaris</h2>
        </div>
        <div class="flex overflow-x-auto hide-scrollbar gap-4 px-6 snap-x">
            <!-- Menu Item 1 -->
            <div
                class="snap-center min-w-[160px] bg-surface-container-lowest rounded-2xl p-3 shadow-sm border border-outline-variant/10">
                <div class="h-28 w-full rounded-xl overflow-hidden mb-3">
                    <img alt="" class="w-full h-full object-cover"
                        data-alt="Crispy golden Indonesian fried chicken served on a banana leaf with spicy sambal, macro photography"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuA5dNDJw5hvqpYNN1zweoVN-aejo_6YTZ8p0NpLXoQ0LynQM8enANMEOLiGgYZlvkvw9Qet1h3UulGUIvFjZz4K4MOYYxp1QYwgJ6LUzzIf01buQfpISU80JwxpNxrJRB3HL9wab2YfeTLLZkxow61byr73Nmcgt1OGHaHEhAbuWnuDZwnLQeE8c_Ti1HjHfX5KlXmgT7ozbl2YAAhk6QMHsp-kx2JtPoofIu4jlUb7RUnBAPCL5wQcFzDGYxZsO_Sly7aDZYWIfe13" />
                </div>
                <h4 class="font-headline font-bold text-sm text-on-secondary-fixed line-clamp-1">Ayam Penyet Crispy</h4>
                <p class="text-[10px] text-on-surface-variant mb-3">Kantin Teknik</p>
                <div class="flex justify-between items-center">
                    <span class="font-bold text-primary text-sm">Rp 18.000</span>
                    <button
                        class="bg-primary-container text-white w-7 h-7 rounded-lg flex items-center justify-center active:scale-90 transition-transform">
                        <span class="material-symbols-outlined text-sm">add</span>
                    </button>
                </div>
            </div>
            <!-- Menu Item 2 -->
            <div
                class="snap-center min-w-[160px] bg-surface-container-lowest rounded-2xl p-3 shadow-sm border border-outline-variant/10">
                <div class="h-28 w-full rounded-xl overflow-hidden mb-3">
                    <img alt="" class="w-full h-full object-cover"
                        data-alt="Refreshing Thai tea with layers of milk and orange tea in a plastic cup with condensation beads"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCcFfX35Ikh8b2_Re5_7VfpDG3jxgrhaIlOjjdmMvFvHYtiJYw2pJW_aeffePg7sGdD5q9q5KpI8gjoQTBqf_U9pdf4iMfb3eyQnhxDhDRu7OpNmjM73WRfl8Hi-5bPASCO3i5apqkuGdICJneoIYDGiakgbQcZCNwmPQytTf2LQ_rPjBxqbyMsDYQGG2Iq2S7tMwh_zHTqrRn8j46ac6Qb5SCTeZ5H0tyS6a9W_GQzExUQIXiHEja1SdYnWvGOZG6WaE4SUtpboPja" />
                </div>
                <h4 class="font-headline font-bold text-sm text-on-secondary-fixed line-clamp-1">Thai Tea Signature</h4>
                <p class="text-[10px] text-on-surface-variant mb-3">Kantin MIPA</p>
                <div class="flex justify-between items-center">
                    <span class="font-bold text-primary text-sm">Rp 10.000</span>
                    <button
                        class="bg-primary-container text-white w-7 h-7 rounded-lg flex items-center justify-center active:scale-90 transition-transform">
                        <span class="material-symbols-outlined text-sm">add</span>
                    </button>
                </div>
            </div>
            <!-- Menu Item 3 -->
            <div
                class="snap-center min-w-[160px] bg-surface-container-lowest rounded-2xl p-3 shadow-sm border border-outline-variant/10">
                <div class="h-28 w-full rounded-xl overflow-hidden mb-3">
                    <img alt="" class="w-full h-full object-cover"
                        data-alt="Hot steaming bowl of bakso meatball soup with noodles and bok choy, rich broth"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuD8ASEzrO4q3q7cMcewZSRq6va6b7ph9Mm_ODnWNwETNyo-fJUT_yUdpAca7wpGxYoK0-spngZh_dH25ODRwCj-wWOZkzrGZmShAZagVCvWGpiX997C_tctCKYOCB9K2kNElbjeAm1nfriYLinGzoVUD4Gt9dksJcujFuKmWedsHn4VlkQYlQ4-pUVn3i-ilWUWb-4QQ7IJROLeteC0U9-hxkeVhrOiN6Nkr1DJhWvSgch1-U8mlb7k3KjPUO7EvbCJRKbs8392pbZn" />
                </div>
                <h4 class="font-headline font-bold text-sm text-on-secondary-fixed line-clamp-1">Bakso Urat Spesial</h4>
                <p class="text-[10px] text-on-surface-variant mb-3">Bakso Pak De</p>
                <div class="flex justify-between items-center">
                    <span class="font-bold text-primary text-sm">Rp 15.000</span>
                    <button
                        class="bg-primary-container text-white w-7 h-7 rounded-lg flex items-center justify-center active:scale-90 transition-transform">
                        <span class="material-symbols-outlined text-sm">add</span>
                    </button>
                </div>
            </div>
        </div>
    </section>
@endsection