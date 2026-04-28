import { type ClassValue, clsx } from 'clsx';
import { twMerge } from 'tailwind-merge';

/** Combine class names with tailwind-aware deduplication. */
export function cn(...inputs: ClassValue[]) {
    return twMerge(clsx(inputs));
}

/** Format pence as GBP. */
export function formatGBP(pence: number): string {
    return new Intl.NumberFormat('en-GB', {
        style: 'currency',
        currency: 'GBP',
    }).format(pence / 100);
}

/** Compute BMI from cm + kg. */
export function bmi(heightCm: number, weightKg: number): number | null {
    if (heightCm <= 0 || weightKg <= 0) return null;
    const m = heightCm / 100;
    return Math.round((weightKg / (m * m)) * 10) / 10;
}
