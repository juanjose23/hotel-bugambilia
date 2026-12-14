import type { HTMLInputTypeAttribute } from 'react';
import type { Control, FieldErrors, UseFormRegister } from 'react-hook-form';
import { Controller } from 'react-hook-form';
import { ContactoCuenta } from '@/modules/shared/components/booking/ContactoCuenta';
import { Checkbox } from '@/modules/shared/components/ui/checkbox';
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
import { Textarea } from '@/modules/shared/components/ui/textarea';
import { useContactoReserva } from '@/modules/shared/hooks/useContactoReserva';
import type { EspacioReservaFormData } from '../../schemas/espacioReservaSchema';

const tiposEvento = [
    'Conferencia',
    'Boda',
    'Reunión Corporativa',
    'Celebración Social',
    'Taller / Seminario',
    'Otro',
];

interface CamposProps {
    prefijo: string;
    control: Control<EspacioReservaFormData>;
    registro: UseFormRegister<EspacioReservaFormData>;
    errores: FieldErrors<EspacioReservaFormData>;
}

type CampoTexto = Exclude<
    keyof EspacioReservaFormData,
    'requiere_catering' | 'notas'
>;

interface EntradaProps {
    prefijo: string;
    registro: UseFormRegister<EspacioReservaFormData>;
    errores: FieldErrors<EspacioReservaFormData>;
    nombre: CampoTexto;
    etiqueta: string;
    tipo?: HTMLInputTypeAttribute;
    min?: string | number;
    max?: number;
    autoComplete?: string;
}

function Entrada({
    prefijo,
    registro,
    errores,
    nombre,
    etiqueta,
    tipo = 'text',
    min,
    max,
    autoComplete,
}: EntradaProps) {
    const id = `${prefijo}-${nombre}`;
    const mensaje = errores[nombre]?.message;

    return (
        <Field data-invalid={Boolean(mensaje)}>
            <FieldLabel htmlFor={id}>{etiqueta}</FieldLabel>
            <Input
                id={id}
                type={tipo}
                min={min}
                max={max}
                autoComplete={autoComplete}
                aria-invalid={Boolean(mensaje)}
                aria-describedby={mensaje ? `${id}-error` : undefined}
                {...registro(nombre)}
            />
            {mensaje && <FieldError id={`${id}-error`}>{mensaje}</FieldError>}
        </Field>
    );
}

interface CamposFechaProps extends CamposProps {
    fechaMinima: string;
    capacidad?: number;
    tipoLibre?: boolean;
}

export function EspacioCamposFecha({
    fechaMinima,
    capacidad,
    tipoLibre,
    ...campos
}: CamposFechaProps) {
    const id = `${campos.prefijo}-tipo-evento`;
    const mensaje = campos.errores.tipo_evento?.message;

    return (
        <div className="grid gap-4 sm:grid-cols-2">
            {tipoLibre ? (
                <Entrada
                    prefijo={campos.prefijo}
                    registro={campos.registro}
                    errores={campos.errores}
                    nombre="tipo_evento"
                    etiqueta="Tipo de evento"
                />
            ) : (
                <Field data-invalid={Boolean(mensaje)}>
                    <FieldLabel htmlFor={id}>Tipo de evento</FieldLabel>
                    <Controller
                        control={campos.control}
                        name="tipo_evento"
                        render={({ field }) => (
                            <Select
                                value={field.value}
                                onValueChange={field.onChange}
                            >
                                <SelectTrigger
                                    id={id}
                                    aria-invalid={Boolean(mensaje)}
                                    className="h-10 rounded-lg text-sm font-normal"
                                >
                                    <SelectValue placeholder="Selecciona tipo" />
                                </SelectTrigger>
                                <SelectContent>
                                    {tiposEvento.map((tipo) => (
                                        <SelectItem key={tipo} value={tipo}>
                                            {tipo}
                                        </SelectItem>
                                    ))}
                                </SelectContent>
                            </Select>
                        )}
                    />
                    {mensaje && (
                        <FieldError id={`${id}-error`}>{mensaje}</FieldError>
                    )}
                </Field>
            )}
            <Entrada
                prefijo={campos.prefijo}
                registro={campos.registro}
                errores={campos.errores}
                nombre="fecha"
                etiqueta="Fecha"
                tipo="date"
                min={fechaMinima}
            />
            <Entrada
                prefijo={campos.prefijo}
                registro={campos.registro}
                errores={campos.errores}
                nombre="hora_inicio"
                etiqueta="Hora de inicio"
                tipo="time"
            />
            <Entrada
                prefijo={campos.prefijo}
                registro={campos.registro}
                errores={campos.errores}
                nombre="hora_fin"
                etiqueta="Hora de fin"
                tipo="time"
            />
            <Entrada
                prefijo={campos.prefijo}
                registro={campos.registro}
                errores={campos.errores}
                nombre="asistentes"
                etiqueta="Adultos"
                tipo="number"
                min={1}
                max={capacidad || undefined}
            />
            <Entrada
                prefijo={campos.prefijo}
                registro={campos.registro}
                errores={campos.errores}
                nombre="ninos"
                etiqueta="Niños"
                tipo="number"
                min={0}
                max={20}
            />
        </div>
    );
}

export function EspacioCamposMontaje({
    prefijo,
    control,
    registro,
    errores,
}: CamposProps) {
    const id = `${prefijo}-notas`;
    const checkId = `${prefijo}-catering`;

    return (
        <div className="space-y-4">
            <Field orientation="horizontal" className="gap-2.5">
                <Controller
                    control={control}
                    name="requiere_catering"
                    render={({ field }) => (
                        <Checkbox
                            id={checkId}
                            checked={Boolean(field.value)}
                            onCheckedChange={(checked) =>
                                field.onChange(Boolean(checked))
                            }
                        />
                    )}
                />
                <FieldLabel htmlFor={checkId} className="cursor-pointer">
                    Solicitar servicio de alimentos
                </FieldLabel>
            </Field>
            <Field data-invalid={Boolean(errores.notas)}>
                <FieldLabel htmlFor={id}>Montaje y requerimientos</FieldLabel>
                <Textarea
                    id={id}
                    maxLength={500}
                    aria-invalid={Boolean(errores.notas)}
                    aria-describedby={errores.notas ? `${id}-error` : undefined}
                    {...registro('notas')}
                />
                {errores.notas?.message && (
                    <FieldError id={`${id}-error`}>
                        {errores.notas.message}
                    </FieldError>
                )}
            </Field>
        </div>
    );
}

export function EspacioCamposContacto({
    prefijo,
    registro,
    errores,
}: Omit<CamposProps, 'control'>) {
    const contacto = useContactoReserva();

    return (
        <div className="grid gap-4 sm:grid-cols-2">
            {contacto && (
                <div className="sm:col-span-2">
                    <ContactoCuenta contacto={contacto} />
                </div>
            )}
            {!contacto?.nombre && (
                <Entrada
                    prefijo={prefijo}
                    registro={registro}
                    errores={errores}
                    nombre="nombre"
                    etiqueta="Nombre o empresa"
                    autoComplete="name"
                />
            )}
            {!contacto?.correo && (
                <Entrada
                    prefijo={prefijo}
                    registro={registro}
                    errores={errores}
                    nombre="email"
                    etiqueta="Correo electrónico"
                    tipo="email"
                    autoComplete="email"
                />
            )}
            {
                <Entrada
                    prefijo={prefijo}
                    registro={registro}
                    errores={errores}
                    nombre="telefono"
                    etiqueta="Teléfono"
                    tipo="tel"
                    autoComplete="tel"
                />
            }
        </div>
    );
}
