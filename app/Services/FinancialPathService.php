<?php

namespace App\Services;

use App\Models\InvestmentPackage;
use Carbon\Carbon;

/**
 * Financial Path Service
 * Provides ROI simulations and financial projections for investment planning
 * Inspired by Wealthfront-style planning tools
 */
class FinancialPathService
{
    /**
     * Calculate franchise ROI projection
     * Projects daily interest earnings over time with compounding
     *
     * @param float $initialInvestment Starting investment amount
     * @param float $dailyRate Daily interest rate (as percentage, e.g., 0.5 for 0.5%)
     * @param int $days Number of days to project
     * @param float $monthlyAdditionalInvestment Optional additional monthly investment
     * @return array Projection data with daily breakdowns
     */
    public function calculateFranchiseROI(
        float $initialInvestment,
        float $dailyRate,
        int $days = 90,
        float $monthlyAdditionalInvestment = 0
    ): array {
        $projections = [];
        $currentBalance = $initialInvestment;
        $totalInterestEarned = 0;
        $startDate = Carbon::now();

        // Daily rate as decimal (0.5% = 0.005)
        $dailyRateDecimal = $dailyRate / 100;

        for ($day = 1; $day <= $days; $day++) {
            $currentDate = $startDate->copy()->addDays($day - 1);

            // Calculate daily interest
            $dailyInterest = $currentBalance * $dailyRateDecimal;
            $currentBalance += $dailyInterest;
            $totalInterestEarned += $dailyInterest;

            // Add monthly investment on first day of each month
            if ($day > 1 && $currentDate->day === 1 && $monthlyAdditionalInvestment > 0) {
                $currentBalance += $monthlyAdditionalInvestment;
            }

            // Store weekly data points to reduce payload
            if ($day % 7 === 1 || $day === $days) {
                $projections[] = [
                    'day' => $day,
                    'date' => $currentDate->format('M d, Y'),
                    'balance' => round($currentBalance, 2),
                    'dailyInterest' => round($dailyInterest, 2),
                    'totalInterestEarned' => round($totalInterestEarned, 2),
                    'roi' => round((($totalInterestEarned / $initialInvestment) * 100), 2),
                ];
            }
        }

        return [
            'projections' => $projections,
            'finalBalance' => round($currentBalance, 2),
            'totalInterestEarned' => round($totalInterestEarned, 2),
            'roi' => round((($totalInterestEarned / $initialInvestment) * 100), 2),
            'roiAnnualized' => round((($totalInterestEarned / $initialInvestment) * (365 / $days)) * 100, 2),
            'period' => [
                'startDate' => $startDate->format('M d, Y'),
                'endDate' => $startDate->copy()->addDays($days - 1)->format('M d, Y'),
                'days' => $days,
            ]
        ];
    }

    /**
     * Compare multiple investment scenarios
     * Shows side-by-side comparison of different investment strategies
     *
     * @param array $scenarios Array of scenario configurations
     * @return array Comparison data
     */
    public function compareScenarios(array $scenarios): array {
        $comparisons = [];

        foreach ($scenarios as $scenario) {
            $result = $this->calculateFranchiseROI(
                $scenario['investment'] ?? 1000,
                $scenario['dailyRate'] ?? 0.5,
                $scenario['days'] ?? 90,
                $scenario['monthlyAddition'] ?? 0
            );

            $comparisons[] = [
                'name' => $scenario['name'] ?? 'Scenario',
                'investment' => $scenario['investment'] ?? 1000,
                'dailyRate' => $scenario['dailyRate'] ?? 0.5,
                'finalBalance' => $result['finalBalance'],
                'totalInterestEarned' => $result['totalInterestEarned'],
                'roi' => $result['roi'],
                'roiAnnualized' => $result['roiAnnualized'],
            ];
        }

        return [
            'scenarios' => $comparisons,
            'bestPerformer' => collect($comparisons)->sortByDesc('roi')->first(),
            'totalInvestment' => collect($comparisons)->sum('investment'),
            'combinedInterest' => collect($comparisons)->sum('totalInterestEarned'),
        ];
    }

    /**
     * Get package-specific ROI projection
     * Uses actual package data for realistic projections
     *
     * @param int $packageId Investment package ID
     * @param float $investmentAmount Amount to invest
     * @param int $days Days to project (default to package effective days)
     * @return array Package-specific projection
     */
    public function getPackageProjection(int $packageId, float $investmentAmount, int $days = null): array {
        $package = InvestmentPackage::findOrFail($packageId);

        $days = $days ?? $package->effective_days ?? 90;

        $result = $this->calculateFranchiseROI(
            $investmentAmount,
            $package->daily_shares_rate,
            $days
        );

        return array_merge($result, [
            'package' => [
                'id' => $package->id,
                'name' => $package->name,
                'minAmount' => $package->min_amount,
                'maxAmount' => $package->max_amount,
                'dailyRate' => $package->daily_shares_rate,
                'effectiveDays' => $package->effective_days,
                'referralBonus' => $package->referral_bonus_rate,
            ]
        ]);
    }

