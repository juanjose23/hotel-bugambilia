export interface PromocionBeneficioItem {
    id: number | string;
    titulo: string;
    descripcion?: string;
    tipo?: string;
    valor?: number | null;
}

export interface PromocionRecursoItem {
    id: number | string;
    tipo: string;
    nombre?: string;
    recurso_id?: number;
    precio_especial?: number | null;
    incluido: boolean;
}

export interface PromocionItem {
    id: number | string;
    url_reserva?: string;
    url_detalle?: string;
    noches_incluidas?: number | null;
    personas_incluidas?: number | null;
    anticipacion_horas?: number;
    condiciones?: string | null;
    codigo: string;
    slug: string;
    nombre: string;
    descripcion?: string;
    tipo: string;
    precio_original?: number | null;
    precio_final: number;
    descuento_porcentaje?: number | null;
    descuento_monto?: number | null;
    moneda: string;
    fecha_inicio?: string;
    fecha_fin?: string;
    imagen: string;
    imagenes?: string[];
    beneficios?: PromocionBeneficioItem[];
    items?: PromocionRecursoItem[];
}

export interface PromocionesPageProps {
    promociones?: PromocionItem[];
    categorias?: string[];
    selectedCategory?: string | null;
    searchQuery?: string;
}

export interface OpcionReservaPromocion {
    key: string;
    tipo: string;
    recurso_id: number;
    nombre: string;
    necesita_salida: boolean;
    es_mesa?: boolean;
    mesa_id?: number | null;
}

export interface ComponenteAgendaPromocion {
    clave: string;
    nombre: string;
    tipo: 'mesa' | 'servicio';
}

export interface ReservarPromocionPageProps {
    componentesAgenda?: ComponenteAgendaPromocion[];
    promocion: PromocionItem;
    opciones: OpcionReservaPromocion[];
    tarjeta_disponible: boolean;
    porcentaje_anticipo: number;
    puede_coordinar_pago_hotel: boolean;
    politicas_pago: Array<{ titulo: string; descripcion: string }>;
}

export interface PromocionIncluidoVista {
    id: string;
    nombre: string;
    descripcion?: string;
}

export interface PromocionPrecioVista {
    principal: string;
    secundaria: string;
    original?: string;
}

export interface ReservaPromocionRespuesta {
    message?: string;
    errors?: Record<string, string[]>;
    requiere_pago_stripe?: boolean;
    url_pago?: string;
    url_detalle?: string;
}
