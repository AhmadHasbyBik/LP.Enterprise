import { Linkedin } from 'lucide-react';
import { Picture } from '@/components/ui/picture';
import { pad } from '@/components/sections/editorial';
import { useT } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import type { TeamMember } from '@/types';

/**
 * Entri indeks partner: potret (atau monogram serif di panel tinta berbingkai foil), nomor indeks,
 * nama serif, jabatan, kredensial, dan bio yang selalu terbaca (tanpa hover).
 */
export function TeamCard({ member, index = 0 }: { member: TeamMember; index?: number }) {
    const t = useT();

    return (
        <article className="group relative">
            <div
                data-tone={member.isLeadership || member.photo ? 'dark' : undefined}
                className={cn(
                    'relative aspect-[4/5] overflow-hidden rounded-[4px] shadow-e2 ring-1 ring-ink-950/[0.06]',
                    member.isLeadership || member.photo ? 'bg-[linear-gradient(165deg,var(--color-ink-800)_0%,var(--color-ink-950)_60%,var(--color-saka-950)_100%)] text-paper-100' : 'bg-paper-200 text-ink-950',
                )}
            >
                {member.photo ? (
                    <Picture image={member.photo} sizes="(min-width:1024px) 25vw, 50vw" className="absolute inset-0" imgClassName="grayscale transition-[filter,transform] duration-700 group-hover:scale-[1.03] group-hover:grayscale-0" />
                ) : (
                    <>
                        <span aria-hidden="true" className={cn('absolute inset-2.5 rounded-[2px] border', member.isLeadership ? 'border-lime-300/20' : 'border-ink-950/15')} />
                        <span aria-hidden="true" className="absolute inset-x-6 top-6 flex justify-between font-mono text-[0.6rem] tracking-[0.2em] uppercase opacity-60">
                            <span>No. {pad(index + 1)}</span>
                            {member.isLeadership && <span className="text-lime-300 opacity-100">{t('editorial.about.partner')}</span>}
                        </span>
                        <span aria-hidden="true" className={cn('serif-italic absolute bottom-5 left-6 text-[clamp(4.5rem,7vw,6.5rem)] leading-none tracking-[-0.04em] transition-transform duration-700 ease-[var(--ease-saka-out)] group-hover:-translate-y-1.5', member.isLeadership ? 'text-lime-300' : 'text-ink-950')}>
                            {member.initials}
                        </span>
                    </>
                )}
            </div>
            <div className="mt-5 flex items-center justify-between gap-3 border-t-[1.5px] border-ink-950 pt-3">
                <span className="num text-[0.75rem] text-[var(--site-accent-text)]">{pad(index + 1)}</span>
                {member.linkedin && (
                    <a href={member.linkedin} target="_blank" rel="noopener noreferrer" className="relative z-[3] grid h-9 w-9 shrink-0 place-items-center rounded-full border hairline transition-colors hover:bg-ink-950 hover:text-paper-100" aria-label={`LinkedIn ${member.name}`}>
                        <Linkedin className="h-4 w-4" aria-hidden="true" />
                    </a>
                )}
            </div>
            <h3 className="serif-display mt-3 text-[clamp(1.5rem,1.25rem+0.7vw,1.95rem)] leading-[1.05] tracking-[-0.03em]">{member.name}</h3>
            <p className="mt-2 font-mono text-[0.68rem] tracking-[0.1em] text-stone-600 uppercase">{member.position}</p>
            {member.credentials && <p className="mt-3 text-[0.85rem] font-medium text-[var(--site-accent-text)]">{member.credentials}</p>}
            {member.bio && <p className="mt-3 text-[0.92rem] leading-relaxed text-[var(--site-muted)]">{member.bio}</p>}
        </article>
    );
}
