<?php

use App\Models\Capability;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    config([
        'translation.azure.key' => 'test-key',
        'translation.azure.endpoint' => 'https://translator.test',
        'translation.glossary' => [],
    ]);
    Http::fake(['translator.test/*' => fn ($request) => Http::response(
        array_map(fn ($item) => ['translations' => [['text' => $item['Text']]]], $request->data()),
    )]);

    $this->seed(RolePermissionSeeder::class);
    $this->admin = tap(User::factory()->create())->assignRole('Super Admin');
    $this->capability = Capability::factory()->published()->create(['name' => 'Stamping', 'slug' => 'stamping']);
});

function capabilityTitle(): string
{
    return test()->get('/capabilities/stamping')->viewData('page')['props']['seo']['title'];
}

test('an SEO title left empty never becomes text, however often it is saved with auto-translate', function () {
    $empty = ['meta_title' => '', 'meta_description' => ''];

    foreach (range(1, 3) as $save) {
        $this->actingAs($this->admin)
            ->withHeaders(['X-Auto-Translate' => '1', 'X-Auto-Translate-Source' => 'en'])
            ->put(route('admin.capabilities.update', $this->capability), [
                'name' => 'Stamping', 'status' => 'published', 'seo' => [...$empty, 'translations' => ['id' => $empty]],
            ])
            ->assertSessionHasNoErrors();

        $row = DB::table('seo_metadata')->first();
        expect([$row->meta_title, $row->meta_description])->toBe([null, null], "save {$save}");
    }

    expect(capabilityTitle())->toStartWith('Stamping | ');
});

test('the migration removes leftovers and keeps real text', function () {
    $this->capability->seoMetadata()->create([]);
    DB::table('seo_metadata')->update([
        'meta_title' => '{"id":"[]"}',
        'meta_description' => '[]',
        'og_title' => '{"en":"Real title","id":"[]"}',
        'og_description' => '{"en":"Array syntax [] stays"}',
    ]);

    (require database_path('migrations/2026_12_23_000002_clean_emptied_translations.php'))->up();

    $row = DB::table('seo_metadata')->first();
    expect($row->meta_title)->toBeNull()
        ->and($row->meta_description)->toBeNull()
        ->and($row->og_title)->toBe('{"en":"Real title"}')
        ->and($row->og_description)->toBe('{"en":"Array syntax [] stays"}')
        ->and(capabilityTitle())->toStartWith('Stamping | ');
});
