export interface ValorHotel {
    id: string;
    titulo: string;
    descripcion: string;
    icono: string;
}

export interface MiembroEquipo {
    id: string;
    nombre: string;
    cargo: string;
    descripcion?: string;
    imagen?: string;
}

export interface GaleriaNosotros {
    id: string;
    imagen: string;
    alt: string;
}

export interface DatosAcercaDe {
    hotelInfo: Record<string, unknown>;
    historia: string;
    mision: string;
    vision: string;
    valores: ValorHotel[];
    equipo: MiembroEquipo[];
    galeria: GaleriaNosotros[];
}

export interface AcercaDePageProps {
    hotelInfo?: Record<string, unknown>;
    historia?: string;
    mision?: string;
    vision?: string;
    valores?: ValorHotel[];
    equipo?: MiembroEquipo[];
    galeria?: GaleriaNosotros[];
}
