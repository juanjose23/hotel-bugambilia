import { Head } from '@inertiajs/react';
import {
    ArrowLeft,
    CheckCircle2,
    Loader2,
    Calendar,
    Clock,
    Users,
    UtensilsCrossed,
    ArrowRight,
} from 'lucide-react';
import { useState } from 'react';
import { ReservaPasoCliente } from '@/modules/reservas/components/forms/ReservaPasoCliente';
import { SelectorBeneficioAnticipo } from '@/modules/reservas/components/forms/SelectorBeneficioAnticipo';
import { ReservaConfirmada } from '@/modules/reservas/components/ReservaConfirmada';
import { useBeneficioAnticipo } from '@/modules/reservas/hooks/useBeneficioAnticipo';
import { RestaurantePasoMesaHorario } from '@/modules/restaurante/components/reserva/RestaurantePasoMesaHorario';
import { RestaurantePasoPreordenMenu } from '@/modules/restaurante/components/reserva/RestaurantePasoPreordenMenu';
import { OCASIONES_RAPIDAS } from '@/modules/restaurante/constants';
import { useReservaFlujoReserva } from '@/modules/restaurante/hooks/useReservaFlujoReserva';
import { useReservaMesaForm } from '@/modules/restaurante/hooks/useReservaMesaForm';
import type { RestaurantePageProps } from '@/modules/restaurante/types';
import {
    BookingSummary,
    CompactBookingProgress,
} from '@/modules/shared/components/booking';
import { BookingHeading } from '@/modules/shared/components/booking/BookingHeading';
import { Button } from '@/modules/shared/components/ui/button';
import { useBookingStepFocus } from '@/modules/shared/hooks/useBookingStepFocus';

const PASOS_RESTAURANTE = [
    { num: 1, title: 'Horario & Mesa', subtitle: 'Fecha y personas' },
    { num: 2, title: 'Pre-ordenar Menú', subtitle: 'Opcional' },
    { num: 3, title: 'Datos & Confirmación', subtitle: 'Contacto del titular' },
];

