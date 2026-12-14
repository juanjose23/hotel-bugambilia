import { Head, usePoll } from '@inertiajs/react';
import { CuentaPortalCard } from '@/modules/clientes/components/reservas/EstadoCuentaCard';
import type {
    ClienteProfile,
    CuentaEstanciaDetalle,
} from '@/modules/clientes/types';
import { PortalPageHeading } from '../components/layouts/PortalPageHeading';
export const Documentos = ({
    cuentas,
}: {
    cliente: ClienteProfile;
    cuentas: CuentaEstanciaDetalle[];
}) => {
    usePoll(20000, { only: ['cuentas'] });

    return (
        <>
            <Head title="Mis documentos y pagos" />
            <div className="portal-page">
                <PortalPageHeading
                    title="Documentos y pagos"
                    description="Consulta tus cuentas, pagos, devoluciones y comprobantes."
                />
                {cuentas.length ? (
                    cuentas.map((cuenta) => (
                        <CuentaPortalCard key={cuenta.id} cuenta={cuenta} />
                    ))
                ) : (
                    <p className="portal-panel">
                        Todavía no tienes cuentas o documentos vinculados.
                    </p>
                )}
            </div>
        </>
    );
};
export default Documentos;
