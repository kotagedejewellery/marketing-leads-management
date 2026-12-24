import { test } from 'node:test';
import assert from 'node:assert/strict';
import {
    monthBounds,
    jakartaMonth,
    previousMonth,
    guardDateFilterChange,
    isReversedRange,
    periodOption,
    msUntilJakartaMonthChange,
} from '../resources/js/lib/lead-period.ts';
import { computed, ref } from 'vue';

void test('month bounds handle leap years, year transitions, and invalid input', () => {
    assert.deepEqual(monthBounds('2028-02'), {
        from: '2028-02-01',
        to: '2028-02-29',
    });
    assert.deepEqual(monthBounds('2027-02'), {
        from: '2027-02-01',
        to: '2027-02-28',
    });
    assert.equal(previousMonth('2027-01'), '2026-12');
    assert.equal(monthBounds('2026-13'), null);
});

void test('current month uses Jakarta time at the UTC month boundary', () => {
    assert.equal(jakartaMonth(new Date('2026-11-30T16:59:59Z')), '2026-11');
    assert.equal(jakartaMonth(new Date('2026-11-30T17:00:00Z')), '2026-12');
});

void test('cancelled date and status changes leave the control and applied filter unchanged', () => {
    for (const [before, after] of [
        ['2026-11-01', '2026-12-01'],
        ['', 'missing'],
    ]) {
        let applied = before;
        let pending;
        const event = { target: { value: after } };
        guardDateFilterChange(
            event,
            before,
            (action) => {
                pending = action;
            },
            (value) => {
                applied = value;
            },
        );
        assert.equal(event.target.value, before);
        assert.equal(applied, before);
        pending();
        assert.equal(applied, after);
    }
});

void test('an open page updates the month label at the Jakarta boundary', () => {
    const current = ref(jakartaMonth(new Date('2026-11-30T16:59:00Z')));
    const option = computed(() => periodOption('2026-11', current.value));
    assert.equal(option.value, 'current');
    assert.equal(
        msUntilJakartaMonthChange(new Date('2026-11-30T16:59:00Z')),
        60000,
    );
    current.value = jakartaMonth(new Date('2026-11-30T17:00:00Z'));
    assert.equal(option.value, 'previous');
});

void test('only a complete range that ends before it starts is reversed', () => {
    assert.equal(isReversedRange('2026-12-20', '2026-12-10'), true);
    assert.equal(isReversedRange('2026-12-10', '2026-12-10'), false);
    assert.equal(isReversedRange('2026-12-10', '2026-12-20'), false);
    assert.equal(isReversedRange('2026-12-20', ''), false);
    assert.equal(isReversedRange('', '2026-12-10'), false);
});
