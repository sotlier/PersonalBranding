<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        Experience::create($this->validatedData($request));

        return redirect()
            ->to(route('home').'#experience')
            ->with('success', 'Experience created successfully.');
    }

    public function update(Request $request, Experience $experience): RedirectResponse
    {
        $experience->update($this->validatedData($request));

        return redirect()
            ->to(route('home').'#experience')
            ->with('success', 'Experience updated successfully.');
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        $experience->delete();

        return redirect()
            ->to(route('home').'#experience')
            ->with('success', 'Experience deleted successfully.');
    }

    /**
     * @return array<string, list<string>>
     */
    private function validationRules(): array
    {
        return [
            'role' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'description' => ['required', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        $validated = $request->validate($this->validationRules());
        $validated['end_date'] = $validated['end_date'] ?? null;
        $validated['period'] = $validated['start_date'].' - '.($validated['end_date'] ?? 'Present');

        return $validated;
    }
}
