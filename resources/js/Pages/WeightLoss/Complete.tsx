import { Link } from '@inertiajs/react';
import { CheckCircle2, ArrowRight, FileText, Clock, Truck } from 'lucide-react';

import { SEO } from '@/Components/SEO/SEO';
import ProgressBar from '@/Components/ProgressBar';
import PublicLayout from '@/Layouts/PublicLayout';
import { formatGBP } from '@/lib/utils';

export default function Complete({
    order,
}: {
    order: {
        id: number;
        reference: string;
        status: string;
        total: number;
        created_at: string;
    };
}) {
    return (
        <PublicLayout>
            <SEO title="Order Confirmed" robots="noindex, nofollow" />
            <div className="min-h-screen bg-[#F8FFFE] py-10">
                <div className="container max-w-3xl">
                    <ProgressBar step={7} />

                    <div className="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 md:p-10 text-center">
                        <div className="w-20 h-20 rounded-full bg-green-50 grid place-items-center mx-auto mb-4">
                            <CheckCircle2 className="w-12 h-12 text-green-500" />
                        </div>
                        <h1 className="font-display text-3xl font-bold text-[#1B3A4B] mb-2">
                            Order received
                        </h1>
                        <p className="text-[#1B3A4B]/70 mb-8 max-w-lg mx-auto">
                            Thanks — we've received your consultation and payment. A GPhC-registered clinician will review your answers and we'll be in touch shortly.
                        </p>

                        <div className="grid sm:grid-cols-3 gap-3 text-left mb-8">
                            <div className="bg-[#F8FFFE] rounded-xl p-4">
                                <FileText className="w-5 h-5 text-[#2EC4B6] mb-2" />
                                <p className="text-xs text-[#1B3A4B]/60">Reference</p>
                                <p className="font-bold text-[#1B3A4B]">{order.reference}</p>
                            </div>
                            <div className="bg-[#F8FFFE] rounded-xl p-4">
                                <Clock className="w-5 h-5 text-[#2EC4B6] mb-2" />
                                <p className="text-xs text-[#1B3A4B]/60">Status</p>
                                <p className="font-bold text-[#1B3A4B] capitalize">{order.status}</p>
                            </div>
                            <div className="bg-[#F8FFFE] rounded-xl p-4">
                                <Truck className="w-5 h-5 text-[#2EC4B6] mb-2" />
                                <p className="text-xs text-[#1B3A4B]/60">Total</p>
                                <p className="font-bold text-[#1B3A4B]">
                                    {formatGBP(Math.round(order.total * 100))}
                                </p>
                            </div>
                        </div>

                        <div className="bg-[#2EC4B6]/5 border border-[#2EC4B6]/20 rounded-2xl p-5 text-left mb-8">
                            <p className="font-semibold text-[#1B3A4B] mb-2">What happens next</p>
                            <ol className="text-sm text-[#1B3A4B]/80 space-y-1 list-decimal list-inside">
                                <li>Clinician reviews your questionnaire (usually within 4 hours)</li>
                                <li>If approved, your prescription is sent to our UK dispensary</li>
                                <li>Tracked delivery arrives within 1–2 working days</li>
                                <li>If anything is unclear, we'll message you — check your email and account inbox</li>
                            </ol>
                        </div>

                        <Link
                            href="/customer/orders"
                            className="inline-flex items-center gap-2 bg-[#2EC4B6] hover:bg-[#25A89C] text-white font-semibold px-6 py-3 rounded-xl transition-all"
                        >
                            View your orders <ArrowRight className="w-4 h-4" />
                        </Link>
                    </div>
                </div>
            </div>
        </PublicLayout>
    );
}
