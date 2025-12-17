<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Active Investment - ENI Platform</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: Inter, ui-sans-serif, system-ui; }
    </style>
</head>
<body class="bg-eni-charcoal text-white min-h-screen">
    <!-- Header -->
    <header class="px-6 py-4 flex items-center justify-between shadow-md bg-cover bg-center" style="background-image: linear-gradient(rgba(11, 34, 65, 0.85), rgba(11, 34, 65, 0.85)), url('{{ asset('ENi.jpg') }}');">
        <div class="flex items-center gap-4">
            <img src="{{ asset('images/eni-logo.svg') }}" alt="ENI Logo" class="h-8 w-auto" />
            <div>
                <h1 class="font-extrabold text-xl tracking-tight">Active Investment</h1>
                <p class="text-sm text-white/70">Your current investment details</p>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard') }}" class="text-white/70 hover:text-white transition-colors" title="Back to Dashboard">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
        </div>
    </header>

    <div class="container mx-auto px-6 py-8">
        <!-- Active Investment Details -->
        <div class="max-w-4xl mx-auto">
            <div class="bg-gradient-to-br from-eni-dark to-eni-charcoal rounded-2xl p-8 border border-white/10">
                <!-- Package Header -->
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-eni-yellow rounded-full mb-4">
                        <svg class="w-10 h-10 text-blue-900" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold text-eni-yellow mb-2">{{ $activeInvestment->investmentPackage->name }}</h2>
                    <p class="text-white/70 text-lg">{{ $activeInvestment->investmentPackage->daily_shares_rate }}% Daily Interest Rate</p>
                </div>

                <!-- Investment Details Grid -->
                <div class="grid md:grid-cols-2 gap-6 mb-8">
                    <!-- Investment Amount -->
                    <div class="bg-white/5 rounded-xl p-6">
                        <div class="flex items-center mb-3">
                            <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-white">Investment Amount</h3>
                        </div>
                        <p class="text-3xl font-bold text-eni-yellow">${{ number_format($activeInvestment->amount, 2) }}</p>
                    </div>

                    <!-- Remaining Days -->
                    <div class="bg-white/5 rounded-xl p-6">
                        <div class="flex items-center mb-3">
                            <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-white">Remaining Days</h3>
                        </div>
                        <p class="text-3xl font-bold text-eni-yellow">{{ $remainingDays }} Days</p>
                        <p class="text-sm text-white/60 mt-1">Out of {{ $activeInvestment->investmentPackage->effective_days }} days total</p>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="mb-8">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-lg font-semibold text-white">Investment Progress</h3>
                        <span class="text-sm text-white/70">{{ number_format($progressPercentage, 1) }}% Complete</span>
                    </div>
                    <div class="w-full bg-white/10 rounded-full h-3">
                        <div class="bg-gradient-to-r from-eni-yellow to-yellow-400 h-3 rounded-full transition-all duration-500"
                             style="width: {{ $progressPercentage }}%"></div>
                    </div>
                </div>

                <!-- Additional Details -->
                <div class="grid md:grid-cols-3 gap-4 mb-8">
                    <div class="text-center">
                        <p class="text-sm text-white/60 mb-1">Start Date</p>
                        <p class="font-semibold text-white">{{ $activeInvestment->started_at->format('M d, Y') }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-white/60 mb-1">End Date</p>
                        <p class="font-semibold text-white">{{ $activeInvestment->ends_at->format('M d, Y') }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-sm text-white/60 mb-1">Total Earned</p>
                        <p class="font-semibold text-green-400">${{ number_format($activeInvestment->total_interest_earned, 2) }}</p>
                    </div>
                </div>

                <!-- Package Benefits -->
                <div class="bg-white/5 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Package Benefits</h3>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-eni-yellow rounded-full flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-blue-900" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 01 1.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <span class="text-white/80">{{ $activeInvestment->investmentPackage->daily_shares_rate }}% Daily Returns</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-eni-yellow rounded-full flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-blue-900" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 01 1.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <span class="text-white/80">{{ $activeInvestment->investmentPackage->effective_days }} Days Duration</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-eni-yellow rounded-full flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-blue-900" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 01 1.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <span class="text-white/80">{{ $activeInvestment->investmentPackage->referral_bonus_rate }}% Referral Bonus</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-eni-yellow rounded-full flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-blue-900" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 01 1.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <span class="text-white/80">Secure & Reliable</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 mt-8">
                    <a href="{{ route('user.investments') }}" class="flex-1 bg-white/10 hover:bg-white/20 text-white font-semibold py-3 px-6 rounded-xl transition-all text-center">
                        View All Investments
                    </a>
                    <a href="{{ route('dashboard') }}" class="flex-1 bg-eni-yellow hover:bg-yellow-400 text-blue-900 font-semibold py-3 px-6 rounded-xl transition-all text-center">
                        Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>