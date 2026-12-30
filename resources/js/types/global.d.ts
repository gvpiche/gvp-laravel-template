import type { Auth } from '@/types/auth';
import type { AppLayoutProps, AuthLayoutProps, FlashToast } from '@/types/ui';

declare module 'react' {
    // The type parameter must match React's declaration for the interfaces to merge.
    // eslint-disable-next-line @typescript-eslint/no-unused-vars
    interface InputHTMLAttributes<T> {
        passwordrules?: string;
    }
}

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            name: string;
            environment: string;
            auth: Auth;
            sidebarOpen: boolean;
            [key: string]: unknown;
        };
        flashDataType: {
            toast?: FlashToast;
        };
        layoutProps: Pick<AppLayoutProps, 'breadcrumbs'> &
            Pick<AuthLayoutProps, 'title' | 'description'>;
    }
}
