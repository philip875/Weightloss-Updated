import { Head } from '@inertiajs/react';

type Props = {
    title?: string;
    description?: string;
    canonical?: string;
    robots?: string;
    ogImage?: string;
    ogType?: string;
    jsonLd?: Record<string, unknown> | Record<string, unknown>[];
};

/**
 * Per-page SEO.
 *
 * The Blade root template already renders default meta from Inertia shared
 * props (SeoService::defaults). This component *overrides* those defaults
 * on the client using Inertia's head-key system so there are no duplicate
 * tags and head updates work correctly during SPA navigation.
 *
 * The title passed here has the site name appended automatically by the
 * title callback in app.tsx.
 */
export function SEO({
    title,
    description,
    canonical,
    robots,
    ogImage,
    ogType = 'website',
    jsonLd,
}: Props) {
    return (
        <Head title={title}>
            {description && (
                <meta head-key="description" name="description" content={description} />
            )}
            {canonical && (
                <link head-key="canonical" rel="canonical" href={canonical} />
            )}
            {robots && (
                <meta head-key="robots" name="robots" content={robots} />
            )}
            {title && (
                <meta head-key="og:title" property="og:title" content={title} />
            )}
            {description && (
                <meta head-key="og:description" property="og:description" content={description} />
            )}
            {ogImage && (
                <meta head-key="og:image" property="og:image" content={ogImage} />
            )}
            <meta head-key="og:type" property="og:type" content={ogType} />

            {title && (
                <meta head-key="twitter:title" name="twitter:title" content={title} />
            )}
            {description && (
                <meta head-key="twitter:description" name="twitter:description" content={description} />
            )}
            {ogImage && (
                <meta head-key="twitter:image" name="twitter:image" content={ogImage} />
            )}

            {jsonLd && (
                <script
                    head-key="json-ld-page"
                    type="application/ld+json"
                    dangerouslySetInnerHTML={{ __html: JSON.stringify(jsonLd) }}
                />
            )}
        </Head>
    );
}

/**
 * Convenience for injecting a JSON-LD block independently of SEO.
 * Useful for pages that already define meta elsewhere but want an
 * additional schema (FAQ, Product, Breadcrumb) on the page.
 */
export function JsonLd({ schema, id = 'json-ld-extra' }: { schema: object; id?: string }) {
    return (
        <Head>
            <script
                head-key={id}
                type="application/ld+json"
                dangerouslySetInnerHTML={{ __html: JSON.stringify(schema) }}
            />
        </Head>
    );
}
