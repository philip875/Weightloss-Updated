import { useForm } from '@inertiajs/react';
import { motion, AnimatePresence } from 'framer-motion';
import {
    ArrowLeft, ArrowRight, CheckCircle2, Scale, User, Ruler, Globe,
    Utensils, Pill, Heart, Activity, Clipboard, AlertTriangle,
    Baby, Target, FileCheck,
} from 'lucide-react';
import { useMemo, useState } from 'react';

import { SEO } from '@/Components/SEO/SEO';
import ProgressBar from '@/Components/ProgressBar';
import {
    CheckboxGroup, FormField, RadioGroup, TextInput, Textarea,
} from '@/Components/FormPrimitives';
import PublicLayout from '@/Layouts/PublicLayout';
import { bmi as calcBmi } from '@/lib/utils';
import type { FlowState, Sections } from '@/types';

type Props = {
    sections: Sections;
    state: FlowState;
    medicationOptions: Array<{ id: string; name: string; href: string }>;
};

/** Section key → icon + human label. Matches redesign order. */
const SECTION_META: Array<{ key: string; title: string; Icon: typeof User }> = [
    { key: 'personal', title: 'Personal Details', Icon: User },
    { key: 'body', title: 'Body Measurements', Icon: Ruler },
    { key: 'ethnicity', title: 'Ethnicity', Icon: Globe },
    { key: 'lifestyle', title: 'Weight History & Lifestyle', Icon: Utensils },
    { key: 'medication', title: 'Current Medication Status', Icon: Pill },
    { key: 'medical', title: 'Medical Conditions', Icon: Heart },
    { key: 'comorbidities', title: 'Obesity Comorbidities', Icon: Activity },
    { key: 'meds_allergies', title: 'Medications & Allergies', Icon: Clipboard },
    { key: 'eating', title: 'Eating Behaviour', Icon: AlertTriangle },
    { key: 'womens_health', title: "Women's Health", Icon: Baby },
    { key: 'goals', title: 'Goals & Commitment', Icon: Target },
    { key: 'consent', title: 'Consent & Declaration', Icon: FileCheck },
];

