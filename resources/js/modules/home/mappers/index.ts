import type { RoomItem } from '@/modules/shared/types';
import type { TarifaCategoriaResumen } from '../interfaces';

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
        } else {
            actual.habitacionesDisponibles += 1;
            actual.capacidadMaxima = Math.max(actual.capacidadMaxima, capacidad);
            if (precio > 0 && (actual.tarifaDesde === 0 || precio < actual.tarifaDesde)) {
                actual.tarifaDesde = precio;
            }
        }
    }

    return Array.from(porCategoria.values()).sort(
        (a, b) => a.tarifaDesde - b.tarifaDesde,
    );
}
