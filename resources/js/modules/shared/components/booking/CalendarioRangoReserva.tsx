import { ChevronLeft, ChevronRight, Ban, CheckCircle2 } from 'lucide-react';
import { useEffect } from 'react';
import { Button } from '@/modules/shared/components/ui/button';
import {
    DIAS_SEMANA,
    useCalendarioRango,
} from '@/modules/shared/hooks/useCalendarioRango';
import type {
    DiaCalendarioInfo,
    MesCalendarioInfo,
} from '@/modules/shared/hooks/useCalendarioRango';

interface CalendarioDiaBotonProps {
    diaInfo: DiaCalendarioInfo;
    checkIn: string;
    checkOut: string;
    hoverFecha: string | null;
    primerDiaAgotadoPosterior: string | null;
    ocultarAgotado: boolean;
    onDiaClick: (fechaStr: string, esDeshabilitado: boolean) => void;
    onHoverChange: (fechaStr: string | null) => void;
}

const CalendarioDiaBoton = ({
    diaInfo,
    checkIn,
    checkOut,
    hoverFecha,
    primerDiaAgotadoPosterior,
    ocultarAgotado,
    onDiaClick,
    onHoverChange,
}: CalendarioDiaBotonProps) => {
    const { dia, fechaStr, esAgotado, esPasado } = diaInfo;

    if (ocultarAgotado && esAgotado) {
        return <div className="h-10" aria-hidden="true" />;
    }

    const esBloqueadoPorRango = Boolean(
        checkIn &&
        !checkOut &&
        primerDiaAgotadoPosterior &&
        fechaStr > primerDiaAgotadoPosterior,
    );
    const puedeSerSalida =
        checkIn &&
        !checkOut &&
        fechaStr > checkIn &&
        fechaStr === primerDiaAgotadoPosterior;
    const esDeshabilitado =
        esPasado || (esAgotado && !puedeSerSalida) || esBloqueadoPorRango;
    const esCheckIn = checkIn === fechaStr;
    const esCheckOut = checkOut === fechaStr;
    const estaEnRango =
        checkIn && checkOut && fechaStr > checkIn && fechaStr < checkOut;
    const estaEnHover =
        checkIn &&
        !checkOut &&
        hoverFecha &&
        fechaStr > checkIn &&
        fechaStr <= hoverFecha &&
        !esDeshabilitado;

    let claseBoton =
        'relative flex h-10 w-full items-center justify-center p-0 text-sm font-semibold transition-colors';

    if (esDeshabilitado) {
        claseBoton +=
            ' cursor-not-allowed text-muted-foreground/35 bg-muted/15 line-through rounded-xl';
    } else if (esCheckIn || esCheckOut) {
        claseBoton +=
            ' bg-primary text-primary-foreground font-black shadow-md z-10 scale-105 rounded-xl hover:bg-primary hover:text-primary-foreground';
    } else if (estaEnRango) {
        claseBoton +=
            ' bg-primary/15 text-primary rounded-none first:rounded-l-xl last:rounded-r-xl hover:bg-primary/20';
    } else if (estaEnHover) {
        claseBoton +=
            ' bg-primary/10 text-primary rounded-none first:rounded-l-xl last:rounded-r-xl';
    } else {
        claseBoton +=
            ' hover:bg-primary/10 hover:text-primary text-foreground rounded-xl';
    }

    if (esAgotado && puedeSerSalida) {
        claseBoton += ' line-through';
    }

    return (
        <Button
            type="button"
            variant="ghost"
            disabled={esDeshabilitado}
            aria-label={fechaStr}
            aria-pressed={esCheckIn || esCheckOut}
            onClick={() => onDiaClick(fechaStr, esDeshabilitado)}
            onMouseEnter={() => onHoverChange(fechaStr)}
            onMouseLeave={() => onHoverChange(null)}
            className={claseBoton}
            title={
                esAgotado
                    ? 'Sin disponibilidad'
                    : esPasado
                      ? 'Fecha pasada'
                      : fechaStr
            }
        >
            <span>{dia}</span>
            {esAgotado && (
                <span className="absolute -bottom-0.5 size-1 rounded-full bg-destructive" />
            )}
        </Button>
    );
};

