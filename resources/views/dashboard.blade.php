<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ENI Dashboard — Investment Platform</title>
  <meta name="theme-color" content="#FFCD00" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <style>
    body{font-family:Inter,ui-sans-serif,system-ui}

    /* Hide Scrollbar */
    body::-webkit-scrollbar {
      display: none;
    }
    body {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }

    /* Christmas Decorations */
    .christmas-snowfall {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 1;
      overflow: hidden;
    }

    .snowflake {
      position: absolute;
      width: 10px;
      height: 10px;
      background: white;
      border-radius: 50%;
      opacity: 0.8;
      animation: fall linear infinite;
    }

    @keyframes fall {
      0% {
        transform: translateY(-10vh) rotate(0deg);
        opacity: 1;
      }
      90% {
        opacity: 1;
      }
      100% {
        transform: translateY(100vh) rotate(360deg);
        opacity: 0;
      }
    }

    /* Christmas Garland Top Border */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #DC2626 0%, #16A34A 25%, #DC2626 50%, #16A34A 75%, #DC2626 100%);
      z-index: 100;
    }

    /* Christmas Garland Top Border */
    body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #DC2626 0%, #16A34A 25%, #DC2626 50%, #16A34A 75%, #DC2626 100%);
      z-index: 100;
    }

    /* Christmas Holly Decoration */
    .holly-decoration {
      display: inline-block;
      margin: 0 0.5rem;
    }

    .holly-decoration::before {
      content: '🎄';
      font-size: 1.2rem;
    }

    /* Christmas Banner */
    .christmas-decorations {
      display: flex;
      justify-content: space-around;
      align-items: center;
      padding: 1.5rem;
      margin-bottom: 1.5rem;
      background: linear-gradient(135deg, #0B2241 0%, #1e3a8a 50%, #0B2241 100%);
      border-radius: 12px;
      position: relative;
      overflow: hidden;
    }

    .christmas-decorations::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: repeating-linear-gradient(
        90deg,
        rgba(220, 38, 38, 0.05) 0px,
        rgba(16, 185, 129, 0.05) 10px,
        rgba(220, 38, 38, 0.05) 20px
      );
      animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
      0% { transform: translateX(-100%); }
      100% { transform: translateX(100%); }
    }

    .decoration-item {
      position: relative;
      z-index: 2;
      text-align: center;
      flex: 1;
    }

    .ornament {
      font-size: 2.5rem;
      animation: float 3s ease-in-out infinite;
      display: inline-block;
    }

    .ornament.red {
      animation-delay: 0s;
    }

    .ornament.green {
      animation-delay: 0.5s;
    }

    .ornament.gold {
      animation-delay: 1s;
    }

    .nutcracker {
      font-size: 2.5rem;
      animation: sway 2s ease-in-out infinite;
      display: inline-block;
    }

    .snowglobe {
      font-size: 2.5rem;
      animation: shake 1.5s ease-in-out infinite;
      display: inline-block;
    }

    .stocking {
      font-size: 2.5rem;
      animation: swing 2.5s ease-in-out infinite;
      display: inline-block;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-15px) rotate(5deg); }
    }

    @keyframes sway {
      0%, 100% { transform: rotate(-5deg); }
      50% { transform: rotate(5deg); }
    }

    @keyframes shake {
      0%, 100% { transform: translateX(0px); }
      25% { transform: translateX(-3px); }
      75% { transform: translateX(3px); }
    }

    @keyframes swing {
      0%, 100% { transform: rotate(0deg); }
      50% { transform: rotate(10deg); }
    }

    .decoration-label {
      font-size: 0.75rem;
      color: rgba(255, 255, 255, 0.7);
      margin-top: 0.5rem;
      text-transform: uppercase;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    /* Holiday Card Styling */
    .holiday-card {
      border: 2px solid #DC2626;
      border-radius: 12px;
      background: linear-gradient(135deg, rgba(220, 38, 38, 0.1) 0%, rgba(22, 163, 74, 0.1) 100%);
      padding: 1rem;
    }

    .holiday-card:hover {
      box-shadow: 0 0 20px rgba(220, 38, 38, 0.3);
      transform: translateY(-2px);
      transition: all 0.3s ease;
    }

    /* Mobile safe area considerations */
    @media (max-width: 640px) {
      #floatingNav {
        bottom: max(1rem, env(safe-area-inset-bottom, 0px));
      }
    }

    /* Ensure floating nav doesn't cause horizontal scroll */
    #floatingNav > div {
      max-width: calc(100vw - 2rem);
    }

    /* Congratulatory Sliding Text Styles */
    #congratsContainer {
      animation: slideDown 0.5s ease-out;
    }

    @keyframes slideDown {
      from {
        transform: translateY(-100%);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    @keyframes slideLeft {
      from {
        transform: translateX(100vw);
      }
      to {
        transform: translateX(-100%);
      }
    }

    #congratsText {
      animation: slideLeft 10s linear;
      border-radius: 0 0 12px 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    /* Fade out animation */
    @keyframes fadeOut {
      from {
        opacity: 1;
      }
      to {
        opacity: 0;
      }
    }

    .fade-out {
      animation: fadeOut 0.5s ease-out forwards;
    }
  </style>
</head>
<body class="bg-eni-charcoal min-h-screen text-white flex flex-col pb-20 sm:pb-8">
  <!-- Header -->
  <header class="px-4 sm:px-6 py-3 sm:py-4 flex items-center justify-between shadow-md relative z-40 bg-cover bg-center" style="background-image: linear-gradient(rgba(11, 34, 65, 0.85), rgba(11, 34, 65, 0.85)), url('{{ asset('ENi.jpg') }}');">
    <div class="flex items-center gap-3">
      <img src="{{ asset('images/eni-logo.svg') }}" alt="ENI Logo" class="h-7 sm:h-8 w-auto" />
      <div>
        <h1 class="font-extrabold text-lg sm:text-xl tracking-tight text-eni-yellow">Eni Members</h1>
        <p class="text-xs sm:text-sm text-white/60 mt-0.5">Welcome back, {{ Auth::user()->name }}</p>
      </div>
    </div>
    <div class="flex items-center gap-2 sm:gap-3 relative z-50">
      <!-- Santa Sleigh at Top Right Corner -->
      <div class="absolute -top-6 -right-4 h-20 sm:h-28">
        <img src="{{ asset('image.jpg') }}" alt="Santa Sleigh" class="h-20 sm:h-28 w-auto block" />
      </div>
      <div class="relative">
        <button onclick="toggleNotifications()" class="relative p-1.5 sm:p-2 rounded-full hover:bg-white/10 transition-colors" aria-label="notifications">
          <img src="{{ asset('9004844.png') }}" alt="notifications" class="w-8 h-8 sm:w-10 sm:h-10" />
          @php
            $totalUnread = $unread_notifications_count + (!Auth::user()->pin_hash ? 1 : 0);
          @endphp
          @if($totalUnread > 0)
            @if($totalUnread > 9)
              <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] rounded-full h-4 w-4 sm:h-5 sm:w-5 flex items-center justify-center font-semibold animate-pulse">9+</span>
            @else
              <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] rounded-full h-4 w-4 sm:h-5 sm:w-5 flex items-center justify-center font-semibold animate-pulse">{{ $totalUnread }}</span>
            @endif
          @endif
        </button>
      </div>
      <div class="relative">
        <button onclick="toggleProfileMenu()" class="block hover:opacity-80 transition-opacity relative">
          <img src="https://dummyimage.com/40x40/FFCD00/000000&text={{ substr(Auth::user()->name, 0, 1) }}" alt="user avatar" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border-2 border-eni-yellow cursor-pointer"/>
          <div class="absolute top-0 right-0 w-2.5 h-2.5 sm:w-3 sm:h-3 bg-green-400 rounded-full border-2 border-eni-charcoal"></div>
        </button>

        <!-- Profile Dropdown Menu -->
        <div id="profileMenu" class="absolute right-0 top-full mt-2 w-64 bg-eni-dark border border-white/20 rounded-lg shadow-lg z-50 hidden">
          <div class="p-4 border-b border-white/10">
            <p class="font-semibold">{{ Auth::user()->name }}</p>
            <p class="text-sm text-white/60">ID: {{ Auth::user()->account_id }}</p>
          </div>
          <div class="py-2">
            <a href="{{ route('profile.edit') }}#personal" class="block px-4 py-2 text-sm hover:bg-white/10 transition-colors">
              <div class="flex items-center gap-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Personal Information
              </div>
            </a>
            <a href="{{ route('profile.edit') }}#bank" class="block px-4 py-2 text-sm hover:bg-white/10 transition-colors">
              <div class="flex items-center gap-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                </svg>
                Bank Details for Withdrawals
              </div>
            </a>
            <a href="{{ route('profile.edit') }}#account" class="block px-4 py-2 text-sm hover:bg-white/10 transition-colors">
              <div class="flex items-center gap-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Account Information
              </div>
            </a>
            <a href="{{ route('profile.edit') }}#password" class="block px-4 py-2 text-sm hover:bg-white/10 transition-colors">
              <div class="flex items-center gap-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
                Change Password
              </div>
            </a>
            <a href="/pin-setup" class="block px-4 py-2 text-sm hover:bg-white/10 transition-colors">
              <div class="flex items-center gap-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
                PIN Settings
              </div>
            </a>
          </div>
          <div class="border-t border-white/10 py-2">
            <form method="POST" action="{{ route('logout') }}" class="block">
              @csrf
              <button type="submit" class="w-full text-left px-4 py-2 text-sm hover:bg-white/10 transition-colors text-red-400">
                <div class="flex items-center gap-3">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                  </svg>
                  Logout
                </div>
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Christmas Snowfall Effect -->
  <div class="christmas-snowfall" id="snowContainer"></div>

  <!-- Congratulatory Sliding Text -->
  <div id="congratsContainer" class="fixed top-20 left-0 right-0 z-50 overflow-hidden pointer-events-none" style="display: none;">
    <div id="congratsText" class="bg-gradient-to-r from-green-500 via-eni-yellow to-green-500 text-eni-dark font-bold text-base sm:text-lg py-4 px-8 shadow-lg whitespace-nowrap inline-block">
      🎄 Merry Christmas & Congratulations to Our Big Winners! Robert Philip Ngo • Sebastian Aguilar • Harold Ortega 🎉
    </div>
  </div>

  <!-- Hero Balance Card - Optimized Compact Design -->
  <section class="px-4 sm:px-6 mt-4">
    <div class="bg-gradient-to-br from-eni-yellow via-yellow-400 to-yellow-500 text-eni-dark rounded-2xl p-4 sm:p-5 shadow-[0_8px_30px_rgba(255,205,0,0.4)] relative overflow-hidden">
      <!-- Christmas Village Background -->
      <div class="absolute bottom-0 right-0 opacity-40 pointer-events-none w-full h-full">
        <img src="{{ asset('da.png') }}" alt="Christmas Village" class="w-full h-full object-cover" />
      </div>

      <!-- Balance Display -->
      <div class="mb-4 relative z-10">
        <h2 class="text-[10px] sm:text-xs uppercase font-bold tracking-wide text-eni-dark/70 mb-1">Account Balance</h2>
        <p class="text-2xl sm:text-3xl md:text-4xl font-extrabold leading-tight">$@money($account_balance ?? 0)</p>
        <p class="text-[10px] sm:text-xs text-eni-dark/60 mt-0.5 italic">
          @if(($total_interest ?? 0) > 0)
            + $@money($total_interest) Interest Earned
          @else
            Ready to start investing
          @endif
        </p>
      </div>

      <!-- Action Buttons - Compact & Responsive -->
      <div class="flex flex-col sm:flex-row gap-2 sm:gap-3 relative z-10">
        <button onclick="window.location.href='{{ route("dashboard.packages") }}'" class="flex-1 bg-eni-dark text-white font-semibold py-2.5 sm:py-3 rounded-xl hover:bg-black transition-all hover:shadow-lg active:scale-95 text-sm">
          <i class="fas fa-chart-line mr-2 text-xs"></i>Invest
        </button>
        <button onclick="window.location.href='{{ route("dashboard.withdraw") }}'" class="flex-1 bg-white text-eni-dark font-semibold py-2.5 sm:py-3 rounded-xl hover:bg-gray-100 transition-all hover:shadow-lg active:scale-95 text-sm">
          <i class="fas fa-wallet mr-2 text-xs"></i>Withdraw
        </button>
      </div>
    </div>
  </section>

  <!-- Stats Cards - Uniform Height & Spacing -->
  <section class="grid grid-cols-3 gap-3 sm:gap-4 px-4 sm:px-6 mt-6">
    <!-- Active Investments -->
    <a href="{{ route('user.active-investment') }}" class="bg-white/5 backdrop-blur rounded-2xl p-3 sm:p-4 text-center flex flex-col items-center justify-center min-h-[130px] hover:bg-white/10 transition-all hover:scale-105">
      <div class="mx-auto w-14 h-14 sm:w-16 sm:h-16 rounded-full border-4 border-eni-yellow flex items-center justify-center font-extrabold text-base sm:text-lg mb-2">
        {{ ($active_investments ?? 0) }}
      </div>
      <p class="text-[10px] sm:text-xs text-white/70 leading-tight">Active<br>Investments</p>
    </a>

    <!-- Total Invested -->
    <a href="{{ route('user.active-investment') }}" class="bg-eni-yellow rounded-2xl p-3 sm:p-4 flex flex-col items-center justify-center min-h-[130px] hover:shadow-lg transition-all hover:scale-105 relative overflow-hidden">
      <img src="{{ asset('ddd.png') }}" alt="Total Invested" class="absolute inset-0 w-full h-full object-cover opacity-30" />
      <div class="text-center w-full relative z-10">
        <p class="text-lg sm:text-xl md:text-2xl font-bold text-blue-900 break-all leading-tight">${{ number_format($total_invested, 2) }}</p>
        <p class="text-[10px] sm:text-xs font-medium text-blue-900 mt-1.5 whitespace-nowrap">Active Deposit</p>
      </div>
    </a>

    <!-- Referral Bonus -->
    <div class="bg-white/5 backdrop-blur rounded-2xl p-3 sm:p-4 text-center flex flex-col items-center justify-center min-h-[130px] hover:bg-white/10 transition-all hover:scale-105">
      <div class="mx-auto w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center mb-2">
        <img src="{{ asset('box.png') }}" alt="Referral Bonus" class="w-full h-full object-contain" />
      </div>
      <p class="text-base sm:text-lg font-bold text-eni-yellow leading-tight">${{ number_format($total_referral_bonus ?? 0, 2) }}</p>
      <p class="text-[10px] sm:text-xs text-white/70 leading-tight mt-1">Referral<br>Bonus</p>
    </div>
  </section>

  <!-- Christmas Investment Banner -->
  <section class="px-4 sm:px-6 mt-6">
    <div class="rounded-2xl overflow-hidden bg-cover bg-center border border-eni-yellow/30 text-white relative" style="background-image: url('{{ asset('christmas.png') }}'); min-height: 180px;">
      <div class="absolute inset-0 bg-black/60"></div>
      <div class="p-4 sm:p-5 relative z-10">
        <div class="flex items-start gap-3 mb-3">
          <div class="w-10 h-10 sm:w-12 sm:h-12 bg-eni-yellow/30 rounded-full flex items-center justify-center flex-shrink-0 backdrop-blur-sm">
            <i class="fas fa-gift text-xl sm:text-2xl text-eni-yellow drop-shadow-lg"></i>
          </div>
          <div class="flex-1">
            <h3 class="text-lg sm:text-xl font-bold text-eni-yellow leading-tight drop-shadow-lg">Holiday Investment Promo</h3>
          </div>
        </div>
        <p class="text-xs sm:text-sm text-white leading-snug mb-3 pl-1 drop-shadow-md">Celebrate the season with exclusive investment packages. Don't miss our special holiday offers and bonuses!</p>
        <a href="{{ route('dashboard.packages') }}" class="inline-flex items-center gap-2 bg-blue-900 text-white px-5 sm:px-6 py-2.5 rounded-full font-semibold text-xs sm:text-sm hover:bg-blue-800 hover:shadow-lg active:scale-95 transition-all shadow-lg">
          <i class="fas fa-arrow-right text-xs"></i>
          Check Promo
        </a>
      </div>
    </div>
  </section>

  <!-- ENI Card -->
  <section class="px-4 sm:px-6 mt-6">
    <div class="rounded-2xl overflow-hidden bg-cover bg-center border border-eni-yellow/30 text-white relative" style="background-image: url('{{ asset('PHILIPPINES (1).png') }}'); min-height: 200px;">
      <div class="absolute inset-0 bg-black/60"></div>
      <!-- New Badge - Top Right Corner -->
      <span class="absolute top-3 right-3 z-20 bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide animate-pulse shadow-lg">New</span>
      <div class="p-4 sm:p-5 relative z-10">
        <div class="flex items-start gap-3 mb-3">
          <div class="w-10 h-10 sm:w-12 sm:h-12 bg-eni-yellow/30 rounded-full flex items-center justify-center flex-shrink-0 backdrop-blur-sm">
            <i class="fas fa-credit-card text-xl sm:text-2xl text-eni-yellow drop-shadow-lg"></i>
          </div>
          <div class="flex-1">
            <h3 class="text-lg sm:text-xl font-bold text-eni-yellow leading-tight drop-shadow-lg">ENI Card</h3>
          </div>
        </div>
        <p class="text-xs sm:text-sm text-white leading-snug mb-4 pl-1 drop-shadow-md">Get your ENI Card and unlock exclusive benefits, cashback rewards, and special privileges for all ENI members.</p>
        <a href="{{ route('user.eni-card') }}" class="inline-flex items-center justify-center gap-2 bg-blue-900 text-white px-5 py-2.5 rounded-full font-semibold text-sm hover:bg-blue-800 hover:shadow-lg active:scale-95 transition-all touch-manipulation shadow-lg">
          <i class="fas fa-arrow-right text-xs"></i>
          Learn More
        </a>
      </div>
    </div>
  </section>

  <!-- Franchise Opportunity - Compact Design -->
  <section class="px-4 sm:px-6 mt-6">
    <div class="rounded-2xl overflow-hidden bg-cover bg-center border border-eni-yellow/20 text-white relative" style="background-image: url('{{ asset('FRANCHISE.png') }}'); min-height: 180px;">
      <div class="absolute inset-0 bg-black/60"></div>
      <div class="p-4 sm:p-5 relative z-10">
        <div class="flex items-start gap-3 mb-3">
          <div class="w-10 h-10 sm:w-12 sm:h-12 bg-eni-yellow/30 rounded-full flex items-center justify-center flex-shrink-0 backdrop-blur-sm">
            <i class="fas fa-gas-pump text-xl sm:text-2xl text-eni-yellow drop-shadow-lg"></i>
          </div>
          <div class="flex-1">
            <h3 class="text-lg sm:text-xl font-bold text-eni-yellow leading-tight drop-shadow-lg">ENI Fuel Station Franchise</h3>
          </div>
        </div>
        <p class="text-xs sm:text-sm text-white leading-snug mb-3 pl-1 drop-shadow-md">Open your own ENI fuel station. Join our network of service stations with proven business model and ongoing support.</p>
        <button onclick="window.location.href='{{ route('dashboard.franchise') }}'" class="inline-flex items-center gap-2 bg-eni-yellow text-eni-dark px-5 sm:px-6 py-2.5 rounded-full font-semibold text-xs sm:text-sm hover:bg-yellow-400 hover:shadow-lg active:scale-95 transition-all shadow-lg">
          <i class="fas fa-arrow-right text-xs"></i>
          Learn More
        </button>
      </div>
    </div>
  </section>

  <!-- Activity Timeline -->
  <section class="px-6 mt-6 flex-1 overflow-y-auto mb-20">
    <h4 class="font-bold text-lg mb-3">Recent Activity</h4>
    <ul class="space-y-3">
      @forelse($recent_investments ?? [] as $investment)
      <li class="flex items-center justify-between bg-white/5 p-4 rounded-xl">
        <div>
          <span class="capitalize">Investment in {{ $investment->investmentPackage->name }} — $@money($investment->amount)</span>
          @if($investment->active)
            <span class="ml-2 text-xs bg-green-600 px-2 py-1 rounded">Active</span>
          @else
            <span class="ml-2 text-xs bg-red-600 px-2 py-1 rounded">Inactive</span>
          @endif
        </div>
        <span class="text-xs text-blue-400">
          {{ $investment->created_at->diffForHumans() }}
        </span>
      </li>
      @empty
      <li class="flex items-center justify-center bg-white/5 p-4 rounded-xl text-white/50">
        No recent investments
      </li>
      @endforelse
    </ul>
  </section>

  <!-- Floating Navigation -->
  <nav id="floatingNav" class="fixed bottom-4 sm:bottom-6 inset-x-4 sm:inset-x-0 flex justify-center z-40 transform transition-transform duration-300 ease-in-out" style="padding-bottom: env(safe-area-inset-bottom, 0px);">
    <div class="relative w-full">
      <div class="bg-eni-dark/95 backdrop-blur border border-eni-yellow/20 shadow-lg shadow-black/25 rounded-2xl overflow-hidden relative">
        <!-- Top Velvet Ribbon -->
        <div class="absolute top-0 left-0 right-0 h-1.5" style="background: linear-gradient(90deg, #DC2626 0%, #DC2626 15%, #16A34A 15%, #16A34A 30%, #DC2626 30%, #DC2626 45%, #16A34A 45%, #16A34A 60%, #DC2626 60%, #DC2626 75%, #16A34A 75%, #16A34A 100%); box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>

        <!-- Bottom Velvet Ribbon -->
        <div class="absolute bottom-0 left-0 right-0 h-1.5" style="background: linear-gradient(90deg, #DC2626 0%, #DC2626 15%, #16A34A 15%, #16A34A 30%, #DC2626 30%, #DC2626 45%, #16A34A 45%, #16A34A 60%, #DC2626 60%, #DC2626 75%, #16A34A 75%, #16A34A 100%); box-shadow: 0 -2px 4px rgba(0,0,0,0.3);"></div>

        <div class="px-3 sm:px-6 py-3 flex gap-2 sm:gap-4 text-xs sm:text-sm font-medium overflow-x-auto max-w-full items-center justify-center flex-wrap">
          <!-- Home -->
          <a href="{{ route('dashboard') }}" class="text-green-500 flex flex-col items-center gap-1.5 hover:text-green-400 hover:bg-white/10 active:bg-white/20 transition-all duration-200 py-2 px-2.5 sm:px-3 rounded-lg touch-manipulation min-w-[50px]">
            <i class="fas fa-home text-base sm:text-lg"></i>
            <span class="text-[10px] sm:text-xs font-medium">Home</span>
          </a>
          <!-- Invest -->
          <a href="{{ route('dashboard.packages') }}" class="text-green-500 hover:text-green-400 hover:bg-white/10 active:bg-white/20 flex flex-col items-center gap-1.5 transition-all duration-200 py-2 px-2.5 sm:px-3 rounded-lg touch-manipulation min-w-[50px]">
            <i class="fas fa-chart-line text-base sm:text-lg"></i>
            <span class="text-[10px] sm:text-xs font-medium">Invest</span>
          </a>
          <!-- Refer -->
          <a href="{{ route('dashboard.referrals') }}" class="text-green-500 hover:text-green-400 hover:bg-white/10 active:bg-white/20 flex flex-col items-center gap-1.5 transition-all duration-200 py-2 px-2.5 sm:px-3 rounded-lg touch-manipulation min-w-[50px]">
            <i class="fas fa-users text-base sm:text-lg"></i>
            <span class="text-[10px] sm:text-xs font-medium">Refer</span>
          </a>
          <!-- Fuel -->
          <a href="{{ route('dashboard.franchise') }}" class="text-green-500 hover:text-green-400 hover:bg-white/10 active:bg-white/20 flex flex-col items-center gap-1.5 transition-all duration-200 py-2 px-2.5 sm:px-3 rounded-lg touch-manipulation min-w-[50px]">
            <i class="fas fa-gas-pump text-base sm:text-lg"></i>
            <span class="text-[10px] sm:text-xs font-medium">Fuel</span>
          </a>
          <!-- Send -->
          <a href="{{ route('dashboard.transfer') }}" class="text-green-500 hover:text-green-400 hover:bg-white/10 active:bg-white/20 flex flex-col items-center gap-1.5 transition-all duration-200 py-2 px-2.5 sm:px-3 rounded-lg touch-manipulation min-w-[50px]">
            <i class="fas fa-exchange-alt text-base sm:text-lg"></i>
            <span class="text-[10px] sm:text-xs font-medium">Send</span>
          </a>
          <!-- History -->
          <a href="{{ route('dashboard.transactions') }}" class="text-green-500 hover:text-green-400 hover:bg-white/10 active:bg-white/20 flex flex-col items-center gap-1.5 transition-all duration-200 py-2 px-2.5 sm:px-3 rounded-lg touch-manipulation min-w-[50px]">
            <i class="fas fa-history text-base sm:text-lg"></i>
            <span class="text-[10px] sm:text-xs font-medium">History</span>
          </a>
        </div>
      </div>
    </div>
  </nav>

  <!-- Notifications Panel -->
  <div id="notificationsPanel" class="fixed top-16 right-6 w-80 bg-eni-dark rounded-2xl shadow-xl border border-white/10 z-50 hidden">
    <div class="p-6">
      <div class="flex items-center justify-between mb-4">
        <h3 class="font-bold text-lg text-eni-yellow">Notifications</h3>
        @if($unread_notifications_count > 0)
          <span class="px-2 py-1 bg-eni-yellow/20 text-eni-yellow text-xs rounded-full">
            {{ $unread_notifications_count }} unread
          </span>
        @endif
      </div>

      <div class="space-y-3">
        @if(!Auth::user()->pin_hash)
        <!-- PIN Setup Notification -->
        <div class="bg-eni-dark/50 border border-eni-yellow/30 rounded-lg p-4 cursor-pointer hover:bg-eni-dark/70 transition-all duration-200" onclick="window.location.href='{{ route('pin.setup.form') }}'">
          <div class="flex items-start gap-3">
            <div class="w-8 h-8 bg-eni-yellow/20 border border-eni-yellow/40 rounded-full flex items-center justify-center">
              <i class="fas fa-shield-alt text-eni-yellow text-xs"></i>
            </div>
            <div class="flex-1">
              <div class="flex items-center justify-between">
                <p class="font-semibold text-sm text-white">Set Up PIN Login</p>
                <i class="fas fa-chevron-right text-white/40 text-xs"></i>
              </div>
              <p class="text-white/70 text-xs mt-1">{{ \Illuminate\Support\Str::limit('Enable 4-digit PIN for quick and secure login on this device.', 60) }}</p>
              <div class="flex items-center gap-2 mt-2">
                <div class="w-1 h-1 bg-eni-yellow rounded-full animate-pulse"></div>
                <span class="text-white/50 text-xs">Action required</span>
              </div>
            </div>
          </div>
        </div>
        @endif

        @forelse($recent_notifications as $notification)
        @php
          $notificationData = is_string($notification->data) ? json_decode($notification->data, true) : $notification->data;
          $isSignupBonus = isset($notificationData['type']) && $notificationData['type'] === 'signup_bonus';
        @endphp

        <div class="bg-white/5 border border-white/10 rounded-lg p-4 {{ $isSignupBonus ? '' : 'cursor-pointer hover:bg-white/10' }} transition-all duration-200" {{ $isSignupBonus ? '' : "onclick=window.location.href='" . route('user.notifications') . "'" }}>
          <div class="flex items-start gap-3">
            <div class="w-8 h-8 {{ $isSignupBonus ? 'bg-eni-yellow/20 border-eni-yellow/40' : 'bg-white/10 border-white/20' }} border rounded-full flex items-center justify-center">
              <i class="{{ $notification->icon }} {{ $isSignupBonus ? 'text-eni-yellow' : 'text-eni-yellow' }} text-xs"></i>
            </div>
            <div class="flex-1">
              <div class="flex items-center justify-between">
                <p class="font-semibold text-sm text-white truncate">{{ $notification->title }}</p>
                @if(!$notification->is_read)
                  <div class="w-2 h-2 bg-eni-yellow rounded-full flex-shrink-0"></div>
                @endif
              </div>
              <p class="text-white/70 text-xs mt-1">{!! \Illuminate\Support\Str::limit($notification->message, 80) !!}</p>

              @if($isSignupBonus && !Auth::user()->signup_bonus_claimed)
                <!-- Signup Bonus Claim Button -->
                <div class="mt-3">
                  <button onclick="event.stopPropagation(); claimSignupBonus(this, event)"
                          class="w-full px-4 py-2 bg-eni-yellow text-eni-dark font-bold rounded-lg hover:bg-yellow-400 transition-all duration-300 flex items-center justify-center gap-2">
                    <i class="fas fa-gift"></i>
                    <span>Claim $10 Bonus</span>
                  </button>
                </div>
              @else
                <div class="flex items-center justify-between mt-2">
                  <span class="text-white/50 text-xs">{{ $notification->created_at->diffForHumans() }}</span>
                  <span class="text-white/40 text-xs capitalize">{{ $notification->category }}</span>
                </div>
              @endif
            </div>
          </div>
        </div>
        @empty
        <div class="text-center py-6">
          <div class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-bell text-white/40"></i>
          </div>
          <p class="text-white/60 text-sm">No notifications yet</p>
          <p class="text-white/40 text-xs mt-1">We'll notify you when something important happens</p>
        </div>
        @endforelse
      </div>

      <div class="mt-4 pt-4 border-t border-white/10 flex items-center justify-between gap-3">
        <a href="{{ route('user.notifications') }}" class="text-eni-yellow text-sm hover:underline flex items-center gap-1">
          <span>View All</span>
          <i class="fas fa-arrow-right text-xs"></i>
        </a>
        <button onclick="markAllNotificationsAsRead()" class="text-white/60 hover:text-white text-xs flex items-center gap-1 transition-colors">
          <i class="fas fa-check-double"></i>
          <span>Mark All as Read</span>
        </button>
      </div>
    </div>
  </div>

  <script>
    function toggleNotifications() {
      const panel = document.getElementById('notificationsPanel');
      panel.classList.toggle('hidden');
    }

    function toggleProfileMenu() {
      const menu = document.getElementById('profileMenu');
      menu.classList.toggle('hidden');
    }

    // Mark notification as read when clicked (for quick dropdown actions)
    async function markNotificationAsRead(notificationId) {
      try {
        await fetch(`{{ route("user.notifications.mark-read", ":id") }}`.replace(':id', notificationId), {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          }
        });
      } catch (error) {
        console.error('Error marking notification as read:', error);
      }
    }

    // Mark all notifications as read
    async function markAllNotificationsAsRead() {
      try {
        const response = await fetch('{{ route("user.notifications.mark-all-read") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          }
        });

        if (response.ok) {
          // Remove all unread indicators
          document.querySelectorAll('.unread-dot').forEach(dot => dot.remove());
          // Update the unread count badge
          const badge = document.querySelector('#notificationsPanel .bg-eni-yellow');
          if (badge) badge.textContent = '0 unread';
          // Reload to reflect changes
          window.location.reload();
        }
      } catch (error) {
        console.error('Error marking all notifications as read:', error);
      }
    }

    // Claim Signup Bonus Function
    async function claimSignupBonus(button, event) {
      event.stopPropagation();
      event.preventDefault();

      const originalText = button.innerHTML;
      button.disabled = true;
      button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Claiming...</span>';

      try {
        const response = await fetch('{{ route("user.claim-signup-bonus") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
          }
        });

        const data = await response.json();

        if (data.success) {
          // Show success state
          button.innerHTML = '<i class="fas fa-check"></i> <span>Claimed!</span>';
          button.classList.remove('bg-eni-yellow', 'hover:bg-yellow-400');
          button.classList.add('bg-green-500');

          // Show alert
          alert('🎉 ' + data.message);

          // Reload page to update balance and notifications
          setTimeout(() => {
            window.location.reload();
          }, 1500);
        } else {
          throw new Error(data.message || 'Failed to claim bonus');
        }
      } catch (error) {
        console.error('Error claiming bonus:', error);
        alert('❌ ' + error.message);
        button.disabled = false;
        button.innerHTML = originalText;
      }
    }

    // Close notifications when clicking outside
    document.addEventListener('click', function(event) {
      const panel = document.getElementById('notificationsPanel');
      const button = event.target.closest('[aria-label="notifications"]');

      if (!panel.contains(event.target) && !button) {
        panel.classList.add('hidden');
      }
    });

    // Close profile menu when clicking outside
    document.addEventListener('click', function(event) {
      const menu = document.getElementById('profileMenu');
      const button = event.target.closest('button[onclick="toggleProfileMenu()"]');

      if (!button && !menu.contains(event.target)) {
        menu.classList.add('hidden');
      }
    });

    // Auto-hide floating navigation on scroll
    let lastScrollTop = 0;
    let scrollThreshold = 10; // Minimum scroll distance to trigger hide/show
    let isScrolling = false;

    window.addEventListener('scroll', function() {
      if (!isScrolling) {
        window.requestAnimationFrame(function() {
          const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
          const floatingNav = document.getElementById('floatingNav');

          // Only react to significant scroll movements
          if (Math.abs(currentScroll - lastScrollTop) > scrollThreshold) {
            if (currentScroll > lastScrollTop && currentScroll > 100) {
              // Scrolling down & past initial viewport - hide nav
              floatingNav.style.transform = 'translateY(120%)';
            } else {
              // Scrolling up or near top - show nav
              floatingNav.style.transform = 'translateY(0)';
            }
            lastScrollTop = currentScroll;
          }

          isScrolling = false;
        });
      }
      isScrolling = true;
    });

    // Show navigation when user stops scrolling for a moment
    let scrollTimer = null;
    window.addEventListener('scroll', function() {
      const floatingNav = document.getElementById('floatingNav');

      // Clear the timer if it exists
      if (scrollTimer !== null) {
        clearTimeout(scrollTimer);
      }

      // Set a timer to show nav after scrolling stops
      scrollTimer = setTimeout(function() {
        floatingNav.style.transform = 'translateY(0)';
      }, 1500); // Show nav 1.5 seconds after scrolling stops
    });

    // Christmas Snowfall Animation
    function createSnowflakes() {
      const container = document.getElementById('snowContainer');
      if (!container) return;

      for (let i = 0; i < 30; i++) {
        const snowflake = document.createElement('div');
        snowflake.className = 'snowflake';
        snowflake.style.left = Math.random() * 100 + '%';
        snowflake.style.animationDuration = (Math.random() * 10 + 10) + 's';
        snowflake.style.animationDelay = Math.random() * 5 + 's';
        snowflake.style.opacity = Math.random() * 0.5 + 0.5;
        snowflake.style.width = (Math.random() * 8 + 5) + 'px';
        snowflake.style.height = snowflake.style.width;

        container.appendChild(snowflake);
      }
    }

    // Initialize snowflakes on page load
    document.addEventListener('DOMContentLoaded', createSnowflakes);

    // Congratulatory Text Animation
    function showCongratulatoryText() {
      const container = document.getElementById('congratsContainer');
      const text = document.getElementById('congratsText');
      if (!container || !text) return;

      let slideCount = 0;
      const maxSlides = 4;

      // Show the container
      container.style.display = 'block';

      // Function to handle each slide iteration
      function slideIteration() {
        slideCount++;
        
        if (slideCount < maxSlides) {
          // Reset animation by removing and re-adding it
          text.style.animation = 'none';
          // Force a reflow to reset the animation
          void text.offsetWidth;
          // Re-apply animation
          text.style.animation = 'slideLeft 10s linear';
          
          // Wait for animation to complete then run next iteration
          setTimeout(slideIteration, 10000);
        } else {
          // After 4 slides, fade out and hide
          setTimeout(function() {
            container.classList.add('fade-out');
            setTimeout(function() {
              container.style.display = 'none';
              container.classList.remove('fade-out');
              slideCount = 0; // Reset for next time
            }, 500); // Wait for fade out animation
          }, 10000); // Wait for last slide to complete
        }
      }

      // Start the first slide
      slideIteration();
    }

    // Show congratulatory text on page load
    document.addEventListener('DOMContentLoaded', function() {
      // Show immediately on load
      setTimeout(showCongratulatoryText, 1000); // Show after 1 second

      // Show every minute (60000 milliseconds)
      setInterval(showCongratulatoryText, 60000);
    });
  </script>

  <!-- Attendance Modal Component -->
  @include('components.attendance-modal', [
      'showModal' => $showAttendanceModal ?? false,
      'currentMonthTickets' => $currentMonthTickets ?? 0,
      'currentMonthAttendance' => $currentMonthAttendance ?? 0,
      'currentMonthDays' => $currentMonthDays ?? now()->daysInMonth,
      'attendanceDates' => $attendanceDates ?? []
  ])

  <!-- Daily Promo Popup -->
  <!--
    The z-index here is set to the maximum allowed in browsers (2147483647) to guarantee the modal is always on top.
    If you add new overlays, use a lower z-index or update this value accordingly.
  -->
  <div id="dailyPromoModal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-[2147483647] hidden items-center justify-center p-4">
    <div class="relative max-w-md w-full animate-bounce-in">
      <!-- Close Button -->
      <button onclick="closeDailyPromo()" class="absolute -top-3 -right-3 w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-lg hover:bg-gray-100 transition-colors z-10">
        <i class="fas fa-times text-gray-700 text-lg"></i>
      </button>
      <!-- Promo Image -->
      <img src="{{ asset('Card123.png') }}" alt="Special Promo" class="w-full h-auto rounded-2xl shadow-2xl cursor-pointer" onclick="closeDailyPromo()">
    </div>
  </div>

  <style>
    @keyframes bounce-in {
      0% { transform: scale(0.5); opacity: 0; }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); opacity: 1; }
    }
    .animate-bounce-in {
      animation: bounce-in 0.5s ease-out;
    }
  </style>

  <script>
    // Daily Promo Popup - Shows once per day
    function showDailyPromo() {
      const today = new Date().toDateString();
      const lastShown = localStorage.getItem('dailyPromoLastShown');
      
      if (lastShown !== today) {
        const modal = document.getElementById('dailyPromoModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        localStorage.setItem('dailyPromoLastShown', today);
      }
    }

    function closeDailyPromo() {
      const modal = document.getElementById('dailyPromoModal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    // Show promo after a short delay when page loads
    document.addEventListener('DOMContentLoaded', function() {
      setTimeout(showDailyPromo, 1000); // Show after 1 second
    });

    // Close on clicking outside the image
    document.getElementById('dailyPromoModal')?.addEventListener('click', function(e) {
      if (e.target === this) {
        closeDailyPromo();
      }
    });

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeDailyPromo();
      }
    });
  </script>
</body>
</html>
