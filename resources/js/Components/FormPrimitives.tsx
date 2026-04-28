import { cn } from '@/lib/utils';

/**
 * Radio group — styled to match the redesign pill design.
 */
export function RadioGroup({
    name,
    options,
    value,
    onChange,
    className,
}: {
    name: string;
    options: string[];
    value: string;
    onChange: (v: string) => void;
    className?: string;
}) {
    return (
        <div className={cn('flex flex-wrap gap-2', className)}>
            {options.map((opt) => {
                const selected = value === opt;
                return (
                    <button
                        type="button"
                        key={opt}
                        onClick={() => onChange(opt)}
                        className={cn(
                            'px-4 py-2 rounded-xl border text-sm font-medium transition-all',
                            selected
                                ? 'border-[#2EC4B6] bg-[#2EC4B6]/10 text-[#1B3A4B]'
                                : 'border-gray-200 text-[#1B3A4B]/70 hover:border-gray-300',
                        )}
                        aria-pressed={selected}
                        name={name}
                    >
                        {opt}
                    </button>
                );
            })}
        </div>
    );
}

/**
 * Checkbox group — multi-select, matches the redesign.
 */
export function CheckboxGroup({
    options,
    selected,
    onChange,
    className,
}: {
    options: string[];
    selected: string[];
    onChange: (v: string[]) => void;
    className?: string;
}) {
    const toggle = (opt: string) => {
        if (selected.includes(opt)) {
            onChange(selected.filter((v) => v !== opt));
        } else {
            onChange([...selected, opt]);
        }
    };

    return (
        <div className={cn('flex flex-wrap gap-2', className)}>
            {options.map((opt) => {
                const isSelected = selected.includes(opt);
                return (
                    <button
                        type="button"
                        key={opt}
                        onClick={() => toggle(opt)}
                        className={cn(
                            'px-4 py-2 rounded-xl border text-sm font-medium transition-all',
                            isSelected
                                ? 'border-[#2EC4B6] bg-[#2EC4B6]/10 text-[#1B3A4B]'
                                : 'border-gray-200 text-[#1B3A4B]/70 hover:border-gray-300',
                        )}
                        aria-pressed={isSelected}
                    >
                        {opt}
                    </button>
                );
            })}
        </div>
    );
}

/** Text input (brand-styled). */
export function TextInput(props: React.InputHTMLAttributes<HTMLInputElement>) {
    return (
        <input
            {...props}
            className={cn(
                'w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#2EC4B6] focus:ring-2 focus:ring-[#2EC4B6]/20 transition-all',
                props.className,
            )}
        />
    );
}

/** Textarea (brand-styled). */
export function Textarea(props: React.TextareaHTMLAttributes<HTMLTextAreaElement>) {
    return (
        <textarea
            {...props}
            className={cn(
                'w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#2EC4B6] focus:ring-2 focus:ring-[#2EC4B6]/20 transition-all resize-none',
                props.className,
            )}
        />
    );
}

/** Section wrapper used across questionnaire. */
export function FormField({
    label,
    required,
    helper,
    children,
}: {
    label: string;
    required?: boolean;
    helper?: string;
    children: React.ReactNode;
}) {
    return (
        <div className="space-y-2">
            <label className="block text-sm font-medium text-[#1B3A4B]">
                {label}
                {required && <span className="text-red-500 ml-1">*</span>}
            </label>
            {children}
            {helper && <p className="text-xs text-[#1B3A4B]/50">{helper}</p>}
        </div>
    );
}
