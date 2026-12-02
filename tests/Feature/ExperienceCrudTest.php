<?php

use App\Models\Experience;

test('the home page renders experiences newest by start date', function () {
    Experience::query()->create([
        'role' => 'Independent Consultant',
        'company' => 'Example Company',
        'start_date' => '2010-01-01',
        'end_date' => '2010-12-31',
        'period' => '2010',
        'description' => 'Provided independent consulting services.',
    ]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSeeInOrder([
            'Founder & Owner',
            'Independent Consultant',
            'Executive Marketing',
            'Mandarin Teacher',
        ])
        ->assertSee('01/01/2012 - Present')
        ->assertSee('01/01/2010 - 31/12/2010');
});

test('an experience can be created and updated from the home page', function () {
    $attributes = [
        'role' => 'Product Designer',
        'company' => 'Example Studio',
        'start_date' => '2024-02-01',
        'end_date' => null,
        'description' => 'Designing accessible digital products.',
    ];

    $response = $this->post(route('experiences.store'), $attributes);

    $experience = Experience::query()->where('role', $attributes['role'])->firstOrFail();

    $response->assertRedirect(route('home').'#experience')
        ->assertSessionHas('success', 'Experience created successfully.');
    $this->assertModelExists($experience);

    $updatedAttributes = [
        ...$attributes,
        'role' => 'Senior Product Designer',
        'start_date' => '2024-03-01',
        'end_date' => '2025-03-01',
    ];

    $response = $this->put(route('experiences.update', $experience), $updatedAttributes);

    $response->assertRedirect(route('home').'#experience')
        ->assertSessionHas('success', 'Experience updated successfully.');
    $this->assertDatabaseHas('experiences', [
        'id' => $experience->id,
        'role' => 'Senior Product Designer',
        'period' => '2024-03-01 - 2025-03-01',
    ]);
    expect($experience->refresh()->start_date->toDateString())->toBe('2024-03-01');
    expect($experience->end_date->toDateString())->toBe('2025-03-01');
});

test('experience end dates cannot be earlier than their start dates', function () {
    $this->from(route('home').'#experience')
        ->post(route('experiences.store'), [
            'role' => 'Product Designer',
            'company' => 'Example Studio',
            'start_date' => '2025-03-01',
            'end_date' => '2025-02-28',
            'description' => 'Designing accessible digital products.',
        ])
        ->assertSessionHasErrors('end_date');

    $this->assertDatabaseMissing('experiences', ['role' => 'Product Designer']);
});

test('an experience can be deleted', function () {
    $experience = Experience::query()->create([
        'role' => 'Temporary Role',
        'company' => 'Example Company',
        'start_date' => '2020-01-01',
        'end_date' => '2020-12-31',
        'period' => '2020',
        'description' => 'Temporary experience.',
    ]);

    $response = $this->delete(route('experiences.destroy', $experience));

    $response->assertRedirect(route('home').'#experience')
        ->assertSessionHas('success', 'Experience deleted successfully.');
    $this->assertDatabaseMissing('experiences', ['id' => $experience->id]);
});

test('experience creation rejects missing required fields', function () {
    $response = $this->followingRedirects()
        ->from(route('home').'#experience')
        ->post(route('experiences.store'), [
            '_form_id' => 'create-experience',
        ]);

    $response->assertOk()
        ->assertSee('create-experience-modal', false)
        ->assertSee('data-bs-show-on-load="true"', false)
        ->assertSee('is-invalid', false);
    $this->assertDatabaseCount('experiences', 3);
});

test('experience controls are inline on the home page and no management page exists', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Add experience')
        ->assertSee('Edit')
        ->assertSee('Delete')
        ->assertSee('Save experience')
        ->assertSee('Save changes')
        ->assertSee('data-bs-target="#create-experience-modal"', false)
        ->assertSee('name="start_date" type="hidden"', false)
        ->assertSee('data-datepicker-input="create-experience-start-date"', false)
        ->assertSee('name="end_date" type="hidden"', false)
        ->assertSee('data-datepicker-input="create-experience-end-date"', false)
        ->assertDontSee('name="sort_order"', false)
        ->assertDontSee('Display order');

    $this->get('/experiences')->assertMethodNotAllowed();
});

test('experience descriptions are escaped when rendered on the home page', function () {
    Experience::query()->create([
        'role' => 'Security Tester',
        'company' => 'Example Company',
        'start_date' => '2025-01-01',
        'period' => '2025',
        'description' => '<script>alert(1)</script>',
    ]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('<script>alert(1)</script>')
        ->assertDontSee('<script>alert(1)</script>', false);
});
