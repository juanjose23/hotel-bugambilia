export interface DatosReservaPago {
    id: number;
    codigoReserva: string;
    habitacion: string;
    ubicacion: string;
    fechaEntrada: string;
    fechaSalida: string;
    noches: number;
    huespedes: number;
    precioHabitacion: number;
    impuestos: number;
    total: number;
    totalPagado?: number;
    saldo?: number;
    monedaCodigo?: string;
}

export interface ServicioExtraPago {
    id: string;
    nombre: string;
    descripcion: string;
    precio: number;
    moneda: string;
}

export interface PagoPageProps {
    datosReserva?: DatosReservaPago | null;
    serviciosExtras?: ServicioExtraPago[];
}
