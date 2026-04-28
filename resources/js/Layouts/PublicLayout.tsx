import { Link, usePage } from '@inertiajs/react';
import { Phone, Mail, Menu, X } from 'lucide-react';
import { useState, type ReactNode } from 'react';
import { cn } from '@/lib/utils';

type Props = { children: ReactNode; className?: string };

/**
 * Public-site layout (header + footer).
 *
 * Ported & simplified from the redesign — keeps the same teal/navy palette
 * and the same primary nav, but links now use Inertia's <Link /> so we
 * get SPA-style transitions without full page reloads.
 */
export default function PublicLayout({ children, className }: Props) {
    const { site } = usePage().props;
    const [menuOpen, setMenuOpen] = useState(false);

    return (
        <div className="min-h-screen flex flex-col bg-white">
            {/* ─── Header ──────────────────────────────────────────── */}
            <header className="fixed top-0 inset-x-0 z-40 bg-white/95 backdrop-blur border-b border-gray-100">
                <div className="container flex items-center justify-between h-16">
                    <Link href="/" className="flex items-center gap-2">
                        <div className="w-9 h-9 rounded-xl bg-[#2EC4B6] text-white font-bold grid place-items-center">M</div>
                        <span className="font-display text-lg font-bold text-[#1B3A4B]">
                            My Weight Loss Centre
                        </span>
                    </Link>

                    <nav className="hidden md:flex items-center gap-6 text-sm text-[#1B3A4B]">
                        <Link href="/weight-loss" className="hover:text-[#2EC4B6]">Weight Loss</Link>
                        <Link href="/blood-tests" className="hover:text-[#2EC4B6]">Blood Tests</Link>
                        <Link href="/trt" className="hover:text-[#2EC4B6]">TRT</Link>
                        <Link href="/hrt" className="hover:text-[#2EC4B6]">HRT</Link>
                        <Link
                            href="/weight-loss/questionnaire"
                            className="bg-[#2EC4B6] hover:bg-[#25A89C] text-white px-4 py-2 rounded-lg font-semibold"
                        >
                            Start Assessment
                        </Link>
                    </nav>

                    <button
                        className="md:hidden p-2 text-[#1B3A4B]"
                        onClick={() => setMenuOpen(v => !v)}
                        aria-label="Menu"
                    >
                        {menuOpen ? <X className="w-6 h-6" /> : <Menu className="w-6 h-6" />}
                    </button>
                </div>

                {menuOpen && (
                    <div className="md:hidden border-t border-gray-100 bg-white">
                        <div className="container py-4 flex flex-col gap-3 text-sm text-[#1B3A4B]">
                            <Link href="/weight-loss" onClick={() => setMenuOpen(false)}>Weight Loss</Link>
                            <Link href="/blood-tests" onClick={() => setMenuOpen(false)}>Blood Tests</Link>
                            <Link href="/trt" onClick={() => setMenuOpen(false)}>TRT</Link>
                            <Link href="/hrt" onClick={() => setMenuOpen(false)}>HRT</Link>
                            <Link
                                href="/weight-loss/questionnaire"
                                onClick={() => setMenuOpen(false)}
                                className="bg-[#2EC4B6] text-white px-4 py-2 rounded-lg font-semibold text-center"
                            >
                                Start Assessment
                            </Link>
                        </div>
                    </div>
                )}
            </header>

            {/* ─── Main ──────────────────────────────────────────── */}
            <main className={cn('flex-1 pt-16', className)}>{children}</main>

            {/* ─── Footer ──────────────────────────────────────────── */}
            <footer className="bg-[#1B3A4B] text-white/90">
                <div className="container py-12 grid md:grid-cols-4 gap-8">
                    <div>
                        <div className="flex items-center gap-2 mb-3">
                            <div className="w-8 h-8 rounded-lg bg-[#2EC4B6] text-white font-bold grid place-items-center text-sm">M</div>
                            <span className="font-display font-bold">{site.name}</span>
                        </div>
                        <p className="text-sm text-white/70">
                            UK-regulated online pharmacy for medically-supervised weight management and hormone health.
                        </p>
                    </div>
                    <div>
                        <h4 className="font-semibold mb-3">Services</h4>
                        <ul className="text-sm space-y-2 text-white/70">
                            <li><Link href="/weight-loss">Weight Loss</Link></li>
                            <li><Link href="/blood-tests">Blood Tests</Link></li>
                            <li><Link href="/trt">TRT</Link></li>
                            <li><Link href="/hrt">HRT</Link></li>
                        </ul>
                    </div>
                    <div>
                        <h4 className="font-semibold mb-3">Company</h4>
                        <ul className="text-sm space-y-2 text-white/70">
                            <li><Link href="/about">About</Link></li>
                            <li><Link href="/contact">Contact</Link></li>
                            <li><Link href="/privacy">Privacy</Link></li>
                            <li><Link href="/terms">Terms</Link></li>
                        </ul>
                    </div>
                    <div>
                        <h4 className="font-semibold mb-3">Contact</h4>
                        <ul className="text-sm space-y-2 text-white/70">
                            <li><a href={`tel:${site.phone}`} className="flex items-center gap-2"><Phone className="w-4 h-4" /> {site.phone}</a></li>
                            <li><a href={`mailto:${site.email}`} className="flex items-center gap-2"><Mail className="w-4 h-4" /> {site.email}</a></li>
                        </ul>
                    </div>
                </div>
                <div className="border-t border-white/10">
                    <div className="container py-4 text-xs text-white/50 flex justify-between">
                        <span>© {new Date().getFullYear()} {site.name}. All rights reserved.</span>
                        <span>Regulated by the GPhC</span>
                    </div>
                </div>
            </footer>
        </div>
    );
}
