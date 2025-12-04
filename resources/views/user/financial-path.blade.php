<x-app-layout>
    <x-slot name="header">
        {{ __('Financial Path Simulator') }}
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Hero Section -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-eni-yellow/10 to-blue-500/10 border border-eni-yellow/30 rounded-lg p-8">
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">Financial Path Simulator</h1>
                    <p class="text-gray-300 text-lg mb-4">Plan your investment journey with detailed ROI projections and scenario analysis</p>
                    <p class="text-gray-400 text-sm">Your available balance: <span class="font-bold text-eni-yellow">${{ number_format($accountBalance, 2) }}</span></p>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gray-800 border border-eni-yellow/20 rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-400 mb-2">Total Packages</h3>
                    <p class="text-3xl font-bold text-eni-yellow">{{ count($analysis['packages']) }}</p>
                    <p class="text-xs text-gray-500 mt-2">Available for investment</p>
                </div>
                <div class="bg-gray-800 border border-eni-yellow/20 rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-400 mb-2">Your Balance</h3>
                    <p class="text-3xl font-bold text-green-400">${{ number_format($accountBalance, 2) }}</p>
                    <p class="text-xs text-gray-500 mt-2">Ready to invest</p>
                </div>
                <div class="bg-gray-800 border border-eni-yellow/20 rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-400 mb-2">Planning Tool</h3>
                    <p class="text-3xl font-bold text-blue-400">ROI</p>
                    <p class="text-xs text-gray-500 mt-2">Wealthfront-style analysis</p>
                </div>
            </div>

            <!-- Tab Navigation with Accessibility -->
            <div class="mb-8 border-b border-gray-700">
                <div role="tablist" class="flex gap-4 overflow-x-auto pb-4" aria-label="Financial Path Tabs">
                    <button role="tab"
                            id="tab-calculator"
                            aria-selected="true"
                            aria-controls="panel-calculator"
                            class="tab-button whitespace-nowrap px-4 py-2 font-medium text-eni-yellow border-b-2 border-eni-yellow transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-eni-yellow"
                            onclick="switchTab('calculator')">
                        <i class="fas fa-calculator mr-2"></i>ROI Calculator
                    </button>
                    <button role="tab"
                            id="tab-comparison"
                            aria-selected="false"
                            aria-controls="panel-comparison"
                            class="tab-button whitespace-nowrap px-4 py-2 font-medium text-gray-400 hover:text-white border-b-2 border-transparent transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-eni-yellow"
                            onclick="switchTab('comparison')">
                        <i class="fas fa-chart-bar mr-2"></i>Compare Packages
                    </button>
                    <button role="tab"
                            id="tab-referral"
                            aria-selected="false"
                            aria-controls="panel-referral"
                            class="tab-button whitespace-nowrap px-4 py-2 font-medium text-gray-400 hover:text-white border-b-2 border-transparent transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-eni-yellow"
                            onclick="switchTab('referral')">
                        <i class="fas fa-gift mr-2"></i>Referral Impact
                    </button>
                </div>
            </div>

            <!-- ROI Calculator Tab -->
            <div id="panel-calculator" role="tabpanel" aria-labelledby="tab-calculator" class="mb-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Input Form -->
                    <div class="lg:col-span-1">
                        <div class="bg-gray-800 border border-gray-700 rounded-lg p-6 sticky top-6">
                            <h2 class="text-xl font-bold text-white mb-6">ROI Calculator</h2>

                            <!-- Package Selection -->
                            <div class="mb-6">
                                <label for="calculator-package" class="block text-sm font-medium text-gray-300 mb-2">
                                    Select Package <span aria-label="required" class="text-red-500">*</span>
                                </label>
                                <select id="calculator-package"
                                        class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:outline-none focus:ring-2 focus:ring-eni-yellow transition-colors"
                                        aria-describedby="package-help"
                                        onchange="updateProjection()">
                                    <option value="">Choose a package...</option>
                                    @foreach($analysis['packages'] as $pkg)
                                        <option value="{{ $pkg['package']['id'] }}"
                                                data-min="{{ $pkg['package']['minAmount'] }}"
                                                data-max="{{ $pkg['package']['maxAmount'] }}"
                                                data-daily="{{ $pkg['package']['dailyRate'] }}">
                                            {{ $pkg['package']['name'] }} ({{ $pkg['package']['minAmount'] }}–{{ $pkg['package']['maxAmount'] }})
                                        </option>
                                    @endforeach
                                </select>
                                <p id="package-help" class="text-xs text-gray-500 mt-1">Choose from available investment packages</p>
                            </div>

                            <!-- Investment Amount -->
                            <div class="mb-6">
                                <label for="calculator-amount" class="block text-sm font-medium text-gray-300 mb-2">
                                    Investment Amount <span aria-label="required" class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3 top-2 text-gray-400">$</span>
                                    <input type="number"
                                           id="calculator-amount"
                                           placeholder="Enter amount"
                                           min="1"
                                           step="0.01"
                                           value="1000"
                                           class="w-full bg-gray-700 border border-gray-600 rounded-lg pl-7 pr-3 py-2 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-eni-yellow transition-colors"
                                           aria-describedby="amount-help"
                                           onchange="updateProjection()"
                                           oninput="updateProjection()">
                                </div>
                                <p id="amount-help" class="text-xs text-gray-500 mt-1">Within package minimum and maximum limits</p>
                            </div>

                            <!-- Investment Period -->
                            <div class="mb-6">
                                <label for="calculator-days" class="block text-sm font-medium text-gray-300 mb-2">
                                    Investment Period
                                </label>
                                <div class="flex gap-2">
                                    <input type="range"
                                           id="calculator-days"
                                           min="30"
                                           max="365"
                                           value="90"
                                           step="1"
                                           class="flex-1 accent-eni-yellow"
                                           aria-describedby="days-value"
                                           onchange="updateProjection()"
                                           oninput="updateDaysDisplay()">
                                    <span id="days-value" class="text-sm font-medium text-eni-yellow min-w-[3rem]">90 days</span>
                                </div>
                            </div>

                            <!-- Calculate Button -->
                            <button onclick="updateProjection()"
                                    class="w-full bg-eni-yellow text-eni-dark font-bold py-2 rounded-lg hover:bg-yellow-400 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-eni-yellow"
                                    aria-label="Calculate ROI projection">
                                <i class="fas fa-sync mr-2"></i>Calculate Projection
                            </button>
                        </div>
                    </div>

                    <!-- Results Display -->
                    <div class="lg:col-span-2">
                        <div id="projection-results" class="bg-gray-800 border border-gray-700 rounded-lg p-6 min-h-[400px]">
                            <div class="text-center text-gray-400 py-12">
                                <i class="fas fa-chart-line text-4xl mb-4 opacity-50"></i>
                                <p>Select a package and enter an amount to see your ROI projection</p>
                            </div>
                        </div>

                        <!-- Milestones -->
                        <div id="milestones-section" class="mt-8 hidden">
                            <h3 class="text-lg font-bold text-white mb-4">
                                <i class="fas fa-flag-checkered text-eni-yellow mr-2"></i>Achievement Milestones
                            </h3>
                            <div id="milestones-list" class="space-y-3">
                                <!-- Populated by JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Compare Packages Tab -->
            <div id="panel-comparison" role="tabpanel" aria-labelledby="tab-comparison" class="hidden mb-8">
                <div class="bg-gray-800 border border-gray-700 rounded-lg p-6">
                    <h2 class="text-xl font-bold text-white mb-6">Package Comparison</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        @foreach($analysis['packages'] as $pkg)
                        <div class="border border-gray-700 rounded-lg p-6">
                            <h3 class="text-lg font-bold text-eni-yellow mb-4">{{ $pkg['package']['name'] }}</h3>

                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Min Investment:</span>
                                    <span class="font-medium">${{ number_format($pkg['package']['minAmount'], 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Max Investment:</span>
                                    <span class="font-medium">${{ number_format($pkg['package']['maxAmount'], 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Daily Rate:</span>
                                    <span class="font-medium text-green-400">{{ $pkg['package']['dailyRate'] }}%</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Period:</span>
                                    <span class="font-medium">{{ $pkg['package']['effectiveDays'] }} days</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Referral Rate:</span>
                                    <span class="font-medium text-purple-400">{{ $pkg['package']['referralBonus'] }}%</span>
                                </div>

                                <div class="pt-4 border-t border-gray-700">
                                    <div class="text-center">
                                        @if($pkg['canInvest'])
                                            <a href="{{ route('user.deposit') }}"
                                               class="inline-block bg-eni-yellow text-eni-dark px-6 py-2 rounded-lg font-semibold hover:bg-yellow-400 transition-colors">
                                                Invest Now
                                            </a>
                                        @else
                                            <p class="text-gray-400">
                                                Need ${{ number_format($pkg['package']['minAmount'] - $accountBalance, 2) }} more
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Referral Impact Tab -->
            <div id="panel-referral" role="tabpanel" aria-labelledby="tab-referral" class="hidden mb-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Input Form -->
                    <div class="lg:col-span-1">
                        <div class="bg-gray-800 border border-gray-700 rounded-lg p-6 sticky top-6">
                            <h2 class="text-xl font-bold text-white mb-6">Referral Impact</h2>

                            <div class="mb-6">
                                <label for="referral-package" class="block text-sm font-medium text-gray-300 mb-2">
                                    Package <span aria-label="required" class="text-red-500">*</span>
                                </label>
                                <select id="referral-package"
                                        class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:outline-none focus:ring-2 focus:ring-eni-yellow transition-colors"
                                        onchange="updateReferralImpact()">
                                    <option value="">Select package...</option>
                                    @foreach($analysis['packages'] as $pkg)
                                        <option value="{{ $pkg['package']['id'] }}">{{ $pkg['package']['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-6">
                                <label for="referral-amount" class="block text-sm font-medium text-gray-300 mb-2">
                                    Investment Amount <span aria-label="required" class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3 top-2 text-gray-400">$</span>
                                    <input type="number"
                                           id="referral-amount"
                                           placeholder="1000"
                                           min="1"
                                           value="1000"
                                           class="w-full bg-gray-700 border border-gray-600 rounded-lg pl-7 pr-3 py-2 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-eni-yellow transition-colors"
                                           onchange="updateReferralImpact()"
                                           oninput="updateReferralImpact()">
                                </div>
                            </div>

                            <div class="mb-6">
                                <label for="referral-count" class="block text-sm font-medium text-gray-300 mb-2">
                                    Number of Referrals
                                </label>
                                <div class="flex gap-2">
                                    <input type="range"
                                           id="referral-count"
                                           min="0"
                                           max="20"
                                           value="0"
                                           class="flex-1 accent-eni-yellow"
                                           onchange="updateReferralImpact()"
                                           oninput="updateReferralCount()">
                                    <span id="referral-count-value" class="text-sm font-medium text-eni-yellow min-w-[3rem]">0</span>
                                </div>
                            </div>

                            <button onclick="updateReferralImpact()"
                                    class="w-full bg-eni-yellow text-eni-dark font-bold py-2 rounded-lg hover:bg-yellow-400 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-eni-yellow">
                                <i class="fas fa-sync mr-2"></i>Calculate Impact
                            </button>
                        </div>
                    </div>

                    <!-- Results -->
                    <div id="referral-results" class="lg:col-span-2">
                        <div class="bg-gray-800 border border-gray-700 rounded-lg p-6 min-h-[400px]">
                            <div class="text-center text-gray-400 py-12">
                                <i class="fas fa-gift text-4xl mb-4 opacity-50"></i>
                                <p>Set referral parameters to see impact on earnings</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Accessibility Info -->
            <div class="mt-12 bg-blue-900/20 border border-blue-500/30 rounded-lg p-6">
                <h3 class="text-lg font-bold text-blue-300 mb-3">
                    <i class="fas fa-universal-access mr-2"></i>Accessibility Features
                </h3>
                <ul class="text-sm text-gray-300 space-y-2">
                    <li>✓ Full keyboard navigation support</li>
                    <li>✓ ARIA labels and descriptions for all inputs</li>
                    <li>✓ High contrast color scheme (WCAG AA compliant)</li>
                    <li>✓ Screen reader optimized</li>
                    <li>✓ Mobile responsive and touch-friendly</li>
                    <li>✓ Focus indicators on all interactive elements</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        // Tab switching with accessibility
        function switchTab(tabName) {
            // Hide all panels
            document.querySelectorAll('[role="tabpanel"]').forEach(panel => {
                panel.classList.add('hidden');
            });

            // Update all tabs to unselected
            document.querySelectorAll('[role="tab"]').forEach(tab => {
                tab.setAttribute('aria-selected', 'false');
                tab.classList.remove('text-eni-yellow', 'border-eni-yellow');
                tab.classList.add('text-gray-400', 'border-transparent');
            });

            // Show selected panel
            document.getElementById('panel-' + tabName).classList.remove('hidden');

            // Update selected tab
            const selectedTab = document.getElementById('tab-' + tabName);
            selectedTab.setAttribute('aria-selected', 'true');
            selectedTab.classList.remove('text-gray-400', 'border-transparent');
            selectedTab.classList.add('text-eni-yellow', 'border-eni-yellow');
        }

        // Update days display
        function updateDaysDisplay() {
            const days = document.getElementById('calculator-days').value;
            document.getElementById('days-value').textContent = days + ' day' + (days != 1 ? 's' : '');
        }

        // Update referral count display
        function updateReferralCount() {
            const count = document.getElementById('referral-count').value;
            document.getElementById('referral-count-value').textContent = count;
        }

        // Get projection via AJAX
        function updateProjection() {
            const packageId = document.getElementById('calculator-package').value;
            const amount = parseFloat(document.getElementById('calculator-amount').value);
            const days = document.getElementById('calculator-days').value;

            if (!packageId || !amount) {
                document.getElementById('projection-results').innerHTML = `
                    <div class="text-center text-gray-400 py-12">
                        <i class="fas fa-chart-line text-4xl mb-4 opacity-50"></i>
                        <p>Select a package and enter an amount to see your ROI projection</p>
                    </div>
                `;
                return;
            }

            fetch('{{ route("financial-path.projection") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ package_id: packageId, amount, days })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    displayProjection(data.projection);
                    displayMilestones(data.milestones);
                } else {
                    document.getElementById('projection-results').innerHTML = `
                        <div class="text-red-400 p-4 bg-red-900/20 rounded-lg">
                            Error: ${data.message}
                        </div>
                    `;
                }
            })
            .catch(err => console.error(err));
        }

        // Display projection results
        function displayProjection(projection) {
            const p = projection;
            let html = `
                <div class="space-y-6">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-gray-700/50 rounded-lg p-4">
                            <p class="text-gray-400 text-sm">Final Balance</p>
                            <p class="text-2xl font-bold text-eni-yellow">$${p.finalBalance.toLocaleString('en-US', {maximumFractionDigits: 2})}</p>
                        </div>
                        <div class="bg-gray-700/50 rounded-lg p-4">
                            <p class="text-gray-400 text-sm">Total Interest</p>
                            <p class="text-2xl font-bold text-green-400">$${p.totalInterestEarned.toLocaleString('en-US', {maximumFractionDigits: 2})}</p>
                        </div>
                        <div class="bg-gray-700/50 rounded-lg p-4">
                            <p class="text-gray-400 text-sm">ROI</p>
                            <p class="text-2xl font-bold text-blue-400">${p.roi.toFixed(2)}%</p>
                        </div>
                        <div class="bg-gray-700/50 rounded-lg p-4">
                            <p class="text-gray-400 text-sm">Annualized ROI</p>
                            <p class="text-2xl font-bold text-purple-400">${p.roiAnnualized.toFixed(2)}%</p>
                        </div>
                    </div>

                    <div class="bg-gray-700/30 border border-gray-600 rounded-lg p-4">
                        <p class="text-gray-400 text-sm mb-2">Timeline</p>
                        <p class="text-white">${p.period.startDate} → ${p.period.endDate}</p>
                        <p class="text-gray-500 text-sm mt-1">${p.period.days} day period</p>
                    </div>

                    <div class="bg-gradient-to-r from-eni-yellow/10 to-transparent border border-eni-yellow/20 rounded-lg p-4">
                        <p class="text-white font-semibold">
                            <i class="fas fa-info-circle text-eni-yellow mr-2"></i>
                            Your investment of $${parseFloat(document.getElementById('calculator-amount').value).toLocaleString('en-US', {maximumFractionDigits: 2})}
                            could grow to $${p.finalBalance.toLocaleString('en-US', {maximumFractionDigits: 2})} in ${p.period.days} days.
                        </p>
                    </div>
                </div>
            `;
            document.getElementById('projection-results').innerHTML = html;
        }

        // Display milestones
        function displayMilestones(milestones) {
            if (milestones.length === 0) {
                document.getElementById('milestones-section').classList.add('hidden');
                return;
            }

            document.getElementById('milestones-section').classList.remove('hidden');
            let html = '';
            milestones.forEach(m => {
                html += `
                    <div class="border border-gray-700 bg-gray-700/30 rounded-lg p-4 flex items-center gap-4">
                        <div class="text-2xl font-bold text-eni-yellow min-w-[4rem]">${m.roi}%</div>
                        <div class="flex-1">
                            <p class="font-semibold text-white">${m.description}</p>
                            <p class="text-sm text-gray-400">In ${m.daysToReach} days (${m.date})</p>
                        </div>
                        <div class="text-right">
                            <p class="text-eni-yellow font-bold">$${m.balance.toLocaleString('en-US', {maximumFractionDigits: 2})}</p>
                        </div>
                    </div>
                `;
            });
            document.getElementById('milestones-list').innerHTML = html;
        }

        // Calculate referral impact
        function updateReferralImpact() {
            const packageId = document.getElementById('referral-package').value;
            const amount = parseFloat(document.getElementById('referral-amount').value);
            const referralCount = parseInt(document.getElementById('referral-count').value);

            if (!packageId || !amount) return;

            fetch('{{ route("financial-path.referral-impact") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ package_id: packageId, amount, referral_count: referralCount })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    displayReferralImpact(data.impact);
                }
            })
            .catch(err => console.error(err));
        }

        // Display referral impact
        function displayReferralImpact(impact) {
            const base = impact.baseProjection;
            const adj = impact.adjustedProjection;
            const ref = impact.referralImpact;

            let html = `
                <div class="space-y-6">
                    <div class="bg-blue-900/30 border border-blue-500/30 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-blue-300 mb-4">Base Investment (No Referrals)</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-400 text-sm">Final Balance</p>
                                <p class="text-xl font-bold text-white">$${base.finalBalance.toLocaleString('en-US', {maximumFractionDigits: 2})}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">Interest Earned</p>
                                <p class="text-xl font-bold text-green-400">$${base.totalInterestEarned.toLocaleString('en-US', {maximumFractionDigits: 2})}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-purple-900/30 border border-purple-500/30 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-purple-300 mb-4">With ${impact.referralCount} Referral${impact.referralCount !== 1 ? 's' : ''} (+$${impact.referralBonus.toLocaleString('en-US', {maximumFractionDigits: 2})})</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-gray-400 text-sm">Final Balance</p>
                                <p class="text-xl font-bold text-white">$${adj.finalBalance.toLocaleString('en-US', {maximumFractionDigits: 2})}</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">Interest Earned</p>
                                <p class="text-xl font-bold text-green-400">$${adj.totalInterestEarned.toLocaleString('en-US', {maximumFractionDigits: 2})}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-green-900/30 border border-green-500/30 rounded-lg p-6">
                        <h3 class="text-lg font-bold text-green-300 mb-4">Referral Impact</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-400">Additional Earnings:</span>
                                <span class="font-bold text-green-400">+$${ref.additionalEarnings.toLocaleString('en-US', {maximumFractionDigits: 2})}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Earnings Increase:</span>
                                <span class="font-bold text-green-400">+${ref.percentageIncrease.toFixed(1)}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.getElementById('referral-results').innerHTML = html;
        }
    </script>
</x-app-layout>
