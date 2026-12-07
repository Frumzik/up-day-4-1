<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Http\Requests\StoreApplicationRequest;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function create(): View
    {
        return view('applications.create', [
            'courses' => Course::orderBy('title')->pluck('title', 'id'),
            'paymentMethods' => collect(PaymentMethod::cases())
                ->mapWithKeys(fn (PaymentMethod $method) => [$method->value => $method->label()]),
        ]);
    }

    public function store(StoreApplicationRequest $request): RedirectResponse
    {
        $request->user()->applications()->create($request->validated());

        return redirect()->route('cabinet')->with('success', 'Заявка отправлена на согласование администратору.');
    }
}
