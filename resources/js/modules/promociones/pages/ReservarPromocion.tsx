import { Head, usePage } from '@inertiajs/react';
import { BookingHeading } from '@/modules/shared/components/booking/BookingHeading';
import { ReservarPromocionPageSkeleton } from '@/modules/shared/components/skeletons';
import { conservarSeleccionReserva } from '@/modules/shared/utils/seleccionReserva';
import { ReservarPromocionForm } from '../components/reserva/ReservarPromocionForm';
import type { ReservarPromocionPageProps } from '../interfaces';
import { obtenerUrlDetallePromocion } from '../utils';

export function ReservarPromocion({
    promocion,
    opciones,
    componentesAgenda,
    tarjeta_disponible,
    porcentaje_anticipo,
    puede_coordinar_pago_hotel,
    politicas_pago,
}: ReservarPromocionPageProps) {
    const { url } = usePage();

    if (!promocion) {
        return <ReservarPromocionPageSkeleton />;
    }

    return (
        <div className="booking-screen">
            <Head title={'Reservar ' + promocion.nombre} />
            <BookingHeading
                title="Reserva tu promoción"
                resource={promocion.nombre}
                backHref={conservarSeleccionReserva(
                    obtenerUrlDetallePromocion(promocion),
                    url,
                )}
                backLabel="Volver a la promoción"
            />
            <ReservarPromocionForm
                promocion={promocion}
                opciones={opciones}
                componentesAgenda={componentesAgenda}
                tarjeta_disponible={tarjeta_disponible}
                porcentaje_anticipo={porcentaje_anticipo}
                puede_coordinar_pago_hotel={puede_coordinar_pago_hotel}
                politicas_pago={politicas_pago}
            />
        </div>
    );
}

export default ReservarPromocion;
