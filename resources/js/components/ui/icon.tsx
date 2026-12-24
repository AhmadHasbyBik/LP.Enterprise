import {
    ArrowUpRight,
    Award,
    BadgeCheck,
    Banknote,
    BookOpen,
    Briefcase,
    Building2,
    Calculator,
    ClipboardCheck,
    Clock,
    Compass,
    Cpu,
    FileText,
    GraduationCap,
    HeartHandshake,
    HeartPulse,
    Landmark,
    Laptop,
    LineChart,
    Network,
    PiggyBank,
    Plane,
    ReceiptText,
    Scale,
    ShieldCheck,
    Sparkles,
    Sprout,
    Users,
    Wallet,
} from 'lucide-react';
import type { LucideIcon, LucideProps } from 'lucide-react';

/** Peta ikon yang dipakai konten (nama PascalCase dari lucide-react). Tambahkan bila perlu. */
const icons: Record<string, LucideIcon> = {
    ArrowUpRight, Award, BadgeCheck, Banknote, BookOpen, Briefcase, Building2, Calculator, ClipboardCheck, Clock, Compass, Cpu,
    FileText, GraduationCap, HeartHandshake, HeartPulse, Landmark, Laptop, LineChart, Network, PiggyBank, Plane, ReceiptText,
    Scale, ShieldCheck, Sparkles, Sprout, Users, Wallet,
};

export function DynamicIcon({ name, ...props }: { name: string | null | undefined } & Omit<LucideProps, 'name'>) {
    const Comp = (name && icons[name]) || Sparkles;

    return <Comp aria-hidden="true" strokeWidth={1.5} {...props} />;
}
