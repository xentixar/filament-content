<?php

namespace Xentixar\FilamentContent\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;
use Xentixar\FilamentContent\Themes\ThemeAppearance;

class ThemeController extends Controller
{
    public function appearance(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'appearance' => ['required', Rule::in(ThemeAppearance::PREFERENCES)],
        ]);

        app(ThemeAppearance::class)->set($validated['appearance']);

        return back();
    }
}
