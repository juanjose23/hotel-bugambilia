import { CatalogFilterBar } from '@/modules/shared/components/CatalogFilterBar';
import { mapearTiposEspacioOpciones } from '../mappers';
import type { TipoEspacioOpcion } from '../types';

interface PropsEspacioFiltros {
    tipos: TipoEspacioOpcion[];
    tipoActivo: string;
    alSeleccionarTipo: (tipo: string) => void;
    busqueda: string;
    alCambiarBusqueda: (valor: string) => void;
    capacidadMinima: number;
    alCambiarCapacidad: (valor: number) => void;
    alLimpiar: () => void;
    totalResultados: number;
}

export const EspacioFiltros = ({
    tipos,
    tipoActivo,
    alSeleccionarTipo,
    busqueda,
    alCambiarBusqueda,
    alLimpiar,
    totalResultados,
}: PropsEspacioFiltros) => {
    const opciones = mapearTiposEspacioOpciones(tipos);

    return (
        <CatalogFilterBar
            options={opciones}
            activeOption={tipoActivo}
            onSelectOption={alSeleccionarTipo}
            searchValue={busqueda}
            onSearchChange={alCambiarBusqueda}
            onReset={alLimpiar}
            searchPlaceholder="Buscar salón o área..."
            resultCount={totalResultados}
            singularLabel="espacio"
            pluralLabel="espacios"
            hasActiveFilters={tipoActivo !== 'TODOS' || busqueda !== ''}
        />
    );
};

export default EspacioFiltros;
