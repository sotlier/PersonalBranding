<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', Rule::in(['title', 'published_at', 'created_at'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
        ]);

        $portfolios = Portfolio::query()
            ->with('technologies')
            ->when(
                ! app()->environment('local', 'testing'),
                fn (Builder $query): Builder => $query
                    ->whereNotNull('published_at')
                    ->where('published_at', '<=', now()),
            )
            ->search($filters['search'] ?? null)
            ->orderBy($filters['sort'] ?? 'published_at', $filters['direction'] ?? 'desc')
            ->orderBy('id')
            ->paginate(9)
            ->withQueryString();

        $viewData = [
            'portfolios' => $portfolios,
            'filters' => $filters,
            'socials' => config('personal_branding.socials'),
        ];

        if (app()->environment('local', 'testing')) {
            $viewData['newPortfolio'] = new Portfolio;
            $viewData['technologies'] = Technology::query()->orderBy('name')->get();
        }

        return view('projects.index', $viewData);
    }

    public function show(Portfolio $portfolio): View
    {
        abort_unless(
            app()->environment('local', 'testing') || $portfolio->published_at?->lte(now()),
            404,
        );

        return view('projects.show', [
            'portfolio' => $portfolio->load('technologies'),
            'socials' => config('personal_branding.socials'),
        ]);
    }
}
