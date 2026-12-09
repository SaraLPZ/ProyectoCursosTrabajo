<<<<<<< HEAD
import type { Directive } from 'vue';
=======
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
import type { Auth } from '@/types/auth';

// Extend ImportMeta interface for Vite...
declare module 'vite/client' {
    interface ImportMetaEnv {
        readonly VITE_APP_NAME: string;
        [key: string]: string | boolean | undefined;
    }

    interface ImportMeta {
        readonly env: ImportMetaEnv;
        readonly glob: <T>(pattern: string) => Record<string, () => Promise<T>>;
    }
}

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            name: string;
            auth: Auth;
            sidebarOpen: boolean;
            [key: string]: unknown;
        };
    }
}

declare module 'vue' {
<<<<<<< HEAD
    interface GlobalDirectives {
        vFocus: Directive<HTMLElement, boolean | undefined>;
    }

=======
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
    interface ComponentCustomProperties {
        $inertia: typeof Router;
        $page: Page;
        $headManager: ReturnType<typeof createHeadManager>;
    }
}
