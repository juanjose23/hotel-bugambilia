import { Award, BedDouble, Coffee, Crown, Mountain, Waves } from 'lucide-react';
import type { LucideIcon } from 'lucide-react';
import type { FiltrosDisponiblesDomain } from '@/modules/shared/types';

export const FILTROS_HOME_POR_DEFECTO: FiltrosDisponiblesDomain = {
    categorias: [],
    servicios: [],
    capacidades: [1, 2, 3, 4],
    precioMin: 35,
    precioMax: 150,
    vistas: [],
};

export const ICONOS_CATEGORIA: Readonly<Record<string, LucideIcon>> = {
    todas: BedDouble,
    ejecutiva: Crown,
    suite: Award,
    piscina: Waves,
    panoramica: Mountain,
    desayuno: Coffee,
};

export const CANTIDAD_HABITACIONES_SKELETON = 4;

export const CANTIDAD_ESPACIOS_SKELETON = 4;

export const MENSAJE_WHATSAPP_HOME =
    'Hola Hotel Bugambilias, deseo consultar disponibilidad para una reserva.';
