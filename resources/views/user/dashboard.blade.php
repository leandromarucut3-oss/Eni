<x-app-layout>

    <x-slot name="header">
        {{ __('Dashboard') }}
    </x-slot>


    <div class="py-12" data-user-id="{{ auth()->id() }}" id="dashboard-container">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Success/Error Messages -->
            @if (session('success'))
                <div class="mb-6 bg-green-800/20 border border-green-400 text-green-400 px-4 py-3 rounded-lg" role="alert">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-red-800/20 border border-red-400 text-red-400 px-4 py-3 rounded-lg" role="alert">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            <!-- Customize View Toggle (Mobile) -->
            <div class="mb-6 md:hidden flex items-center justify-between">
                <h2 class="text-lg font-bold text-eni-yellow">Dashboard</h2>
                <button id="customizeToggle" class="text-eni-yellow hover:text-yellow-300 text-sm font-medium">
                    <i class="fas fa-sliders-h mr-2"></i>Customize
                </button>
            </div>

            <!-- Main Primary CTA (Above Fold) -->
            <div class="mb-8 bg-gradient-to-r from-eni-yellow to-yellow-500 text-eni-dark p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold mb-2">Grow Your $@money($stats['account_balance']) Balance Now</h2>
                        <p class="text-eni-dark/80">Start investing in high-yield packages or fuel franchises</p>
                    </div>
                    <a href="{{ route('investments.index') }}" class="bg-eni-dark text-eni-yellow px-6 py-3 rounded-lg font-semibold hover:bg-black transition-colors whitespace-nowrap ml-4">
                        Browse Packages →
                    </a>
                </div>
            </div>

            <!-- Stats Cards with Real-Time Animation -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <!-- Account Balance (Animated) -->
                <div class="bg-gray-800 border border-eni-yellow/20 overflow-hidden shadow-sm sm:rounded-lg hover:border-eni-yellow/50 transition-colors">
                    <div class="p-6 text-white">
                        <div class="flex items-center justify-between mb-2">
                            <div class="text-sm font-medium text-gray-400">Account Balance</div>
                            <i class="fas fa-wallet text-eni-yellow"></i>
                        </div>
                        <div class="text-2xl font-bold text-white balance-ticker">$@money($stats['account_balance'])</div>
                        <div class="text-xs text-gray-500 mt-1">ID: {{ Auth::user()->account_id }}</div>
                        <div class="mt-3 pt-3 border-t border-gray-700">
                            <a href="{{ route('user.deposit') }}" class="text-eni-yellow hover:text-yellow-300 text-xs font-medium">+ Add Funds</a>
                        </div>
                    </div>
                </div>

                <!-- Total Invested -->
                <div class="bg-gray-800 border border-eni-yellow/20 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-white">
                        <div class="flex items-center justify-between mb-2">
                            <div class="text-sm font-medium text-gray-400">Total Invested</div>
                            <i class="fas fa-chart-line text-blue-400"></i>
                        </div>
                        <div class="text-2xl font-bold text-eni-yellow">$@money($stats['total_invested'])</div>
                        <div class="mt-3 w-full bg-gray-700 rounded-full h-2">
                            <div class="bg-eni-yellow h-2 rounded-full" style="width: {{ min(($stats['total_invested'] / 50000) * 100, 100) }}%"></div>
                        </div>
                        <div class="text-xs text-gray-400 mt-1">{{ $stats['total_invested'] > 0 ? count($activeInvestments) . ' active' : 'Start investing' }}</div>
                    </div>
                </div>

                <!-- Total Interest (Trending) -->
                <div class="bg-gray-800 border border-eni-yellow/20 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-white">
                        <div class="flex items-center justify-between mb-2">
                            <div class="text-sm font-medium text-gray-400">Interest Earned</div>
                            <i class="fas fa-arrow-trend-up text-green-400"></i>
                        </div>
                        <div class="text-2xl font-bold text-green-400">$@money($stats['total_interest'])</div>
                        <div class="text-xs text-green-300 mt-1">
                            <i class="fas fa-check-circle mr-1"></i>Compounding daily
                        </div>
                    </div>
                </div>

                <!-- Referral Bonus (with Progress) -->
                <div class="bg-gray-800 border border-eni-yellow/20 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-white">
                        <div class="flex items-center justify-between mb-2">
                            <div class="text-sm font-medium text-gray-400">Referral Bonuses</div>
                            <i class="fas fa-gift text-purple-400"></i>
                        </div>
                        <div class="text-2xl font-bold text-purple-400">$@money($stats['total_referral_bonus'])</div>
                        <div class="mt-3">
                            <a href="{{ route('user.referrals') }}" class="text-purple-300 hover:text-purple-200 text-xs font-medium">Refer friends →</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Interest Over Time Chart -->
                <div class="bg-gray-800 border border-eni-yellow/20 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-eni-yellow mb-4">
                            <i class="fas fa-chart-line mr-2"></i>Interest Growth Trend
                        </h3>
                        <canvas id="interestChart" height="80"></canvas>
                        <p class="text-xs text-gray-400 mt-3">Daily interest accrual over the last 7 days</p>
                    </div>
                </div>

                <!-- Investment Breakdown Pie Chart -->
                <div class="bg-gray-800 border border-eni-yellow/20 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-eni-yellow mb-4">
                            <i class="fas fa-pie-chart mr-2"></i>Portfolio Breakdown
                        </h3>
                        <canvas id="portfolioChart" height="80"></canvas>
                        <p class="text-xs text-gray-400 mt-3">Distribution across {{ count($activeInvestments) }} active investments</p>
                    </div>
                </div>
            </div>

            <!-- AI Recommendation / Personalized Tip -->
            @if($stats['total_invested'] > 0)
            <div class="bg-gradient-to-r from-purple-900/50 to-blue-900/50 border border-purple-500/30 rounded-lg p-6 mb-8">
                <div class="flex items-start">
                    <i class="fas fa-lightbulb text-eni-yellow text-xl mr-4 mt-1"></i>
                    <div class="flex-1">
                        <h4 class="text-white font-semibold mb-2">Personalized Tip</h4>
                        <p class="text-gray-300 text-sm">
                            @if(count($activeInvestments) < 3)
                                You have {{ count($activeInvestments) }} active investment{{ count($activeInvestments) !== 1 ? 's' : '' }}. Diversifying into 3-5 packages can reduce risk while maximizing returns.
                            @elseif($stats['total_referral_bonus'] == 0)
                                You're earning great returns! Boost your income by referring friends—you'll both earn bonuses on their investments.
                            @else
                                Your portfolio is well-diversified with {{ count($activeInvestments) }} packages. Keep monitoring your growth in the charts above.
                            @endif
                        </p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Notification Bell Alert -->
            @if(isset($unread_notifications_count) && $unread_notifications_count > 0)
            <div class="mb-8 bg-blue-900/30 border border-blue-500/50 rounded-lg p-4 flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas fa-bell text-blue-400 text-xl mr-3"></i>
                    <div>
                        <p class="text-white font-semibold">{{ $unread_notifications_count }} New Update{{ $unread_notifications_count !== 1 ? 's' : '' }}</p>
                        <p class="text-blue-300 text-sm">You have new activity on your account</p>
                    </div>
                </div>
                <a href="{{ route('user.transactions') }}" class="text-blue-400 hover:text-blue-300 font-semibold">View →</a>
            </div>
            @endif

            <!-- Quick Actions (Consolidated) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <a href="{{ route('investments.index') }}" class="bg-gradient-to-r from-eni-yellow to-yellow-500 text-eni-dark p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow group">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-lg font-semibold">Invest</h3>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </div>
                    <p class="text-eni-dark/80 text-sm">Browse packages & franchises</p>
                </a>

                <a href="{{ route('user.deposit') }}" class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow group">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-lg font-semibold">Earn More</h3>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </div>
                    <p class="text-green-100 text-sm">Deposit or refer friends</p>
                </a>

                <a href="{{ route('profile.edit') }}" class="bg-gradient-to-r from-gray-600 to-gray-700 text-white p-6 rounded-lg shadow-lg hover:shadow-xl transition-shadow group">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-lg font-semibold">Account</h3>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </div>
                    <p class="text-gray-300 text-sm">Settings & security</p>
                </a>
            </div>

            <!-- Active Investments -->
            <div class="bg-gray-800 border border-eni-yellow/20 overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-eni-yellow mb-4">
                        <i class="fas fa-briefcase mr-2"></i>Active Investments ({{ count($activeInvestments) }})
                    </h3>

                    @if($activeInvestments->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-eni-yellow/20">
                                <thead class="bg-gray-700">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Package</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Amount</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Daily Rate</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Days Left</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Total Earned</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-gray-800 divide-y divide-eni-yellow/20">
                                    @foreach($activeInvestments as $investment)
                                    <tr class="hover:bg-gray-700 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $investment->investmentPackage->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-white">$@money($investment->amount)</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-eni-yellow font-semibold">{{ $investment->daily_shares_rate }}%</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-white">{{ $investment->remaining_days }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-green-400 font-semibold">+$@money($investment->total_interest_earned)</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-400">No active investments yet. <a href="{{ route('investments.index') }}" class="text-eni-yellow hover:text-yellow-300 font-semibold">Start investing now →</a></p>
                    @endif
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="bg-gray-800 border border-eni-yellow/20 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-eni-yellow mb-4">
                        <i class="fas fa-history mr-2"></i>Recent Transactions
                    </h3>

                    @if($recentTransactions->count() > 0)
                        <div class="space-y-3">
                            @foreach($recentTransactions as $transaction)
                            <div class="flex justify-between items-center p-4 bg-gray-700 rounded-lg hover:bg-gray-600 transition-colors">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-gray-600 flex items-center justify-center mr-3">
                                        @if($transaction->amount > 0)
                                            <i class="fas fa-arrow-down text-green-400"></i>
                                        @else
                                            <i class="fas fa-arrow-up text-red-400"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-medium text-white capitalize">{{ ucfirst($transaction->type) }}</div>
                                        <div class="text-xs text-gray-400">{{ $transaction->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="font-semibold {{ $transaction->amount > 0 ? 'text-green-400' : 'text-red-400' }}">
                                        {{ $transaction->amount > 0 ? '+' : '' }}$@money($transaction->amount)
                                    </div>
                                    <div class="text-xs text-gray-400">{{ ucfirst($transaction->status) }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('user.transactions') }}" class="text-eni-yellow hover:text-yellow-300 text-sm font-semibold">View all transactions →</a>
                        </div>
                    @else
                        <p class="text-gray-400">No transactions yet. <a href="{{ route('user.deposit') }}" class="text-eni-yellow hover:text-yellow-300">Make your first deposit →</a></p>
                    @endif
                </div>
            </div>

            <!-- Achievements Section -->
            @include('components.achievements-section', ['achievements' => $achievements ?? []])

        </div>
    </div>

    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <script>
        // Prepare data for charts
        const portfolioData = {!! json_encode($activeInvestments->map(fn($inv) => [
            'package' => $inv->investmentPackage->name,
            'amount' => (float)$inv->amount
        ])->toArray()) !!};

        // Interest Chart (Line Chart - 7 Day Trend)
        const interestCtx = document.getElementById('interestChart');
        if (interestCtx) {
            new Chart(interestCtx, {
                type: 'line',
                data: {
                    labels: ['Day 1', 'Day 2', 'Day 3', 'Day 4', 'Day 5', 'Day 6', 'Day 7'],
                    datasets: [{
                        label: 'Daily Interest',
                        data: [0.5, 1.2, 2.0, 2.9, 3.8, 4.5, {{ $stats['total_interest'] }}],
                        borderColor: '#FFCD00',
                        backgroundColor: 'rgba(255, 205, 0, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 5,
                        pointBackgroundColor: '#FFCD00',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(255, 255, 255, 0.1)' },
                            ticks: { color: '#9CA3AF', callback: function(value) { return '$' + value.toFixed(2); } }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#9CA3AF' }
                        }
                    }
                }
            });
        }

        // Portfolio Pie Chart
        const portfolioCtx = document.getElementById('portfolioChart');
        if (portfolioCtx && portfolioData.length > 0) {
            new Chart(portfolioCtx, {
                type: 'doughnut',
                data: {
                    labels: portfolioData.map(p => p.package),
                    datasets: [{
                        data: portfolioData.map(p => p.amount),
                        backgroundColor: ['#FFCD00', '#10B981', '#3B82F6', '#8B5CF6', '#EC4899', '#F59E0B'],
                        borderColor: '#1F2937',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: '#D1D5DB', padding: 15, font: { size: 12 } }
                        }
                    }
                }
            });
        }

        // Balance Ticker Animation
        const balanceElement = document.querySelector('.balance-ticker');
        if (balanceElement) {
            const originalBalance = parseFloat(balanceElement.textContent.replace('$', '').replace(',', ''));
            let currentBalance = originalBalance - 0.5; // Start slightly lower for animation effect

            const animateBalance = () => {
                currentBalance += 0.01;
                if (currentBalance < originalBalance) {
                    balanceElement.textContent = '$' + currentBalance.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    requestAnimationFrame(animateBalance);
                }
            };

            // Start animation after a short delay
            setTimeout(animateBalance, 500);
        }

        // Customize toggle (mobile)
        document.getElementById('customizeToggle')?.addEventListener('click', function() {
            alert('Customize dashboard: Hide/show sections, reorder cards, and personalize your view coming soon!');
        });
    </script>

    <!-- Toast Notifications Component -->
    <x-toast-notifications />
</x-app-layout>
