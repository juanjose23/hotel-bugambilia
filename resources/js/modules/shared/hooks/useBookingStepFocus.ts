import { useEffect, useRef } from 'react';

export function useBookingStepFocus(step: number, targetId: string) {
    const previous = useRef(step);
    useEffect(() => {
        if (previous.current === step) {
            return;
        }

        previous.current = step;
        const target = document.getElementById(targetId);
        target?.focus({ preventScroll: true });
        target?.scrollIntoView({ block: 'start' });
    }, [step, targetId]);
}
