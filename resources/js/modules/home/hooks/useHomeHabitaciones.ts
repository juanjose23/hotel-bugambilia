import { useFiltrosHabitaciones } from '@/modules/shared/hooks/useFiltrosHabitaciones';
import type {
    FiltrosDisponiblesDomain,
    RoomItem,
} from '@/modules/shared/types';

interface OpcionesHomeHabitaciones {
    habitaciones: RoomItem[];
    filtrosDisponibles: FiltrosDisponiblesDomain;
}

export function useHomeHabitaciones({
    habitaciones,
    filtrosDisponibles,
}: OpcionesHomeHabitaciones) {
    const filtrosApi = useFiltrosHabitaciones({
        habitaciones,
        filtrosDisponibles,
    });

    return filtrosApi;
}

export default useHomeHabitaciones;
