export interface ClienteProfile {
    id: number;
    usuario_id: number;
    nombre: string;
    email: string;
    telefono?: string | null;
    identificacion?: string | null;
    tipo_identificacion?: string | null;
    codigo_cliente?: string | null;
    tipo_cliente?: string;
    avatar?: string | null;
}

export interface EstadisticasHuesped {
    total_reservas: number;
    activas: number;
    completadas: number;
    total_habitaciones?: number;
    total_restaurante?: number;
    total_servicios?: number;
    total_pedidos?: number;
    pedidos_activos?: number;
    tiene_reservas?: boolean;
    tiene_pedidos?: boolean;
}

export interface ItemPedidoPortal {
    id: number;
    nombre: string;
    cantidad: number;
    precio_unitario: number;
    subtotal: number;
    observaciones?: string | null;
}

export interface PortalPedidoResumen {
    id: number;
    codigo: string;
    estado: number;
    estado_label: string;
    estado_color: string;
    subtotal: number;
    total: number;
    moneda: string;
    abierto_en: string;
    notas?: string | null;
    mesa?: string | null;
    items: ItemPedidoPortal[];
}

export interface PortalReservaResumen {
    id: number;
    codigo_reserva: string;
    estado: number;
    estado_label: string;
    tipo_reserva: string;
    tipo_reserva_label: string;
    fecha_check_in?: string | null;
    fecha_check_out?: string | null;
    hora_reserva?: string | null;
    noches: number;
    adultos: number;
    ninos: number;
    total: number;
    total_pagado: number;
    saldo: number;
    moneda_simbolo: string;
    es_habitacion?: boolean;
    es_restaurante?: boolean;
    es_servicio?: boolean;
    recurso: {
        id?: number;
        nombre: string;
        categoria: string;
        imagen?: string | null;
    };
    puede_cancelar: boolean;
    url_voucher: string;
    url_pago_saldo?: string | null;
}

export interface AcompananteItem {
    huesped_id?: number | null;
    reserva_detalle_id?: number | null;
    nombre: string;
    identificacion?: string;
    tipo: 'adulto' | 'nino' | 'bebe';
}

export interface ConsumoCuentaItem {
    id: number;
    concepto: string;
    descripcion?: string | null;
    cantidad: number;
    precio_unitario: number;
    subtotal: number;
    total: number;
    created_at?: string;
}

export interface SolicitudPortalItem {
    id: number;
    tipo: string;
    estado: string;
    datos: {
        nombre?: string;
        habitacion_nombre?: string;
        total?: number;
        notas?: string;
        total_anterior?: number;
        vence?: string;
        propuesta?: { total: number };
        solicitado?: {
            fecha_check_in: string;
            fecha_check_out: string;
            habitacion_id: number;
            adultos: number;
            ninos: number;
        };
    };
    respuesta?: string;
    programada_para?: string;
    historial: Array<{ estado: string; fecha: string }>;
}

export interface PagoCuentaItem {
    id: number;
    monto: number;
    forma_pago: number;
    forma_pago_label?: string;
    estado: number;
    fecha_pago?: string;
    estado_label?: string;
    moneda_codigo?: string;
    url_recibo?: string;
    devoluciones?: Array<{
        id: number;
        importe: number;
        estado: string;
        decision?: string;
    }>;
}

export interface CuentaEstanciaDetalle {
    moneda?: { codigo: string; simbolo: string };
    puede_reportar_transferencia?: boolean;
    facturas?: Array<{
        id: number;
        numero: string;
        estado: string;
        url: string;
    }>;
    id: number;
    numero_cuenta: string;
    estado: number;
    subtotal: number;
    impuesto_total: number;
    descuento_total: number;
    total: number;
    total_pagado: number;
    saldo: number;
    consumos: ConsumoCuentaItem[];
    pagos: PagoCuentaItem[];
}

export interface PortalReservaDetalleCompleto {
    url_preorden_mesa?: string | null;
    agenda_promocion?: {
        id: number;
        nombre: string;
        fecha: string;
        inicio: string;
        fin: string;
    }[];
    beneficio_anticipo_aplicado?: { nombre: string; porcentaje: number } | null;
    puede_reportar_transferencia?: boolean;
    id: number;
    codigo_reserva: string;
    estado: number;
    estado_label: string;
    tipo_reserva: string;
    tipo_reserva_label: string;
    nombre_cliente: string;
    email_cliente: string;
    telefono_cliente?: string | null;
    fecha_check_in?: string | null;
    fecha_check_out?: string | null;
    hora_reserva?: string | null;
    noches: number;
    adultos: number;
    ninos: number;
    total: number;
    total_pagado: number;
    saldo: number;
    moneda: {
        id?: number;
        codigo: string;
        simbolo: string;
        nombre: string;
    };
    recurso: {
        id?: number;
        nombre: string;
        categoria: string;
        codigo?: string;
        imagenes: Array<{ url: string; es_portada?: boolean }>;
        servicios_incluidos: Array<{ id: number; nombre: string }>;
    };
    acompanantes: AcompananteItem[];
    alojamientos?: Array<{ id: number; nombre: string }>;
    cuenta?: CuentaEstanciaDetalle | null;
    cuentas?: CuentaEstanciaDetalle[];
    solicitudes?: SolicitudPortalItem[];
    habitaciones_opciones?: Array<{ id: number; nombre: string }>;
    devolucion_cancelacion?: {
        importe: number;
        penalizacion: number;
        estado: string;
    } | null;
    puede_cancelar: boolean;
    puede_solicitar_servicios: boolean;
    url_voucher: string;
    url_pago_saldo?: string | null;
}

export interface CatalogoServicioItemData {
    disponible?: boolean;
    id: number;
    nombre: string;
    codigo: string;
    descripcion?: string | null;
    categoria: string;
    categoria_id?: number;
    precio: number;
    moneda_simbolo: string;
    imagen?: string | null;
    requiere_reserva: boolean;
}
