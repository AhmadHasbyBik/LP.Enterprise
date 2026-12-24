import { onLenis } from '@/lib/smooth-scroll';

type GsapModule = typeof import('gsap');
type GsapBundle = {
    gsap: GsapModule['gsap'];
    ScrollTrigger: typeof import('gsap/ScrollTrigger').ScrollTrigger;
};

let loading: Promise<GsapBundle> | null = null;

/**
 * GSAP + ScrollTrigger dimuat secara dinamis — hanya di halaman yang membutuhkannya
 * (beranda, tentang, detail layanan). Terhubung ke Lenis agar posisi scroll sinkron.
 */
export function loadGsap(): Promise<GsapBundle> {
    if (!loading) {
        loading = Promise.all([import('gsap'), import('gsap/ScrollTrigger')]).then(([g, st]) => {
            const gsap = g.gsap;
            const ScrollTrigger = st.ScrollTrigger;
            gsap.registerPlugin(ScrollTrigger);
            gsap.defaults({ ease: 'expo.out', duration: 0.9 });
            ScrollTrigger.config({ ignoreMobileResize: true });

            onLenis((lenis) => {
                lenis.on('scroll', ScrollTrigger.update);
            });

            return { gsap, ScrollTrigger };
        });
    }

    return loading;
}
