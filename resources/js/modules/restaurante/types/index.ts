export interface RestauranteData {
    id: number;
    nombre: string;
    descripcion: string;
    capacidad: number;
    imagenes: string[];
    tipo_cocina: string;
    tipo_servicio: string;
    horario_desayuno: string;
    horario_almuerzo: string;
    horario_cena: string;
    horarios_servicio?: Array<{ turno: string; horario: string }>;
    whatsapp_reservas?: string;
    telefono_reservas?: string;
}

export interface MesaData {
    id: number;
    nombre: string;
    capacidad: number;
    tipo_mesa: string;
    zona: string;
    orden?: number;
    ubicacion?: string;
}

export interface AmbienteData {
    id: number;
    codigo: string;
    nombre: string;
    tipo: string;
    capacidad: number;
    descripcion: string;
    zona: string;
    caracteristicas: string[];
    imagenes: string[];
    mesas_count: number;
    mesas?: MesaData[];
}

export interface MenuItemData {
    id: number;
    nombre: string;
    descripcion: string;
    categoria: string;
    categoria_codigo: string;
    precio: number | null;
    moneda: string;
    imagen: string;
    etiquetas: string[];
    tiempo_preparacion: string;
    disponible: boolean;
}

export interface RestaurantePageProps {
    restaurante: RestauranteData;
    ambientes?: AmbienteData[];
    mesas?: MesaData[];
    menu?: MenuItemData[];
}
