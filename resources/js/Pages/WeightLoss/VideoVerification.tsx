import { useForm } from '@inertiajs/react';
import { PlayCircle, CheckCircle2, ArrowRight, Info } from 'lucide-react';
import { useState } from 'react';

import { SEO } from '@/Components/SEO/SEO';
import ProgressBar from '@/Components/ProgressBar';
import PublicLayout from '@/Layouts/PublicLayout';
import type { FlowState } from '@/types';

export default function VideoVerification({ state: _state }: { state: FlowState }) {
    const [watched, setWatched] = useState(false);
    const form = useForm({
        video_confirmed: false,
        information_acknowledged: false,
    });

    const submit = () => {
        form.transform((d) => ({
            video_confirmed: d.video_confirmed ? '1' : '',
            information_acknowledged: d.information_acknowledged ? '1' : '',
        }));
        form.post(route('weight-loss.video-verification.store'));
    };

    return (
        <PublicLayout>
            <SEO title="Video Verification" robots="noindex, nofollow" />
            <div className="min-h-screen bg-[#F8FFFE] py-10">
                <div className="container max-w-3xl">
                    <ProgressBar step={2} />

                    <div className="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 md:p-10">
                        <h1 className="font-display text-2xl md:text-3xl font-bold text-[#1B3A4B] mb-3">
                            Watch our treatment information video
                        </h1>
                        <p className="text-[#1B3A4B]/70 mb-8">
                            This short video explains how GLP-1 treatment works, what side effects to expect, and how to inject safely.
                        </p>

                        {/* Video placeholder — swap src for your Vimeo/Mux URL */}
                        <div className="relative aspect-video rounded-2xl bg-gradient-to-br from-[#2EC4B6] to-[#1B3A4B] grid place-items-center overflow-hidden mb-8">
                            <button
                                type="button"
                                onClick={() => setWatched(true)}
                                className="inline-flex items-center gap-3 bg-white/95 hover:bg-white text-[#1B3A4B] px-6 py-3 rounded-full font-semibold transition-all"
                                aria-label="Play video"
                            >
                                <PlayCircle className="w-6 h-6 text-[#2EC4B6]" />
                                {watched ? 'Video Complete' : 'Play Video'}
                            </button>
                        </div>

                        <div className="bg-[#2EC4B6]/5 border border-[#2EC4B6]/20 rounded-2xl p-5 mb-6 flex items-start gap-3">
                            <Info className="w-5 h-5 text-[#2EC4B6] mt-0.5 shrink-0" />
                            <div className="text-sm text-[#1B3A4B]/80">
                                <p className="font-semibold text-[#1B3A4B] mb-1">Why this matters</p>
                                <p>
                                    Regulations require us to confirm you've seen information about the risks and benefits of GLP-1 treatment before our prescriber can review your consultation.
                                </p>
                            </div>
                        </div>

                        <div className="space-y-3">
                            <label className="flex items-start gap-3 p-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 cursor-pointer">
                                <input
                                    type="checkbox"
                                    checked={form.data.video_confirmed}
                                    onChange={(e) => form.setData('video_confirmed', e.target.checked)}
                                    className="mt-1 text-[#2EC4B6] focus:ring-[#2EC4B6] rounded"
                                />
                                <span className="text-sm text-[#1B3A4B]">
                                    I confirm I have watched the information video in full.
                                </span>
                            </label>
                            <label className="flex items-start gap-3 p-3 rounded-xl border-2 border-gray-200 hover:border-gray-300 cursor-pointer">
                                <input
                                    type="checkbox"
                                    checked={form.data.information_acknowledged}
                                    onChange={(e) => form.setData('information_acknowledged', e.target.checked)}
                                    className="mt-1 text-[#2EC4B6] focus:ring-[#2EC4B6] rounded"
                                />
                                <span className="text-sm text-[#1B3A4B]">
                                    I understand the risks, benefits, and injection instructions explained in the video.
                                </span>
                            </label>
                        </div>

                        <div className="flex justify-end pt-8 mt-8 border-t border-gray-100">
                            <button
                                onClick={submit}
                                disabled={!form.data.video_confirmed || !form.data.information_acknowledged || form.processing}
                                className="inline-flex items-center gap-2 bg-[#2EC4B6] hover:bg-[#25A89C] text-white font-semibold px-6 py-3 rounded-xl transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                Continue to ID Verification <ArrowRight className="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </PublicLayout>
    );
}
