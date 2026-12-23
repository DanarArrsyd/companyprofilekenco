<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Capability;
use App\Services\SeoService;
use App\Services\StructuredDataService;
use Inertia\Inertia;
use Inertia\Response;

class CapabilityController extends Controller
{
    public function __construct(
        private readonly SeoService $seo,
        private readonly StructuredDataService $structuredData,
    ) {}

    public function index(): Response
    {
        return Inertia::render('public/capabilities/Index', [
            'capabilities' => Capability::showcase(),
            'seo' => $this->seo->resolveStatic(__('Capabilities'), __('Explore our manufacturing capabilities.')),
        ]);
    }

    public function show(string $slug): Response
    {
        $capability = Capability::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail()
            ->loadPublicDetail();

        $breadcrumb = [
            ['label' => __('Capabilities'), 'href' => '/capabilities'],
            ['label' => $capability->name],
        ];

        $seo = $this->seo->resolve($capability, $capability->name, $capability->summary, $capability->featured_image);

        return Inertia::render('public/capabilities/Show', [
            'capability' => $capability,
            'others' => $capability->otherPublished(),
            'seo' => $seo,
            'breadcrumb' => $breadcrumb,
            'schema' => [
                $this->structuredData->breadcrumbList($breadcrumb),
                $this->structuredData->service($capability),
            ],
            'preview' => false,
        ]);
    }
}
