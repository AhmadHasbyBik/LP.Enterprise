import { Linkedin } from 'lucide-react';
import { useState } from 'react';
import { GenerativeArt } from '@/components/art/generative-art';
import { Picture } from '@/components/ui/picture';
import { cn } from '@/lib/utils';
import type { TeamMember } from '@/types';

/** Kartu tim: potret (atau monogram), hover/fokus menyingkap bio. Di layar sentuh: tap. */
export function TeamCard({ member }: { member: TeamMember }) {
    const [open, setOpen] = useState(false);

    return (
        <article className="group relative">
            <div className="relative aspect-[4/5] overflow-hidden rounded-[var(--radius-md)] bg-violet-800 text-paper-100">
                {member.photo ? (
                    <Picture image={member.photo} sizes="(min-width:1024px) 25vw, 50vw" className="absolute inset-0" imgClassName="grayscale transition-[filter,transform] duration-700 group-hover:scale-[1.03] group-hover:grayscale-0" />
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
                <button
                    type="button"
                    onClick={() => setOpen((v) => !v)}
                    aria-expanded={open}
                    className="absolute inset-0 z-[2] cursor-pointer focus-visible:outline-offset-[-4px]"
                >
                    <span className="sr-only">Bio {member.name}</span>
                </button>
                <div
                    className={cn(
                        'pointer-events-none absolute inset-0 z-[1] flex flex-col justify-end bg-ink-950/88 p-6 text-sm leading-relaxed text-paper-100 opacity-0 transition-opacity duration-500 group-hover:opacity-100 group-focus-within:opacity-100',
                        open && 'opacity-100',
                    )}
                >
                    <p className="translate-y-4 transition-transform duration-700 ease-[var(--ease-brand-out)] group-hover:translate-y-0">{member.bio}</p>
                    {member.credentials && <p className="mt-4 font-mono text-[0.7rem] tracking-[0.08em] text-violet-200 uppercase">{member.credentials}</p>}
                </div>
            </div>
            <div className="mt-4 flex items-start justify-between gap-3">
                <div>
                    <h3 className="text-heading-md font-medium">{member.name}</h3>
                    <p className="mt-1 text-sm text-[var(--site-muted)]">{member.position}</p>
                </div>
                {member.linkedin && (
                    <a href={member.linkedin} target="_blank" rel="noopener noreferrer" className="relative z-[3] grid h-9 w-9 shrink-0 place-items-center rounded-full border hairline transition-colors hover:bg-ink-950 hover:text-paper-100" aria-label={`LinkedIn ${member.name}`}>
                        <Linkedin className="h-4 w-4" aria-hidden="true" />
                    </a>
                )}
            </div>
        </article>
    );
}
