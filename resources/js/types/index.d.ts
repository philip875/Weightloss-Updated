import type { Config } from 'ziggy-js';

declare global {
    // Ziggy global route helper
    function route(name: string, params?: Record<string, unknown>, absolute?: boolean, config?: Config): string;

    interface Window {
        axios: import('axios').AxiosStatic;
    }
}

declare module '@inertiajs/core' {
    interface PageProps {
        auth: {
            user: { id: number; name: string; email: string } | null;
        };
        flash: {
            success: string | null;
            error: string | null;
            info: string | null;
        };
        seo: {
            title?: string;
            description?: string;
            keywords?: string;
            canonical?: string;
            robots?: string;
            og_image?: string;
            og_type?: string;
            json_ld?: Record<string, unknown> | Record<string, unknown>[];
        };
        site: {
            name: string;
            url: string;
            phone: string;
            email: string;
        };
        ziggy: Config & { location: string };
    }
}

export type Question = {
    id: number;
    question: string;
    description?: string | null;
    type: 'text' | 'textarea' | 'select' | 'radio' | 'checkbox' | 'number' | 'date' | 'text_date' | 'info';
    is_required: boolean;
    meta?: Record<string, any> | null;
    options: string[];
};

export type Sections = Record<string, Question[]>;

export type FlowState = {
    current_step: string;
    answers: Array<{ question_id: number; question?: string; answer: any }>;
    bmi: number | null;
    eligible: boolean | null;
    video: { confirmed: boolean; acknowledged_at?: string } | null;
    id_verified: boolean;
    yoti_reference: string | null;
    upsell_products: Record<number, number>;
    medication: {
        product_id?: number;
        name?: string;
        dose?: string;
        price_pence?: number;
    } | null;
    consultation_fee: number;
    shipping_address: Record<string, string> | null;
    consent: boolean;
    sex?: 'Male' | 'Female';
    ethnicity?: string;
    gp_surgery?: string;
    personal?: Record<string, string>;
    height_cm?: number | string;
    weight_kg?: number | string;
    target_weight_kg?: number | string;
};

export type CartLine = {
    type: 'medication' | 'supplement' | 'consultation';
    product_id: number | null;
    name: string;
    variant: string | null;
    quantity: number;
    unit_price: number;
    total: number;
};

export type CartSummary = {
    lines: CartLine[];
    consultation_fee: number;
    subtotal: number;
    shipping: number;
    tax: number;
    discount: number;
    total: number;
    currency: string;
};
