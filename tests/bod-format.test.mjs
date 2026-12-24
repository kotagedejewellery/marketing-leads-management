import { test } from 'node:test';
import assert from 'node:assert/strict';
import {
    filterQuery,
    formatPercent,
    periodLabel,
} from '../resources/js/lib/bod.ts';

void test('period labels shorten shared months and years', () => {
    assert.equal(periodLabel('2026-12-01', '2026-12-24'), '1–24 Des 2026');
    assert.equal(periodLabel('2026-12-24', '2026-12-24'), '24 Des 2026');
    assert.equal(
        periodLabel('2026-11-20', '2026-12-05'),
        '20 Nov – 5 Des 2026',
    );
    assert.equal(
        periodLabel('2025-12-20', '2026-01-05'),
        '20 Des 2025 – 5 Jan 2026',
    );
    assert.equal(periodLabel(null, null), 'Seluruh periode');
});

void test('percentages use one decimal and a dash without a denominator', () => {
    assert.equal(formatPercent(204, 3725), '5,5%');
    assert.equal(formatPercent(0, 10), '0,0%');
    assert.equal(formatPercent(0, 0), '—');
});

void test('the query keeps only filters that differ from the default', () => {
    const base = { branch: null, period: 'month', from: 'a', to: 'b' };
    assert.deepEqual(filterQuery(base), {});
    assert.deepEqual(filterQuery({ ...base, branch: 3, period: 'custom' }), {
        branch: '3',
        period: 'custom',
        from: 'a',
        to: 'b',
    });
});
