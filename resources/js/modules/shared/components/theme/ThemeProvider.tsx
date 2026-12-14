import { useCallback, useEffect, useMemo, useState } from 'react';
import type { PropsWithChildren } from 'react';
import { ThemeContext } from '@/modules/shared/hooks/useTheme';
import type {
    ResolvedTheme,
    Theme,
    ThemeContextValue,
} from '@/modules/shared/types';

const STORAGE_KEY = 'theme';
const MEDIA_QUERY = '(prefers-color-scheme: dark)';
const TEMAS_VALIDOS: readonly Theme[] = ['light', 'dark', 'system'];

function normalizarTema(valor: string | null, porDefecto: Theme): Theme {
    return TEMAS_VALIDOS.includes(valor as Theme)
        ? (valor as Theme)
        : porDefecto;
}

function leerTemaGuardado(porDefecto: Theme): Theme {
    if (typeof window === 'undefined') {
        return porDefecto;
    }

    try {
        return normalizarTema(
            window.localStorage.getItem(STORAGE_KEY),
            porDefecto,
        );
    } catch {
        return porDefecto;
    }
}

function prefiereOscuro(): boolean {
    return (
        typeof window !== 'undefined' &&
        typeof window.matchMedia === 'function' &&
        window.matchMedia(MEDIA_QUERY).matches
    );
}

interface ThemeProviderProps extends PropsWithChildren {
    defaultTheme?: Theme;
}

export function ThemeProvider({
    children,
    defaultTheme = 'system',
}: ThemeProviderProps) {
    const [theme, setThemeState] = useState<Theme>(() =>
        leerTemaGuardado(defaultTheme),
    );
    const [sistemaPrefiereOscuro, setSistemaPrefiereOscuro] =
        useState<boolean>(prefiereOscuro);

    const resolvedTheme: ResolvedTheme =
        theme === 'system' ? (sistemaPrefiereOscuro ? 'dark' : 'light') : theme;

    useEffect(() => {
        if (typeof window.matchMedia !== 'function') {
            return;
        }

        const medios = window.matchMedia(MEDIA_QUERY);
        const manejarCambio = (evento: MediaQueryListEvent) =>
            setSistemaPrefiereOscuro(evento.matches);

        medios.addEventListener('change', manejarCambio);

        return () => medios.removeEventListener('change', manejarCambio);
    }, []);

    useEffect(() => {
        const raiz = document.documentElement;

        raiz.classList.toggle('dark', resolvedTheme === 'dark');
        raiz.classList.toggle('light', resolvedTheme === 'light');
        raiz.style.colorScheme = resolvedTheme;
    }, [resolvedTheme]);

    useEffect(() => {
        const manejarAlmacenamiento = (evento: StorageEvent) => {
            if (evento.key !== STORAGE_KEY) {
                return;
            }

            setThemeState(normalizarTema(evento.newValue, defaultTheme));
        };

        window.addEventListener('storage', manejarAlmacenamiento);

        return () =>
            window.removeEventListener('storage', manejarAlmacenamiento);
    }, [defaultTheme]);

    const setTheme = useCallback((nuevoTema: Theme) => {
        setThemeState(nuevoTema);

        try {
            window.localStorage.setItem(STORAGE_KEY, nuevoTema);
        } catch {
            // Sin almacenamiento disponible (modo privado): se mantiene en memoria.
        }
    }, []);

    const toggleTheme = useCallback(() => {
        setTheme(resolvedTheme === 'dark' ? 'light' : 'dark');
    }, [resolvedTheme, setTheme]);

    const value = useMemo<ThemeContextValue>(
        () => ({
            theme,
            resolvedTheme,
            isDark: resolvedTheme === 'dark',
            setTheme,
            toggleTheme,
        }),
        [theme, resolvedTheme, setTheme, toggleTheme],
    );

    return (
        <ThemeContext.Provider value={value}>{children}</ThemeContext.Provider>
    );
}
