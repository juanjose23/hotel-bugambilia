import type { LucideIcon } from 'lucide-react';
import type {
    FiltrosDisponiblesDomain,
    RoomItem,
} from '@/modules/shared/types';
import type { HotelInfo } from '@/types/inertia';

export interface ServicioHomeItem {
    id: number;
    codigo?: string;
    slug?: string;
    nombre: string;
    descripcion: string;
    categoria: string;
    imagen: string;
    precio?: number | null;
    moneda?: string;
}

export interface EspacioHomeItem {
    id: number;
    codigo?: string;
    slug?: string;
    nombre: string;
    descripcion: string;
    categoria?: string;
    tipo?: string;
    capacidad?: number;
    capacidad_personas?: number;
    precio_base?: number;
    imagen: string;
    enlace?: string;
}

export interface PromocionHomeItem {
    id: number | string;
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
    url_reserva: string;
    url_detalle?: string;
}

export interface HomePageProps {
    hotelInfo?: HotelInfo;
    habitaciones?: RoomItem[];
    servicios?: ServicioHomeItem[];
    espacios?: EspacioHomeItem[];
    promociones?: PromocionHomeItem[];
    filtrosDisponibles?: FiltrosDisponiblesDomain;
}

export interface TarifaCategoriaResumen {
    id: string;
    categoria: string;
    capacidadMaxima: number;
    habitacionesDisponibles: number;
    tarifaDesde: number;
    moneda: string;
}

export interface CategoriaNavegacion {
    id: string;
    label: string;
    icono: LucideIcon;
}
