export function monthBounds(
    month: string,
): { from: string; to: string } | null {
    const match = /^(\d{4})-(0[1-9]|1[0-2])$/.exec(month);
    if (!match || match[1] === '0000') return null;
    const date = new Date(0);
    date.setUTCHours(0, 0, 0, 0);
    date.setUTCFullYear(Number(match[1]), Number(match[2]), 0);
    return {
        from: `${month}-01`,
        to: `${month}-${String(date.getUTCDate()).padStart(2, '0')}`,
    };
}

export const reversedRangeMessage =
    'Tanggal akhir harus sama dengan atau setelah tanggal mulai.';

/** Whether both dates (YYYY-MM-DD) are set and the start is after the end. */
export function isReversedRange(from: string, to: string): boolean {
    return Boolean(from && to && from > to);
}

export function jakartaMonth(date = new Date()): string {
    const parts = new Intl.DateTimeFormat('en-CA', {
        timeZone: 'Asia/Jakarta',
        year: 'numeric',
        month: '2-digit',
    }).formatToParts(date);
    return `${parts.find((part) => part.type === 'year')?.value}-${parts.find((part) => part.type === 'month')?.value}`;
}

export function previousMonth(month: string): string {
    const [year, value] = month.split('-').map(Number);
    return value === 1
        ? `${String(year - 1).padStart(4, '0')}-12`
        : `${String(year).padStart(4, '0')}-${String(value - 1).padStart(2, '0')}`;
}

export function periodOption(
    month: string,
    current: string,
): 'current' | 'previous' | 'pick' {
    return month === current
        ? 'current'
        : month === previousMonth(current)
          ? 'previous'
          : 'pick';
}

export function msUntilJakartaMonthChange(date = new Date()): number {
    const [year, month] = jakartaMonth(date).split('-').map(Number);
    const boundary = new Date(0);
    boundary.setUTCHours(0, 0, 0, 0);
    boundary.setUTCFullYear(year, month, 1);
    return Math.min(
        2_147_483_647,
        Math.max(1, boundary.getTime() - 7 * 60 * 60 * 1000 - date.getTime()),
    );
}

export function guardDateFilterChange(
    event: Event,
    current: string,
    guard: (action: () => void) => void,
    apply: (value: string) => void,
): void {
    const target = event.target as HTMLInputElement | HTMLSelectElement;
    const next = target.value;
    target.value = current;
    guard(() => apply(next));
}
