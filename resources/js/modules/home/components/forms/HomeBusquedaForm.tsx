import { Search } from 'lucide-react';
import { Controller } from 'react-hook-form';
import { Button } from '@/modules/shared/components/ui/button';
import {
    Field,
    FieldError,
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
import type { HomeBusquedaFormValues } from '../../schemas/homeBusquedaSchema';

interface HomeBusquedaFormProps {
    categorias: CategoriaFiltro[];
    capacidades: number[];
    valoresIniciales?: HomeBusquedaFormValues;
    servicios?: { id: number | string; nombre: string }[];
}

export function HomeBusquedaForm({
    categorias,
    capacidades,
    valoresIniciales,
    servicios,
}: HomeBusquedaFormProps) {
    const { form, llegada, handleSubmit, isSubmitting } =
        useHomeBusquedaForm(valoresIniciales);
    const { errors } = form.formState;
    const limiteAdultos = Math.min(
        20,
        Math.max(2, ...capacidades, Number(valoresIniciales?.adultos) || 0),
    );
    const opcionesCapacidad = Array.from(
        { length: limiteAdultos },
        (_, indice) => indice + 1,
    );

    return (
        <section
            id="buscar-habitaciones"
            aria-labelledby="titulo-busqueda-home"
            className="site-container scroll-mt-36"
        >
            <div className="border-b border-border py-5 sm:py-6">
                <h2
                    id="titulo-busqueda-home"
                    className="mb-4 font-serif text-2xl text-foreground sm:text-3xl"
                >
                    Busca tu habitación
                </h2>
                <form
                    onSubmit={handleSubmit}
                    noValidate
                    className="grid grid-cols-2 items-start gap-3 sm:gap-4 lg:grid-cols-[1fr_1fr_.7fr_.7fr_1.25fr_auto]"
                >
                    <Field
                        className="min-w-0 gap-2"
                        data-invalid={!!errors.check_in}
                    >
                        <FieldLabel htmlFor="home-check-in">Llegada</FieldLabel>
                        <Input
                            id="home-check-in"
                            type="date"
                            aria-invalid={!!errors.check_in}
                            aria-describedby={
                                errors.check_in
                                    ? 'home-check-in-error'
                                    : undefined
                            }
                            className="h-11 min-w-0"
                            {...form.register('check_in')}
                        />
                        <FieldError
                            id="home-check-in-error"
                            errors={[errors.check_in]}
                        />
                    </Field>
                    <Field
                        className="min-w-0 gap-2"
                        data-invalid={!!errors.check_out}
                    >
                        <FieldLabel htmlFor="home-check-out">Salida</FieldLabel>
                        <Input
                            id="home-check-out"
                            type="date"
                            min={llegada || undefined}
                            aria-invalid={!!errors.check_out}
                            aria-describedby={
                                errors.check_out
                                    ? 'home-check-out-error'
                                    : undefined
                            }
                            className="h-11 min-w-0"
                            {...form.register('check_out')}
                        />
                        <FieldError
                            id="home-check-out-error"
                            errors={[errors.check_out]}
                        />
                    </Field>
                    <Field className="min-w-0 gap-2">
                        <FieldLabel htmlFor="home-adultos">Adultos</FieldLabel>
                        <Controller
                            name="adultos"
                            control={form.control}
                            render={({ field }) => (
                                <Select
                                    name={field.name}
                                    value={field.value}
                                    onValueChange={field.onChange}
                                >
                                    <SelectTrigger
                                        id="home-adultos"
                                        ref={field.ref}
                                        onBlur={field.onBlur}
                                        className="h-11 w-full"
                                    >
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        {opcionesCapacidad.map((cantidad) => (
                                            <SelectItem
                                                key={cantidad}
                                                value={String(cantidad)}
                                            >
                                                {cantidad}{' '}
                                                {cantidad === 1
                                                    ? 'adulto'
                                                    : 'adultos'}
                                            </SelectItem>
                                        ))}
                                    </SelectContent>
                                </Select>
                            )}
                        />
                    </Field>
                    <Field className="min-w-0 gap-2">
                        <FieldLabel htmlFor="home-ninos">Niños</FieldLabel>
                        <Controller
                            name="ninos"
                            control={form.control}
                            render={({ field }) => (
                                <Select
                                    value={field.value}
                                    onValueChange={field.onChange}
                                >
                                    <SelectTrigger
                                        id="home-ninos"
                                        ref={field.ref}
                                        onBlur={field.onBlur}
                                        className="h-11 w-full"
                                    >
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        {Array.from(
                                            {
                                                length:
                                                    Math.min(
                                                        20,
                                                        Math.max(
                                                            2,
                                                            ...capacidades,
                                                        ),
                                                    ) + 1,
                                            },
                                            (_, cantidad) => (
                                                <SelectItem
                                                    key={cantidad}
                                                    value={String(cantidad)}
                                                >
                                                    {cantidad}
                                                </SelectItem>
                                            ),
                                        )}
                                    </SelectContent>
                                </Select>
                            )}
                        />
                    </Field>
                    <Field className="min-w-0 gap-2">
                        <FieldLabel htmlFor="home-categoria">
                            Categoría
                        </FieldLabel>
                        <Controller
                            name="categoria"
                            control={form.control}
                            render={({ field }) => (
                                <Select
                                    name={field.name}
                                    value={field.value}
                                    onValueChange={field.onChange}
                                >
                                    <SelectTrigger
                                        id="home-categoria"
                                        ref={field.ref}
                                        onBlur={field.onBlur}
                                        className="h-11 w-full"
                                    >
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="todas">
                                            Todas
                                        </SelectItem>
                                        {categorias.map((categoria) => (
                                            <SelectItem
                                                key={categoria.id}
                                                value={categoria.nombre}
                                            >
                                                {categoria.nombre}
                                            </SelectItem>
                                        ))}
                                    </SelectContent>
                                </Select>
                            )}
                        />
                    </Field>
                    {servicios && (
                        <details className="order-last col-span-full border-t border-border pt-2">
                            <summary className="min-h-11 cursor-pointer py-2 text-sm font-semibold">
                                Precio, amenidades y orden
                            </summary>
                            <div className="grid grid-cols-2 gap-3 pb-2 lg:grid-cols-4">
                                <Field className="gap-2">
                                    <FieldLabel htmlFor="habitaciones-precio-min">
                                        Precio mínimo
                                    </FieldLabel>
                                    <Input
                                        id="habitaciones-precio-min"
                                        type="number"
                                        min={0}
                                        step="any"
                                        placeholder="Sin mínimo"
                                        {...form.register('precio_min')}
                                    />
                                </Field>
                                <Field className="gap-2">
                                    <FieldLabel htmlFor="habitaciones-precio-max">
                                        Precio máximo
                                    </FieldLabel>
                                    <Input
                                        id="habitaciones-precio-max"
                                        type="number"
                                        min={0}
                                        step="any"
                                        placeholder="Sin máximo"
                                        aria-invalid={!!errors.precio_max}
                                        {...form.register('precio_max')}
                                    />
                                    <FieldError errors={[errors.precio_max]} />
                                </Field>
                                <Field className="gap-2">
                                    <FieldLabel htmlFor="habitaciones-amenidad">
                                        Amenidad incluida
                                    </FieldLabel>
                                    <Controller
                                        control={form.control}
                                        name="amenidad"
                                        render={({ field }) => (
                                            <Select
                                                value={field.value ?? 'todas'}
                                                onValueChange={field.onChange}
                                            >
                                                <SelectTrigger
                                                    id="habitaciones-amenidad"
                                                    className="w-full"
                                                >
                                                    <SelectValue />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    <SelectItem value="todas">
                                                        Cualquiera
                                                    </SelectItem>
                                                    {servicios.map(
                                                        (servicio) => (
                                                            <SelectItem
                                                                key={
                                                                    servicio.id
                                                                }
                                                                value={String(
                                                                    servicio.id,
                                                                )}
                                                            >
                                                                {
                                                                    servicio.nombre
                                                                }
                                                            </SelectItem>
                                                        ),
                                                    )}
                                                </SelectContent>
                                            </Select>
                                        )}
                                    />
                                </Field>
                                <Field className="gap-2">
                                    <FieldLabel htmlFor="habitaciones-orden">
                                        Ordenar por
                                    </FieldLabel>
                                    <Controller
                                        control={form.control}
                                        name="orden"
                                        render={({ field }) => (
                                            <Select
                                                value={
                                                    field.value ?? 'recomendado'
                                                }
                                                onValueChange={field.onChange}
                                            >
                                                <SelectTrigger
                                                    id="habitaciones-orden"
                                                    className="w-full"
                                                >
                                                    <SelectValue />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    <SelectItem value="recomendado">
                                                        Recomendados
                                                    </SelectItem>
                                                    <SelectItem value="precio-asc">
                                                        Menor precio
                                                    </SelectItem>
                                                    <SelectItem value="precio-desc">
                                                        Mayor precio
                                                    </SelectItem>
                                                </SelectContent>
                                            </Select>
                                        )}
                                    />
                                </Field>
                                <Button
                                    type="submit"
                                    variant="outline"
                                    disabled={isSubmitting}
                                    className="col-span-full min-h-11 justify-self-start"
                                >
                                    Aplicar filtros
                                </Button>
                            </div>
                        </details>
                    )}
                    <Button
                        type="submit"
                        size="lg"
                        disabled={isSubmitting}
                        className="col-span-2 h-11 lg:col-span-1 lg:mt-7"
                    >
                        <Search aria-hidden="true" />
                        {isSubmitting ? 'Buscando…' : 'Buscar habitaciones'}
                    </Button>
                </form>
            </div>
        </section>
    );
}
