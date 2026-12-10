export interface ReservaDesgloseRow {
    id: string;
    concepto: string;
    detalle: string;
    cantidad: number;
    importe: number;
    esDescuento?: boolean;
}
