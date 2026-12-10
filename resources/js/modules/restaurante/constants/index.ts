import { Moon, Sun, Sunrise, Utensils } from 'lucide-react';
import type { LucideIcon } from 'lucide-react';

export const OCASIONES_RAPIDAS = [
    '🎂 Cumpleaños',
    '💍 Aniversario',
    '🌿 Preferencia Terraza',
    '👶 Silla para Bebé',
    '💼 Almuerzo de Negocios',
];

export const OPCIONES_COMENSALES = [1, 2, 3, 4, 5, 6, 8, 10];

export interface TurnoRestaurante {
    id: string;
    label: string;
    icono: LucideIcon;
}

export const iconoTurnoRapido = (turno: string): LucideIcon | null => {
    switch (turno) {
        case 'Desayuno':
            return Sunrise;
        case 'Almuerzo':
            return Sun;
        case 'Cena':
            return Moon;
        default:
            return null;
    }
};

export const iconoTurno = (turno: string): LucideIcon =>
    iconoTurnoRapido(turno) ?? Utensils;

export interface PaletaZona {
    colorBorde: string;
    colorFondo: string;
    colorBadge: string;
    colorTitulo: string;
}

export const PALETA_ZONAS: PaletaZona[] = [
    {
        colorBorde: 'border-emerald-500/30',
        colorFondo: 'bg-emerald-500/5',
        colorBadge: 'bg-success-surface text-success border-emerald-500/20',
        colorTitulo: 'text-success',
    },
    {
        colorBorde: 'border-amber-500/30',
        colorFondo: 'bg-amber-500/5',
        colorBadge:
            'bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20',
        colorTitulo: 'text-amber-600 dark:text-amber-400',
    },
    {
        colorBorde: 'border-indigo-500/30',
        colorFondo: 'bg-indigo-500/5',
        colorBadge:
            'bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border-indigo-500/20',
        colorTitulo: 'text-indigo-600 dark:text-indigo-400',
    },
    {
        colorBorde: 'border-purple-500/30',
        colorFondo: 'bg-purple-500/5',
        colorBadge:
            'bg-purple-500/10 text-purple-600 dark:text-purple-400 border-purple-500/20',
        colorTitulo: 'text-purple-600 dark:text-purple-400',
    },
    {
        colorBorde: 'border-sky-500/30',
        colorFondo: 'bg-sky-500/5',
        colorBadge:
            'bg-sky-500/10 text-sky-600 dark:text-sky-400 border-sky-500/20',
        colorTitulo: 'text-sky-600 dark:text-sky-400',
    },
    {
        colorBorde: 'border-rose-500/30',
        colorFondo: 'bg-rose-500/5',
        colorBadge:
            'bg-rose-500/10 text-rose-600 dark:text-rose-400 border-rose-500/20',
        colorTitulo: 'text-rose-600 dark:text-rose-400',
    },
];
