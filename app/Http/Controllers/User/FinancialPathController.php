<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\FinancialPathService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FinancialPathController extends Controller
{
    protected $financialPathService;

    public function __construct(FinancialPathService $financialPathService)
    {
        $this->financialPathService = $financialPathService;
    }

    /**
     * Display the Financial Path simulator dashboard
     */
    public function index()
    {
        $user = Auth::user();
        $accountBalance = $user->accountBalance();

        // Get break-even analysis for all packages
        $analysis = $this->financialPathService->breakEvenAnalysis($accountBalance);

        return view('user.financial-path', compact('analysis', 'accountBalance'));
    }

    /**
     * Get ROI projection for a specific package and amount
     * Used by AJAX for real-time calculator updates
     */
    public function getProjection(Request $request)
    {
        $validated = $request->validate([
            'package_id' => 'required|exists:investment_packages,id',
            'amount' => 'required|numeric|min:1',
            'days' => 'nullable|integer|min:1|max:365',
        ]);

        try {
            $projection = $this->financialPathService->getPackageProjection(
                $validated['package_id'],
                $validated['amount'],
                $validated['days'] ?? null
            );

            // Get milestones
            $milestones = $this->financialPathService->getMilestones(
                $validated['amount'],
                $projection['package']['dailyRate'],
                $projection['period']['days']
            );

            return response()->json([
                'success' => true,
                'projection' => $projection,
                'milestones' => $milestones,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Compare multiple investment scenarios
     */
    public function compareScenarios(Request $request)
    {
        $validated = $request->validate([
            'scenarios' => 'required|array|min:2|max:5',
            'scenarios.*.package_id' => 'required|exists:investment_packages,id',
            'scenarios.*.amount' => 'required|numeric|min:1',
            'scenarios.*.days' => 'nullable|integer|min:1|max:365',
        ]);

        try {
            $scenarios = [];
            foreach ($validated['scenarios'] as $scenario) {
                $package = \App\Models\InvestmentPackage::findOrFail($scenario['package_id']);
                $scenarios[] = [
                    'name' => $package->name,
                    'investment' => $scenario['amount'],
                    'dailyRate' => $package->daily_shares_rate,
                    'days' => $scenario['days'] ?? $package->effective_days ?? 90,
                ];
            }

            $comparison = $this->financialPathService->compareScenarios($scenarios);

            return response()->json([
                'success' => true,
                'comparison' => $comparison,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Calculate referral impact on earnings
     */
    public function getReferralImpact(Request $request)
    {
        $validated = $request->validate([
            'package_id' => 'required|exists:investment_packages,id',
            'amount' => 'required|numeric|min:1',
            'referral_count' => 'required|integer|min:0|max:50',
            'days' => 'nullable|integer|min:1|max:365',
        ]);

        try {
            $package = \App\Models\InvestmentPackage::findOrFail($validated['package_id']);

            $impact = $this->financialPathService->calculateReferralImpact(
                $validated['amount'],
                $package->daily_shares_rate,
                $validated['referral_count'],
                $package->referral_bonus_rate,
                $validated['days'] ?? $package->effective_days ?? 90
            );

            return response()->json([
                'success' => true,
                'impact' => $impact,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
