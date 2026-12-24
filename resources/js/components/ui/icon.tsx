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
    Construction,
    Cpu,
    DraftingCompass,
    Factory,
    FileText,
    Gauge,
    GraduationCap,
    Hammer,
    HardHat,
    HeartHandshake,
    HeartPulse,
    Landmark,
    Laptop,
    Layers,
    LineChart,
    Network,
    PiggyBank,
    Plane,
    ReceiptText,
    Route,
    Ruler,
    Scale,
    ShieldCheck,
    Sparkles,
    Sprout,
    Timer,
    Truck,
    Users,
    Wallet,
    Warehouse,
    Wrench,
    Zap,
} from 'lucide-react';
import type { LucideIcon, LucideProps } from 'lucide-react';

/** Peta ikon yang dipakai konten (nama PascalCase dari lucide-react). Tambahkan bila perlu. */
const icons: Record<string, LucideIcon> = {
    ArrowUpRight, Award, BadgeCheck, Banknote, BookOpen, Briefcase, Building2, Calculator, ClipboardCheck, Clock, Compass,
    Construction, Cpu, DraftingCompass, Factory, FileText, Gauge, GraduationCap, Hammer, HardHat, HeartHandshake, HeartPulse,
    Landmark, Laptop, Layers, LineChart, Network, PiggyBank, Plane, ReceiptText, Route, Ruler, Scale, ShieldCheck, Sparkles,
    Sprout, Timer, Truck, Users, Wallet, Warehouse, Wrench, Zap,
};

export function DynamicIcon({ name, ...props }: { name: string | null | undefined } & Omit<LucideProps, 'name'>) {
    const Comp = (name && icons[name]) || Sparkles;

    return <Comp aria-hidden="true" strokeWidth={1.5} {...props} />;
}
