{{-- resources/views/investment/guide.blade.php --}}
@extends('layouts.app')

@section('title', 'ENI Philippines – Exclusive Co-Partnership Program')

@section('content')
<style>
    :root {
        --eni-yellow: #FFCD00;
        --eni-dark: #0B2241;
        --eni-charcoal: #121417;
    }
    .eni-corp { background: #000; color: #e5e7eb; font-family: 'Inter', system-ui, sans-serif; }
    .text-eni-yellow { color: var(--eni-yellow); }
    .bg-eni-yellow { background: var(--eni-yellow); }
    .bg-eni-dark { background: var(--eni-dark); }
    .section-pad { padding: 120px 0; }
    @media (max-width: 768px) { .section-pad { padding: 80px 0; } }

    .hero-video {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.4;
    }
    .glass { background: rgba(255,255,255,0.06); -webkit-backdrop-filter: blur(20px); backdrop-filter: blur(20px); border: 1px solid rgba(255,205,0,0.2); }
    .badge-pill { background: rgba(255,205,0,0.15); border: 1px solid var(--eni-yellow); color: var(--eni-yellow); }
    .countdown { font-variant-numeric: tabular-nums; }
    .sticky-cta {
        position: fixed; bottom: 0; left: 0; right: 0; z-index: 50;
        background: linear-gradient(to top, #000 0%, transparent 100%);
        padding-bottom: 20px; pointer-events: none;
    }
    .sticky-cta > div { pointer-events: auto; }
</style>

{{-- Full-screen Hero with Video Background --}}
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <video class="hero-video" autoplay muted loop playsinline poster="{{ asset('images/eni-hero-fallback.jpg') }}">
        <source src="{{ asset('videos/eni-corporate.mp4') }}" type="video/mp4">
        <source src="{{ asset('videos/eni-corporate.webm') }}" type="video/webm">
    </video>

    <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-black/50 to-black"></div>

    <div class="relative z-10 text-center px-6 max-w-5xl mx-auto">
        <h1 class="text-5xl md:text-7xl font-black tracking-tight mb-6">
            <span class="text-eni-yellow">ENI PHILIPPINES</span><br>
            <span class="text-eni-yellow">CO-PARTNERSHIP PROGRAM</span>
        </h1>
        <p class="text-xl md:text-2xl text-gray-300 mb-10 max-w-3xl mx-auto leading-relaxed">
            An exclusive, limited-seat partnership initiative offering Filipinos institutional-grade access
            to profit-sharing from ENI’s global energy operations.
        </p>
        <div class="flex flex-col sm:flex-row gap-6 justify-center">
            <a href="#program" class="inline-block bg-eni-yellow text-black font-bold text-lg px-12 py-5 rounded-full hover:bg-yellow-400 transition-all shadow-xl">
                Explore the Program
            </a>
            <a href="{{ route('register') }}" class="inline-block border-2 border-eni-yellow text-eni-yellow font-bold text-lg px-12 py-5 rounded-full hover:bg-eni-yellow hover:text-black transition-all">
                Secure Your Seat
            </a>
        </div>
    </div>

    <div class="absolute bottom-10 left-1/2 -translate-x-1/2">
        <div class="w-8 h-14 border-2 border-eni-yellow rounded-full flex justify-center">
            <div class="w-1 h-4 bg-eni-yellow rounded-full mt-3 animate-bounce"></div>
        </div>
    </div>
</section>

<div class="eni-corp">

{{-- 01–07 Institutional Sections --}}
<section id="program" class="section-pad bg-gradient-to-b from-black to-gray-950">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="text-4xl md:text-6xl font-black mb-16">
            Institutional-Grade Partnership<br>
            <span class="text-eni-yellow">Now Open to Filipinos</span>
        </h2>

        <div class="grid lg:grid-cols-2 gap-16 items-center mb-20">
            <div class="space-y-8 text-left">
                <div class="flex items-start gap-6">
                    <div class="text-6xl font-black text-eni-yellow">01</div>
                    <div>
                        <h3 class="text-2xl font-bold mb-3">Who is ENI?</h3>
                        <p class="text-gray-300 leading-relaxed">
                            One of Europe’s largest integrated energy companies with 70+ years of global operations in exploration, production, refining, and renewables.
                            <br><br>
                            SEC-registered Philippine subsidiary: <strong>ENI Tradelink Enterprise Inc.</strong> (June 17, 2025)
                        </p>
                    </div>
                </div>
            </div>

            <div class="glass rounded-3xl p-10 border">
                <h3 class="text-2xl font-bold text-eni-yellow mb-8">02 — The Co-Partnership Program</h3>
                <ul class="space-y-5 text-lg">
                    <li class="flex items-center gap-4"><span class="text-eni-yellow text-2xl">Check</span> Only 1,500 seats nationwide</li>
                    <li class="flex items-center gap-4"><span class="text-eni-yellow text-2xl">Check</span> Direct profit-sharing from ENI operations</li>
                    <li class="flex items-center gap-4"><span class="text-eni-yellow text-2xl">Check</span> Backed by SEC-registered Philippine corporation</li>
                    <li class="flex items-center gap-4"><span class="text-eni-yellow text-2xl">Check</span> Earnings derived from operations — not recruitment</li>
                </ul>
            </div>
        </div>

        {{-- Minimum Investment Banner --}}
        <div class="max-w-4xl mx-auto bg-gradient-to-r from-eni-yellow to-yellow-400 rounded-3xl p-12 text-center shadow-2xl">
            <p class="text-black font-light uppercase tracking-widest mb-2">Minimum Capital Requirement</p>
            <p class="text-6xl md:text-8xl font-black text-black mb-4">₱11,600</p>
            <p class="text-black text-xl font-medium">Entry-level access to the same institutional program</p>
        </div>
    </div>
</section>

{{-- Trust & Differentiation --}}
<section class="section-pad bg-black">
    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-3 gap-12 text-center">
        <div class="glass rounded-2xl p-10">
            <div class="text-6xl mb-6">Shield</div>
            <h4 class="text-2xl font-bold text-eni-yellow mb-4">Limited Membership Model</h4>
            <p class="text-gray-400">1,500 seats only — ensures long-term sustainability and fair profit distribution.</p>
        </div>
        <div class="glass rounded-2xl p-10">
            <div class="text-6xl mb-6">Lock</div>
            <h4 class="text-2xl font-bold text-eni-yellow mb-4">Not Recruitment-Based</h4>
            <p class="text-gray-400">Profits come exclusively from ENI’s global operations — not from new member inflows.</p>
        </div>
        <div class="glass rounded-2xl p-10">
            <div class="text-6xl mb-6"><i class="fas fa-handshake"></i></div>
            <h4 class="text-2xl font-bold text-eni-yellow mb-4">Institutional Access</h4>
            <p class="text-gray-400">A rare opportunity typically reserved for sovereign funds and large institutions.</p>
        </div>
    </div>
</section>

{{-- Final CTA + Sticky Bar --}}
<section class="section-pad bg-gradient-to-t from-black to-gray-950 text-center">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-5xl md:text-6xl font-black mb-10">
            Secure One of the Remaining Seats
        </h2>
        <p class="text-xl text-gray-300 mb-12 max-w-2xl mx-auto">
            This program will not be offered again at this entry level once capacity is reached.
        </p>
        <a href="{{ route('register') }}"
           class="inline-block bg-eni-yellow text-black font-bold text-2xl px-16 py-6 rounded-full hover:bg-yellow-400 transition-all shadow-2xl transform hover:scale-105">
            RESERVE MY SEAT NOW
        </a>
    </div>
</section>

{{-- Mobile Sticky CTA --}}
<div class="sticky-cta">
    <div class="max-w-md mx-auto bg-black/90 backdrop-blur-xl border-t border-eni-yellow/30 px-6 py-5 text-center">
        <div class="countdown text-eni-yellow text-3xl font-bold" id="seats-left">1,482</div>
        <div class="text-gray-400 text-sm mb-3">of 1,500 seats remaining</div>
        <a href="{{ route('register') }}" class="inline-block bg-eni-yellow text-black font-bold px-10 py-3 rounded-full text-lg">
            Reserve Seat
        </a>
    </div>
</div>

</div>
@endsection

@push('scripts')
<script>
    // Optional: real-time seat counter (connect to your DB later)
    document.getElementById('seats-left').textContent =
        {{ \App\Models\Investment::distinct('user_id')->count('user_id') >= 1500 ? 0 : 1500 - \App\Models\Investment::distinct('user_id')->count('user_id') }};
</script>
@endpush
