<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(): View
    {
        return view('subscription.index', [
            'plans' => config('stockflow.plans'),
        ]);
    }
}
