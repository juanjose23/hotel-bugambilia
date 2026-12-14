import { Head } from '@inertiajs/react';
import type { BeneficioAnticipo } from '@/modules/reservas/hooks/useBeneficioAnticipo';
import { PortalPageHeading } from '../components/layouts/PortalPageHeading';

export default function MisBeneficios({
    beneficios,
}: {
    beneficios: (BeneficioAnticipo & {
        promocion: string | null;
        condiciones: string[];
    })[];
}) {
    return (
        <>
            <Head title="Mis beneficios" />
            <section className="portal-page">
                <PortalPageHeading title="Mis beneficios" />
                {beneficios.length === 0 && (
                    <p>
                        Tu cuenta todavía no tiene beneficios de anticipo
                        vigentes.
                    </p>
                )}
                {beneficios.map((beneficio) => (
                    <article
                        key={beneficio.id}
                        className="portal-panel space-y-2"
                    >
                        <h2 className="font-semibold">
                            {beneficio.nombre} · {beneficio.porcentaje} % de
                            anticipo
                        </h2>
                        {beneficio.descripcion && (
                            <p>{beneficio.descripcion}</p>
                        )}
                        {beneficio.promocion && (
                            <p>Promoción {beneficio.promocion}</p>
                        )}
                        {beneficio.vigente_hasta && (
                            <p>
                                Vigente hasta el{' '}
                                {beneficio.vigente_hasta
                                    .split('-')
                                    .reverse()
                                    .join('/')}
                            </p>
                        )}
                        {beneficio.condiciones.length > 0 && (
                            <p>{beneficio.condiciones.join(' · ')}</p>
                        )}
                    </article>
                ))}
            </section>
        </>
    );
}
