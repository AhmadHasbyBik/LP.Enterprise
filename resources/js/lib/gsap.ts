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

            // Bagian Deferred, gambar, dan font mengubah tinggi halaman setelah trigger dibuat:
            // hitung ulang posisi trigger (debounce) setiap kali tinggi dokumen berubah.
            let timer = 0;
            let lastHeight = document.body.scrollHeight;
            new ResizeObserver(() => {
                const height = document.body.scrollHeight;

                if (Math.abs(height - lastHeight) < 2) {
                    return;
                }

                lastHeight = height;
                window.clearTimeout(timer);
                timer = window.setTimeout(() => ScrollTrigger.refresh(), 200);
            }).observe(document.body);

            return { gsap, ScrollTrigger };
        });
    }

    return loading;
}
