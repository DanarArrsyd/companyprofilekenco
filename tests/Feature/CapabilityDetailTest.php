<?php

use App\Enums\ContentStatus;
use App\Models\Capability;
use App\Models\Machine;
use App\Models\User;
use Spatie\Permission\Models\Permission;

test('a capability page links the other published capabilities in admin order', function () {
    Capability::factory()->published()->create(['name' => 'Welding', 'slug' => 'welding', 'sort_order' => 3]);
    Capability::factory()->published()->create(['name' => 'Stamping', 'slug' => 'stamping', 'sort_order' => 1]);
    Capability::factory()->published()->create(['name' => 'Fabrication', 'slug' => 'fabrication', 'sort_order' => 2]);
    Capability::factory()->create(['name' => 'Draft process', 'sort_order' => 0]);

    $this->get('/capabilities/fabrication')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->has('others', 2)
            ->where('others.0.slug', 'stamping')
            ->where('others.1.slug', 'welding'));
});

test('the only published capability has no others', function () {
    Capability::factory()->published()->create(['slug' => 'stamping']);

    $this->get('/capabilities/stamping')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->has('others', 0));
});

test('the draft preview shows the same machines as the public page', function () {
    Permission::findOrCreate('capabilities.view', 'web');
    Permission::findOrCreate('capabilities.update', 'web');
    $user = tap(User::factory()->create())->givePermissionTo(['capabilities.view', 'capabilities.update']);
    $capability = Capability::factory()->create();
    $published = Machine::factory()->create(['name' => 'Press', 'quantity' => 22, 'capacity' => '80 - 300 Ton']);
    $draft = Machine::factory()->create(['status' => ContentStatus::Draft]);
    $capability->machines()->sync([$published->id, $draft->id]);

    $this->actingAs($user)->get(route('admin.capabilities.preview', $capability))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('preview', true)
            ->has('others', 0)
            ->has('capability.machines', 1)
            ->where('capability.machines.0.quantity', 22)
            ->where('capability.machines.0.capacity', '80 - 300 Ton'));
});
