import { zodResolver } from '@hookform/resolvers/zod';
import { useMemo } from 'react';
import { useForm, useWatch } from 'react-hook-form';
import { CATEGORIA_TODAS_PROMOCIONES } from '../constants';
import type { PromocionesPageProps } from '../interfaces';
import type { PromocionFiltrosValues } from '../schemas/promocionFiltrosSchema';
import { promocionFiltrosSchema } from '../schemas/promocionFiltrosSchema';
import { navegarCatalogoPromociones } from '../services/promocionService';
import { normalizarTextoPromocion } from '../utils';

export function usePromocionesCatalogo({
    promociones = [],
    selectedCategory = null,
    searchQuery = '',
}: PromocionesPageProps) {
    const form = useForm<PromocionFiltrosValues>({
        resolver: zodResolver(promocionFiltrosSchema),
        defaultValues: {
            categoria: selectedCategory || CATEGORIA_TODAS_PROMOCIONES,
            buscar: searchQuery,
        },
    });
    const categoria =
        useWatch({ control: form.control, name: 'categoria' }) ??
        CATEGORIA_TODAS_PROMOCIONES;
    const buscar = useWatch({ control: form.control, name: 'buscar' }) ?? '';

    const promocionesFiltradas = useMemo(() => {
        const categoriaNormalizada = normalizarTextoPromocion(categoria);
        const busquedaNormalizada = normalizarTextoPromocion(buscar);

        return promociones.filter((promocion) => {
            if (
                categoria !== CATEGORIA_TODAS_PROMOCIONES &&
                normalizarTextoPromocion(promocion.tipo) !==
                    categoriaNormalizada
            ) {
                return false;
            }

            if (!busquedaNormalizada) {
                return true;
            }

            return [
                promocion.nombre,
                promocion.descripcion ?? '',
                promocion.tipo,
                promocion.codigo,
            ].some((texto) =>
                normalizarTextoPromocion(texto).includes(busquedaNormalizada),
            );
        });
    }, [buscar, categoria, promociones]);

    const enviarFiltros = form.handleSubmit((valores) =>
        navegarCatalogoPromociones(valores),
    );

    const seleccionarCategoria = (nuevaCategoria: string): void => {
        form.setValue('categoria', nuevaCategoria, { shouldValidate: true });
        void enviarFiltros();
    };

    const limpiarBusqueda = (): void => {
        form.setValue('buscar', '', { shouldValidate: true });

        if (searchQuery) {
            void enviarFiltros();
        }
    };

    const resetearFiltros = (): void => {
        form.reset({
            categoria: CATEGORIA_TODAS_PROMOCIONES,
            buscar: '',
        });
        void enviarFiltros();
    };

    return {
        form,
        categoria,
        buscar,
        promocionesFiltradas,
        isSubmitting: form.formState.isSubmitting,
        enviarFiltros,
        seleccionarCategoria,
        limpiarBusqueda,
        resetearFiltros,
    };
}
