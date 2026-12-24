import '../css/app.css';
import { createInertiaApp } from '@inertiajs/react';
import { LazyMotion, MotionConfig, domAnimation } from 'framer-motion';
import { MotionProvider } from '@/components/motion/motion-context';
import SiteLayout from '@/layouts/site-layout';

void createInertiaApp({
    title: (title) => title,
    layout: () => SiteLayout,
    strictMode: false,
    withApp(app) {
        return (
            <MotionProvider>
                <LazyMotion features={domAnimation} strict>
                    <MotionConfig reducedMotion="user">{app}</MotionConfig>
                </LazyMotion>
            </MotionProvider>
        );
    },
    progress: {
        color: '#8fc514',
        delay: 400,
        showSpinner: false,
    },
});
