import { Head } from '@inertiajs/react';
import { ComprobantesCuenta } from '@/modules/clientes/components/reservas/ComprobantesCuenta';
import type {
    CuentaComprobantes,
    BancoComprobante,
    ComprobanteCliente,
} from '@/modules/clientes/components/reservas/ComprobantesCuenta';
export default function Comprobantes(props: {
    cuenta: CuentaComprobantes;
    fechaActual: string;
    bancos: BancoComprobante[];
    comprobantes: ComprobanteCliente[];
}) {
    return (
        <>
            <Head title="Comprobantes de transferencia" />
            <ComprobantesCuenta {...props} />
        </>
    );
}
