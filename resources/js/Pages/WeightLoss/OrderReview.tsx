import { router } from '@inertiajs/react';
import { CheckCircle2, ArrowRight, Package, CreditCard } from 'lucide-react';

import { SEO } from '@/Components/SEO/SEO';
import ProgressBar from '@/Components/ProgressBar';
import PublicLayout from '@/Layouts/PublicLayout';
import { formatGBP } from '@/lib/utils';
import type { CartSummary, FlowState } from '@/types';

export default function OrderReview({
    state,
    cart,
}: {
    state: FlowState;
    cart: CartSummary;
}) {
    const proceed = () => router.post(route('weight-loss.order-review.proceed'));

    return (
        <PublicLayout>
            <SEO title="Review Your Order" robots="noindex, nofollow" />
            <div className="min-h-screen bg-[#F8FFFE] py-10">
                <div className="container max-w-4xl">
                    <ProgressBar step={5} />

                    <div className="grid md:grid-cols-3 gap-6">
                        {/* ─── Left: Items & details ────────────────────── */}
                        <div className="md:col-span-2 space-y-6">
                            <div className="bg-white rounded-3xl border border-gray-100 shadow-sm p-6">
                                <div className="flex items-center gap-3 mb-4">
                                    <Package className="w-5 h-5 text-[#2EC4B6]" />
                                    <h2 className="font-display text-xl font-bold text-[#1B3A4B]">Your order</h2>
                                </div>
                                <div className="divide-y divide-gray-100">
                                    {cart.lines.length === 0 && (
                                        <p className="text-sm text-[#1B3A4B]/60 py-4">
                                            No items yet. Go back and select a medication to continue.
                                        </p>
                                    )}
                                    {cart.lines.map((line, i) => (
                                        <div key={i} className="flex items-center justify-between py-3">
                                            <div>
                                                <p className="font-semibold text-[#1B3A4B]">{line.name}</p>
                                                {line.variant && (
                                                    <p className="text-xs text-[#1B3A4B]/60">{line.variant}</p>
                                                )}
                                                <p className="text-xs text-[#1B3A4B]/60">Qty {line.quantity}</p>
                                            </div>
                                            <span className="font-semibold text-[#1B3A4B]">
                                                {formatGBP(line.total)}
                                            </span>
                                        </div>
                                    ))}
                                </div>
                            </div>

                            {/* Patient summary */}
                            <div className="bg-white rounded-3xl border border-gray-100 shadow-sm p-6">
                                <h2 className="font-display text-xl font-bold text-[#1B3A4B] mb-4">
                                    Clinical summary
                                </h2>
                                <dl className="grid sm:grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <dt className="text-[#1B3A4B]/60">Name</dt>
                                        <dd className="font-semibold text-[#1B3A4B]">
                                            {state.personal?.full_name ?? '—'}
                                        </dd>
                                    </div>
                                    <div>
                                        <dt className="text-[#1B3A4B]/60">BMI</dt>
                                        <dd className="font-semibold text-[#1B3A4B]">{state.bmi ?? '—'}</dd>
                                    </div>
                                    <div>
                                        <dt className="text-[#1B3A4B]/60">Sex</dt>
                                        <dd className="font-semibold text-[#1B3A4B]">{state.sex ?? '—'}</dd>
                                    </div>
                                    <div>
                                        <dt className="text-[#1B3A4B]/60">Ethnicity</dt>
                                        <dd className="font-semibold text-[#1B3A4B]">
                                            {state.ethnicity ?? '—'}
                                        </dd>
                                    </div>
                                    <div>
                                        <dt className="text-[#1B3A4B]/60">Height / Weight</dt>
                                        <dd className="font-semibold text-[#1B3A4B]">
                                            {state.height_cm ?? '—'}cm / {state.weight_kg ?? '—'}kg
                                        </dd>
                                    </div>
                                    <div>
                                        <dt className="text-[#1B3A4B]/60">Target weight</dt>
                                        <dd className="font-semibold text-[#1B3A4B]">
                                            {state.target_weight_kg ?? '—'}kg
                                        </dd>
                                    </div>
                                    <div className="sm:col-span-2">
                                        <dt className="text-[#1B3A4B]/60">ID verification</dt>
                                        <dd className="font-semibold text-[#1B3A4B] flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-green-500" />
                                            Yoti — {state.yoti_reference ?? 'verified'}
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>

                        {/* ─── Right: Totals & CTA ──────────────────────── */}
                        <div className="space-y-4">
                            <div className="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 sticky top-20">
                                <h2 className="font-display text-lg font-bold text-[#1B3A4B] mb-4">Summary</h2>
                                <dl className="space-y-2 text-sm">
                                    {cart.consultation_fee > 0 && (
                                        <div className="flex justify-between">
                                            <dt>Consultation fee</dt>
                                            <dd>{formatGBP(cart.consultation_fee)}</dd>
                                        </div>
                                    )}
                                    <div className="flex justify-between">
                                        <dt>Subtotal</dt>
                                        <dd>{formatGBP(cart.subtotal)}</dd>
                                    </div>
                                    <div className="flex justify-between">
                                        <dt>Shipping</dt>
                                        <dd>{cart.shipping === 0 ? 'Free' : formatGBP(cart.shipping)}</dd>
                                    </div>
                                    {cart.discount > 0 && (
                                        <div className="flex justify-between text-green-600">
                                            <dt>Discount</dt>
                                            <dd>−{formatGBP(cart.discount)}</dd>
                                        </div>
                                    )}
                                    <div className="flex justify-between border-t border-gray-100 pt-2 mt-2 text-[#1B3A4B] font-bold text-base">
                                        <dt>Total</dt>
                                        <dd>{formatGBP(cart.total)}</dd>
                                    </div>
                                </dl>

                                <button
                                    onClick={proceed}
                                    disabled={cart.lines.length === 0}
                                    className="w-full mt-6 inline-flex items-center justify-center gap-2 bg-[#2EC4B6] hover:bg-[#25A89C] text-white font-semibold px-6 py-3 rounded-xl transition-all disabled:opacity-50"
                                >
                                    <CreditCard className="w-4 h-4" /> Continue to Payment{' '}
                                    <ArrowRight className="w-4 h-4" />
                                </button>

                                <p className="text-xs text-[#1B3A4B]/50 text-center mt-3">
                                    You'll be charged only if our clinician approves your prescription.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </PublicLayout>
    );
}
