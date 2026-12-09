export type UseInitialsReturn = {
    getInitials: (fullName?: string) => string;
};

<<<<<<< HEAD
function getInitial(name: string): string {
    return Array.from(name)[0] ?? '';
}

=======
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
export function getInitials(fullName?: string): string {
    if (!fullName) {
        return '';
    }

<<<<<<< HEAD
    const names = fullName.trim().split(/\s+/u).filter(Boolean);
=======
    const names = fullName.trim().split(' ');
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e

    if (names.length === 0) {
        return '';
    }

    if (names.length === 1) {
<<<<<<< HEAD
        return getInitial(names[0]).toUpperCase();
    }

    return `${getInitial(names[0])}${getInitial(names[names.length - 1])}`.toUpperCase();
=======
        return names[0].charAt(0).toUpperCase();
    }

    return `${names[0].charAt(0)}${names[names.length - 1].charAt(0)}`.toUpperCase();
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
}

export function useInitials(): UseInitialsReturn {
    return { getInitials };
}
