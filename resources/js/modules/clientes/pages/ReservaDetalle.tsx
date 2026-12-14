import { Head, Link } from '@inertiajs/react';
import {
    ArrowLeft,
    Calendar,
    FileText,
    UtensilsCrossed,
    Users,
    AlertCircle,
    CreditCard,
} from 'lucide-react';
import { DetalleSuiteCard } from '@/modules/clientes/components/reservas/DetalleSuiteCard';
import { EstadoCuentaCard } from '@/modules/clientes/components/reservas/EstadoCuentaCard';
import { SolicitudesPortalCard } from '@/modules/clientes/components/reservas/SolicitudesPortalCard';
import { ValoracionEstanciaCard } from '@/modules/clientes/components/reservas/ValoracionEstanciaCard';
import type { PortalReservaDetalleCompleto } from '@/modules/clientes/types';
import { useCancelarReserva } from '@/modules/reservas/hooks/useCancelarReserva';
import { Button, buttonVariants } from '@/modules/shared/components/ui/button';

interface ReservaDetalleProps {
    reserva: PortalReservaDetalleCompleto;
    tesoreria_habilitada?: boolean;
}

export const ReservaDetalle = ({
    reserva,
    tesoreria_habilitada = false,
}: ReservaDetalleProps) => {
    const { cancelarReserva } = useCancelarReserva({
        confirmMessage:
            '¿Estás seguro de que deseas cancelar esta reserva? El reembolso depende de la política de cancelación y puede requerir revisión de caja. Consulta su estado en el detalle de tus pagos.',
    });

    const categoria = reserva.recurso?.categoria?.toLowerCase() || '';
    const esRestaurante =
        reserva.tipo_reserva === 'restaurante' ||
        categoria.includes('mesa') ||
        categoria.includes('restaurante');

    const saldoNum = Number(reserva.saldo || 0);
    const simbolo = reserva.moneda?.simbolo || '$';
    const acompanantes = Array.isArray(reserva.acompanantes)
        ? reserva.acompanantes
        : [];

    const estaCheckedOut =
        reserva.estado === 6 ||
        reserva.estado_label?.toLowerCase().includes('out') ||
        reserva.estado_label?.toLowerCase().includes('salida');

    const handleCancelarReserva = () => {
        cancelarReserva(reserva.id, reserva.codigo_reserva);
    };

    return (
        <>
            <Head
                title={`Reserva #${reserva.codigo_reserva} — Portal de Huéspedes`}
            >
                <meta
                    name="description"
                    content={`Detalle de la reserva ${reserva.codigo_reserva} en Hotel Bugambilias Estelí.`}
                />
            </Head>

            <div className="portal-page">
                {/* Cabecera y Navegación de retorno */}
                <div className="flex flex-wrap items-center justify-between gap-4 border-b border-border/60 pb-6">
                    <div className="flex min-w-0 items-center gap-2">
                        <Link
                            aria-label="Volver a mis reservas"
                            href="/portal/reservas"
                            className={buttonVariants({
                                variant: 'ghost',
                                size: 'icon',
                                className: 'size-11 shrink-0 rounded-xl',
                            })}
                        >
                            <ArrowLeft className="size-5" />
                        </Link>
                        <div>
                            <div className="flex flex-wrap items-center gap-2">
                                <span className="font-mono text-xs font-bold text-primary">
                                    #{reserva.codigo_reserva}
                                </span>
                                <span
                                    className={`rounded-full px-2.5 py-0.5 text-xs font-bold ${
                                        esRestaurante
                                            ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400'
                                            : 'bg-primary/10 text-primary'
                                    }`}
                                >
                                    {reserva.tipo_reserva_label ||
                                        (esRestaurante
                                            ? 'Restaurante'
                                            : 'Habitación')}
                                </span>
                                <span className="rounded-full bg-secondary px-2.5 py-0.5 text-xs font-bold text-foreground">
                                    {reserva.estado_label}
                                </span>
                            </div>
                            <h1 className="mt-0.5 text-xl font-black text-foreground sm:text-2xl">
                                {reserva.recurso?.nombre || 'Hospedaje'}
                            </h1>
                        </div>
                    </div>

                    <div className="flex flex-wrap items-center gap-2.5">
                        {saldoNum > 0 && reserva.url_pago_saldo && (
                            <Link
                                href={reserva.url_pago_saldo}
                                className={buttonVariants({
                                    className:
                                        'gap-2 rounded-xl bg-emerald-600 text-xs font-bold text-white shadow-sm hover:bg-emerald-700',
                                })}
                            >
                                <CreditCard className="size-4" />
                                <span>
                                    Pagar Saldo ({simbolo}
                                    {saldoNum.toFixed(2)})
                                </span>
                            </Link>
                        )}

                        <a
                            href={reserva.url_voucher}
                            target="_blank"
                            rel="noreferrer"
                            className={buttonVariants({
                                variant: 'outline',
                                className: 'gap-2 rounded-xl text-xs font-bold',
                            })}
                        >
                            <FileText className="size-4 text-primary" />
                            <span>Descargar Voucher PDF</span>
                        </a>

                        {!esRestaurante ? (
                            reserva.puede_solicitar_servicios && (
                                <Link
                                    href={`/portal/reservas/${reserva.id}/servicios`}
                                    className={buttonVariants({
                                        className:
                                            'gap-2 rounded-xl text-xs font-bold shadow-sm',
                                    })}
                                >
                                    <UtensilsCrossed className="size-4" />
                                    <span>Pedir Servicios</span>
                                </Link>
                            )
                        ) : (
                            <Link
                                href="/portal/pedidos"
                                className={buttonVariants({
                                    className:
                                        'gap-2 rounded-xl bg-amber-600 text-xs font-bold text-white shadow-sm hover:bg-amber-700',
                                })}
                            >
                                <UtensilsCrossed className="size-4" />
                                <span>Ver Menú & Pedidos</span>
                            </Link>
                        )}
                    </div>
                </div>

                {/* Grid de contenido */}
                <div className="grid grid-cols-1 gap-8 lg:grid-cols-3">
                    {/* Columna Principal (2 columnas) */}
                    <div className="space-y-8 lg:col-span-2">
                        <DetalleSuiteCard reserva={reserva} />
                        <EstadoCuentaCard reserva={reserva} />
                        <SolicitudesPortalCard reserva={reserva} />
                        {tesoreria_habilitada &&
                            reserva.cuenta &&
                            reserva.puede_reportar_transferencia && (
                                <Link
                                    href={`/portal/cuentas/${reserva.cuenta.id}/comprobantes`}
                                    className={buttonVariants({
                                        variant: 'outline',
                                        className: 'mt-3 w-full',
                                    })}
                                >
                                    Reportar transferencia o depósito
                                </Link>
                            )}
                    </div>

                    {/* Barra lateral de información y comensales / acompañantes */}
                    <div className="space-y-6">
                        {/* Tarjeta de fechas y titular */}
                        <div className="space-y-4 rounded-3xl border border-border/70 bg-card p-6 shadow-xs">
                            <h4 className="text-xs font-bold tracking-wider text-muted-foreground uppercase">
                                {esRestaurante
                                    ? 'Datos de la Reserva de Mesa'
                                    : 'Datos de la Estancia'}
                            </h4>

                            <div className="space-y-3 text-xs">
                                <div>
                                    <span className="block text-muted-foreground">
                                        Titular de la Reserva
                                    </span>
                                    <strong className="block text-sm font-bold text-foreground">
                                        {reserva.nombre_cliente}
                                    </strong>
                                    <span className="text-muted-foreground">
                                        {reserva.email_cliente}
                                    </span>
                                </div>

                                <div className="border-t border-border/40 pt-2.5">
                                    <span className="block text-muted-foreground">
                                        {esRestaurante
                                            ? 'Fecha & Horario'
                                            : 'Fechas de Estancia'}
                                    </span>
                                    <div className="mt-0.5 flex items-center gap-1.5 font-bold text-foreground">
                                        <Calendar className="size-3.5 text-primary" />
                                        <span>
                                            {reserva.fecha_check_in || 'N/D'}
                                            {!esRestaurante &&
                                            reserva.fecha_check_out
                                                ? ` → ${reserva.fecha_check_out}`
                                                : ''}
                                        </span>
                                    </div>
                                    {esRestaurante && reserva.hora_reserva && (
                                        <span className="text-[11px] font-semibold text-amber-600 dark:text-amber-400">
                                            Horario: {reserva.hora_reserva}
                                        </span>
                                    )}
                                    {!esRestaurante &&
                                        reserva.puede_solicitar_servicios && (
                                            <span className="text-[11px] text-muted-foreground">
                                                {reserva.noches} noche
                                                {reserva.noches > 1 ? 's' : ''}
                                            </span>
                                        )}
                                </div>
                            </div>
                        </div>

                        {/* Tarjeta de Acompañantes */}
                        <div className="space-y-4 rounded-3xl border border-border/70 bg-card p-6 shadow-xs">
                            <div className="flex items-center justify-between">
                                <h4 className="text-xs font-bold tracking-wider text-muted-foreground uppercase">
                                    Acompañantes ({acompanantes.length})
                                </h4>
                                <Link
                                    href={`/portal/reservas/${reserva.id}/acompanantes`}
                                    className={buttonVariants({
                                        variant: 'ghost',
                                        size: 'sm',
                                        className:
                                            'h-7 text-xs font-bold text-primary',
                                    })}
                                >
                                    Editar
                                </Link>
                            </div>

                            {acompanantes.length > 0 ? (
                                <div className="space-y-2">
                                    {acompanantes.map((ac, idx) => (
                                        <div
                                            key={idx}
                                            className="flex items-center justify-between rounded-xl bg-secondary/40 px-3.5 py-2.5 text-xs"
                                        >
                                            <div className="flex flex-wrap items-center gap-2">
                                                <Users className="size-3.5 text-muted-foreground" />
                                                <span className="font-bold text-foreground">
                                                    {ac.nombre}
                                                </span>
                                            </div>
                                            <span className="text-[11px] text-muted-foreground capitalize">
                                                {ac.tipo}
                                            </span>
                                        </div>
                                    ))}
                                </div>
                            ) : (
                                <p className="text-xs leading-relaxed text-muted-foreground">
                                    No has registrado acompañantes aún.
                                    Agrégalos para agilizar el registro al
                                    llegar al hotel.
                                </p>
                            )}

                            <Link
                                href={`/portal/reservas/${reserva.id}/acompanantes`}
                                className={buttonVariants({
                                    variant: 'outline',
                                    size: 'sm',
                                    className:
                                        'w-full gap-1.5 rounded-xl text-xs font-bold',
                                })}
                            >
                                <Users className="size-3.5 text-primary" />
                                <span>Gestionar Huéspedes</span>
                            </Link>
                        </div>

                        {/* Valoración post-estancia */}
                        {estaCheckedOut && (
                            <ValoracionEstanciaCard
                                reservaId={reserva.id}
                                codigoReserva={reserva.codigo_reserva}
                            />
                        )}

                        {/* Cancelación */}
                        {reserva.puede_cancelar && (
                            <div className="space-y-3 rounded-3xl border border-destructive/20 bg-destructive/5 p-5 text-center">
                                <div className="flex items-center justify-center gap-1.5 text-xs font-bold text-destructive">
                                    <AlertCircle className="size-4" />
                                    <span>¿Necesitas cancelar?</span>
                                </div>
                                <p className="text-[11px] leading-relaxed text-muted-foreground">
                                    Si tus planes cambiaron, puedes cancelar tu
                                    reservación conforme a las políticas del
                                    hotel.
                                </p>
                                <Button
                                    type="button"
                                    variant="destructive"
                                    size="sm"
                                    onClick={handleCancelarReserva}
                                    className="w-full rounded-xl text-xs font-bold"
                                >
                                    Cancelar esta Reserva
                                </Button>
                            </div>
                        )}
                    </div>
                </div>
                {reserva.url_preorden_mesa && (
                    <section className="flex portal-panel flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 className="font-serif text-xl">
                                Menú para tu mesa
                            </h2>
                            <p className="mt-1 text-sm text-muted-foreground">
                                Elige los platos que quieres pedir al llegar.
                            </p>
                        </div>
                        <Link
                            className={buttonVariants({
                                className: 'min-h-11',
                            })}
                            href={reserva.url_preorden_mesa}
                        >
                            Ver o editar preorden
                        </Link>
                    </section>
                )}

                {Boolean(reserva.agenda_promocion?.length) && (
                    <section className="space-y-3 rounded-2xl border bg-card p-5">
                        <h2 className="font-serif text-xl">
                            Agenda de la promoción
                        </h2>
                        <ul className="space-y-2">
                            {reserva.agenda_promocion?.map((cita) => (
                                <li
                                    key={cita.id}
                                    className="flex flex-wrap justify-between gap-2 border-t pt-2 text-sm"
                                >
                                    <span className="font-medium">
                                        {cita.nombre}
                                    </span>
                                    <span>
                                        {cita.fecha} · {cita.inicio} –{' '}
                                        {cita.fin}
                                    </span>
                                </li>
                            ))}
                        </ul>
                    </section>
                )}

                {reserva.beneficio_anticipo_aplicado && (
                    <section className="rounded-2xl border bg-card p-5">
                        <h2 className="font-semibold">Beneficio aplicado</h2>
                        <p>
                            {reserva.beneficio_anticipo_aplicado.nombre} ·{' '}
                            {reserva.beneficio_anticipo_aplicado.porcentaje} %
                            de anticipo
                        </p>
                    </section>
                )}
            </div>
        </>
    );
};

export default ReservaDetalle;
