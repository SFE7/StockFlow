<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OnboardingController extends Controller
{
    public function updateProgress(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'stage' => ['required', 'string', Rule::in([
                User::ONBOARDING_INTRO,
                User::ONBOARDING_TOUR,
                User::ONBOARDING_COMPLETED,
            ])],
            'step' => ['required', 'integer', 'min:0', 'max:20'],
        ]);

        $user = $request->user();
        $user->onboarding_stage = $validated['stage'];
        $user->onboarding_step = (int) $validated['step'];
        $user->save();

        return response()->json([
            'ok' => true,
            'stage' => $user->onboarding_stage,
            'step' => $user->onboarding_step,
        ]);
    }

    public function replay(Request $request): RedirectResponse
    {
        $user = $request->user();
        $user->onboarding_stage = User::ONBOARDING_INTRO;
        $user->onboarding_step = 0;
        $user->save();

        return redirect()->route('dashboard');
    }
}
