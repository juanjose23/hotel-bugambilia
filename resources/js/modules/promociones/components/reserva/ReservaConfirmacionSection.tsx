import { Loader2 } from 'lucide-react';
import type { ReactNode } from 'react';
import type { FieldErrors, UseFormReturn } from 'react-hook-form';
import { Button } from '@/modules/shared/components/ui/button';
import { FieldError } from '@/modules/shared/components/ui/field';
import {
    RadioGroup,
    RadioGroupItem,
} from '@/modules/shared/components/ui/radio-group';
import type { ReservarPromocionValues } from '../../schemas/reservarPromocionSchema';

interface ReservaConfirmacionSectionProps {
    form: UseFormReturn<ReservarPromocionValues>;
    tarjetaDisponible: boolean;
    clientePuedeSinPago: boolean;
    porcentajeAnticipo: number;
    selectorAnticipo?: ReactNode;
    politicasPago: Array<{ titulo: string; descripcion: string }>;
    errors: FieldErrors<ReservarPromocionValues>;
    isSubmitting: boolean;
    totalNeto: number;
    moneda: string;
    handleCambioModalidad: (val: string) => void;
}

export function ReservaConfirmacionSection({
    form,
    tarjetaDisponible,
    clientePuedeSinPago,
    porcentajeAnticipo,
    selectorAnticipo,
    politicasPago,
    errors,
    isSubmitting,
    totalNeto,
    moneda,
    handleCambioModalidad,
}: ReservaConfirmacionSectionProps) {
    const { getValues } = form;
    const valorSeleccionado =
        getValues('canal_pago_reserva') === 'sin_pago'
            ? 'sin_pago'
            : getValues('tipo_pago_reserva') === 'abono_50'
              ? 'abono_50'
              : 'pago_completo';

    const montoAnticipo = Number(
        ((totalNeto * porcentajeAnticipo) / 100).toFixed(2),
    );
    const montoRestante = Math.max(
        0,
        Number((totalNeto - montoAnticipo).toFixed(2)),
    );

    return (
        <section
            aria-labelledby="promocion-confirmar"
            className="space-y-4 border-t border-border pt-6"
        >
            <h2
                id="promocion-confirmar"
                className="font-serif text-2xl font-semibold text-foreground"
            >
                Pago y confirmación
            </h2>
            <p className="mt-0.5 text-xs text-muted-foreground">
                Elige tu modalidad según tu perfil y beneficios disponibles.
            </p>

            {politicasPago.length > 0 && (
                <div className="space-y-2 rounded-2xl border border-border bg-background p-4">
                    <div className="flex items-center gap-2 text-xs font-black text-foreground">
                        <span className="font-bold">
                            Políticas aplicadas a tu cuenta:
                        </span>
                    </div>
                    <div className="space-y-1.5">
                        {politicasPago.map((pol, idx) => (
                            <div
                                key={idx}
                                className="text-xs text-muted-foreground"
                            >
                                <span className="font-bold text-foreground">
                                    {pol.titulo}:
                                </span>{' '}
                                {pol.descripcion}
                            </div>
                        ))}
                    </div>
                </div>
            )}

            <RadioGroup
                value={valorSeleccionado}
                onValueChange={handleCambioModalidad}
                className="space-y-3"
            >
                <div className="text-xs font-bold text-foreground">
                    Selecciona la modalidad de pago para confirmar:
                </div>

                {tarjetaDisponible && (
                    <label
                        htmlFor="radio-pago-completo"
                        className={`flex cursor-pointer items-center justify-between rounded-2xl border p-4 transition-all ${
                            valorSeleccionado === 'pago_completo'
                                ? 'border-primary bg-primary/5 shadow-sm'
                                : 'border-border bg-background hover:border-primary/40'
                        }`}
                    >
                        <div className="flex items-center gap-3">
                            <RadioGroupItem
                                id="radio-pago-completo"
                                value="pago_completo"
                            />
                            <div>
                                <div className="flex items-center gap-2">
                                    <div className="text-xs font-black text-foreground">
                                        Pagar 100% de la Promoción (Pago
                                        Completo)
                                    </div>
                                    <span className="rounded-full bg-emerald-500/10 px-2 py-0.5 text-[9px] font-black text-emerald-700 dark:text-emerald-400">
                                        Liquidación Total
                                    </span>
                                </div>
                                <div className="text-[11px] text-muted-foreground">
                                    Confirmación inmediata y promoción 100%
                                    saldada.
                                </div>
                            </div>
                        </div>
                        <div className="text-right">
                            <div className="text-xs font-black text-foreground">
                                {moneda}
                                {totalNeto.toFixed(2)}
                            </div>
                            <div className="text-[10px] text-muted-foreground">
                                hoy
                            </div>
                        </div>
                    </label>
                )}

                {tarjetaDisponible &&
                    (porcentajeAnticipo > 0 ||
                        valorSeleccionado === 'abono_50') && (
                        <label
                            htmlFor="radio-abono-50"
                            className={`flex cursor-pointer items-center justify-between rounded-2xl border p-4 transition-all ${
                                valorSeleccionado === 'abono_50'
                                    ? 'border-primary bg-primary/5 shadow-sm'
                                    : 'border-border bg-background hover:border-primary/40'
                            }`}
                        >
                            <div className="flex items-center gap-3">
                                <RadioGroupItem
                                    id="radio-abono-50"
                                    value="abono_50"
                                />
                                <div>
                                    <div className="flex items-center gap-2">
                                        <div className="text-xs font-black text-foreground">
                                            Pagar Anticipo del{' '}
                                            {porcentajeAnticipo}% (Garantía de
                                            Reserva)
                                        </div>
                                        <span className="rounded-full bg-primary/10 px-2 py-0.5 text-[9px] font-black text-primary">
                                            Garantía de Reserva
                                        </span>
                                    </div>
                                    <div className="text-[11px] text-muted-foreground">
                                        Asegura tu promoción pagando {moneda}
                                        {montoAnticipo.toFixed(2)} hoy y el
                                        resto ({moneda}
                                        {montoRestante.toFixed(2)}) al momento
                                        del check-in.
                                    </div>
                                </div>
                            </div>
                            <div className="text-right">
                                <div className="text-xs font-black text-foreground">
                                    {moneda}
                                    {montoAnticipo.toFixed(2)}
                                </div>
                                <div className="text-[10px] text-muted-foreground">
                                    hoy
                                </div>
                            </div>
                        </label>
                    )}

                {clientePuedeSinPago && (
                    <label
                        htmlFor="radio-sin-pago"
                        className={`flex cursor-pointer items-center justify-between rounded-2xl border p-4 transition-all ${
                            valorSeleccionado === 'sin_pago'
                                ? 'border-primary bg-primary/5 shadow-sm'
                                : 'border-border bg-background hover:border-primary/40'
                        }`}
                    >
                        <div className="flex items-center gap-3">
                            <RadioGroupItem
                                id="radio-sin-pago"
                                value="sin_pago"
                            />
                            <div>
                                <div className="flex items-center gap-2">
                                    <div className="text-xs font-black text-foreground">
                                        Reservar y coordinar el pago con el
                                        hotel
                                    </div>
                                    <span className="rounded-full bg-amber-500/10 px-2 py-0.5 text-[9px] font-black text-amber-700 dark:text-amber-300">
                                        Sin Pago en Línea
                                    </span>
                                </div>
                                <div className="text-[11px] text-muted-foreground">
                                    La reserva quedará pendiente y el hotel se
                                    comunicará para coordinar el pago.
                                </div>
                            </div>
                        </div>
                        <span className="text-xs font-bold text-muted-foreground">
                            {moneda}0.00 hoy
                        </span>
                    </label>
                )}
            </RadioGroup>

            {selectorAnticipo}

            <FieldError>{errors.tipo_pago_reserva?.message}</FieldError>

            {errors.root && (
                <p
                    role="alert"
                    className="rounded-xl bg-destructive/10 p-3 text-sm text-destructive"
                >
                    {errors.root.message}
                </p>
            )}

            <Button
                type="submit"
                size="lg"
                disabled={isSubmitting}
                className="hidden min-h-12 w-full rounded-xl lg:inline-flex"
            >
                {isSubmitting && <Loader2 className="size-4 animate-spin" />}
                <span>
                    {isSubmitting
                        ? 'Comprobando disponibilidad…'
                        : 'Confirmar disponibilidad y reservar'}
                </span>
            </Button>
            <p className="text-center text-xs leading-relaxed text-muted-foreground">
                Verás el seguimiento de la reserva al completar este paso.
            </p>
        </section>
    );
}
