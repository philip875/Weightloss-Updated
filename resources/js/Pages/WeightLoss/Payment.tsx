import { useForm } from '@inertiajs/react';
import { Lock, CreditCard, Shield, ArrowRight } from 'lucide-react';
import { useState } from 'react';

import { SEO } from '@/Components/SEO/SEO';
import ProgressBar from '@/Components/ProgressBar';
import PublicLayout from '@/Layouts/PublicLayout';
import { FormField, TextInput } from '@/Components/FormPrimitives';
import { formatGBP } from '@/lib/utils';
import type { CartSummary, FlowState } from '@/types';

export default function Payment({
    state: _state,
    cart,
    payment_public_key,
}: {
    state: FlowState;
    cart: CartSummary;
    payment_public_key: string | null;
}) {
    const [processing, setProcessing] = useState(false);

    const form = useForm({
        shipping_address: {
            full_name: '',
            line1: '',
            line2: '',
            city: '',
            county: '',
            postcode: '',
            country: 'United Kingdom',
        },
        consent: false,
        payment_token: '',
        payment_method: 'card' as 'card' | 'apple_pay' | 'google_pay',
    });

    /**
     * Stub payment token generation. In production, swap this block with the
     * SuperCheckout / Stripe Elements call that collects card details and
     * returns a token. The token is the only thing that hits our server —
     * PCI scope stays minimal.
     */
    const handlePay = async () => {
        setProcessing(true);
        // Placeholder — replace with real processor SDK.
        const token = `tok_${Math.random().toString(36).substring(2, 14)}`;
        form.setData('payment_token', token);
        form.transform((d) => ({
            ...d,
            consent: d.consent ? '1' : '',
        }));
        form.post(route('weight-loss.payment.store'), {
            onFinish: () => setProcessing(false),
        });
    };

    return (
        <PublicLayout>
            <SEO title="Secure Payment" robots="noindex, nofollow" />
            <div className="min-h-screen bg-[#F8FFFE] py-10">
                <div className="container max-w-4xl">
                    <ProgressBar step={6} />

                    <div className="grid md:grid-cols-3 gap-6">
                        <div className="md:col-span-2 space-y-6">
                            {/* Shipping */}
                            <div className="bg-white rounded-3xl border border-gray-100 shadow-sm p-6">
                                <h2 className="font-display text-xl font-bold text-[#1B3A4B] mb-4">
                                    Shipping address
                                </h2>
                                <div className="grid sm:grid-cols-2 gap-4">
                                    <div className="sm:col-span-2">
                                        <FormField label="Full name" required>
                                            <TextInput
                                                value={form.data.shipping_address.full_name}
                                                onChange={(e) =>
                                                    form.setData('shipping_address', {
                                                        ...form.data.shipping_address,
                                                        full_name: e.target.value,
                                                    })
                                                }
                                            />
                                        </FormField>
                                    </div>
                                    <div className="sm:col-span-2">
                                        <FormField label="Address line 1" required>
                                            <TextInput
                                                value={form.data.shipping_address.line1}
                                                onChange={(e) =>
                                                    form.setData('shipping_address', {
                                                        ...form.data.shipping_address,
                                                        line1: e.target.value,
                                                    })
                                                }
                                            />
                                        </FormField>
                                    </div>
                                    <div className="sm:col-span-2">
                                        <FormField label="Address line 2">
                                            <TextInput
                                                value={form.data.shipping_address.line2}
                                                onChange={(e) =>
                                                    form.setData('shipping_address', {
                                                        ...form.data.shipping_address,
                                                        line2: e.target.value,
                                                    })
                                                }
                                            />
                                        </FormField>
                                    </div>
                                    <FormField label="City" required>
                                        <TextInput
                                            value={form.data.shipping_address.city}
                                            onChange={(e) =>
                                                form.setData('shipping_address', {
                                                    ...form.data.shipping_address,
                                                    city: e.target.value,
                                                })
                                            }
                                        />
                                    </FormField>
                                    <FormField label="County">
                                        <TextInput
                                            value={form.data.shipping_address.county}
                                            onChange={(e) =>
                                                form.setData('shipping_address', {
                                                    ...form.data.shipping_address,
                                                    county: e.target.value,
                                                })
                                            }
                                        />
                                    </FormField>
                                    <FormField label="Postcode" required>
                                        <TextInput
                                            value={form.data.shipping_address.postcode}
                                            onChange={(e) =>
                                                form.setData('shipping_address', {
                                                    ...form.data.shipping_address,
                                                    postcode: e.target.value,
                                                })
                                            }
                                        />
                                    </FormField>
                                    <FormField label="Country" required>
                                        <TextInput
                                            value={form.data.shipping_address.country}
                                            readOnly
                                        />
                                    </FormField>
                                </div>
                            </div>

                            {/* Payment method */}
                            <div className="bg-white rounded-3xl border border-gray-100 shadow-sm p-6">
                                <div className="flex items-center gap-3 mb-4">
                                    <CreditCard className="w-5 h-5 text-[#2EC4B6]" />
                                    <h2 className="font-display text-xl font-bold text-[#1B3A4B]">
                                        Payment method
                                    </h2>
                                    <span className="ml-auto text-xs text-[#1B3A4B]/50 flex items-center gap-1">
                                        <Lock className="w-3 h-3" /> Secure
                                    </span>
                                </div>

                                {/*
                                    Placeholder for Stripe / SuperCheckout Elements.
                                    Replace this block with the real Elements mount
                                    in production. The processor returns a token,
                                    which we send in `payment_token`.
                                */}
                                <div className="border border-dashed border-gray-300 rounded-xl p-8 text-center bg-gray-50">
                                    <p className="text-sm text-[#1B3A4B]/70 mb-2">
                                        Secure card form loads here
                                    </p>
                                    <p className="text-xs text-[#1B3A4B]/50">
                                        (Stripe / SuperCheckout Elements — swap placeholder in Payment.tsx)
                                    </p>
                                </div>
                            </div>

                            {/* Consent */}
                            <div className="bg-white rounded-3xl border border-gray-100 shadow-sm p-6">
                                <label className="flex items-start gap-3 cursor-pointer">
                                    <input
                                        type="checkbox"
                                        checked={form.data.consent}
                                        onChange={(e) => form.setData('consent', e.target.checked)}
                                        className="mt-1 text-[#2EC4B6] focus:ring-[#2EC4B6] rounded"
                                    />
                                    <span className="text-sm text-[#1B3A4B]">
                                        I confirm my medical information is accurate and I consent to treatment.
                                        I agree to notify my GP of any prescribed medication. I have read and
                                        accept the{' '}
                                        <a href="/terms" className="text-[#2EC4B6] underline">
                                            Terms
                                        </a>{' '}
                                        and{' '}
                                        <a href="/privacy" className="text-[#2EC4B6] underline">
                                            Privacy Policy
                                        </a>
                                        .
                                    </span>
                                </label>
                            </div>
                        </div>

                        {/* Summary */}
                        <div>
                            <div className="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 sticky top-20">
                                <h2 className="font-display text-lg font-bold text-[#1B3A4B] mb-4">
                                    Order total
                                </h2>
                                <dl className="space-y-2 text-sm">
                                    <div className="flex justify-between">
                                        <dt>Subtotal</dt>
                                        <dd>{formatGBP(cart.subtotal)}</dd>
                                    </div>
                                    <div className="flex justify-between">
                                        <dt>Shipping</dt>
                                        <dd>{cart.shipping === 0 ? 'Free' : formatGBP(cart.shipping)}</dd>
                                    </div>
                                    <div className="flex justify-between border-t border-gray-100 pt-2 mt-2 font-bold text-[#1B3A4B] text-base">
                                        <dt>Total</dt>
                                        <dd>{formatGBP(cart.total)}</dd>
                                    </div>
                                </dl>

                                <button
                                    onClick={handlePay}
                                    disabled={
                                        !form.data.consent ||
                                        !form.data.shipping_address.postcode ||
                                        processing ||
                                        form.processing
                                    }
                                    className="w-full mt-6 inline-flex items-center justify-center gap-2 bg-[#2EC4B6] hover:bg-[#25A89C] text-white font-semibold px-6 py-3 rounded-xl transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    <Lock className="w-4 h-4" />
                                    {processing || form.processing ? 'Processing…' : 'Pay ' + formatGBP(cart.total)}
                                    <ArrowRight className="w-4 h-4" />
                                </button>

                                <div className="flex items-center justify-center gap-2 mt-4 text-xs text-[#1B3A4B]/50">
                                    <Shield className="w-3 h-3" /> Protected by bank-level encryption
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </PublicLayout>
    );
}
