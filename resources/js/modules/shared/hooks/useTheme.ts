import { createContext, useContext } from 'react';
import type { ThemeContextValue } from '@/modules/shared/types';

export const ThemeContext = createContext<ThemeContextValue | null>(null);

export function useTheme(): ThemeContextValue {
    const contexto = useContext(ThemeContext);

    if (contexto === null) {
        throw new Error('useTheme debe utilizarse dentro de <ThemeProvider>.');
    }

    return contexto;
}

export default useTheme;
