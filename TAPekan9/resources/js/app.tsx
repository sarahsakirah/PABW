import '../css/app.css';

import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';
import { route as routeFn } from 'ziggy-js';
import { initializeTheme } from './hooks/use-appearance';

declare global {
    const route: typeof routeFn;
}

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: async (name) => {
        const pages = import.meta.glob('./pages/**/*.tsx');
        const modules = import.meta.glob('../../Modules/*/resources/assets/js/pages/**/*.tsx');
        const regular = pages[`./pages/${name}.tsx`];
        if (regular) return regular();
        const modulePage = Object.entries(modules).find(([path]) => {
            const modulePath = path.split('/Modules/')[1];
            return modulePath
                ?.replace('/resources/assets/js/pages/', '/')
                .replace(/\.tsx$/, '') === name;
        })?.[1];
        if (!modulePage) throw new Error(`Halaman ${name} tidak ditemukan`);
        return modulePage();
    },
    setup({ el, App, props }) {
        const root = createRoot(el);

        root.render(<App {...props} />);
    },
    progress: {
        color: '#4B5563',
    },
});

// This will set light / dark mode on load...
initializeTheme();
