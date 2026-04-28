import { useForm } from '@inertiajs/react';
import { ShieldCheck, Camera, ScanFace, CheckCircle2, ArrowRight, Fingerprint } from 'lucide-react';
import { useState } from 'react';

import { SEO } from '@/Components/SEO/SEO';
import ProgressBar from '@/Components/ProgressBar';
import PublicLayout from '@/Layouts/PublicLayout';
import type { FlowState } from '@/types';

export default function Verify({ state: _state }: { state: FlowState }) {
    const [verifying, setVerifying] = useState(false);
    const [verified, setVerified] = useState(false);

    const form = useForm({
        yoti_reference: '',
        verified: false,
    });

    const handleVerify = () => {
        setVerifying(true);
        // Placeholder for Yoti SDK integration.
        // In production, swap this for the real Yoti widget which returns
        // a session reference on completion.
        setTimeout(() => {
            const ref = `YOTI-${Math.random().toString(36).substring(2, 10).toUpperCase()}`;
            form.setData('yoti_reference', ref);
            form.setData('verified', true);
            setVerifying(false);
            setVerified(true);
        }, 2500);
    };

    const handleContinue = () => {
        form.transform((d) => ({
            yoti_reference: d.yoti_reference,
            verified: d.verified ? '1' : '',
        }));
        form.post(route('weight-loss.verify.store'));
    };

    return (
        <PublicLayout>
            <SEO title="Identity Verification" robots="noindex, nofollow" />
            <div className="min-h-screen bg-[#F8FFFE] py-10">
                <div className="container max-w-3xl">
                    <ProgressBar step={3} />

                    <div className="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 md:p-10 text-center">
                        <div className="w-14 h-14 rounded-2xl bg-[#2EC4B6]/10 grid place-items-center mx-auto mb-4">
                            <ShieldCheck className="w-7 h-7 text-[#2EC4B6]" />
                        </div>
                        <h1 className="font-display text-2xl md:text-3xl font-bold text-[#1B3A4B] mb-2">
                            Identity Verification
                        </h1>
                        <p className="text-[#1B3A4B]/70 max-w-lg mx-auto mb-8">
                            Quick identity check via Yoti — this takes less than 2 minutes and helps us prescribe safely.
                        </p>

                        {!verified ? (
                            <>
                                <div className="grid sm:grid-cols-3 gap-4 mb-6 text-left">
                                    {[
                                        { Icon: Camera, title: 'Scan your ID', sub: 'Passport or driving licence' },
                                        { Icon: ScanFace, title: 'Take a selfie', sub: 'Quick face match' },
                                        { Icon: CheckCircle2, title: 'Verified', sub: 'Instant confirmation' },
                                    ].map(({ Icon, title, sub }) => (
                                        <div key={title} className="text-center p-4 bg-[#F8FFFE] rounded-xl">
                                            <div className="w-12 h-12 rounded-xl bg-[#2EC4B6]/10 grid place-items-center mx-auto mb-3">
                                                <Icon className="w-6 h-6 text-[#2EC4B6]" />
                                            </div>
                                            <p className="font-semibold text-[#1B3A4B] text-sm">{title}</p>
                                            <p className="text-xs text-[#1B3A4B]/60 mt-1">{sub}</p>
                                        </div>
                                    ))}
                                </div>

                                <div className="bg-[#2EC4B6]/5 border border-[#2EC4B6]/20 rounded-2xl p-5 mb-6 flex items-start gap-3 text-left">
                                    <Fingerprint className="w-5 h-5 text-[#2EC4B6] mt-0.5 shrink-0" />
                                    <div>
                                        <p className="font-semibold text-[#1B3A4B] text-sm">Your data is secure</p>
                                        <p className="text-xs text-[#1B3A4B]/70 mt-1">
                                            Yoti is a certified digital identity provider. Your ID is verified in real-time and not stored. This is a legal requirement for online prescribing in the UK.
                                        </p>
                                    </div>
                                </div>

                                <button
                                    onClick={handleVerify}
                                    disabled={verifying}
                                    className="inline-flex items-center gap-2 bg-[#2EC4B6] hover:bg-[#25A89C] text-white px-8 py-3 rounded-xl font-semibold text-base disabled:opacity-60 disabled:cursor-wait"
                                >
                                    {verifying ? (
                                        <>
                                            <div className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" />
                                            Verifying…
                                        </>
                                    ) : (
                                        <>
                                            <ShieldCheck className="w-5 h-5" /> Start Yoti Verification
                                        </>
                                    )}
                                </button>
                            </>
                        ) : (
                            <div className="space-y-6">
                                <div className="bg-green-50 border border-green-200 rounded-2xl p-8">
                                    <CheckCircle2 className="w-16 h-16 text-green-500 mx-auto mb-3" />
                                    <h3 className="font-display text-xl font-bold text-[#1B3A4B] mb-1">
                                        Identity Verified
                                    </h3>
                                    <p className="text-sm text-[#1B3A4B]/70">Reference: {form.data.yoti_reference}</p>
                                </div>

                                <button
                                    onClick={handleContinue}
                                    disabled={form.processing}
                                    className="inline-flex items-center gap-2 bg-[#2EC4B6] hover:bg-[#25A89C] text-white px-8 py-3 rounded-xl font-semibold disabled:opacity-60"
                                >
                                    Continue <ArrowRight className="w-5 h-5" />
                                </button>
                            </div>
                        )}
                    </div>
                </div>
            </div>
        </PublicLayout>
    );
}
