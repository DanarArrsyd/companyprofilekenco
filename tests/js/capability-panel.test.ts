import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import test from 'node:test';

const source = (path: string) => readFileSync(new URL(`../../resources/js/${path}`, import.meta.url), 'utf8');

test('only the first capability photo competes for the first load', () => {
    assert.match(source('pages/public/capabilities/Index.tsx'), /priority=\{index === 0\}/);

    const panel = source('components/public/CapabilityPanel.tsx');
    assert.match(panel, /priority \? \{ loading: 'eager', fetchPriority: 'high' \} : \{ loading: 'lazy' \}/);
});

test('the capability detail opens with the panel as its only h1', () => {
    const page = source('pages/public/capabilities/Show.tsx');

    assert.equal(page.match(/as="h1"/g)?.length, 1);
    assert.doesNotMatch(page, /<h1\b/);
});
