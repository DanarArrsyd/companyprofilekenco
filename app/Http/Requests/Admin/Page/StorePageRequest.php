<?php

namespace App\Http\Requests\Admin\Page;

use App\Enums\ContentStatus;
use App\Http\Requests\Concerns\ValidatesTranslations;
use App\Models\Page;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StorePageRequest extends FormRequest
{
    use ValidatesTranslations;

    public function authorize(): bool
    {
        return true;
    }

    /** Admins type the last part of the address ("sustainability"); the page is served at /company/sustainability. */
    protected function prepareForValidation(): void
    {
        $slug = $this->input('slug');

        if (is_string($slug) && trim($slug) !== '') {
            $this->merge(['slug' => Page::SLUG_PREFIX.Str::after(trim($slug), Page::SLUG_PREFIX)]);
        }
    }

    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable', 'string', 'max:255',
                'regex:#^company/[a-z0-9]+(?:-[a-z0-9]+)*$#',
                // /company is the merged company page and /company/vision-mission redirects to it.
                Rule::notIn(['company/company', 'company/vision-mission']),
                Rule::unique('pages', 'slug'),
            ],
            'status' => ['required', new Enum(ContentStatus::class)],
            'published_at' => ['nullable', 'date'],

            'seo.meta_title' => ['nullable', 'string', 'max:70'],
            'seo.meta_description' => ['nullable', 'string', 'max:160'],
            'seo.canonical_url' => ['nullable', 'url', 'max:255'],
            'seo.og_title' => ['nullable', 'string', 'max:70'],
            'seo.og_description' => ['nullable', 'string', 'max:200'],
            'seo.og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'seo.og_image_path' => ['nullable', 'string', 'max:255'],
            'seo.robots_index' => ['boolean'],
            'seo.robots_follow' => ['boolean'],
        ];

        $rules = $this->withTranslations($rules, ['title']);

        return $this->withTranslations($rules, ['meta_title', 'meta_description', 'og_title', 'og_description'], 'seo.');
    }
}