interface CalendarioMesGrillaProps {
    datosMes: MesCalendarioInfo;
    checkIn: string;
    checkOut: string;
    hoverFecha: string | null;
    primerDiaAgotadoPosterior: string | null;
    ocultarAgotados: boolean;
    onDiaClick: (fechaStr: string, esDeshabilitado: boolean) => void;
    onHoverChange: (fechaStr: string | null) => void;
}

const CalendarioMesGrilla = ({
    datosMes,
    checkIn,
    checkOut,
    hoverFecha,
    primerDiaAgotadoPosterior,
    ocultarAgotados,
    onDiaClick,
    onHoverChange,
}: CalendarioMesGrillaProps) => {
    return (
        <div className="flex-1 space-y-3">
            <div className="text-center text-sm font-black tracking-tight text-foreground">
                {datosMes.nombreMes} {datosMes.anio}
            </div>

            <div className="grid grid-cols-7 gap-1 text-center text-[10px] font-black text-muted-foreground">
                {DIAS_SEMANA.map((d) => (
                    <div key={d} className="py-1">
                        {d}
                    </div>
                ))}
            </div>

            <div className="grid grid-cols-7 gap-1">
                {Array.from({ length: datosMes.diaInicioSemana }).map(
                    (_, i) => (
                        <div key={`empty-${i}`} className="h-10" />
                    ),
                )}

                {datosMes.dias.map((diaInfo) => (
                    <CalendarioDiaBoton
                        key={diaInfo.fechaStr}
                        diaInfo={diaInfo}
                        checkIn={checkIn}
                        checkOut={checkOut}
                        hoverFecha={hoverFecha}
                        primerDiaAgotadoPosterior={primerDiaAgotadoPosterior}
                        ocultarAgotado={ocultarAgotados}
                        onDiaClick={onDiaClick}
                        onHoverChange={onHoverChange}
                    />
                ))}
            </div>
        </div>
    );
};

const CalendarioLeyenda = ({ mostrarAgotado }: { mostrarAgotado: boolean }) => (
    <div className="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-border/60 pt-4 text-xs font-bold text-muted-foreground">
        <div className="flex items-center gap-2">
            <span className="size-2.5 rounded-full bg-primary" />
            <span>Fechas seleccionadas</span>
        </div>
        {mostrarAgotado && (
            <div className="flex items-center gap-2">
                <span className="size-2.5 rounded-full bg-destructive" />
                <span>Agotado / No disponible</span>
            </div>
        )}
        <div className="flex items-center gap-2">
            <CheckCircle2 className="size-3.5 text-emerald-600 dark:text-emerald-400" />
            <span>Disponible para reserva</span>
        </div>
    </div>
);

interface CalendarioRangoReservaProps {
    checkIn: string;
    checkOut: string;
    diasAgotados?: string[];
    onSelectRango: (checkIn: string, checkOut: string) => void;
    meses?: 1 | 2;
    ocultarAgotados?: boolean;
    fechaUnica?: boolean;
    fechaMinima?: string;
    fechaMaxima?: string;
    cargando?: boolean;
    errorDisponibilidad?: string | null;
    onConsultarMes?: (mes: string) => void;
}

