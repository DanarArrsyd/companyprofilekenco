<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Pages created in the CMS were saved as "{slug}" while the public site
 * serves them at /company/{slug}, so they always answered 404. Give them the
 * address they are served at. Nothing linked to the old one, as it never worked.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('pages')
            ->where('page_type', 'standard')
            ->where('slug', '!=', 'company')
            ->where('slug', 'not like', 'company/%')
            ->orderBy('id')
            ->get(['id', 'slug'])
            ->each(function (object $page): void {
                $slug = $base = 'company/'.$page->slug;

                for ($suffix = 1; DB::table('pages')->where('slug', $slug)->exists(); $suffix++) {
                    $slug = "{$base}-{$suffix}";
                }

                DB::table('pages')->where('id', $page->id)->update(['slug' => $slug]);
            });
    }

    public function down(): void
    {
        // Irreversible on purpose: the old slugs pointed at pages that never rendered.
    }
};
