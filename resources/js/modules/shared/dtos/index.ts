export interface HotelInfoDto {
    id?: number;
    nombre?: string;
    direccion?: string | null;
    telefono?: string | null;
    whatsapp?: string | null;
    email?: string | null;
    sitio_web?: string | null;
}

export interface CategoriaFiltroDto {
    id: number | string;
    nombre: string;
    slug?: string;
}

export interface FiltrosDisponiblesDto {
    categorias: CategoriaFiltroDto[];
    servicios?: Array<{ id: number; nombre: string }>;
    capacidades: number[];
    precioMin: number;
    precioMax: number;
}
