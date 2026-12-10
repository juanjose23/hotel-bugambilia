import { Link } from '@inertiajs/react';
import {
    AlertCircle,
    ArrowRight,
    CalendarDays,
    Loader2,
    MessageCircle,
    ShieldCheck,
    Users,
} from 'lucide-react';
import { Controller } from 'react-hook-form';
import { Alert, AlertDescription } from '@/modules/shared/components/ui/alert';
import { Badge } from '@/modules/shared/components/ui/badge';
import { Button, buttonVariants } from '@/modules/shared/components/ui/button';
import {
    Card,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/modules/shared/components/ui/card';
import {
    Field,
    FieldError,
    FieldLabel,
} from '@/modules/shared/components/ui/field';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/modules/shared/components/ui/select';
import { Separator } from '@/modules/shared/components/ui/separator';
import { formatearMoneda } from '@/modules/shared/mappers';
import { cn } from '@/modules/shared/utils/clases';
import { useHabitacionReservaForm } from '../../hooks/useHabitacionReservaForm';
import type { HabitacionDetalleData } from '../../types';

interface HabitacionReservaFormProps {
    room: HabitacionDetalleData;
    telefonoWhatsApp?: string;
    diasAgotados?: string[];
}

export function HabitacionReservaForm({
    room,
    telefonoWhatsApp,
    diasAgotados = [],
}: HabitacionReservaFormProps) {
    const {
        form,
        handleSubmit,
        errors,
        isSubmitting,
        noches,
        precioNoche,
        totalEstimado,
        checkIn,
        checkOut,
        huespedes,
        tieneConflictoDisponibilidad,
    } = useHabitacionReservaForm({
        room,
        telefonoWhatsApp,
        diasAgotados,
    });

    const moneda = room.moneda || 'C$';

    const formatearFechaDisplay = (str?: string) => {
        if (!str) {
            return 'Seleccionar';
        }

        try {
            const [, m, d] = str.split('-');
            const meses = [
                'ene',
                'feb',
                'mar',
                'abr',
                'may',
                'jun',
                'jul',
                'ago',
                'sep',
                'oct',
                'nov',
                'dic',
            ];
            const numMes = parseInt(m, 10) - 1;

            return `${parseInt(d, 10)} ${meses[numMes] || ''}`;
        } catch {
            return str;
        }
    };

    const urlContinuarReserva = `/habitaciones/${room.slug || room.id}/reservar?check_in=${checkIn}&check_out=${checkOut}&huespedes=${huespedes}`;

    return (
        <>
            <Card className="sticky top-24 shadow-lg">
                <CardHeader className="flex flex-row items-center justify-between border-b border-border/70 pb-4">
                    <div>
                        <span className="text-xs font-semibold text-primary">
                            Tu estancia
                        </span>
                        <CardTitle className="mt-0.5 text-base font-bold">
                            {room.nombre}
                        </CardTitle>
                    </div>
                    <Badge variant="success">Disponible</Badge>
                </CardHeader>

                <CardContent className="space-y-5">
                    <div className="flex items-baseline justify-between">
                        <div className="flex items-baseline gap-1 tabular-nums">
                            <span className="text-3xl font-bold tracking-tight text-foreground">
                                {formatearMoneda(precioNoche, moneda)}
                            </span>
                            <span className="text-xs font-medium text-muted-foreground">
                                / noche
                            </span>
                        </div>
                        <span className="text-xs text-muted-foreground">
                            Impuestos incluidos
                        </span>
                    </div>

                    <form onSubmit={handleSubmit} className="space-y-4">
                        <div className="flex items-center gap-1 text-xs font-medium text-muted-foreground">
                            <CalendarDays className="size-3 text-primary" />
                            <span>
                                Las fechas se eligen en el siguiente paso
                            </span>
                        </div>

                        {(errors.check_in || errors.check_out) && (
                            <FieldError>
                                {errors.check_in?.message ||
                                    errors.check_out?.message}
                            </FieldError>
                        )}

                        {tieneConflictoDisponibilidad && (
                            <Alert variant="destructive">
                                <AlertCircle />
                                <AlertDescription>
                                    Fechas agotadas para esta categoría. Prueba
                                    otro rango.
                                </AlertDescription>
                            </Alert>
                        )}

                        <Field className="gap-1">
                            <FieldLabel
                                htmlFor="hab-huespedes"
                                className="flex items-center gap-1 text-xs font-medium text-muted-foreground"
                            >
                                <Users className="size-3 text-primary" />
                                <span>Huéspedes</span>
                            </FieldLabel>
                            <Controller
                                control={form.control}
                                name="huespedes"
                                render={({ field }) => (
                                    <Select
                                        value={field.value}
                                        onValueChange={field.onChange}
                                    >
                                        <SelectTrigger
                                            id="hab-huespedes"
                                            className="h-9 rounded-xl text-xs font-medium"
                                        >
                                            <SelectValue placeholder="Cantidad de huéspedes" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {Array.from({
                                                length: room.capacidad || 4,
                                            }).map((_, i) => (
                                                <SelectItem
                                                    key={i + 1}
                                                    value={String(i + 1)}
                                                >
                                                    {i + 1}{' '}
                                                    {i + 1 === 1
                                                        ? 'huésped'
                                                        : 'huéspedes'}
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                )}
                            />
                        </Field>

                        <Card className="bg-muted/30 shadow-none">
                            <CardContent className="space-y-2 p-4 text-xs">
                                <div className="flex justify-between text-muted-foreground">
                                    <span>
                                        {formatearMoneda(precioNoche, moneda)} ×{' '}
                                        {noches}{' '}
                                        {noches === 1 ? 'noche' : 'noches'}
                                    </span>
                                    <span className="font-semibold text-foreground tabular-nums">
                                        {formatearMoneda(totalEstimado, moneda)}
                                    </span>
                                </div>
                                <div className="flex justify-between text-muted-foreground">
                                    <span>Acceso a piscina y WiFi</span>
                                    <span className="font-semibold text-emerald-600 dark:text-emerald-400">
                                        Incluido
                                    </span>
                                </div>
                                <Separator />
                                <div className="flex items-baseline justify-between pt-1 text-sm font-bold text-foreground">
                                    <span>Total estimado</span>
                                    <span className="text-lg text-primary tabular-nums">
                                        {formatearMoneda(totalEstimado, moneda)}
                                    </span>
                                </div>
                            </CardContent>
                        </Card>

                        <div className="space-y-2 pt-1">
                            <Link
                                href={urlContinuarReserva}
                                aria-disabled={tieneConflictoDisponibilidad}
                                className={cn(
                                    buttonVariants({
                                        size: 'lg',
                                        className:
                                            'h-11 w-full rounded-xl text-xs font-semibold',
                                    }),
                                    tieneConflictoDisponibilidad &&
                                        'pointer-events-none opacity-50',
                                )}
                            >
                                <span>Continuar con la reserva</span>
                                <ArrowRight className="size-4" />
                            </Link>

                            <Button
                                type="submit"
                                variant="outline"
                                disabled={isSubmitting}
                                className="h-10 w-full rounded-xl text-xs font-semibold"
                            >
                                {isSubmitting ? (
                                    <>
                                        <Loader2 className="size-4 animate-spin" />
                                        <span>Conectando...</span>
                                    </>
                                ) : (
                                    <>
                                        <MessageCircle className="size-4 text-emerald-600 dark:text-emerald-400" />
                                        <span>Consultar al Concierge</span>
                                    </>
                                )}
                            </Button>
                        </div>

                        <div className="flex items-center justify-center gap-1.5 text-xs text-muted-foreground">
                            <ShieldCheck className="size-3.5 text-emerald-600 dark:text-emerald-400" />
                            <span>
                                Sin cargos sorpresa · Confirmación inmediata
                            </span>
                        </div>
                    </form>
                </CardContent>
            </Card>

            <div className="fixed right-0 bottom-[calc(4rem+env(safe-area-inset-bottom))] left-0 z-40 border-t border-border bg-card/95 px-4 py-3 shadow-2xl backdrop-blur-xl md:bottom-0 lg:hidden">
                <div className="container mx-auto flex items-center justify-between gap-3">
                    <div>
                        <div className="flex items-baseline gap-1 tabular-nums">
                            <span className="text-base font-bold text-foreground">
                                {formatearMoneda(totalEstimado, moneda)}
                            </span>
                            <span className="text-xs text-muted-foreground">
                                · {noches} {noches === 1 ? 'noche' : 'noches'}
                            </span>
                        </div>
                        <span className="text-[11px] text-muted-foreground">
                            {checkIn
                                ? `${formatearFechaDisplay(checkIn)} a ${formatearFechaDisplay(checkOut)}`
                                : 'Fechas flexibles'}
                        </span>
                    </div>

                    <Link
                        href={urlContinuarReserva}
                        aria-disabled={tieneConflictoDisponibilidad}
                        className={cn(
                            buttonVariants({
                                className:
                                    'h-10 rounded-xl px-5 text-xs font-semibold',
                            }),
                            tieneConflictoDisponibilidad &&
                                'pointer-events-none opacity-50',
                        )}
                    >
                        <span>Reservar</span>
                        <ArrowRight className="size-3.5" />
                    </Link>
                </div>
            </div>
        </>
    );
}