    /**
     * Calculate referral bonus impact
     * Shows how referrals compound earnings
     *
     * @param float $investmentAmount Initial investment
     * @param float $dailyRate Daily interest rate
     * @param int $referralCount Number of successful referrals
     * @param float $referralRate Referral bonus rate (as percentage)
     * @param int $days Days to project
     * @return array Referral impact data
     */
    public function calculateReferralImpact(
        float $investmentAmount,
        float $dailyRate,
        int $referralCount = 0,
        float $referralRate = 10,
        int $days = 90
    ): array {
        // Calculate base investment ROI
        $baseROI = $this->calculateFranchiseROI($investmentAmount, $dailyRate, $days);

        // Calculate referral bonuses
        $referralBonus = ($investmentAmount * ($referralRate / 100)) * $referralCount;

        // If we have referrals, add them as additional investments on day 30, 60, etc
        $adjustedROI = $this->calculateFranchiseROI(
            $investmentAmount + $referralBonus,
            $dailyRate,
            $days
        );

        return [
            'baseProjection' => $baseROI,
            'referralBonus' => round($referralBonus, 2),
            'referralCount' => $referralCount,
            'adjustedProjection' => $adjustedROI,
            'referralImpact' => [
                'additionalEarnings' => round($adjustedROI['totalInterestEarned'] - $baseROI['totalInterestEarned'], 2),
                'percentageIncrease' => round((($adjustedROI['totalInterestEarned'] - $baseROI['totalInterestEarned']) / $baseROI['totalInterestEarned']) * 100, 2) ?? 0,
            ]
        ];
    }

    /**
     * Generate milestones for a financial path
     * Shows key achievement points
     *
     * @param float $investmentAmount Initial investment
     * @param float $dailyRate Daily interest rate
     * @param int $days Days to project
     * @return array Milestone data
     */
    public function getMilestones(
        float $investmentAmount,
        float $dailyRate,
        int $days = 90
    ): array {
        $projection = $this->calculateFranchiseROI($investmentAmount, $dailyRate, $days);
        $milestones = [];

        // Key percentage milestones
        $targets = [0.25, 0.5, 1.0, 2.0, 5.0, 10.0]; // 0.25%, 0.5%, 1%, 2%, 5%, 10% ROI

        foreach ($targets as $targetROI) {
            $targetBalance = $investmentAmount * (1 + ($targetROI / 100));

            // Find when this milestone is reached
            $dailyRateDecimal = $dailyRate / 100;
            $daysToTarget = 0;

            if ($targetROI > 0) {
                // Using compound interest formula: A = P(1 + r)^n
                // Solving for n: n = log(A/P) / log(1 + r)
                $daysToTarget = ceil(log($targetBalance / $investmentAmount) / log(1 + $dailyRateDecimal));
            }

            if ($daysToTarget > 0 && $daysToTarget <= $days) {
                $milestones[] = [
                    'roi' => $targetROI,
                    'balance' => round($targetBalance, 2),
                    'daysToReach' => $daysToTarget,
                    'date' => Carbon::now()->addDays($daysToTarget)->format('M d, Y'),
                    'description' => $targetROI . '% ROI achieved',
                ];
            }
        }

        return $milestones;
    }

    /**
     * Calculate break-even analysis for multiple packages
     * Helps users understand which packages suit their needs best
     *
     * @param float $availableBalance User's available balance
     * @return array Break-even analysis
     */
    public function breakEvenAnalysis(float $availableBalance): array {
        $packages = InvestmentPackage::active()->get();
        $analysis = [];

        foreach ($packages as $package) {
            // Calculate if user can invest minimum required
            $canInvest = $availableBalance >= $package->min_amount;

            // Calculate ROI for min and max amounts
            $minProjection = $this->calculateFranchiseROI(
                $package->min_amount,
                $package->daily_shares_rate,
                $package->effective_days ?? 90
            );

            $maxAmount = min($package->max_amount, $availableBalance);
            $maxProjection = $this->calculateFranchiseROI(
                $maxAmount,
                $package->daily_shares_rate,
                $package->effective_days ?? 90
            );

            $analysis[] = [
                'package' => [
                    'id' => $package->id,
                    'name' => $package->name,
                    'minAmount' => $package->min_amount,
                    'maxAmount' => $package->max_amount,
                ],
                'canInvest' => $canInvest,
                'minProjection' => $minProjection,
                'maxProjection' => $maxProjection,
                'recommendedAmount' => min($availableBalance, $package->max_amount),
                'recommendation' => $this->generateRecommendation($availableBalance, $package),
            ];
        }

        return [
            'userBalance' => $availableBalance,
            'packages' => $analysis,
        ];
    }

    /**
     * Generate personalized recommendation for a package
     */
    private function generateRecommendation(float $balance, InvestmentPackage $package): string {
        if ($balance < $package->min_amount) {
            $shortfall = $package->min_amount - $balance;
            return "You need \${$shortfall} more to invest in this package.";
        }

        if ($balance > $package->max_amount) {
            return "You can invest the maximum of \${$package->max_amount} in this package.";
        }

        return "You can invest between \${$package->min_amount} and \${$balance} in this package.";
    }
}
