export interface PoliticaItem {
    id: number;
    nombre: string;
    descripcion?: string;
    tipo?: string;
}

export interface ServicioItem {
    id: number;
    codigo?: string;
    slug?: string;
    nombre: string;
    descripcion?: string;
    categoria?: string;
    precio?: number | null;
    moneda?: string;
    imagen?: string;
    imagenes?: string[];
    icono?: string;
    politicas?: PoliticaItem[];
    destacado?: boolean;
    reserva_en_linea?: boolean;
    duracion_minutos?: number | null;
}

export interface DatosServicio {
    fecha_check_in: string;
    hora_reserva: string;
    adultos: number;
    ninos: number;
    nombre_cliente: string;
    email_cliente: string;
    telefono_cliente: string;
    notas: string;
}
