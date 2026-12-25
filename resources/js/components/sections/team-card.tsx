import { Linkedin, Plus } from 'lucide-react';
import { useState } from 'react';
import { GenerativeArt } from '@/components/art/generative-art';
import { Picture } from '@/components/ui/picture';
import { cn } from '@/lib/utils';
import type { TeamMember } from '@/types';

/** Kartu tim kaca: potret (atau monogram di atas peta rute), hover/fokus/tap menyingkap bio. */
export function TeamCard({ member }: { member: TeamMember }) {
    const [open, setOpen] = useState(false);

    return (
        <article className="group relative h-full rounded-[var(--radius-2xl)] bg-paper-100/[0.05] p-2.5 ring-1 ring-paper-100/10 backdrop-blur-md transition-colors duration-500 hover:bg-paper-100/[0.08]">
            <div className="relative aspect-[4/5] overflow-hidden rounded-[calc(var(--radius-2xl)-0.5rem)] bg-violet-800 text-paper-100">
                {member.photo ? (
                    <Picture image={member.photo} sizes="(min-width:1024px) 25vw, 50vw" className="absolute inset-0" imgClassName="grayscale-[0.4] transition-[filter,transform] duration-700 group-hover:scale-[1.03] group-hover:grayscale-0" />
                ) : (
                    <>
                        <div className="absolute inset-0 opacity-60">
                            <GenerativeArt seed={member.id + 20} variant="routes" />
                        </div>
                        <span aria-hidden="true" className="display absolute bottom-4 left-5 text-[5rem] leading-none text-paper-100/90">
                            {member.initials}
                        </span>
                    </>
                )}
                <span aria-hidden="true" className="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink-950/60 via-transparent to-transparent" />
                <button type="button" onClick={() => setOpen((v) => !v)} aria-expanded={open} className="absolute inset-0 z-[3] cursor-pointer rounded-[inherit] focus-visible:outline-offset-[-4px]">
                    <span className="sr-only">Bio {member.name}</span>
                </button>
                <span aria-hidden="true" className={cn('absolute right-3 bottom-3 z-[2] grid h-9 w-9 place-items-center rounded-full bg-paper-50/90 text-ink-950 shadow-e2 transition-transform duration-500 group-hover:rotate-45', open && 'rotate-45')}>
                    <Plus className="h-4 w-4" />
                </span>
                <div
                    className={cn(
                        'pointer-events-none absolute inset-0 z-[1] flex flex-col justify-end bg-ink-950/90 p-5 text-sm leading-relaxed text-paper-100 opacity-0 backdrop-blur-sm transition-opacity duration-500 group-focus-within:opacity-100 group-hover:opacity-100',
                        open && 'opacity-100',
                    )}
                >
                    <p className="translate-y-4 pr-8 transition-transform duration-700 ease-[var(--ease-brand-out)] group-hover:translate-y-0">{member.bio}</p>
                    {member.credentials && <p className="mt-4 font-mono text-[0.65rem] tracking-[0.08em] text-cargo-300 uppercase">{member.credentials}</p>}
                </div>
            </div>
            <div className="flex items-start justify-between gap-3 px-2.5 pt-4 pb-2">
                <div className="min-w-0">
                    <h3 className="font-display text-[1.2rem] font-semibold tracking-tight text-paper-50">{member.name}</h3>
                    <p className="mt-1 text-sm text-paper-100/60">{member.position}</p>
                </div>
                {member.linkedin && (
                    <a href={member.linkedin} target="_blank" rel="noopener noreferrer" className="relative z-[4] grid h-9 w-9 shrink-0 place-items-center rounded-full bg-paper-100/[0.08] ring-1 ring-paper-100/12 transition-colors hover:bg-cargo-400 hover:text-ink-950" aria-label={`LinkedIn ${member.name}`}>
                        <Linkedin className="h-4 w-4" aria-hidden="true" />
                    </a>
                )}
            </div>
        </article>
    );
}
