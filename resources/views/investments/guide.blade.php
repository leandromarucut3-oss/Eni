{{-- resources/views/investment/guide.blade.php --}}
@extends('layouts.app')

@section('title', 'ENI Philippines - Official Program Presentation')

@section('content')
<div class="min-h-screen bg-black text-white overflow-x-hidden">

    <!-- Hero Header -->
    <header class="relative bg-gradient-to-b from-blue-900 via-black to-black pt-20 pb-32">
        <div class="absolute inset-0 bg-[url('../images/eni-hero-bg.jpg')] opacity-30 bg-cover bg-center"></div>
        <div class="relative text-center">
            <h1 class="text-5xl md:text-7xl font-bold text-eni-yellow drop-shadow-2xl">
                ENI PHILIPPINES
            </h1>
            <h2 class="text-4xl md:text-6xl font-bold mt-4 tracking-wider">
                OFFICIAL COMPANY PROGRAM PRESENTATION
            </h2>
            <p class="text-xl md:text-2xl mt-6 text-gray-300 italic">
                A Gateway to Long-Term, Sustainable Profit-Sharing in the Energy Industry
            </p>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-6 py-16 space-y-20">

        <!-- Welcome Section -->
        <section class="text-center">
            <h2 class="text-4xl font-bold flex items-center justify-center gap-4">
                <span class="text-red-600">Welcome</span> WELCOME TO ENI PHILIPPINES
                <span class="text-blue-600">Welcome</span>
            </h2>
            <p class="text-lg mt-6 max-w-4xl mx-auto leading-relaxed text-gray-300">
                Welcome to the ENI Co-Partnership Program presentation. This program offers several capital packages—such as the Capital Prime Package—where members earn daily profit shares through ENI’s structured distribution model.
                <br><br>
                Learn how the system works, how earnings are generated, and why many Filipinos consider ENI their next significant financial move.
            </p>
            <img src="{{ asset('images/eni-logo-yellow.png') }}" alt="ENI Logo" class="w-32 mx-auto mt-8">
        </section>

        <div class="grid lg:grid-cols-2 gap-12 items-start">

            <!-- 01 Who is ENI? -->
            <section class="bg-gradient-to-br from-gray-900 to-black border border-eni-yellow/30 rounded-2xl p-8 shadow-2xl">
                <h3 class="text-3xl font-bold text-eni-yellow mb-6">01 — WHO IS ENI?</h3>
                <ul class="space-y-4 text-lg text-gray-200">
                    <li>One of Italy’s most respected energy companies</li>
                    <li>Global operations in exploration, distribution, and infrastructure</li>
                    <li>Expanded to the Philippines via ENI Tradelink Enterprise Inc.</li>
                    <li>SEC-registered on June 17, 2025</li>
                    <li>Provides rare early-access partnership opportunities to Filipinos</li>
                </ul>
                <p class="mt-6 text-gray-400 italic">
                    This structure promotes long-term sustainability and shields partners from common investment risks.
                </p>
            </section>

            <!-- 02 What is the Program? -->
            <section class="bg-gradient-to-bl from-gray-900 to-black border border-green-500/30 rounded-2xl p-8 shadow-2xl">
                <h3 class="text-3xl font-bold text-eni-yellow mb-6">02 — WHAT IS THE ENI PARTNERSHIP PROGRAM?</h3>
                <p class="text-lg text-gray-300 mb-6">
                    The ENI Co-Partnership Program is a limited-seat investment initiative designed for early partners during ENI’s Philippine expansion.
                </p>
                <ul class="space-y-3 text-lg">
                    <li class="flex items-center gap-3"><span class="text-green-400">Check</span> Only 1,500 seats nationwide</li>
                    <li class="flex items-center gap-3"><span class="text-green-400">Check</span> Profit-sharing from real ENI operations</li>
                    <li class="flex items-center gap-3"><span class="text-green-400">Check</span> Backed by SEC-registered ENI Tradelink Enterprise Inc.</li>
                    <li class="flex items-center gap-3"><span class="text-green-400">Check</span> Earnings come from operations, not recruitment</li>
                    <li class="flex items-center gap-3"><span class="text-green-400">Check</span> Built for stability, sustainability, and transparency</li>
                </ul>
            </section>
        </div>

        <!-- Minimum Investment Banner -->
        <div class="bg-gradient-to-r from-yellow-600 via-yellow-500 to-amber-600 rounded-3xl p-10 text-center shadow-2xl border-8 border-amber-700">
            <h3 class="text-4xl md:text-6xl font-black uppercase">Minimum Investment to Join:</h3>
            <p class="text-6xl md:text-8xl font-bold mt-4">₱11,600 ONLY</p>
            <ul class="mt-6 text-xl md:text-2xl space-y-3 font-medium">
                <li>• Entry-level access to the ENI Partnership Program</li>
                <li>• Designed for first-time and cautious investors</li>
                <li>• Same legitimacy, same system, same benefits—at the lowest possible starting point</li>
            </ul>
            <p class="mt-8 text-2xl font-bold text-amber-100">Secure your slot while seats are available.</p>
        </div>

        <div class="grid lg:grid-cols-2 gap-12">

            <!-- 03 Why Only 1,500 Members? -->
            <section class="bg-gray-900 border border-gray-600 rounded-2xl p-8">
                <h3 class="text-3xl font-bold text-eni-yellow mb-6">03 — WHY ONLY 1,500 MEMBERS?</h3>
                <p class="text-lg text-gray-300 mb-6">ENI controls membership volume to maintain a stable financial ecosystem.</p>
                <ul class="space-y-4 text-lg">
                    <li>Check Consistent daily profit-sharing</li>
                    <li>Check Protects long-term sustainability</li>
                    <li>Check Ensures fair distribution of earnings</li>
                    <li>Check Maintains operational integrity</li>
                </ul>
                <p class="mt-6 text-gray-400">
                    This confirms ENI is <strong>not a pyramiding scheme</strong> because profits do not depend on new investor inflows.
                </p>
            </section>

            <!-- 04 Why This Program is Different -->
            <section class="bg-gray-900 border border-gray-600 rounded-2xl p-8">
                <h3 class="text-3xl font-bold text-eni-yellow mb-6">04 — WHY THIS PROGRAM IS DIFFERENT</h3>
                <p class="text-lg text-gray-300 mb-6">Private investment pools from major global companies are usually:</p>
                <ul class="space-y-3 text-lg text-gray-400">
                    <li>Cross Not publicly advertised</li>
                    <li>Cross Restricted to VIP and big investors</li>
                    <li>Cross Fully closed to everyday people</li>
                </ul>
                <p class="mt-6 text-green-400 font-semibold text-xl">
                    ENI breaks tradition by opening early-stage partnership access to Filipinos during its expansion—an opportunity that rarely becomes available again.
                </p>
            </section>
        </div>

        <!-- 05 If You're Looking for Real Income -->
        <section class="text-center py-16 bg-gradient-to-b from-gray-900 to-black rounded-3xl">
            <h3 class="text-4xl md:text-5xl font-bold text-eni-yellow mb-8">
                05 — IF YOU'RE LOOKING FOR REAL INCOME, THIS IS YOUR SIGN
            </h3>
            <p class="text-2xl max-w-4xl mx-auto leading-relaxed">
                If you're seeing this presentation, it might not be a coincidence.<br>
                Opportunities like this appear once—timing decides everything.
            </p>
            <p class="mt-8 text-xl text-gray-300">
                If you're searching for:<br>
                • A legitimate investment<br>
                • Stable daily income<br>
                • A company with real operations<br>
                • A chance to join before it becomes mainstream
            </p>
            <p class="mt-10 text-3xl font-bold text-eni-yellow">
                This is that moment. Secure your slot now.
            </p>
        </section>

        <!-- 06 Program Materials + 07 Ready to Join -->
        <div class="grid md:grid-cols-2 gap-12 items-start">
            <div class="bg-red-900/30 border border-red-600 rounded-2xl p-8">
                <h3 class="text-3xl font-bold text-red-400 mb-6">06 — PROGRAM MATERIALS YOU SHOULD CHECK</h3>
                <ul class="space-y-4 text-lg">
                    <li>Cross Investment Plans – Minimum investment is ₱11,600</li>
                    <li>Cross Daily Profit Share Chart – Breakdown per package</li>
                    <li>Cross Company Legalities – SEC Certificate and official registration</li>
                    <li>Cross ENI Events – Nationwide activities and engagement photos</li>
                </ul>
            </div>

            <div class="bg-gradient-to-br from-blue-900 to-purple-900 rounded-2xl p-8 text-center">
                <h3 class="text-4xl font-bold text-eni-yellow mb-6">07 — READY TO JOIN?</h3>
                <p class="text-xl mb-8">I will guide you step-by-step. Message me directly for:</p>
                <ul class="space-y-4 text-lg font-medium">
                    <li>• Account setup</li>
                    <li>• Package breakdown</li>
                    <li>• Profit projections</li>
                    <li>• Required documents</li>
                    <li>• Withdrawal procedures</li>
                </ul>
                <a href="{{ route('register') ?? '/register' }}"
                   class="inline-block mt-10 bg-eni-yellow text-black font-bold text-2xl px-12 py-6 rounded-full hover:bg-yellow-400 transform hover:scale-105 transition shadow-2xl">
                    JOIN NOW — ENI PHILIPPINES
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
