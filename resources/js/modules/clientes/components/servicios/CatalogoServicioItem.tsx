import { Plus, Minus, Check, Loader2 } from 'lucide-react';
import { useState } from 'react';
import { Button } from '@/modules/shared/components/ui/button';
import { Textarea } from '@/modules/shared/components/ui/textarea';
import { useSolicitarServicioForm } from '../../hooks/useSolicitarServicioForm';
import type { CatalogoServicioItemData } from '../../types';

interface CatalogoServicioItemProps {
    servicio: CatalogoServicioItemData;
    reservaId: number;
}

export const CatalogoServicioItem = ({
    servicio,
    reservaId,
}: CatalogoServicioItemProps) => {
    const { form, setValue, watch, handleSubmit, isSubmitting, errors } =
        useSolicitarServicioForm({ reservaId, servicioIdInicial: servicio.id });
    const disponible = servicio.disponible !== false;
    const cantidad = watch('cantidad');
    const [mostrarNotas, setMostrarNotas] = useState(false);
    const incrementar = () => setValue('cantidad', Math.min(50, cantidad + 1));
    const decrementar = () => setValue('cantidad', Math.max(1, cantidad - 1));
    const handleSolicitar = () => {
        void handleSubmit();
    };

    return (
        <div className="flex flex-col justify-between overflow-hidden rounded-3xl border border-border/70 bg-card p-5 shadow-xs transition-all hover:border-primary/40 sm:p-6">
            <div className="space-y-4">
                {/* Cabecera del servicio */}
                <div className="flex items-start justify-between gap-3">
                    <div>
                        <span className="rounded-full bg-primary/10 px-2.5 py-0.5 text-[11px] font-bold text-primary">
                            {servicio.categoria}
                        </span>
                        <h2 className="mt-1.5 text-base font-bold text-foreground">
                            {servicio.nombre}
                        </h2>
                    </div>

                    <div className="text-right">
                        <span className="text-base font-black text-foreground">
                            {servicio.moneda_simbolo}
                            {servicio.precio.toFixed(2)}
                        </span>
                    </div>
                </div>

                {servicio.descripcion && (
                    <p className="line-clamp-2 text-sm leading-relaxed text-muted-foreground">
                        {servicio.descripcion}
                    </p>
                )}

                {/* Campo opcional de notas / horario */}
                {disponible &&
                    (mostrarNotas ? (
                        <div className="space-y-1.5 pt-1">
                            <Textarea
                                aria-label="Instrucciones especiales para el hotel"
                                placeholder="Instrucciones especiales o horario deseado..."
                                {...form.register('notas')}
                                className="min-h-[70px] resize-none rounded-xl text-xs"
                            />
                        </div>
                    ) : (
                        <Button
                            type="button"
                            variant="link"
                            size="sm"
                            onClick={() => setMostrarNotas(true)}
                            className="h-auto p-0 text-[11px] font-semibold text-primary hover:underline"
                        >
                            + Agregar instrucciones especiales
                        </Button>
                    ))}
            </div>

            {errors.root && (
                <p role="alert" className="text-sm text-destructive">
                    {errors.root.message}
                </p>
            )}
            {/* Selector de cantidad y botón */}
            {!disponible && (
                <p className="mt-4 text-sm font-medium text-muted-foreground">
                    Temporalmente no disponible
                </p>
            )}
            {disponible && (
                <div className="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-border/40 pt-5">
                    <div className="flex items-center rounded-xl border border-border/70 bg-secondary/40 p-1">
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon"
                            aria-label="Reducir cantidad"
                            onClick={decrementar}
                            disabled={cantidad <= 1 || isSubmitting}
                            className="size-11 rounded-lg"
                        >
                            <Minus className="size-3.5" />
                        </Button>
                        <span className="w-8 text-center text-xs font-bold text-foreground">
                            {cantidad}
                        </span>
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon"
                            aria-label="Aumentar cantidad"
                            onClick={incrementar}
                            disabled={cantidad >= 50 || isSubmitting}
                            className="size-7 rounded-lg"
                        >
                            <Plus className="size-3.5" />
                        </Button>
                    </div>

                    <Button
                        type="button"
                        size="sm"
                        onClick={handleSolicitar}
                        disabled={isSubmitting}
                        className="min-h-11 flex-1 gap-1.5 rounded-xl font-bold"
                    >
                        {isSubmitting ? (
                            <Loader2 className="size-3.5 animate-spin" />
                        ) : (
                            <Check className="size-3.5" />
                        )}
                        <span>
                            Solicitar ({servicio.moneda_simbolo}
                            {(servicio.precio * cantidad).toFixed(2)})
                        </span>
                    </Button>
                </div>
            )}
        </div>
    );
};
