export interface PersonaAuth {
    id: number;
    nombre_completo: string;
    telefono?: string | null;
}

export interface UsuarioAuth {
    id: number;
    name: string;
    email: string;
    is_admin?: boolean;
    email_verified_at?: string | null;
    created_at?: string | null;
    updated_at?: string | null;
    tipo_cliente?: string | null;
    codigo_tipo_cliente?: string | null;
    persona?: PersonaAuth | null;
}

export interface HotelInfo {
    name?: string;
    nombre?: string;
    slogan?: string;
    telefono?: string;
    whatsapp?: string;
    email?: string;
    email_reservaciones?: string;
    direccion?: string;
    direccion_corta?: string;
    checkin?: string;
    checkout?: string;
    fundado?: number | string;
    icon?: string;
    logo?: string;
}

export interface FlashMessages {
    exito?: string | null;
    success?: string | null;
    error?: string | null;
    warning?: string | null;
    info?: string | null;
}

/**
 * Propiedades compartidas globalmente por el middleware `HandleInertiaRequests`.
 * Se inyectan en todos los componentes a través de `usePage().props`.
 */
export interface PropiedadesCompartidas {
    name?: string;
    auth?: {
        user?: UsuarioAuth | null;
    };
    hotel?: HotelInfo;
    flash?: FlashMessages;
    restaurante_activo?: boolean;
}
