export type User = {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    email_verified_at: string | null;
    two_factor_enabled?: boolean;
    created_at: string;
    updated_at: string;
    [key: string]: unknown;
};

export type Auth = {
    user: User;
};

<<<<<<< HEAD
=======
/* @chisel-passkeys */
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
export type Passkey = {
    id: number;
    name: string;
    authenticator: string | null;
    created_at_diff: string;
    last_used_at_diff: string | null;
};
<<<<<<< HEAD
=======
/* @end-chisel-passkeys */
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e

export type TwoFactorConfigContent = {
    title: string;
    description: string;
    buttonText: string;
};
