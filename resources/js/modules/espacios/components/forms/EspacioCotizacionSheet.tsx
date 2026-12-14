import { CheckCircle2 } from 'lucide-react';
import { Alert, AlertDescription } from '@/modules/shared/components/ui/alert';
import { Button, buttonVariants } from '@/modules/shared/components/ui/button';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetHeader,
    SheetTitle,
} from '@/modules/shared/components/ui/sheet';
import { useEspacioReservaForm } from '../../hooks/useEspacioReservaForm';
import type { EspacioItem } from '../../types';
import {
    EspacioCamposContacto,
    EspacioCamposFecha,
    EspacioCamposMontaje,
} from './EspacioCamposEvento';

interface PropsEspacioCotizacionSheet {
    abierto: boolean;
    alCerrar: () => void;
    espacio: EspacioItem;
    fechaMinima: string;
    whatsappEventos?: string | null;
}

export const EspacioCotizacionSheet = ({
    abierto,
    alCerrar,
    espacio,
    fechaMinima,
    whatsappEventos,
}: PropsEspacioCotizacionSheet) => {
    const {
        control,
        register,
        manejarSubmit,
        reset,
        errors,
        isSubmitting,
        enlaceWhatsApp,
    } = useEspacioReservaForm({ space: espacio, fechaMinima, whatsappEventos });

    const handleCerrar = () => {
        reset();
        alCerrar();
    };

    const campos = {
        prefijo: 'cotizacion',
        control,
        registro: register,
        errores: errors,
    };

    return (
        <Sheet open={abierto} onOpenChange={handleCerrar}>
            <SheetContent
                side="right"
                className="w-full overflow-y-auto font-sans sm:max-w-md"
            >
                <SheetHeader>
                    <SheetTitle className="text-lg font-bold text-foreground">
                        Cotizar evento o espacio
                    </SheetTitle>
                    <SheetDescription className="text-xs text-muted-foreground">
                        Planifica tu evento en{' '}
                        <strong className="text-foreground">
                            {espacio.nombre}
                        </strong>
                        .
                    </SheetDescription>
                </SheetHeader>

                {enlaceWhatsApp ? (
                    <div className="flex flex-col items-center justify-center py-12 text-center">
                        <CheckCircle2 className="size-12 text-emerald-500" />
                        <h4 className="mt-3 text-base font-bold text-foreground">
                            Continúa en WhatsApp
                        </h4>
                        <p className="mt-1 text-xs text-muted-foreground">
                            Revisa y envía el mensaje de cotización en WhatsApp.
                        </p>
                        <a
                            href={enlaceWhatsApp}
                            target="_blank"
                            rel="noopener noreferrer"
                            className={buttonVariants({
                                variant: 'link',
                                className: 'mt-4',
                            })}
                        >
                            Abrir WhatsApp
                        </a>
                        <Button
                            type="button"
                            onClick={handleCerrar}
                            className="mt-4 rounded-full px-6 text-xs font-semibold"
                        >
                            Listo
                        </Button>
                    </div>
                ) : (
                    <form
                        noValidate
                        onSubmit={manejarSubmit}
                        className="mt-6 flex flex-col gap-4"
                    >
                        {errors.root?.message && (
                            <Alert variant="destructive">
                                <AlertDescription>
                                    {errors.root.message}
                                </AlertDescription>
                            </Alert>
                        )}
                        <EspacioCamposFecha
                            {...campos}
                            fechaMinima={fechaMinima}
                            capacidad={espacio.capacidad}
                            tipoLibre
                        />
                        <EspacioCamposMontaje {...campos} />
                        <EspacioCamposContacto
                            prefijo="cotizacion"
                            registro={register}
                            errores={errors}
                        />
                        <Button type="submit" disabled={isSubmitting}>
                            {isSubmitting
                                ? 'Preparando solicitud…'
                                : 'Solicitar cotización'}
                        </Button>
                    </form>
                )}
            </SheetContent>
        </Sheet>
    );
};

export default EspacioCotizacionSheet;
