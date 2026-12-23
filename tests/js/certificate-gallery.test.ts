import assert from 'node:assert/strict';
import test from 'node:test';

import * as gallery from '../../resources/js/lib/certificate-gallery.ts';

const { orderCertificates, galleryLayout, nearestIndex } = gallery as unknown as {
    orderCertificates: <T extends { is_expired?: boolean }>(items: T[]) => T[];
    galleryLayout: (count: number) => string;
    nearestIndex: (centers: number[], position: number) => number;
};

test('expired certificates move behind current ones and the CMS order is kept', () => {
    const items = [
        { id: 1, is_expired: true },
        { id: 2, is_expired: false },
        { id: 3, is_expired: true },
        { id: 4 },
    ];

    assert.deepEqual(orderCertificates(items).map((item) => item.id), [2, 4, 1, 3]);
    assert.deepEqual(items.map((item) => item.id), [1, 2, 3, 4], 'the prop is not mutated');
});

test('the layout follows how many certificates are published', () => {
    assert.deepEqual([0, 1, 2, 6, 7, 30].map(galleryLayout), ['empty', 'single', 'stage', 'stage', 'wall', 'wall']);
});

test('the active certificate is the one closest to the centre', () => {
    assert.equal(nearestIndex([100, 300, 500], 0), 0);
    assert.equal(nearestIndex([100, 300, 500], 290), 1);
    assert.equal(nearestIndex([100, 300, 500], 900), 2);
    assert.equal(nearestIndex([], 50), 0);
});
