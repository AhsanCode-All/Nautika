@extends('layouts.publik')

@section('hero')
<section class="about-hero">
    <div class="container mx-auto px-6 py-16 text-center">
        <h1 class="mt-3 text-4xl font-bold text-white md:text-5xl">
            NAUTIKA
        </h1>

        <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed"
           style="color: #D3F1EA;">            
            Sistem informasi prediksi banjir rob di wilayah Jakarta Utara.
            Sistem ini dikembangkan sebagai bentuk pemanfaatan teknologi
            machine learning untuk mendukung penyediaan informasi
            kebencanaan.
        </p>
    </div>
</section>
@endsection

@section('content')
<section class="container mx-auto px-6 py-16">

    {{-- PENGENALAN NAUTIKA --}}
    <div class="mb-16 grid items-stretch gap-8 md:grid-cols-2">

        {{-- KIRI: KARTU PENGENALAN --}}
        <div class="about-intro relative flex flex-col justify-center overflow-hidden rounded-3xl p-8 text-white md:p-10">

            <div class="relative z-10">

                <h2 class="mt-5 max-w-lg text-3xl font-extrabold leading-tight">
                    Teknologi untuk memahami risiko wilayah pesisir
                </h2>

                <p class="mt-5 text-sm leading-7 md:text-base"
                style="color: #D3F1EA;">
                    NAUTIKA
                    merupakan sistem informasi prediksi banjir rob
                    di wilayah Jakarta Utara.
                </p>

                <p class="mt-4 text-sm leading-7 md:text-base"
                style="color: #D3F1EA;">
                    Dikembangkan dengan memanfaatkan machine learning
                    dan informasi geografis untuk membantu menyajikan
                    informasi potensi banjir rob secara lebih mudah dipahami.
                </p>

            </div>

            <div class="about-decoration"></div>
        </div>

        {{-- KANAN: VISUAL IDENTITAS NAUTIKA --}}
        <div class="about-visual relative flex min-h-[440px] flex-col
                    items-center justify-center overflow-hidden rounded-3xl p-8">

            {{-- LABEL ATAS --}}
            <div class="absolute left-7 top-7 z-20 flex items-center gap-2">
                <span class="about-status-dot"></span>
                <span class="text-xs font-bold tracking-widest"
                    style="color: #258C80;">
                    CAPSTONE PROJECT
                </span>
            </div>

            {{-- EFEK RADAR DAN ORBIT --}}
            <div class="about-tech-grid"></div>
            <div class="about-radar-sweep"></div>
            <div class="about-ring about-ring-one"></div>
            <div class="about-ring about-ring-two"></div>
            <div class="about-glow"></div>

            {{-- LOGO UTAMA --}}
            <div class="about-logo relative z-10 flex h-64 w-64
                        items-center justify-center rounded-full">

                <img
                    src="{{ asset('images/logo-rob.png') }}"
                    alt="Logo NAUTIKA"
                    class="h-56 w-56 object-contain"
                >

            </div>

            {{-- IDENTITAS --}}
            <div class="relative z-10 mt-5 text-center">
                <h3 class="text-2xl font-extrabold tracking-wider"
                    style="color: #0B3140;">
                    NAUTIKA
                </h3>
            </div>

            {{-- FLOATING BADGES --}}
            <div class="about-float about-float-one">
                <span class="text-lg font-extrabold">31</span>
                <span class="text-[10px] font-semibold">KELURAHAN</span>
            </div>

            <div class="about-float about-float-two">
                <icon name="brain-circuit" size="sm"/>
                <span>MACHINE LEARNING</span>
            </div>

            <div class="about-float about-float-three">
                <icon name="map-pin" size="sm"/>
                <span>JAKARTA UTARA</span>
            </div>

            {{-- DEKORASI TITIK --}}
            <span class="about-dot about-dot-one"></span>
            <span class="about-dot about-dot-two"></span>
            <span class="about-dot about-dot-three"></span>

        </div>

    </div>

    {{-- TIM PENGEMBANG --}}
    <div class="mx-auto max-w-5xl">

        <div class="mb-9 text-center">
            <h2 class="text-2xl font-bold"
                style="color: #0B3140;">
                Tim Pengembang
            </h2>
        </div>

        @php
            $developers = [
                [
                    'name' => 'Hafiz Achmad Zafar',
                    'avatar' => 'System Analyst',
                    'npm' => 'G1A024070',
                    'initial' => 'HZ',
                    'photo' => 'images/Hafiz.png',
                ],
                                [
                    'name' => 'Ahsan Nurfauzi',
                    'avatar' => 'Project Manager',
                    'npm' => 'G1A024002',
                    'initial' => 'AN',
                    'photo' => 'images/Ahsan.png',
                ],
                [
                    'name' => 'Nania Putri Pratami',
                    'avatar' => 'Lead Developer',
                    'npm' => 'G1A024080',
                    'initial' => 'NP',
                    'photo' => 'images/Nania.png',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3">

            @foreach ($developers as $developer)
                <div class="developer-card rounded-2xl border p-6 text-center">

                    {{-- FOTO / AVATAR --}}
                    <div class="mx-auto mb-5 flex h-36 w-36 items-center justify-center
                                overflow-hidden rounded-2xl"
                         style="background: #DDF1EC;">

                        @if ($developer['photo'])
                            <img
                                src="{{ asset($developer['photo']) }}"
                                alt="{{ $developer['name'] }}"
                                class="h-full w-full object-cover"
                            >
                        @else
                            <span class="text-4xl font-bold"
                                  style="color: #258C80;">
                                {{ $developer['initial'] }}
                            </span>
                        @endif

                    </div>

                    {{-- IDENTITAS --}}
                    <h3 class="text-base font-bold"
                        style="color: #0B3140;">
                        {{ $developer['name'] }}
                    </h3>

                    <span class="mt-2 inline-block rounded-full px-3 py-1
                                 text-xs font-semibold"
                          style="background: #DDF1EC; color: #258C80;">
                        {{ $developer['avatar'] }}
                    </span>

                    <p class="mt-3 text-sm text-gray-500">
                        {{ $developer['npm'] }}
                    </p>

                </div>
            @endforeach

        </div>
    </div>

</section>
@endsection

@push('head')
<style>
    .about-hero {
        background:
            linear-gradient(
                110deg,
                rgba(9, 38, 52, .97),
                rgba(15, 100, 100, .88),
                rgba(45, 212, 191, .52)
            ),
            url('/images/ombak-dashboard.jpeg');

        background-size: cover;
        background-position: center;
    }

    .about-intro {
        background: linear-gradient(
            110deg,
            #0B3140 0%,
            #087B75 58%,
            #0DAB94 100%
        );

        box-shadow: 0 12px 28px rgba(11, 49, 64, .10);
        position: relative;
        overflow: hidden;
    }

    .about-intro::after {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        right: -80px;
        bottom: -150px;
        background: rgba(255, 255, 255, .07);
        pointer-events: none;
    }

    .developer-card {
        background: #ffffff;
        border-color: #BFE0D8;
        box-shadow: 0 4px 16px rgba(11, 49, 64, .05);
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .developer-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 24px rgba(11, 49, 64, .10);
    }

    .about-visual {
        background:
            radial-gradient(
                circle at 50% 45%,
                rgba(255,255,255,.95) 0%,
                rgba(221,241,236,.7) 42%,
                transparent 75%
            ),
            linear-gradient(145deg, #EAF8F3, #DDF1EC, #C9EAE1);

        isolation: isolate;
    }

    .about-glow {
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: rgba(45, 212, 191, .20);
        filter: blur(55px);
        z-index: 0;
    }

    .about-logo {
        background: rgba(255,255,255,.88);
        border: 1px solid rgba(255,255,255,.9);
        box-shadow:
            0 15px 40px rgba(11,49,64,.12),
            0 0 0 12px rgba(255,255,255,.25);
    }

    /* ORBIT SYSTEM */
    .about-ring {
        position: absolute;
        top: 50%;
        left: 50%;
        border-radius: 50%;
        pointer-events: none;
        transform-origin: center;
    }

    /* ORBIT PERTAMA */
    .about-ring-one {
        width: 340px;
        height: 340px;
        border: 1px solid rgba(37, 140, 128, .35);
        animation: orbit-spin 12s linear infinite;
    }

    /* ORBIT KEDUA */
    .about-ring-two {
        width: 440px;
        height: 440px;
        border: 1px dashed rgba(37, 140, 128, .35);
        animation: orbit-spin 20s linear infinite reverse;
    }

    /* TITIK CAHAYA PADA ORBIT */
    .about-ring-one::before {
        content: "";
        position: absolute;
        top: 30px;
        left: 50%;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #0DAB94;
        box-shadow:
            0 0 8px #0DAB94,
            0 0 18px #0DAB94,
            0 0 30px rgba(13, 171, 148, .7);
    }

    .about-ring-two::before {
        content: "";
        position: absolute;
        bottom: 55px;
        right: 65px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #D5A63C;
        box-shadow:
            0 0 8px #D5A63C,
            0 0 20px rgba(213, 166, 60, .7);
    }

    /* ANIMASI PUTAR */
    @keyframes orbit-spin {
        from {
            transform: translate(-50%, -50%) rotate(0deg);
        }

        to {
            transform: translate(-50%, -50%) rotate(360deg);
        }
    }

    .about-tech-grid {
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;

        background-image:
            linear-gradient(rgba(37,140,128,.07) 1px, transparent 1px),
            linear-gradient(90deg, rgba(37,140,128,.07) 1px, transparent 1px);

        background-size: 30px 30px;

        mask-image: linear-gradient(
            to bottom,
            transparent,
            black 20%,
            black 80%,
            transparent
        );

        opacity: .65;
    }

    /* RADAR SWEEP */
    .about-radar-sweep {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 440px;
        height: 440px;
        z-index: 0;
        border-radius: 50%;
        pointer-events: none;

        background: conic-gradient(
            from 0deg,
            transparent 0deg,
            transparent 260deg,
            rgba(13,171,148,.02) 290deg,
            rgba(13,171,148,.13) 330deg,
            rgba(13,171,148,.30) 360deg
        );

        transform: translate(-50%, -50%);
        animation: radar-sweep 8s linear infinite;

        mask-image: radial-gradient(
            circle,
            transparent 0%,
            transparent 20%,
            black 45%,
            black 100%
        );
    }

    @keyframes radar-sweep {
        from {
            transform: translate(-50%, -50%) rotate(0deg);
        }

        to {
            transform: translate(-50%, -50%) rotate(360deg);
        }
    }

    /* GLOW PULSE */
    .about-glow {
        animation: glow-pulse 4s ease-in-out infinite;
    }

    @keyframes glow-pulse {
        0%, 100% {
            opacity: .45;
            transform: scale(.9);
        }

        50% {
            opacity: 1;
            transform: scale(1.2);
        }
    }

    @keyframes float-one {
        0%, 100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-9px);
        }
    }

    @keyframes float-two {
        0%, 100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(8px);
        }
    }

    @keyframes float-three {
        0%, 100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-7px);
        }
    }

    /* STATUS INDICATOR */
    .about-status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #0DAB94;
        box-shadow: 0 0 8px #0DAB94;
        animation: status-blink 1.8s ease-in-out infinite;
    }

    @keyframes status-blink {
        0%, 100% {
            opacity: 1;
            box-shadow: 0 0 8px #0DAB94;
        }

        50% {
            opacity: .4;
            box-shadow: 0 0 18px #0DAB94;
        }
    }

    /* AKSESIBILITAS */
    @media (prefers-reduced-motion: reduce) {
        .about-radar-sweep,
        .about-glow,
        .about-float-one,
        .about-float-two,
        .about-float-three,
        .about-status-dot {
            animation: none;
        }
    }

    .about-float {
        position: absolute;
        z-index: 20;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border: 1px solid rgba(255,255,255,.85);
        border-radius: 12px;
        background: rgba(255,255,255,.82);
        color: #0B3140;
        box-shadow: 0 8px 24px rgba(11,49,64,.09);
        backdrop-filter: blur(10px);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .04em;
    }

    .about-float-one {
        top: 23%;
        left: 5%;
        flex-direction: column;
        gap: 0;
        animation: float-one 5s ease-in-out infinite;
    }

    .about-float-two {
        top: 28%;
        right: 4%;
        animation: float-two 6s ease-in-out infinite;
    }

    .about-float-three {
        bottom: 17%;
        right: 5%;
        animation: float-three 5.5s ease-in-out infinite;
    }

    .about-dot {
        position: absolute;
        z-index: 1;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #0DAB94;
        box-shadow: 0 0 12px rgba(13,171,148,.5);
    }

    /* SATELLITE DOTS */
    .about-dot {
        position: absolute;
        z-index: 5;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #0DAB94;
        box-shadow:
            0 0 8px #0DAB94,
            0 0 18px rgba(13,171,148,.7);
    }

    /* TITIK PERTAMA */
    .about-dot-one {
        top: 20%;
        right: 25%;
        animation: satellite-one 5s ease-in-out infinite;
    }

    /* TITIK KEDUA */
    .about-dot-two {
        bottom: 25%;
        left: 15%;
        animation: satellite-two 6s ease-in-out infinite;
    }

    /* TITIK KETIGA */
    .about-dot-three {
        top: 55%;
        right: 10%;
        width: 6px;
        height: 6px;
        background: #D5A63C;
        box-shadow: 0 0 12px rgba(213,166,60,.8);
        animation: satellite-three 4s ease-in-out infinite;
    }

    @keyframes satellite-one {
        0%, 100% { transform: translate(0, 0); opacity: .6; }
        50% { transform: translate(-12px, 10px); opacity: 1; }
    }

    @keyframes satellite-two {
        0%, 100% { transform: translate(0, 0); opacity: .7; }
        50% { transform: translate(14px, -12px); opacity: 1; }
    }

    @keyframes satellite-three {
        0%, 100% { transform: translate(0, 0) scale(1); opacity: .5; }
        50% { transform: translate(-8px, -14px) scale(1.5); opacity: 1; }
    }

    @media (max-width: 640px) {
        .about-float-one {
            left: 2%;
        }

        .about-float-two {
            right: 2%;
        }

        .about-float-three {
            right: 2%;
            bottom: 12%;
        }

        .about-ring-two {
            width: 350px;
            height: 350px;
        }
    }


    @media (prefers-reduced-motion: reduce) {
        .developer-card {
            transition: none;
        }

        .developer-card:hover {
            transform: none;
        }

        .about-dot {
            animation: none;
        }
    }
</style>
@endpush