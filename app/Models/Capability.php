<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Models\Concerns\HasAuditedBy;
use App\Models\Concerns\HasLocalizedContent;
use App\Models\Concerns\HasPublishingLifecycle;
use App\Models\Concerns\HasSeoMetadata;
use App\Models\Concerns\RedirectsOldSlugs;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'name', 'slug', 'summary', 'description', 'featured_image', 'icon',
    'is_featured', 'sort_order', 'status', 'published_at', 'created_by', 'updated_by',
])]
class Capability extends Model
{
    use HasAuditedBy, HasFactory, HasLocalizedContent, HasPublishingLifecycle, HasSeoMetadata, RedirectsOldSlugs, SoftDeletes;

    /** @var list<string> CMS text stored per locale (see HasLocalizedContent). */
    public array $translatable = ['name', 'summary', 'description'];

    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
        ];
    }

    public function steps(): HasMany
    {
        return $this->hasMany(CapabilityStep::class)->orderBy('sort_order');
    }

    public function machines(): BelongsToMany
    {
        return $this->belongsToMany(Machine::class, 'capability_machine');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * The capability cards: every published capability in admin order, the
     * same list on /capabilities and in the homepage section so the two
     * pages never disagree.
     *
     * @return Collection<int, self>
     */
    public static function showcase()
    {
        return static::query()
            ->published()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name', 'slug', 'summary', 'featured_image']);
    }

    /**
     * The other published capabilities, linked at the end of a detail page.
     *
     * @return Collection<int, self>
     */
    public function otherPublished(): Collection
    {
        return static::query()
            ->published()
            ->whereKeyNot($this->getKey())
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name', 'slug']);
    }

    /**
     * What the detail page shows, for the public page and the draft preview
     * alike. Unpublished machines stay attached but never show publicly.
     */
    public function loadPublicDetail(): static
    {
        return $this->load([
            'steps',
            'machines' => fn ($query) => $query->active()->orderBy('sort_order'),
        ]);
    }
}
