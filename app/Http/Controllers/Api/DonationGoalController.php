<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DonationGoal;
use App\Services\DonationGoalService;
use Illuminate\Http\JsonResponse;

/** Public, unauthenticated. The reward command is deliberately never exposed. */
class DonationGoalController extends Controller
{
    public function __construct(private readonly DonationGoalService $goals) {}

    public function index(): JsonResponse
    {
        $this->goals->check();

        return response()->json([
            'goals' => DonationGoal::orderByDesc('starts_at')->get()->map($this->goals->toArray(...)),
        ]);
    }

    public function active(): JsonResponse
    {
        $this->goals->check();
        $goal = DonationGoal::running()->first();

        return response()->json(['goal' => $goal ? $this->goals->toArray($goal) : null]);
    }
}
