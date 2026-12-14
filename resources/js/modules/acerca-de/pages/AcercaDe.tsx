import { Head } from '@inertiajs/react';
import { PromocionDestacadaDelMesSkeleton } from '@/modules/shared/components/skeletons';
import { EquipoSection } from '../components/EquipoSection';
import { GaleriaSection } from '../components/GaleriaSection';
import { HeroAcercaDe } from '../components/HeroAcercaDe';
import { HistoriaSection } from '../components/HistoriaSection';
import { ValoresSection } from '../components/ValoresSection';
import type { AcercaDePageProps } from '../types';

export function AcercaDe(props: AcercaDePageProps) {
    const {
        hotelInfo = {},
        historia = '',
        mision = '',
        vision = '',
        valores = [],
        equipo = [],
        galeria = [],
    } = props;

    const nombre =
        typeof hotelInfo?.['nombre'] === 'string'
            ? (hotelInfo['nombre'] as string)
            : 'Hotel Bugambilias';

    if (!hotelInfo || Object.keys(hotelInfo).length === 0) {
        return <PromocionDestacadaDelMesSkeleton />;
    }

    return (
        <>
            <Head title="Nosotros - Hotel Bugambilias">
                <meta
                    name="description"
                    content="Conoce la historia, misión y valores de Hotel Bugambilias en Estelí. Conoce a nuestro equipo y nuestras instalaciones."
                />
            </Head>

            <HeroAcercaDe nombre={nombre} historia={historia} />

            <HistoriaSection
                mision={mision}
                vision={vision}
                historia={historia}
            />

            <ValoresSection valores={valores} />

            <EquipoSection equipo={equipo} />

            <GaleriaSection galeria={galeria} />
        </>
    );
}

export default AcercaDe;