export const CalendarioRangoReserva = ({
    checkIn,
    checkOut,
    diasAgotados = [],
    onSelectRango,
    meses = 2,
    ocultarAgotados = false,
    fechaUnica = false,
    fechaMinima,
    fechaMaxima,
    cargando = false,
    errorDisponibilidad,
    onConsultarMes,
}: CalendarioRangoReservaProps) => {
    const {
        mes1,
        mes2,
        puedeRetroceder,
        cambiarMes,
        handleDiaClick,
        hoverFecha,
        setHoverFecha,
        errorRango,
        primerDiaAgotadoPosterior,
    } = useCalendarioRango({
        checkIn,
        checkOut,
        diasAgotados,
        onSelectRango,
        fechaMinima,
        fechaMaxima,
    });
    const mesVisible = mes1.anio + '-' + String(mes1.mes + 1).padStart(2, '0');
    useEffect(() => onConsultarMes?.(mesVisible), [mesVisible, onConsultarMes]);
    const elegirDia = (fecha: string, deshabilitado: boolean) => {
        if (deshabilitado || cargando || errorDisponibilidad) {
            return;
        }

        if (fechaUnica) {
            onSelectRango(fecha, '');
        } else {
            handleDiaClick(fecha, false);
        }
    };

    return (
        <div className="rounded-2xl border border-border bg-card p-2.5 font-sans sm:p-4">
            {/* Header con controles de navegación */}
            <div className="flex items-center justify-between border-b border-border/70 pb-4">
                <div className="text-xs font-black tracking-wider text-muted-foreground uppercase">
                    Disponibilidad
                </div>
                <div className="flex items-center gap-1.5">
                    <Button
                        type="button"
                        variant="outline"
                        size="icon"
                        disabled={!puedeRetroceder}
                        onClick={() => cambiarMes(-1)}
                        aria-label="Mes anterior"
                        className="size-11 rounded-xl border-border bg-background hover:bg-muted disabled:cursor-not-allowed disabled:opacity-30"
                    >
                        <ChevronLeft className="size-4" />
                    </Button>
                    <Button
                        type="button"
                        variant="outline"
                        size="icon"
                        onClick={() => cambiarMes(1)}
                        aria-label="Mes siguiente"
                        className="size-11 rounded-xl border-border bg-background hover:bg-muted"
                    >
                        <ChevronRight className="size-4" />
                    </Button>
                </div>
            </div>

            {cargando && (
                <p role="status" className="mt-3 text-sm">
                    Consultando disponibilidad…
                </p>
            )}
            {errorDisponibilidad && (
                <p role="alert" className="mt-3 text-sm text-destructive">
                    {errorDisponibilidad}
                </p>
            )}
            {/* Grillas de Meses */}
            <div
                className={
                    meses === 2
                        ? 'mt-4 grid grid-cols-1 gap-8 md:grid-cols-2'
                        : 'mt-4 grid grid-cols-1 gap-8'
                }
            >
                <CalendarioMesGrilla
                    datosMes={mes1}
                    checkIn={checkIn}
                    checkOut={checkOut}
                    hoverFecha={hoverFecha}
                    primerDiaAgotadoPosterior={
                        fechaUnica ? null : primerDiaAgotadoPosterior
                    }
                    ocultarAgotados={ocultarAgotados}
                    onDiaClick={elegirDia}
                    onHoverChange={setHoverFecha}
                />
                {meses === 2 && (
                    <div className="hidden border-l border-border/60 pl-8 md:block">
                        <CalendarioMesGrilla
                            datosMes={mes2}
                            checkIn={checkIn}
                            checkOut={checkOut}
                            hoverFecha={hoverFecha}
                            primerDiaAgotadoPosterior={
                                fechaUnica ? null : primerDiaAgotadoPosterior
                            }
                            ocultarAgotados={ocultarAgotados}
                            onDiaClick={elegirDia}
                            onHoverChange={setHoverFecha}
                        />
                    </div>
                )}
            </div>

            {/* Error de Rango */}
            {errorRango && (
                <div className="mt-4 flex items-center gap-2 rounded-2xl border border-destructive/30 bg-destructive/10 p-3 text-xs font-bold text-destructive">
                    <Ban className="size-4 shrink-0" />
                    <span>{errorRango}</span>
                </div>
            )}

            {/* Leyenda Visual */}
            <CalendarioLeyenda mostrarAgotado={!ocultarAgotados} />
        </div>
    );
};

export default CalendarioRangoReserva;
