import { router } from '@inertiajs/react';
import { useState } from 'react';
import type { ServicioItem } from '../dtos';

interface UseFiltrosServiciosProps {
    services: ServicioItem[];
    selectedCategory?: string | null;
    searchQuery?: string;
}

export const useFiltrosServicios = ({
    services,
    selectedCategory = null,
    searchQuery = '',
}: UseFiltrosServiciosProps) => {
    const [categoria, setCategoria] = useState<string>(
        selectedCategory || 'todas',
    );
    const [buscar, setBuscar] = useState<string>(searchQuery || '');
    const [isPending, setIsPending] = useState(false);
    const opciones = {
        preserveState: true,
        preserveScroll: true,
        replace: true,
        onStart: () => setIsPending(true),
        onFinish: () => setIsPending(false),
    };

    const manejarCambioCategoria = (nuevaCat: string) => {
        setCategoria(nuevaCat);
        router.get(
            '/servicios',
            {
                categoria: nuevaCat === 'todas' ? undefined : nuevaCat,
                buscar: buscar || undefined,
            },
            opciones,
        );
    };

    const manejarCambioBusqueda = (nuevaBusqueda: string) => {
        setBuscar(nuevaBusqueda);
    };

    const manejarSubmitBusqueda = (e: React.SubmitEvent<HTMLFormElement>) => {
        e.preventDefault();
        router.get(
            '/servicios',
            {
                categoria: categoria === 'todas' ? undefined : categoria,
                buscar: buscar || undefined,
            },
            opciones,
        );
    };

    const manejarReset = () => {
        setCategoria('todas');
        setBuscar('');
        router.get('/servicios', {}, opciones);
    };

    const serviciosFiltrados = services;

    return {
        filtros: { categoria, buscar },
        serviciosFiltrados,
        isPending,
        manejarCambioCategoria,
        manejarCambioBusqueda,
        manejarSubmitBusqueda,
        manejarReset,
    };
};