export default function Questionnaire({ sections, state }: Props) {
    const form = useForm<any>({
        personal: {
            full_name: '', dob: '', sex: '', phone: '',
            email: '', address: '', gp_surgery: '',
        },
        height_cm: state.height_cm ?? '',
        weight_kg: state.weight_kg ?? '',
        target_weight_kg: state.target_weight_kg ?? '',
        waist_cm: '',
        sex: state.sex ?? '',
        ethnicity: state.ethnicity ?? '',
        comorbidities: [] as string[],
        happy_with_selection: '',
        answers: [] as Array<{ question_id: number; question: string; answer: any }>,
        medication: state.medication ?? null,
    });

    const visibleSections = useMemo(() => {
        // Hide women's-health if sex !== Female.
        return SECTION_META.filter((s) => {
            if (s.key === 'womens_health' && form.data.sex !== 'Female') return false;
            return sections[s.key] !== undefined;
        });
    }, [sections, form.data.sex]);

    const [currentIdx, setCurrentIdx] = useState(0);
    const current = visibleSections[currentIdx];
    const isLast = currentIdx === visibleSections.length - 1;

    const bmi = useMemo(
        () => calcBmi(Number(form.data.height_cm), Number(form.data.weight_kg)),
        [form.data.height_cm, form.data.weight_kg],
    );

    /* ─── Answer helpers (store question_id → answer) ─── */
    const setAnswer = (qId: number, qText: string, answer: any) => {
        const next = form.data.answers.filter((a: any) => a.question_id !== qId);
        next.push({ question_id: qId, question: qText, answer });
        form.setData('answers', next);
    };
    const getAnswer = (qId: number): any => {
        return form.data.answers.find((a: any) => a.question_id === qId)?.answer ?? '';
    };

    /* ─── Section navigation ─── */
    const next = () => {
        if (isLast) {
            form.post(route('weight-loss.questionnaire.store'));
            return;
        }
        setCurrentIdx((i) => Math.min(i + 1, visibleSections.length - 1));
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };
    const prev = () => setCurrentIdx((i) => Math.max(i - 1, 0));

    const renderQuestion = (q: Sections[string][number]) => {
        const val = getAnswer(q.id);

        switch (q.type) {
            case 'text':
            case 'number':
                return (
                    <FormField label={q.question} required={q.is_required}>
                        <TextInput
                            type={q.type}
                            value={val || ''}
                            onChange={(e) => setAnswer(q.id, q.question, e.target.value)}
                        />
                    </FormField>
                );
            case 'textarea':
                return (
                    <FormField label={q.question} required={q.is_required}>
                        <Textarea
                            rows={3}
                            value={val || ''}
                            onChange={(e) => setAnswer(q.id, q.question, e.target.value)}
                        />
                    </FormField>
                );
            case 'date':
                return (
                    <FormField label={q.question} required={q.is_required}>
                        <TextInput
                            type="date"
                            value={val || ''}
                            onChange={(e) => setAnswer(q.id, q.question, e.target.value)}
                        />
                    </FormField>
                );
            case 'radio':
                return (
                    <FormField label={q.question} required={q.is_required}>
                        <RadioGroup
                            name={`q-${q.id}`}
                            options={q.options}
                            value={val || ''}
                            onChange={(v) => setAnswer(q.id, q.question, v)}
                        />
                    </FormField>
                );
            case 'checkbox':
                return (
                    <FormField label={q.question} required={q.is_required}>
                        <CheckboxGroup
                            options={q.options}
                            selected={Array.isArray(val) ? val : []}
                            onChange={(v) => setAnswer(q.id, q.question, v)}
                        />
                    </FormField>
                );
            default:
                return null;
        }
    };

    return (
        <PublicLayout>
            <SEO
                title="Weight Loss Consultation Questionnaire"
                description="Complete your clinical assessment for GLP-1 weight loss treatment. Prescribed by GPhC-registered UK clinicians."
                robots="noindex, nofollow"
            />

            <div className="min-h-screen bg-[#F8FFFE] py-10">
                <div className="container max-w-4xl">
                    <ProgressBar step={1} />

                    {/* Section header */}
                    <div className="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 md:p-10">
                        <div className="flex items-center gap-3 mb-6">
                            <div className="w-12 h-12 rounded-2xl bg-[#2EC4B6]/10 grid place-items-center">
                                {current && <current.Icon className="w-6 h-6 text-[#2EC4B6]" />}
                            </div>
                            <div>
                                <p className="text-xs font-semibold uppercase tracking-wide text-[#2EC4B6]">
                                    Step {currentIdx + 1} of {visibleSections.length}
                                </p>
                                <h1 className="font-display text-2xl md:text-3xl font-bold text-[#1B3A4B]">
                                    {current?.title}
                                </h1>
                            </div>
                        </div>

                        <AnimatePresence mode="wait">
                            <motion.div
                                key={current?.key}
                                initial={{ opacity: 0, x: 20 }}
                                animate={{ opacity: 1, x: 0 }}
                                exit={{ opacity: 0, x: -20 }}
                                transition={{ duration: 0.25 }}
                                className="space-y-6"
                            >
                                {/* Special inline fields for personal + body + ethnicity */}
                                {current?.key === 'personal' && (
                                    <div className="grid sm:grid-cols-2 gap-4">
                                        <FormField label="Full Name" required>
                                            <TextInput
                                                value={form.data.personal.full_name}
                                                onChange={(e) =>
                                                    form.setData('personal', {
                                                        ...form.data.personal,
                                                        full_name: e.target.value,
                                                    })
                                                }
                                            />
                                        </FormField>
                                        <FormField label="Date of Birth" required>
                                            <TextInput
                                                type="date"
                                                value={form.data.personal.dob}
                                                onChange={(e) =>
                                                    form.setData('personal', {
                                                        ...form.data.personal,
                                                        dob: e.target.value,
                                                    })
                                                }
                                            />
                                        </FormField>
                                        <FormField label="Sex Registered at Birth" required>
                                            <RadioGroup
                                                name="sex"
                                                options={['Male', 'Female']}
                                                value={form.data.sex}
                                                onChange={(v) => {
                                                    form.setData('sex', v);
                                                    form.setData('personal', {
                                                        ...form.data.personal,
                                                        sex: v,
                                                    });
                                                }}
                                            />
                                        </FormField>
                                        <FormField label="Phone Number" required>
                                            <TextInput
                                                type="tel"
                                                value={form.data.personal.phone}
                                                onChange={(e) =>
                                                    form.setData('personal', {
                                                        ...form.data.personal,
                                                        phone: e.target.value,
                                                    })
                                                }
                                            />
                                        </FormField>
                                        <FormField label="Email" required>
                                            <TextInput
                                                type="email"
                                                value={form.data.personal.email}
                                                onChange={(e) =>
                                                    form.setData('personal', {
                                                        ...form.data.personal,
                                                        email: e.target.value,
                                                    })
                                                }
                                            />
                                        </FormField>
                                        <FormField label="Home Address (inc. Postcode)" required>
                                            <TextInput
                                                value={form.data.personal.address}
                                                onChange={(e) =>
                                                    form.setData('personal', {
                                                        ...form.data.personal,
                                                        address: e.target.value,
                                                    })
                                                }
                                            />
                                        </FormField>
                                        <div className="sm:col-span-2">
                                            <FormField label="GP Surgery" required>
                                                <TextInput
                                                    placeholder="Search or enter your GP surgery…"
                                                    value={form.data.personal.gp_surgery}
                                                    onChange={(e) =>
                                                        form.setData('personal', {
                                                            ...form.data.personal,
                                                            gp_surgery: e.target.value,
                                                        })
                                                    }
                                                />
                                            </FormField>
                                        </div>
                                    </div>
                                )}

                                {current?.key === 'body' && (
                                    <>
                                        <div className="grid sm:grid-cols-2 gap-4">
                                            <FormField label="Height (cm)" required>
                                                <TextInput
                                                    type="number"
                                                    value={form.data.height_cm}
                                                    onChange={(e) => form.setData('height_cm', e.target.value)}
                                                />
                                            </FormField>
                                            <FormField label="Current Weight (kg)" required>
                                                <TextInput
                                                    type="number"
                                                    value={form.data.weight_kg}
                                                    onChange={(e) => form.setData('weight_kg', e.target.value)}
                                                />
                                            </FormField>
                                            <FormField label="Waist Circumference (cm)">
                                                <TextInput
                                                    type="number"
                                                    value={form.data.waist_cm}
                                                    onChange={(e) => form.setData('waist_cm', e.target.value)}
                                                />
                                            </FormField>
                                            <FormField label="Target Weight (kg)" required>
                                                <TextInput
                                                    type="number"
                                                    value={form.data.target_weight_kg}
                                                    onChange={(e) => form.setData('target_weight_kg', e.target.value)}
                                                />
                                            </FormField>
                                        </div>

                                        {bmi !== null && (
                                            <div
                                                className={`rounded-xl p-5 border ${
                                                    bmi >= 30
                                                        ? 'bg-[#2EC4B6]/5 border-[#2EC4B6]/20'
                                                        : bmi >= 27
                                                          ? 'bg-amber-50 border-amber-200'
                                                          : 'bg-red-50 border-red-200'
                                                }`}
                                            >
                                                <div className="flex items-center gap-3">
                                                    <Scale className="w-6 h-6 text-[#2EC4B6]" />
                                                    <div>
                                                        <p className="text-sm font-semibold text-[#1B3A4B]">
                                                            Your BMI:{' '}
                                                            <span className="text-[#2EC4B6] text-lg">{bmi}</span>
                                                        </p>
                                                        <p className="text-xs text-[#1B3A4B]/60">
                                                            {bmi >= 30
                                                                ? 'Eligible for GLP-1 treatment'
                                                                : bmi >= 27
                                                                  ? 'May be eligible with weight-related comorbidities'
                                                                  : 'BMI below 27 — GLP-1 may not be suitable'}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        )}
                                    </>
                                )}

                                {current?.key === 'ethnicity' && (
                                    <FormField label="What is your ethnicity?" required>
                                        <RadioGroup
                                            name="ethnicity"
                                            options={[
                                                'White', 'Pakistani', 'Indian', 'Bangladeshi', 'Chinese',
                                                'Black African', 'Black Caribbean', 'Middle Eastern',
                                                'Mixed', 'Other', 'Prefer not to say',
                                            ]}
                                            value={form.data.ethnicity}
                                            onChange={(v) => form.setData('ethnicity', v)}
                                        />
                                    </FormField>
                                )}

                                {/* Generic rendering for all other sections */}
                                {!['personal', 'body', 'ethnicity'].includes(current?.key ?? '') &&
                                    (sections[current?.key ?? ''] ?? []).map((q) => (
                                        <div key={q.id}>{renderQuestion(q)}</div>
                                    ))}

                                {/* Option 1 / Option 2 selector on goals section */}
                                {current?.key === 'goals' && (
                                    <div className="border-t border-gray-100 pt-6 space-y-3">
                                        <p className="text-sm font-medium text-[#1B3A4B]">
                                            Are you happy with the treatment selection you've made?
                                        </p>
                                        {[
                                            { value: 'Happy with selection', label: 'Yes, I\'m happy with my selection', sub: 'Our prescriber reviews your questionnaire and confirms suitability.' },
                                            { value: 'Book £49 clinician consultation', label: 'I\'d like to speak to a clinician', sub: '20-min one-to-one. £49 — deducted from medication if prescribed.' },
                                        ].map((opt) => (
                                            <button
                                                key={opt.value}
                                                type="button"
                                                onClick={() => form.setData('happy_with_selection', opt.value)}
                                                className={`w-full text-left p-4 rounded-xl border-2 transition-all ${
                                                    form.data.happy_with_selection === opt.value
                                                        ? 'border-[#2EC4B6] bg-[#2EC4B6]/5'
                                                        : 'border-gray-200 hover:border-gray-300'
                                                }`}
                                            >
                                                <div className="flex items-start gap-3">
                                                    <div
                                                        className={`w-6 h-6 rounded-full border-2 grid place-items-center mt-0.5 shrink-0 ${
                                                            form.data.happy_with_selection === opt.value
                                                                ? 'border-[#2EC4B6] bg-[#2EC4B6]'
                                                                : 'border-gray-300'
                                                        }`}
                                                    >
                                                        {form.data.happy_with_selection === opt.value && (
                                                            <CheckCircle2 className="w-4 h-4 text-white" />
                                                        )}
                                                    </div>
                                                    <div>
                                                        <p className="font-semibold text-[#1B3A4B]">{opt.label}</p>
                                                        <p className="text-sm text-[#1B3A4B]/60 mt-1">{opt.sub}</p>
                                                    </div>
                                                </div>
                                            </button>
                                        ))}
                                    </div>
                                )}
                            </motion.div>
                        </AnimatePresence>

                        {/* Nav buttons */}
                        <div className="flex justify-between items-center pt-8 mt-8 border-t border-gray-100">
                            <button
                                type="button"
                                onClick={prev}
                                disabled={currentIdx === 0}
                                className="inline-flex items-center gap-2 text-[#1B3A4B]/70 hover:text-[#1B3A4B] disabled:opacity-40 disabled:cursor-not-allowed"
                            >
                                <ArrowLeft className="w-4 h-4" /> Back
                            </button>

                            <button
                                type="button"
                                onClick={next}
                                disabled={form.processing}
                                className="inline-flex items-center gap-2 bg-[#2EC4B6] hover:bg-[#25A89C] text-white font-semibold px-6 py-3 rounded-xl transition-all disabled:opacity-60"
                            >
                                {isLast ? 'Continue to Video' : 'Next'} <ArrowRight className="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </PublicLayout>
    );
}