export const RestauranteReservar = ({
    restaurante,
    ambientes = [],
    mesas = [],
    menu = [],
}: RestaurantePageProps) => {
    const {
        form,
        register,
        onSubmit,
        errors,
        isSubmitting,
        disponibilidad,
        cargandoDisponibilidad,
        reservaCreada,
        errorEnvio,
        fechaSeleccionada,
        horaSeleccionada,
        duracionSeleccionada,
        adultosSeleccionados,
        totalComensales,
        espacioIdSeleccionado,
        cambiarFecha,
        seleccionarHora,
        ajustarComensales,
        seleccionarComensales,
        seleccionarMesaEnPlano,
        agregarNotaRapida,
    } = useReservaMesaForm();

    const {
        pasoActual,
        irPaso,
        platosPreorden,
        agregarPlatoPreorden,
        removerPlatoPreorden,
        categoriaMenuFiltro,
        alCambiarCategoria,
        categoriasMenu,
        menuFiltrado,
        subtotalPreorden,
    } = useReservaFlujoReserva(menu, form);

    const [pagarAnticipo, setPagarAnticipo] = useState(false);
    const abonar = pagarAnticipo && subtotalPreorden > 0;
    const anticipo = useBeneficioAnticipo(abonar, {
        monto: subtotalPreorden,
        fecha: fechaSeleccionada,
    });

    const mesaAsignada = disponibilidad?.mesa_asignada?.nombre
        ? disponibilidad.mesa_asignada.nombre
        : disponibilidad?.requiere_union
          ? 'Mesa unida para grupo'
          : 'Mesa asignada automáticamente';

    useBookingStepFocus(pasoActual, 'mesa-paso');

    const summaryRows = [
        {
            label: 'Fecha',
            value: fechaSeleccionada || 'Sin seleccionar',
            icon: <Calendar className="size-3.5 text-primary" />,
        },
        {
            label: 'Horario',
            value: horaSeleccionada || 'Sin seleccionar',
            icon: <Clock className="size-3.5 text-primary" />,
        },
        {
            label: 'Comensales',
            value: `${totalComensales} ${totalComensales === 1 ? 'persona' : 'personas'}`,
            icon: <Users className="size-3.5 text-muted-foreground" />,
        },
        {
            label: 'Mesa asignada',
            value: mesaAsignada,
            icon: <UtensilsCrossed className="size-3.5 text-emerald-500" />,
        },
    ];

    const pricingData = {
        subtotal: 0,
        subtotalLabel: 'Reserva de mesa',
        servicesTotal: subtotalPreorden > 0 ? subtotalPreorden : 0,
        servicesLabel: 'Pre-orden de menú',
        total: subtotalPreorden,
        currency: menu[0]?.moneda ?? 'C$',
    };

    return (
        <div className="min-h-screen bg-background font-sans text-foreground">
            <Head>
                <title>{`Reservación de Mesa — ${restaurante.nombre}`}</title>
                <meta
                    name="description"
                    content={`Reserva tu mesa en ${restaurante.nombre}. Asignación inmediata, ambiente exclusivo y cocina de autor.`}
                />
            </Head>

            <div className="booking-screen">
                <BookingHeading
                    title="Reserva tu mesa"
                    resource={restaurante.nombre}
                    backHref="/restaurante"
                    backLabel="Volver al restaurante"
                />
                {/* Stepper Compacto */}
                <div className="mb-8">
                    <CompactBookingProgress
                        steps={PASOS_RESTAURANTE}
                        currentStep={pasoActual}
                        onStepClick={(p) => irPaso(p as 1 | 2 | 3)}
                    />
                </div>

                {errorEnvio && pasoActual !== 3 && (
                    <p
                        role="alert"
                        className="mb-4 rounded-xl bg-destructive/10 p-3 text-sm text-destructive"
                    >
                        {errorEnvio}
                    </p>
                )}
                {reservaCreada ? (
                    <ReservaConfirmada
                        codigoReserva={reservaCreada.codigo_reserva}
                        reservaId={reservaCreada.reserva_id}
                        estado={reservaCreada.estado}
                        titulo={
                            reservaCreada.estado === 'pendiente'
                                ? 'Reserva de mesa pendiente'
                                : `Mesa reservada en ${restaurante.nombre}`
                        }
                        subtitulo={reservaCreada.mensaje}
                        checkInDate={reservaCreada.fecha}
                        guestCount={totalComensales}
                        detalles={[
                            { label: 'Fecha', valor: reservaCreada.fecha },
                            { label: 'Horario', valor: reservaCreada.hora },
                            {
                                label: 'Mesa(s) Asignada(s)',
                                valor: reservaCreada.mesas_unidas.join(' + '),
                            },
                        ]}
                        mostrarAdicionales={false}
                        whatsappUrl={reservaCreada.whatsapp_url}
                        urlRetorno={reservaCreada.url_detalle ?? '/restaurante'}
                        textoRetorno="Ver mi reservación"
                        variante="pagina"
                    />
                ) : (
                    <div className="booking-grid">
                        {/* Columna Izquierda: Pasos de Reserva */}
                        <div
                            id="mesa-paso"
                            tabIndex={-1}
                            className="min-w-0 scroll-mt-24 space-y-5 outline-none"
                        >
                            {pasoActual === 1 && (
                                <div
                                    className="space-y-6"
                                    data-guia="reserva-mesa-horario"
                                >
                                    <RestaurantePasoMesaHorario
                                        register={register}
                                        errors={errors}
                                        disponibilidad={disponibilidad}
                                        cargandoDisponibilidad={
                                            cargandoDisponibilidad
                                        }
                                        horaSeleccionada={horaSeleccionada}
                                        fechaSeleccionada={fechaSeleccionada}
                                        totalComensales={totalComensales}
                                        duracionSeleccionada={
                                            duracionSeleccionada
                                        }
                                        adultosSeleccionados={
                                            adultosSeleccionados
                                        }
                                        espacioIdSeleccionado={
                                            espacioIdSeleccionado
                                        }
                                        mesas={mesas}
                                        ambientes={ambientes}
                                        cambiarFecha={cambiarFecha}
                                        seleccionarHora={seleccionarHora}
                                        ajustarComensales={ajustarComensales}
                                        seleccionarComensales={
                                            seleccionarComensales
                                        }
                                        seleccionarMesaEnPlano={
                                            seleccionarMesaEnPlano
                                        }
                                    />

                                    {/* Botones de Navegación del Paso 1 */}
                                    <div className="booking-actions justify-between">
                                        <div />
                                        <div className="flex flex-wrap items-center gap-2">
                                            <Button
                                                type="button"
                                                variant="outline"
                                                onClick={() => irPaso(2)}
                                                className="h-11 rounded-2xl px-4 text-xs font-bold"
                                            >
                                                <span>
                                                    Agregar platos (opcional)
                                                </span>
                                            </Button>
                                            <Button
                                                type="button"
                                                onClick={() => irPaso(3)}
                                                className="hidden min-h-11 lg:inline-flex"
                                            >
                                                <span>
                                                    Continuar al contacto
                                                </span>
                                                <ArrowRight className="ml-2 size-4" />
                                            </Button>
                                        </div>
                                    </div>
                                </div>
                            )}

                            {pasoActual === 2 && (
                                <div
                                    data-guia="reserva-mesa-preorden"
                                    className="space-y-6"
                                >
                                    <RestaurantePasoPreordenMenu
                                        menu={menu}
                                        platosPreorden={platosPreorden}
                                        categoriaMenuFiltro={
                                            categoriaMenuFiltro
                                        }
                                        categoriasMenu={categoriasMenu}
                                        menuFiltrado={menuFiltrado}
                                        agregarPlatoPreorden={
                                            agregarPlatoPreorden
                                        }
                                        removerPlatoPreorden={
                                            removerPlatoPreorden
                                        }
                                        alCambiarCategoria={alCambiarCategoria}
                                    />

                                    {/* Botones de Navegación del Paso 2 */}
                                    <div className="booking-actions justify-between">
                                        <Button
                                            type="button"
                                            variant="outline"
                                            onClick={() => irPaso(1)}
                                            className="h-11 rounded-2xl px-5 text-xs font-bold"
                                        >
                                            <ArrowLeft className="mr-2 size-4" />
                                            <span>Modificar Horario</span>
                                        </Button>

                                        <Button
                                            type="button"
                                            onClick={() => irPaso(3)}
                                            className="h-11 rounded-2xl bg-primary px-8 text-xs font-black text-primary-foreground shadow-md hover:bg-primary/90"
                                        >
                                            <span>Continuar a tus Datos</span>
                                            <ArrowRight className="ml-2 size-4" />
                                        </Button>
                                    </div>
                                </div>
                            )}

                            {pasoActual === 3 && (
                                <form
                                    id="reserva-mesa"
                                    data-guia="reserva-mesa-contacto"
                                    onSubmit={onSubmit({
                                        tipo: abonar ? 'abono_50' : 'sin_pago',
                                        beneficio: abonar
                                            ? anticipo.beneficio?.id
                                            : undefined,
                                    })}
                                    className="space-y-6"
                                >
                                    <ReservaPasoCliente
                                        register={register}
                                        errors={errors}
                                        ocasionesRapidas={OCASIONES_RAPIDAS}
                                        alAgregarNotaRapida={agregarNotaRapida}
                                        titulo="Datos del Titular de la Reserva"
                                        subtitulo="Completa tus datos para confirmar tu mesa de inmediato."
                                        placeholderNotas="Indícanos si celebras algún evento especial o tienes alguna preferencia..."
                                        variante="pagina"
                                    />

                                    {subtotalPreorden > 0 && (
                                        <label className="flex items-center gap-2 text-sm">
                                            <input
                                                type="checkbox"
                                                checked={pagarAnticipo}
                                                onChange={(evento) =>
                                                    setPagarAnticipo(
                                                        evento.target.checked,
                                                    )
                                                }
                                            />
                                            Pagar un anticipo de la preorden
                                        </label>
                                    )}
                                    {abonar && (
                                        <SelectorBeneficioAnticipo
                                            anticipo={anticipo}
                                            total={subtotalPreorden}
                                            moneda={menu[0]?.moneda}
                                        />
                                    )}

                                    {errorEnvio && (
                                        <div className="rounded-2xl border border-destructive/40 bg-destructive/10 p-3 text-xs font-bold text-destructive">
                                            {errorEnvio}
                                        </div>
                                    )}

                                    <div className="booking-actions justify-between">
                                        <Button
                                            type="button"
                                            variant="outline"
                                            onClick={() => irPaso(2)}
                                            className="h-11 rounded-2xl px-5 text-xs font-bold"
                                        >
                                            <ArrowLeft className="mr-2 size-4" />
                                            <span>Paso Anterior</span>
                                        </Button>

                                        <Button
                                            type="submit"
                                            disabled={
                                                isSubmitting || !anticipo.listo
                                            }
                                            className="hidden min-h-11 lg:inline-flex"
                                        >
                                            {isSubmitting ? (
                                                <>
                                                    <Loader2 className="mr-2 size-4 animate-spin" />
                                                    <span>
                                                        Confirmando reserva...
                                                    </span>
                                                </>
                                            ) : (
                                                <>
                                                    <CheckCircle2 className="mr-2 size-4" />
                                                    <span>
                                                        Confirmar Reservación de
                                                        Mesa
                                                    </span>
                                                </>
                                            )}
                                        </Button>
                                    </div>
                                </form>
                            )}
                        </div>

                        {/* Columna Derecha: Sticky BookingSummary & Mobile Bottom Drawer */}
                        <div>
                            <BookingSummary
                                title="Tu mesa"
                                resourceName={restaurante.nombre}
                                rows={summaryRows}
                                pricing={pricingData}
                                mobileAction={
                                    pasoActual === 3 ? (
                                        <Button
                                            type="submit"
                                            form="reserva-mesa"
                                            className="min-h-11"
                                            disabled={
                                                isSubmitting || !anticipo.listo
                                            }
                                        >
                                            Confirmar
                                        </Button>
                                    ) : (
                                        <Button
                                            type="button"
                                            className="min-h-11"
                                            onClick={() => irPaso(3)}
                                        >
                                            Continuar
                                        </Button>
                                    )
                                }
                                guarantees={[
                                    'Sin costo por reservación de mesa',
                                    'Mesa reservada y lista a tu llegada',
                                    'Tolerancia de 15 minutos de cortesía',
                                ]}
                            />
                        </div>
                    </div>
                )}
            </div>
        </div>
    );
};

export default RestauranteReservar;
