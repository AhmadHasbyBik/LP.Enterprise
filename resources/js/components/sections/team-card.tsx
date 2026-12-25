import { Linkedin } from 'lucide-react';
import { useState } from 'react';
import { GenerativeArt } from '@/components/art/generative-art';
import { Picture } from '@/components/ui/picture';
import { cn } from '@/lib/utils';
import type { TeamMember } from '@/types';
import { CornerTicks, code } from './sheet';

/** Kartu personel bergaya register: kode PS, potret bersudut tajam, hover/fokus/tap menyingkap bio. */
export function TeamCard({ member, index = 0 }: { member: TeamMember; index?: number }) {
    const [open, setOpen] = useState(false);

    return (
        <article className="group relative flex h-full flex-col bg-paper-50 ring-1 ring-ink-950/12 transition-shadow duration-500 hover:shadow-e3">
            <div className="flex items-center justify-between border-b border-ink-950/12 px-4 py-2.5 font-mono text-[0.6rem] tracking-[0.14em] uppercase">
                <span className="text-signal-600">{code('PS', index + 1)}</span>
                {member.isLeadership && <span className="text-stone-600">● Lead</span>}
            </div>
            <div className="relative aspect-[1/1] overflow-hidden bg-steel-800 text-paper-100">
                {member.photo ? (
                    <Picture image={member.photo} sizes="(min-width:1024px) 25vw, 50vw" className="absolute inset-0" imgClassName="grayscale transition-[filter,transform] duration-700 group-hover:scale-[1.03] group-hover:grayscale-0" />
                ) : (
                    <>
                        <div className="absolute inset-0 opacity-60">
                            <GenerativeArt seed={member.id + 20} variant="frame" />
                        </div>
                        <span aria-hidden="true" className="display absolute bottom-4 left-5 text-[5rem] leading-none text-paper-100/90 [font-stretch:66%]">
                            {member.initials}
                        </span>
                    </>
                )}
                <CornerTicks className="m-3 text-signal-400 opacity-0 transition-opacity duration-500 group-hover:opacity-100" />
                <button type="button" onClick={() => setOpen((v) => !v)} aria-expanded={open} className="absolute inset-0 z-[2] cursor-pointer focus-visible:outline-offset-[-4px]">
                    <span className="sr-only">Bio {member.name}</span>
                </button>
                <div
                    className={cn(
                        'pointer-events-none absolute inset-0 z-[1] flex flex-col justify-end bg-ink-950/90 p-5 text-sm leading-relaxed text-paper-100 opacity-0 transition-opacity duration-500 group-focus-within:opacity-100 group-hover:opacity-100',
                        open && 'opacity-100',
                    )}
                >
                    <span aria-hidden="true" className="mb-auto h-1.5 w-12 hazard" />
                    <p className="translate-y-4 transition-transform duration-700 ease-[var(--ease-brand-out)] group-hover:translate-y-0">{member.bio}</p>
                </div>
            </div>
            <div className="flex flex-1 flex-col p-4 md:p-5">
                <div className="flex items-start justify-between gap-3">
                    <div className="min-w-0">
                        <h3 className="font-display text-heading-md leading-tight font-semibold tracking-tight [font-stretch:80%]">{member.name}</h3>
                        <p className="mt-1 text-sm text-[var(--site-muted)]">{member.position}</p>
                    </div>
                    {member.linkedin && (
                        <a href={member.linkedin} target="_blank" rel="noopener noreferrer" className="relative z-[3] grid h-9 w-9 shrink-0 place-items-center border border-ink-950/15 transition-colors hover:bg-ink-950 hover:text-paper-100" aria-label={`LinkedIn ${member.name}`}>
                            <Linkedin className="h-4 w-4" aria-hidden="true" />
                        </a>
                    )}
                </div>
                {member.credentials && <p className="mt-auto border-t border-dashed border-ink-950/15 pt-3 font-mono text-[0.62rem] leading-relaxed tracking-[0.1em] text-stone-600 uppercase [&:not(:first-child)]:mt-4">{member.credentials}</p>}
            </div>
        </article>
    );
}
