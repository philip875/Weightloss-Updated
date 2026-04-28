import { useForm } from '@inertiajs/react';
import { ShoppingBag, Plus, Minus, ArrowRight, Leaf } from 'lucide-react';
import { useState } from 'react';

import { SEO } from '@/Components/SEO/SEO';
import ProgressBar from '@/Components/ProgressBar';
import PublicLayout from '@/Layouts/PublicLayout';
import { formatGBP } from '@/lib/utils';
import type { FlowState } from '@/types';

type Product = {
    id: number;
    name: string;
    description: string | null;
    price_pence: number;
    image: string | null;
};

/** Fallback static supplements if the backend hasn't seeded real products yet. */
const FALLBACK: Product[] = [
    { id: -1, name: 'Weight Loss Multivitamin', description: 'Essential daily support during GLP-1 treatment', price_pence: 1999, image: null },
    { id: -2, name: 'Soluble Fibre Supplement', description: 'Supports digestion and gut comfort', price_pence: 1499, image: null },
    { id: -3, name: 'Anti-Nausea Support', description: 'Ginger + B6 — ease common side effects', price_pence: 1299, image: null },
    { id: -4, name: 'High-Protein Shake Mix', description: 'Preserve lean mass during weight loss', price_pence: 2499, image: null },
    { id: -5, name: 'Electrolyte Hydration Sachets', description: 'Stay hydrated, especially in early treatment', price_pence: 999, image: null },
];

export default function Upsell({
    products,
    state: _state,
}: {
    products: Product[];
    state: FlowState;
}) {
    const list = products.length > 0 ? products : FALLBACK;
    const [quantities, setQuantities] = useState<Record<number, number>>({});

    const form = useForm({
        products: {} as Record<number, number>,
    });

    const set = (id: number, q: number) => {
        const next = { ...quantities };
        if (q <= 0) delete next[id];
        else next[id] = q;
        setQuantities(next);
        form.setData('products', next);
    };

    const total = Object.entries(quantities).reduce((sum, [id, q]) => {
        const p = list.find((x) => x.id === Number(id));
        return sum + (p?.price_pence ?? 0) * q;
    }, 0);

    const submit = () => form.post(route('weight-loss.upsell.store'));

    return (
        <PublicLayout>
            <SEO title="Add Support Products" robots="noindex, nofollow" />
            <div className="min-h-screen bg-[#F8FFFE] py-10">
                <div className="container max-w-4xl">
                    <ProgressBar step={4} />

                    <div className="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 md:p-10">
                        <div className="flex items-center gap-3 mb-6">
                            <div className="w-12 h-12 rounded-2xl bg-[#2EC4B6]/10 grid place-items-center">
                                <ShoppingBag className="w-6 h-6 text-[#2EC4B6]" />
                            </div>
                            <div>
                                <h1 className="font-display text-2xl md:text-3xl font-bold text-[#1B3A4B]">
                                    Optional support products
                                </h1>
                                <p className="text-sm text-[#1B3A4B]/60">
                                    Clinically-selected supplements to support your weight loss journey. Skip if you'd rather not add anything.
                                </p>
                            </div>
                        </div>

                        <div className="grid sm:grid-cols-2 gap-4">
                            {list.map((p) => {
                                const qty = quantities[p.id] ?? 0;
                                return (
                                    <div
                                        key={p.id}
                                        className={`p-4 rounded-2xl border-2 transition-all ${
                                            qty > 0 ? 'border-[#2EC4B6] bg-[#2EC4B6]/5' : 'border-gray-200'
                                        }`}
                                    >
                                        <div className="flex items-start gap-3 mb-3">
                                            <div className="w-12 h-12 rounded-xl bg-[#2EC4B6]/10 grid place-items-center shrink-0">
                                                {p.image ? (
                                                    <img
                                                        src={p.image}
                                                        alt={p.name}
                                                        className="w-10 h-10 rounded-lg object-cover"
                                                    />
                                                ) : (
                                                    <Leaf className="w-6 h-6 text-[#2EC4B6]" />
                                                )}
                                            </div>
                                            <div className="flex-1">
                                                <h3 className="font-semibold text-[#1B3A4B]">{p.name}</h3>
                                                {p.description && (
                                                    <p className="text-xs text-[#1B3A4B]/60 mt-0.5">{p.description}</p>
                                                )}
                                            </div>
                                        </div>
                                        <div className="flex items-center justify-between">
                                            <span className="font-bold text-[#1B3A4B]">{formatGBP(p.price_pence)}</span>
                                            {qty === 0 ? (
                                                <button
                                                    type="button"
                                                    onClick={() => set(p.id, 1)}
                                                    className="px-4 py-2 rounded-lg bg-[#2EC4B6] text-white text-sm font-semibold hover:bg-[#25A89C]"
                                                >
                                                    Add
                                                </button>
                                            ) : (
                                                <div className="flex items-center gap-3">
                                                    <button
                                                        type="button"
                                                        onClick={() => set(p.id, qty - 1)}
                                                        className="w-8 h-8 rounded-full border border-gray-300 grid place-items-center text-[#1B3A4B] hover:border-[#2EC4B6]"
                                                    >
                                                        <Minus className="w-4 h-4" />
                                                    </button>
                                                    <span className="font-semibold text-[#1B3A4B] w-6 text-center">{qty}</span>
                                                    <button
                                                        type="button"
                                                        onClick={() => set(p.id, qty + 1)}
                                                        className="w-8 h-8 rounded-full border border-gray-300 grid place-items-center text-[#1B3A4B] hover:border-[#2EC4B6]"
                                                    >
                                                        <Plus className="w-4 h-4" />
                                                    </button>
                                                </div>
                                            )}
                                        </div>
                                    </div>
                                );
                            })}
                        </div>

                        <div className="flex flex-col sm:flex-row justify-between items-center gap-4 pt-8 mt-8 border-t border-gray-100">
                            <div>
                                <p className="text-xs text-[#1B3A4B]/60">Add-on total</p>
                                <p className="text-2xl font-bold text-[#1B3A4B]">{formatGBP(total)}</p>
                            </div>
                            <button
                                onClick={submit}
                                disabled={form.processing}
                                className="inline-flex items-center gap-2 bg-[#2EC4B6] hover:bg-[#25A89C] text-white font-semibold px-6 py-3 rounded-xl transition-all disabled:opacity-60"
                            >
                                Review Order <ArrowRight className="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </PublicLayout>
    );
}
