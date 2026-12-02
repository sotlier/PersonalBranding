<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePortfolioRequest;
use App\Models\Portfolio;
use App\Support\PublicImageStorage;
use Illuminate\Http\RedirectResponse;

class PortfolioManagementController extends Controller
{
    public function store(StorePortfolioRequest $request, PublicImageStorage $imageStorage): RedirectResponse
    {
        $validated = $request->validated();
        $coverImagePath = $request->file('cover_image')
            ? $imageStorage->store($request->file('cover_image'), 'portfolios')
            : null;

        $portfolio = Portfolio::query()->create([
            ...$request->safe()->only(['title', 'description', 'published_at']),
            'cover_image_path' => $coverImagePath,
        ]);
        $portfolio->technologies()->sync($validated['technology_ids']);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Portfolio created successfully.');
    }

    public function update(
        StorePortfolioRequest $request,
        Portfolio $portfolio,
        PublicImageStorage $imageStorage,
    ): RedirectResponse {
        $validated = $request->validated();
        $previousCoverImagePath = $portfolio->cover_image_path;
        $newCoverImagePath = $request->file('cover_image')
            ? $imageStorage->store($request->file('cover_image'), 'portfolios')
            : null;

        $portfolio->update([
            ...$request->safe()->only(['title', 'description', 'published_at']),
            ...($newCoverImagePath ? ['cover_image_path' => $newCoverImagePath] : []),
        ]);
        $portfolio->technologies()->sync($validated['technology_ids']);

        if ($newCoverImagePath && $previousCoverImagePath) {
            $imageStorage->delete($previousCoverImagePath);
        }

        return redirect()
            ->route('projects.index')
            ->with('success', 'Portfolio updated successfully.');
    }

    public function destroy(Portfolio $portfolio, PublicImageStorage $imageStorage): RedirectResponse
    {
        $imageStorage->delete($portfolio->cover_image_path);
        $portfolio->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Portfolio deleted successfully.');
    }
}
