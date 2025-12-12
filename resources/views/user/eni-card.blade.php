<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ENI Card - ENI Platform</title>
    <meta name="theme-color" content="#FFCD00">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-eni-dark min-h-screen text-white">
<div class="container mx-auto px-6 py-8">

    <!-- Header -->
    <div class="mb-12">
        <div class="mb-6">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center text-eni-gray hover:text-eni-yellow mb-4 transition-all duration-200 text-sm font-medium">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Dashboard
            </a>
        </div>

        <div class="bg-gradient-to-r from-eni-dark to-eni-darker rounded-2xl p-8 border border-slate-700/50">
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <div>
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-eni-yellow rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-credit-card text-eni-dark text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-2xl md:text-3xl font-bold text-white mb-1">ENI Card</h1>
                            <p class="text-eni-yellow font-semibold">Your Premium Payment Solution</p>
                        </div>
                    </div>
                    <p class="text-slate-300 leading-relaxed">
                        Experience seamless transactions with the ENI Card. Manage your account, make payments, and enjoy exclusive benefits designed for our valued members.
                    </p>
                </div>
                <div class="flex justify-center">
                    <div class="relative">
                        <img src="{{ asset('card.png') }}" alt="ENI Card" class="w-full max-w-sm h-auto rounded-2xl shadow-2xl hover:shadow-3xl transition-shadow duration-300">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="grid md:grid-cols-3 gap-6 mb-12">
        <div class="bg-white/5 border border-white/10 rounded-xl p-6 hover:border-eni-yellow/50 transition-all duration-200">
            <div class="w-12 h-12 bg-eni-yellow/20 rounded-lg flex items-center justify-center mb-4">
                <i class="fas fa-lightning-bolt text-eni-yellow text-lg"></i>
            </div>
            <h3 class="text-lg font-semibold mb-2">Instant Transactions</h3>
            <p class="text-slate-400 text-sm">Process payments instantly with our secure, fast transaction system</p>
        </div>

        <div class="bg-white/5 border border-white/10 rounded-xl p-6 hover:border-eni-yellow/50 transition-all duration-200">
            <div class="w-12 h-12 bg-eni-yellow/20 rounded-lg flex items-center justify-center mb-4">
                <i class="fas fa-shield-alt text-eni-yellow text-lg"></i>
            </div>
            <h3 class="text-lg font-semibold mb-2">Secure & Protected</h3>
            <p class="text-slate-400 text-sm">Enterprise-level security ensures your funds and data are always protected</p>
        </div>

        <div class="bg-white/5 border border-white/10 rounded-xl p-6 hover:border-eni-yellow/50 transition-all duration-200">
            <div class="w-12 h-12 bg-eni-yellow/20 rounded-lg flex items-center justify-center mb-4">
                <i class="fas fa-percentage text-eni-yellow text-lg"></i>
            </div>
            <h3 class="text-lg font-semibold mb-2">Exclusive Rewards</h3>
            <p class="text-slate-400 text-sm">Earn cashback and rewards on every transaction with your ENI Card</p>
        </div>
    </div>

    <!-- Card Benefits Section -->
    <div class="bg-gradient-to-br from-white/5 to-white/[2%] border border-white/10 rounded-2xl p-8 mb-12">
        <h2 class="text-2xl font-bold mb-8 flex items-center">
            <i class="fas fa-star text-eni-yellow mr-3"></i>
            Exclusive Card Benefits
        </h2>
        
        <div class="grid md:grid-cols-2 gap-6">
            <!-- 1. Fuel Savings & Rewards -->
            <div class="bg-white/5 rounded-lg p-6 border border-white/20 hover:border-eni-yellow/50 transition-all">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-eni-yellow/20 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-gas-pump text-eni-yellow"></i>
                    </div>
                    <h4 class="font-semibold text-lg">Fuel Savings & Rewards</h4>
                </div>
                <ul class="space-y-2 text-slate-400 text-sm">
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Earn reward points on every fuel purchase</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Convert points into free fuel or discounts</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Special per-liter discounts during promo periods</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Birthday-month fuel rebate (exclusive)</span></li>
                </ul>
            </div>

            <!-- 2. Convenience & Priority Service -->
            <div class="bg-white/5 rounded-lg p-6 border border-white/20 hover:border-eni-yellow/50 transition-all">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-eni-yellow/20 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-bolt text-eni-yellow"></i>
                    </div>
                    <h4 class="font-semibold text-lg">Convenience & Priority</h4>
                </div>
                <ul class="space-y-2 text-slate-400 text-sm">
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Express lane access at ENI stations</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Priority car wash & service scheduling</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Digital receipts & instant transaction tracking</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Track everything via ENI app</span></li>
                </ul>
            </div>

            <!-- 3. In-Station Rewards -->
            <div class="bg-white/5 rounded-lg p-6 border border-white/20 hover:border-eni-yellow/50 transition-all">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-eni-yellow/20 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-shopping-bag text-eni-yellow"></i>
                    </div>
                    <h4 class="font-semibold text-lg">In-Station Rewards</h4>
                </div>
                <ul class="space-y-2 text-slate-400 text-sm">
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Discounts at ENI Shop & Café</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Member-only fuel + service bundles</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Free car check-up with minimum spend</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Service vouchers available</span></li>
                </ul>
            </div>

            <!-- 4. Premium Loyalty Tiers -->
            <div class="bg-white/5 rounded-lg p-6 border border-white/20 hover:border-eni-yellow/50 transition-all">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-eni-yellow/20 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-crown text-eni-yellow"></i>
                    </div>
                    <h4 class="font-semibold text-lg">Premium Loyalty Tiers</h4>
                </div>
                <ul class="space-y-2 text-slate-400 text-sm">
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Silver → Gold → Platinum progression</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Increased rewards at higher tiers</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Exclusive monthly freebies</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>VIP event invitations</span></li>
                </ul>
            </div>

            <!-- 5. Partner Privileges -->
            <div class="bg-white/5 rounded-lg p-6 border border-white/20 hover:border-eni-yellow/50 transition-all">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-eni-yellow/20 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-handshake text-eni-yellow"></i>
                    </div>
                    <h4 class="font-semibold text-lg">Partner Privileges</h4>
                </div>
                <ul class="space-y-2 text-slate-400 text-sm">
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Discounts at car care centers & tire shops</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Travel partner perks & toll discounts</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Special insurance offers</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Lifestyle merchant benefits</span></li>
                </ul>
            </div>

            <!-- 6. Safety & Roadside Support -->
            <div class="bg-white/5 rounded-lg p-6 border border-white/20 hover:border-eni-yellow/50 transition-all">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-eni-yellow/20 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-shield-alt text-eni-yellow"></i>
                    </div>
                    <h4 class="font-semibold text-lg">Safety & Roadside Support</h4>
                </div>
                <ul class="space-y-2 text-slate-400 text-sm">
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>24/7 roadside assistance (towing, jump-start)</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Priority emergency hotline</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Free annual vehicle health report</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Emergency fuel delivery</span></li>
                </ul>
            </div>

            <!-- 7. Payment Flexibility -->
            <div class="bg-white/5 rounded-lg p-6 border border-white/20 hover:border-eni-yellow/50 transition-all">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-eni-yellow/20 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-wallet text-eni-yellow"></i>
                    </div>
                    <h4 class="font-semibold text-lg">Payment Flexibility</h4>
                </div>
                <ul class="space-y-2 text-slate-400 text-sm">
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Cashless fueling via card or ENI app</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Set custom spending limits</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Family & fleet driver control</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Monthly statements for budgeting</span></li>
                </ul>
            </div>

            <!-- 8. App-Exclusive Digital Benefits -->
            <div class="bg-white/5 rounded-lg p-6 border border-white/20 hover:border-eni-yellow/50 transition-all">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-eni-yellow/20 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-mobile-alt text-eni-yellow"></i>
                    </div>
                    <h4 class="font-semibold text-lg">App-Exclusive Digital Benefits</h4>
                </div>
                <ul class="space-y-2 text-slate-400 text-sm">
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Instant access to promo coupons</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Real-time fuel price locator</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Auto-tracking of points & rewards</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Secure QR-based contactless fueling</span></li>
                </ul>
            </div>

            <!-- 9. Member Recognition & VIP Offers -->
            <div class="bg-white/5 rounded-lg p-6 border border-white/20 hover:border-eni-yellow/50 transition-all">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-eni-yellow/20 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-trophy text-eni-yellow"></i>
                    </div>
                    <h4 class="font-semibold text-lg">Member Recognition & VIP Offers</h4>
                </div>
                <ul class="space-y-2 text-slate-400 text-sm">
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Monthly ENI Exclusive Day with price drops</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Early access to new services</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>VIP event invitations</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Franchise preview access</span></li>
                </ul>
            </div>

            <!-- 10. Annual Loyalty Gifts -->
            <div class="bg-white/5 rounded-lg p-6 border border-white/20 hover:border-eni-yellow/50 transition-all">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-eni-yellow/20 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-gift text-eni-yellow"></i>
                    </div>
                    <h4 class="font-semibold text-lg">Annual Loyalty Gifts</h4>
                </div>
                <ul class="space-y-2 text-slate-400 text-sm">
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Free merchandise & ENI-branded items</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Travel & vehicle care kits</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Bonus points for long-term members</span></li>
                    <li class="flex items-start"><i class="fas fa-check text-eni-yellow mr-2 mt-1 flex-shrink-0"></i><span>Special anniversary rewards</span></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Card Status Section -->
    <div class="bg-gradient-to-br from-white/5 to-white/[2%] border border-white/10 rounded-2xl p-8 mb-12">
        <h2 class="text-2xl font-bold mb-8 flex items-center">
            <i class="fas fa-info-circle text-eni-yellow mr-3"></i>
            Your Card Status
        </h2>
        
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-500/20 border border-green-500/50 rounded-lg text-green-400">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            </div>
        @endif

        @if(session('info'))
            <div class="mb-6 p-4 bg-blue-500/20 border border-blue-500/50 rounded-lg text-blue-400">
                <i class="fas fa-info-circle mr-2"></i>{{ session('info') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-500/20 border border-red-500/50 rounded-lg text-red-400">
                <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
            </div>
        @endif

        @if(!$cardApplication)
            <!-- No Application -->
            @if(!$hasGrowthPower)
                <!-- User doesn't have Growth Power investment -->
                <div class="text-center py-8">
                    <div class="w-20 h-20 bg-orange-500/20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-lock text-4xl text-orange-400"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3 text-orange-400">Growth Power Investment Required</h3>
                    <p class="text-slate-400 mb-6 max-w-md mx-auto">To apply for an ENI Card, you must have an active <strong class="text-eni-yellow">Growth Power</strong> investment package.</p>
                    <a href="{{ route('dashboard.packages') }}" class="bg-eni-yellow hover:bg-yellow-500 text-eni-dark font-semibold px-8 py-4 rounded-lg transition-all duration-200 inline-flex items-center group">
                        <i class="fas fa-box-open mr-2 group-hover:scale-110 transition-transform"></i>
                        View Investment Packages
                    </a>
                </div>
            @else
                <!-- User has Growth Power - Can Apply -->
                <div class="text-center py-8">
                    <div class="w-20 h-20 bg-white/10 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-credit-card text-4xl text-white/40"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">You don't have an ENI Card yet</h3>
                    <p class="text-slate-400 mb-2 max-w-md mx-auto">Apply now to get your ENI Card and unlock exclusive benefits, rewards, and privileges.</p>
                    <p class="text-green-400 text-sm mb-6"><i class="fas fa-check-circle mr-1"></i> You have an active Growth Power investment - eligible to apply!</p>
                    <form action="{{ route('user.eni-card.apply') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-eni-yellow hover:bg-yellow-500 text-eni-dark font-semibold px-8 py-4 rounded-lg transition-all duration-200 inline-flex items-center group">
                            <i class="fas fa-paper-plane mr-2 group-hover:scale-110 transition-transform"></i>
                            Apply for ENI Card
                        </button>
                    </form>
                </div>
            @endif

        @elseif($cardApplication->status === 'pending')
            <!-- Pending Application -->
            <div class="text-center py-8">
                <div class="w-20 h-20 bg-yellow-500/20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-clock text-4xl text-yellow-400 animate-pulse"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-yellow-400">Application Under Review</h3>
                <p class="text-slate-400 mb-4 max-w-md mx-auto">Your ENI Card application is being processed. Our team will review and approve it shortly.</p>
                <p class="text-sm text-slate-500">Applied on: {{ $cardApplication->created_at->format('M d, Y h:i A') }}</p>
            </div>

        @elseif($cardApplication->status === 'approved')
            <!-- Approved - Show Card Info -->
            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white/10 rounded-lg p-6 border border-white/20">
                    <p class="text-slate-400 text-sm mb-2">Status</p>
                    <p class="text-2xl font-bold text-green-400 mb-4">
                        <i class="fas fa-check-circle mr-2"></i>Active
                    </p>
                    <div class="h-2 bg-white/10 rounded-full overflow-hidden">
                        <div class="h-full bg-green-500 rounded-full" style="width: 100%"></div>
                    </div>
                    <p class="text-sm text-slate-500 mt-2">Approved on: {{ $cardApplication->processed_at ? $cardApplication->processed_at->format('M d, Y') : 'N/A' }}</p>
                </div>

                <div class="bg-white/10 rounded-lg p-6 border border-white/20">
                    <p class="text-slate-400 text-sm mb-2">Card Limit</p>
                    <p class="text-2xl font-bold text-eni-yellow">₱50,000</p>
                    <p class="text-slate-400 text-sm mt-2">Available Balance: ₱{{ number_format(auth()->user()->account_balance ?? 0, 2) }}</p>
                </div>
            </div>

        @elseif($cardApplication->status === 'rejected')
            <!-- Rejected - Show Reason and Allow Re-apply -->
            <div class="text-center py-8">
                <div class="w-20 h-20 bg-red-500/20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-times-circle text-4xl text-red-400"></i>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-red-400">Application Rejected</h3>
                @if($cardApplication->admin_notes)
                    <p class="text-slate-400 mb-4 max-w-md mx-auto">Reason: {{ $cardApplication->admin_notes }}</p>
                @else
                    <p class="text-slate-400 mb-4 max-w-md mx-auto">Your application was not approved. You may apply again.</p>
                @endif
                <form action="{{ route('user.eni-card.apply') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-eni-yellow hover:bg-yellow-500 text-eni-dark font-semibold px-8 py-4 rounded-lg transition-all duration-200 inline-flex items-center group">
                        <i class="fas fa-redo mr-2 group-hover:scale-110 transition-transform"></i>
                        Re-apply for ENI Card
                    </button>
                </form>
            </div>
        @endif
    </div>

    <!-- Action Buttons - Only show if card is approved -->
    @if($cardApplication && $cardApplication->status === 'approved')
    <div class="grid md:grid-cols-3 gap-6 mb-12">
        <a href="{{ route('user.deposit') }}" class="bg-eni-yellow hover:bg-yellow-500 text-eni-dark font-semibold py-4 rounded-lg transition-all duration-200 text-center flex items-center justify-center group">
            <i class="fas fa-plus-circle mr-2 group-hover:scale-110 transition-transform"></i>
            Add Funds
        </a>

        <a href="{{ route('user.withdraw') }}" class="bg-white/10 hover:bg-white/20 text-white font-semibold py-4 rounded-lg transition-all duration-200 text-center border border-white/20 flex items-center justify-center group">
            <i class="fas fa-arrow-down mr-2 group-hover:scale-110 transition-transform"></i>
            Withdraw Funds
        </a>

        <a href="{{ route('user.transactions') }}" class="bg-white/10 hover:bg-white/20 text-white font-semibold py-4 rounded-lg transition-all duration-200 text-center border border-white/20 flex items-center justify-center group">
            <i class="fas fa-history mr-2 group-hover:scale-110 transition-transform"></i>
            View History
        </a>
    </div>
    @endif

    <!-- FAQ Section -->
    <div class="bg-gradient-to-br from-white/5 to-white/[2%] border border-white/10 rounded-2xl p-8">
        <h2 class="text-2xl font-bold mb-8 flex items-center">
            <i class="fas fa-question-circle text-eni-yellow mr-3"></i>
            Frequently Asked Questions
        </h2>
        
        <div class="space-y-4">
            <div class="faq-item bg-white/5 rounded-lg p-4 border border-white/10 cursor-pointer hover:border-eni-yellow/50 transition-all" onclick="toggleFAQ(this)">
                <div class="flex items-center justify-between">
                    <h4 class="font-semibold">How do I activate my ENI Card?</h4>
                    <i class="fas fa-chevron-down text-eni-yellow faq-icon transition-transform duration-300"></i>
                </div>
                <p class="faq-answer text-slate-400 text-sm mt-3 hidden">Your ENI Card is automatically activated once your account is verified. You can start using it immediately for all transactions on the platform.</p>
            </div>

            <div class="faq-item bg-white/5 rounded-lg p-4 border border-white/10 cursor-pointer hover:border-eni-yellow/50 transition-all" onclick="toggleFAQ(this)">
                <div class="flex items-center justify-between">
                    <h4 class="font-semibold">What are the transaction limits?</h4>
                    <i class="fas fa-chevron-down text-eni-yellow faq-icon transition-transform duration-300"></i>
                </div>
                <p class="faq-answer text-slate-400 text-sm mt-3 hidden">Your ENI Card has a limit of ₱50,000 per transaction and ₱150,000 per day. You can adjust these limits in your account settings.</p>
            </div>

            <div class="faq-item bg-white/5 rounded-lg p-4 border border-white/10 cursor-pointer hover:border-eni-yellow/50 transition-all" onclick="toggleFAQ(this)">
                <div class="flex items-center justify-between">
                    <h4 class="font-semibold">How do I apply for a physical card?</h4>
                    <i class="fas fa-chevron-down text-eni-yellow faq-icon transition-transform duration-300"></i>
                </div>
                <p class="faq-answer text-slate-400 text-sm mt-3 hidden">You can request a physical ENI Card from your account settings. It will be delivered within 5-7 business days to your registered address.</p>
            </div>

            <div class="faq-item bg-white/5 rounded-lg p-4 border border-white/10 cursor-pointer hover:border-eni-yellow/50 transition-all" onclick="toggleFAQ(this)">
                <div class="flex items-center justify-between">
                    <h4 class="font-semibold">Is my card information secure?</h4>
                    <i class="fas fa-chevron-down text-eni-yellow faq-icon transition-transform duration-300"></i>
                </div>
                <p class="faq-answer text-slate-400 text-sm mt-3 hidden">Yes! We use bank-level encryption and security protocols to protect your card information. Your data is never shared with third parties without your consent.</p>
            </div>
        </div>
    </div>

</div>

<!-- Footer -->
<footer class="bg-slate-900/80 border-t border-white/10 py-6 mt-12">
    <div class="max-w-4xl mx-auto px-4">
        <div class="flex flex-wrap justify-center items-center gap-4 sm:gap-6 mb-4">
            <div class="flex items-center gap-2 text-slate-400 text-xs sm:text-sm">
                <img src="{{ asset('SSL.png') }}" alt="SSL Secured" class="w-5 h-5 sm:w-6 sm:h-6 object-contain">
                <span>SSL Secured</span>
            </div>
            <div class="flex items-center gap-2 text-slate-400 text-xs sm:text-sm">
                <img src="{{ asset('iso-45001-occupational-health-safety-management-systems-9afe0e0c.png') }}" alt="ISO Certified" class="w-5 h-5 sm:w-6 sm:h-6 object-contain">
                <span>ISO Certified</span>
            </div>
            <div class="flex items-center gap-2 text-slate-400 text-xs sm:text-sm">
                <img src="{{ asset('carbon.png') }}" alt="Carbon Neutral" class="w-5 h-5 sm:w-6 sm:h-6 object-contain">
                <span>Carbon Neutral 2050</span>
            </div>
        </div>
        <div class="text-center text-slate-500 text-xs sm:text-sm">
            <p>© 2025 ENI S.p.A. All rights reserved. | VAT No. IT 00905811006</p>
        </div>
    </div>
</footer>

<script>
function toggleFAQ(element) {
    const answer = element.querySelector('.faq-answer');
    const icon = element.querySelector('.faq-icon');
    
    // Close all other FAQs
    document.querySelectorAll('.faq-item').forEach(item => {
        if (item !== element) {
            const otherAnswer = item.querySelector('.faq-answer');
            const otherIcon = item.querySelector('.faq-icon');
            if (otherAnswer) otherAnswer.classList.add('hidden');
            if (otherIcon) otherIcon.style.transform = 'rotate(0deg)';
        }
    });
    
    // Toggle current FAQ
    if (answer) {
        answer.classList.toggle('hidden');
        if (icon) {
            icon.style.transform = answer.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
        }
    }
}
</script>

</body>
</html>
