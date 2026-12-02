import { Head, usePoll } from '@inertiajs/react';
import { PortalLayout } from '@/modules/clientes/components/layouts/PortalLayout';
import { CuentaPortalCard } from '@/modules/clientes/components/reservas/EstadoCuentaCard';
import type {
    ClienteProfile,
    CuentaEstanciaDetalle,
} from '@/modules/clientes/types';
export const Documentos = ({
    cliente,
    cuentas,
}: {
    cliente: ClienteProfile;
    cuentas: CuentaEstanciaDetalle[];
}) => {
    usePoll(20000, { only: ['cuentas'] });

    return (
        <PortalLayout cliente={cliente}>
            <Head title="Mis documentos y pagos" />
            <div className="mx-auto max-w-5xl space-y-6 p-5 sm:p-8">
                <h1 className="text-2xl font-bold">Mis documentos y pagos</h1>
                <p className="text-sm text-muted-foreground">
                    Consulta tus cuentas de alojamiento y restaurante, sus
                    pagos, devoluciones y documentos disponibles. Cada cuenta
                    conserva su moneda.
                </p>
                {cuentas.length ? (
                    cuentas.map((cuenta) => (
                        <CuentaPortalCard key={cuenta.id} cuenta={cuenta} />
                    ))
                ) : (
                    <p className="rounded-2xl border bg-card p-6">
                        Todavía no tienes cuentas o documentos vinculados.
                    </p>
                )}
            </div>
        </PortalLayout>
    );
};
export default Documentos;
