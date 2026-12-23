import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import test from 'node:test';

const page = (name: string) => readFileSync(new URL(`../../resources/js/pages/public/${name}/Index.tsx`, import.meta.url), 'utf8');

test('menus without a hero photo share one opener with a breadcrumb', () => {
    for (const name of ['certifications', 'products', 'quality', 'careers', 'capabilities']) {
        const source = page(name);

        assert.match(source, /<PageIntro\b/, `${name} uses PageIntro`);
        assert.match(source, /breadcrumb=/, `${name} has a breadcrumb`);
        assert.doesNotMatch(source, /<h1\b|as="h1"/, `${name} has no second h1`);
    }
});
