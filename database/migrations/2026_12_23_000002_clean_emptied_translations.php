<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Clearing a translatable text used to store "[]", which auto-translate then
 * took for real text: capability pages ended up titled "[]". Remove those
 * leftovers so the normal fallbacks (entity title, site description) apply.
 */
return new class extends Migration
{
    /** @var array<string, list<string>> */
    private const COLUMNS = [
        'articles' => ['title', 'excerpt', 'content'],
        'capabilities' => ['name', 'summary', 'description'],
        'capability_steps' => ['title', 'description'],
        'facilities' => ['name', 'description'],
        'facility_categories' => ['name', 'description'],
        'job_vacancies' => ['title', 'description', 'requirements'],
        'milestones' => ['title', 'description'],
        'news_categories' => ['name', 'description'],
        'pages' => ['title'],
        'page_sections' => ['title', 'subtitle'],
        'products' => ['short_description', 'description', 'material', 'application', 'manufacturing_process'],
        'product_categories' => ['name', 'description'],
        'quality_contents' => ['title', 'summary', 'content'],
        'seo_metadata' => ['meta_title', 'meta_description', 'og_title', 'og_description'],
    ];

    public function up(): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            foreach ($columns as $column) {
                DB::table($table)->where($column, 'like', '%[]%')->orderBy('id')->get(['id', $column])
                    ->each(function (object $row) use ($table, $column): void {
                        $cleaned = $this->clean($row->{$column});

                        // Names and titles are required (NOT NULL); never risk failing a deploy over one.
                        if ($cleaned === null && in_array($column, ['name', 'title'], true) && $table !== 'page_sections') {
                            return;
                        }

                        if ($cleaned !== $row->{$column}) {
                            DB::table($table)->where('id', $row->id)->update([$column => $cleaned]);
                        }
                    });
            }
        }
    }

    public function down(): void
    {
        // Nothing to restore: the removed values were never content.
    }

    private function clean(string $value): ?string
    {
        if (trim($value) === '[]') {
            return null;
        }

        $translations = json_decode($value, true);

        if (! is_array($translations)) {
            return $value;
        }

        $kept = array_filter($translations, fn ($text) => ! is_string($text) || trim($text) !== '[]');

        if (count($kept) === count($translations)) {
            return $value;
        }

        return $kept === [] ? null : json_encode($kept, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
};
