import { cn } from '@/lib/utils';

export type WLStep = 1 | 2 | 3 | 4 | 5 | 6 | 7;

const STEPS: Array<{ num: WLStep; label: string }> = [
    { num: 1, label: 'Questionnaire' },
    { num: 2, label: 'Video' },
    { num: 3, label: 'ID Verification' },
    { num: 4, label: 'Upsell' },
    { num: 5, label: 'Review' },
    { num: 6, label: 'Payment' },
    { num: 7, label: 'Done' },
];

/**
 * Consultation flow progress bar — single source of truth.
 * Ported from the redesign, de-duplicated from 6 copies.
 */
export default function ProgressBar({ step }: { step: WLStep }) {
    return (
        <div className="flex items-center justify-center gap-0 max-w-3xl mx-auto mb-10 px-2">
            {STEPS.map((s, i) => (
                <div key={s.num} className="flex items-center">
                    <div className="flex flex-col items-center">
                        <div
                            className={cn(
                                'w-10 h-10 rounded-full grid place-items-center text-sm font-bold transition-colors',
                                s.num < step && 'bg-[#2EC4B6] text-white',
                                s.num === step && 'bg-[#2EC4B6] text-white ring-4 ring-[#2EC4B6]/20',
                                s.num > step && 'bg-gray-200 text-gray-400',
                            )}
                        >
                            {s.num < step ? '✓' : s.num}
                        </div>
                        <span
                            className={cn(
                                'text-[11px] mt-1.5 hidden sm:block',
                                s.num <= step ? 'text-[#1B3A4B] font-semibold' : 'text-gray-400',
                            )}
                        >
                            {s.label}
                        </span>
                    </div>
                    {i < STEPS.length - 1 && (
                        <div
                            className={cn(
                                'w-6 sm:w-12 h-0.5 mx-1 sm:mx-1.5 mt-[-18px]',
                                s.num < step ? 'bg-[#2EC4B6]' : 'bg-gray-200',
                            )}
                        />
                    )}
                </div>
            ))}
        </div>
    );
}
