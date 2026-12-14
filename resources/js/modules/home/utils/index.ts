import {
    Activity,
    BedDouble,
    Building2,
    Coffee,
    ConciergeBell,
    Flower2,
    UtensilsCrossed,
    Users,
    Waves,
} from 'lucide-react';
import type { LucideIcon } from 'lucide-react';
import type { CategoriaFiltro, RoomItem } from '@/modules/shared/types';
import { ICONOS_CATEGORIA } from '../constants';
import type {
    CategoriaNavegacion,
    EspacioHomeItem,
    ServicioHomeItem,
    TarifaCategoriaResumen,
} from '../interfaces';

export function construirCategoriasNavegacion(
    categorias: Array<string | CategoriaFiltro> = [],
): CategoriaNavegacion[] {
    return [
        {
            id: 'todas',
            label: 'Todas las habitaciones',
            icono: BedDouble,
        },
        ...categorias.map((categoria) => {
            const nombre =
                typeof categoria === 'string' ? categoria : categoria.nombre;

            return {
                id: nombre,
                label: nombre,
                icono: ICONOS_CATEGORIA[nombre.toLowerCase()] ?? BedDouble,
            };
        }),
    ];
}

export function resolverIconoPorTexto(texto?: string): LucideIcon {
    const valor = (texto ?? '').toLowerCase();

    if (
        valor.includes('restaurante') ||
        valor.includes('comida') ||
        valor.includes('gastronom')
    ) {
        return UtensilsCrossed;
    }

    if (
        valor.includes('piscina') ||
        valor.includes('acu') ||
        valor.includes('sol')
    ) {
        return Waves;
    }

    if (valor.includes('caf') || valor.includes('desayun')) {
        return Coffee;
    }

    if (
        valor.includes('spa') ||
        valor.includes('masaje') ||
        valor.includes('relax')
    ) {
        return Flower2;
    }

    if (valor.includes('gym') || valor.includes('fitness')) {
        return Activity;
    }

    if (
        valor.includes('salon') ||
        valor.includes('evento') ||
        valor.includes('reunion')
    ) {
        return Users;
    }

    if (valor.includes('habitacion') || valor.includes('suite')) {
        return BedDouble;
    }

    if (valor.includes('edificio') || valor.includes('instalacion')) {
        return Building2;
    }

    return ConciergeBell;
}

export function mapearResumenTarifasHome(
    habitaciones: RoomItem[],
): TarifaCategoriaResumen[] {
    const porCategoria = new Map<string, TarifaCategoriaResumen>();

    for (const room of habitaciones) {
        const categoria = room.categoria || 'Estándar';
        const precio = Number(room.precio ?? room.precio_desde ?? 0);
        const capacidad = Number(room.capacidad ?? 2);
        const moneda = room.moneda || 'C$';

        const actual = porCategoria.get(categoria);

        if (!actual) {
            porCategoria.set(categoria, {
                id: categoria,
                categoria,
                capacidadMaxima: capacidad,
                habitacionesDisponibles: 1,
                tarifaDesde: precio,
                moneda,
            });

            continue;
        }

        actual.habitacionesDisponibles += 1;
        actual.capacidadMaxima = Math.max(actual.capacidadMaxima, capacidad);

        if (
            precio > 0 &&
            (actual.tarifaDesde === 0 || precio < actual.tarifaDesde)
        ) {
            actual.tarifaDesde = precio;
        }
    }

    return Array.from(porCategoria.values()).sort(
        (a, b) => a.tarifaDesde - b.tarifaDesde,
    );
}

export function construirEnlaceEspacio(espacio: EspacioHomeItem): string {
    if (espacio.enlace) {
        return espacio.enlace;
    }

    if (espacio.tipo?.toLowerCase() === 'restaurante') {
        return '/restaurante';
    }

    return espacio.slug ? `/espacios/${espacio.slug}` : '/espacios';
}

export function construirEnlaceServicio(servicio: ServicioHomeItem): string {
    return servicio.slug ? `/servicios/${servicio.slug}` : '/servicios';
}
