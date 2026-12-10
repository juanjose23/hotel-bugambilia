import { Search } from 'lucide-react';
import { Controller } from 'react-hook-form';
import { Button } from '@/modules/shared/components/ui/button';
import { Card, CardContent } from '@/modules/shared/components/ui/card';
import {
    Field,
    FieldLabel,
} from '@/modules/shared/components/ui/field';
import { Input } from '@/modules/shared/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/modules/shared/components/ui/select';
import type { CategoriaFiltro } from '@/modules/shared/types';
import { useHomeBusquedaForm } from '../../hooks/useHomeBusquedaForm';

interface HomeBusquedaFormProps {
    categorias: CategoriaFiltro[];
    capacidades: number[];
}

export function HomeBusquedaForm({
    categorias,
    capacidades,
}: HomeBusquedaFormProps) {
    const { form, llegada, handleSubmit, isSubmitting } =
        useHomeBusquedaForm();

    const opcionesCapacidad = [...new Set([1, 2, ...capacidades])].sort(
        (a, b) => a - b,
    );

    return (
        <Card className="relative mx-auto mt-4 max-w-5xl rounded-2xl shadow-sm md:-mt-8">
            <CardContent className="p-3 sm:p-4">
                <form
                    action="/habitaciones"
                    method="get"
                    onSubmit={handleSubmit}
                    aria-label="Consultar disponibilidad"
                    className="grid grid-cols-2 gap-3 lg:grid-cols-[repeat(4,minmax(0,1fr))_auto] lg:items-end"
                >
                    <Field className="gap-1">
                        <FieldLabel
                            htmlFor="home-check-in"
                            className="text-xs font-semibold text-muted-foreground"
                        >
                            Llegada
                        </FieldLabel>
                        <Input
                            id="home-check-in"
                            type="date"
                            className="h-10 rounded-xl"
                            {...form.register('check_in')}
                        />
                    </Field>

                    <Field className="gap-1">
                        <FieldLabel
                            htmlFor="home-check-out"
                            className="text-xs font-semibold text-muted-foreground"
                        >
                            Salida
                        </FieldLabel>
                        <Input
                            id="home-check-out"
                            type="date"
                            min={llegada || undefined}
                            className="h-10 rounded-xl"
                            {...form.register('check_out')}
                        />
                    </Field>

                    <Field className="gap-1">
                        <FieldLabel
                            htmlFor="home-categoria"
                            className="text-xs font-semibold text-muted-foreground"
                        >
                            Habitación
                        </FieldLabel>
                        <Controller
                            control={form.control}
                            name="categoria"
                            render={({ field }) => (
                                <Select
                                    value={field.value || 'todas'}
                                    onValueChange={field.onChange}
                                >
                                    <SelectTrigger
                                        id="home-categoria"
                                        className="h-10 rounded-xl text-xs font-medium"
                                    >
                                        <SelectValue placeholder="Todas" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="todas">
                                            Todas
                                        </SelectItem>
                                        {categorias.map((categoria) => (
                                            <SelectItem
                                                key={categoria.id}
                                                value={
                                                    categoria.slug ||
                                                    categoria.nombre
                                                }
                                            >
                                                {categoria.nombre}
                                            </SelectItem>
                                        ))}
                                    </SelectContent>
                                </Select>
                            )}
                        />
                    </Field>

                    <Field className="gap-1">
                        <FieldLabel
                            htmlFor="home-personas"
                            className="text-xs font-semibold text-muted-foreground"
                        >
                            Huéspedes
                        </FieldLabel>
                        <Controller
                            control={form.control}
                            name="personas"
                            render={({ field }) => (
                                <Select
                                    value={field.value}
                                    onValueChange={field.onChange}
                                >
                                    <SelectTrigger
                                        id="home-personas"
                                        className="h-10 rounded-xl text-xs font-medium"
                                    >
                                        <SelectValue placeholder="2 huéspedes" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        {opcionesCapacidad.map((cantidad) => (
                                            <SelectItem
                                                key={cantidad}
                                                value={String(cantidad)}
                                            >
                                                {cantidad}{' '}
                                                {cantidad === 1
                                                    ? 'huésped'
                                                    : 'huéspedes'}
                                            </SelectItem>
                                        ))}
                                    </SelectContent>
                                </Select>
                            )}
                        />
                    </Field>

                    <Button
                        type="submit"
                        disabled={isSubmitting}
                        className="col-span-2 h-10 rounded-xl px-5 font-semibold lg:col-span-1"
                    >
                        <Search className="size-4" aria-hidden="true" />
                        <span>
                            {isSubmitting ? 'Buscando…' : 'Ver disponibilidad'}
                        </span>
                    </Button>
                </form>
            </CardContent>
        </Card>
    );
}
