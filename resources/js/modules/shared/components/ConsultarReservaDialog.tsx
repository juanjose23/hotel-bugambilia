import { Search } from 'lucide-react';
import { useState } from 'react';
import { useAccesoCodigoForm } from '@/modules/clientes/hooks/useAccesoCodigoForm';
import { Button } from '@/modules/shared/components/ui/button';
import {
    Field,
    FieldError,
    FieldGroup,
    FieldLabel,
} from '@/modules/shared/components/ui/field';
import { Input } from '@/modules/shared/components/ui/input';
import {
    Sheet,
    SheetContent,
    SheetHeader,
    SheetTitle,
    SheetDescription,
} from '@/modules/shared/components/ui/sheet';

export const ConsultarReservaDialog = () => {
    const [abierto, setAbierto] = useState(false);

    const { form, handleSubmit, isSubmitting, errors } = useAccesoCodigoForm({
        onSuccessCallback: () => setAbierto(false),
    });

    return (
        <>
            <Button
                type="button"
                variant="ghost"
                size="sm"
                onClick={() => setAbierto(true)}
                aria-label="Consultar mi reserva"
                className="min-h-11 min-w-11 shrink-0 items-center gap-1.5 rounded-full px-2 text-sm text-muted-foreground hover:text-foreground sm:px-3"
            >
                <Search className="size-4" aria-hidden="true" />
                <span className="hidden sm:inline">Mi reserva</span>
            </Button>

            <Sheet open={abierto} onOpenChange={setAbierto}>
                <SheetContent
                    side="bottom"
                    className="mx-auto max-w-sm rounded-t-2xl p-6"
                >
                    <SheetHeader className="p-0 pb-4">
                        <SheetTitle className="text-sm font-black">
                            Consultar mi Reserva
                        </SheetTitle>
                        <SheetDescription className="text-xs text-muted-foreground">
                            Ingresa tu código de confirmación para ver el estado
                            de tu reserva.
                        </SheetDescription>
                    </SheetHeader>
                    <form onSubmit={handleSubmit} className="space-y-4">
                        <FieldGroup>
                            <Field>
                                <FieldLabel htmlFor="codigo-consulta-reserva">
                                    Código de reserva
                                </FieldLabel>
                                <Input
                                    id="codigo-consulta-reserva"
                                    {...form.register('codigo')}
                                    placeholder="Ej: RES-2024-001"
                                    className="font-mono uppercase"
                                    autoFocus
                                />
                                {errors.codigo && (
                                    <FieldError>
                                        {errors.codigo.message}
                                    </FieldError>
                                )}
                            </Field>
                        </FieldGroup>
                        <Button
                            type="submit"
                            className="w-full rounded-xl text-xs font-bold"
                            disabled={isSubmitting}
                        >
                            {isSubmitting ? 'Buscando...' : 'Ver mi Reserva'}
                        </Button>
                    </form>
                </SheetContent>
            </Sheet>
        </>
    );
};

export default ConsultarReservaDialog;
