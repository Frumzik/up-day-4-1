<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Application;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, Application $application): RedirectResponse
    {
        $application->update($request->validated());

        return back()->with('success', 'Спасибо за отзыв!');
    }
}
