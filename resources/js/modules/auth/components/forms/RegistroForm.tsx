import { Link } from '@inertiajs/react';
import { Building2, Eye, EyeOff, Loader2, UserRound } from 'lucide-react';
import { useState } from 'react';
import { Button } from '@/modules/shared/components/ui/button';
import {
    FieldError,
    FieldLegend,
    FieldSeparator,
    FieldSet,
} from '@/modules/shared/components/ui/field';
import { useRegistroForm } from '../../hooks/useRegistroForm';
import { CampoCuenta } from '../CampoCuenta';
import { GoogleButton } from '../GoogleButton';

export function RegistroForm() {
    const [mostrarContrasena, setMostrarContrasena] = useState(false);
    const {
        register,
        handleSubmit,
        setValue,
        clearErrors,
        tipoPersona,

        errors,
        errorServidor,
        isSubmitting,
    } = useRegistroForm();
    const esEmpresa = tipoPersona === 'juridica';
    const tipoContrasena = mostrarContrasena ? 'text' : 'password';

    return (
        <div className="space-y-5">
            <form onSubmit={handleSubmit} noValidate className="space-y-5">
                <FieldSet className="gap-2">
                    <FieldLegend variant="label">Tipo de cuenta</FieldLegend>
                    <div className="grid grid-cols-2 gap-2">
                        <Button
                            type="button"
                            variant="outline"
                            aria-pressed={!esEmpresa}
                            onClick={() => {
                                setValue('tipo_persona', 'natural');
                                clearErrors(['razon_social', 'phone']);
                            }}
                            className="min-h-11 aria-pressed:border-primary! aria-pressed:bg-accent! aria-pressed:text-accent-foreground"
                        >
                            <UserRound aria-hidden="true" /> Personal
                        </Button>
                        <Button
                            type="button"
                            variant="outline"
                            aria-pressed={esEmpresa}
                            onClick={() => {
                                setValue('tipo_persona', 'juridica');
                                clearErrors([
                                    'primer_nombre',
                                    'primer_apellido',
                                ]);
                            }}
                            className="min-h-11 aria-pressed:border-primary! aria-pressed:bg-accent! aria-pressed:text-accent-foreground"
                        >
                            <Building2 aria-hidden="true" /> Empresa
                        </Button>
                    </div>
                </FieldSet>

                {esEmpresa ? (
                    <CampoCuenta
                        id="razon_social"
                        etiqueta="Razón social"
                        autoComplete="organization"
                        maxLength={100}
                        className="h-11"
                        error={errors.razon_social?.message}
                        {...register('razon_social')}
                    />
                ) : (
                    <div className="grid gap-4 min-[360px]:grid-cols-2">
                        <CampoCuenta
                            id="primer_nombre"
                            etiqueta="Nombre"
                            autoComplete="given-name"
                            maxLength={100}
                            className="h-11"
                            error={errors.primer_nombre?.message}
                            {...register('primer_nombre')}
                        />
                        <CampoCuenta
                            id="primer_apellido"
                            etiqueta="Apellido"
                            autoComplete="family-name"
                            maxLength={100}
                            className="h-11"
                            error={errors.primer_apellido?.message}
                            {...register('primer_apellido')}
                        />
                    </div>
                )}

                <div className="grid gap-4 sm:grid-cols-2">
                    <CampoCuenta
                        id="email"
                        etiqueta="Correo electrónico"
                        type="email"
                        autoComplete="email"
                        maxLength={255}
                        className="h-11"
                        error={errors.email?.message}
                        {...register('email')}
                    />
                    <CampoCuenta
                        id="phone"
                        etiqueta={
                            esEmpresa
                                ? 'Teléfono de la empresa'
                                : 'Teléfono (opcional)'
                        }
                        type="tel"
                        autoComplete="tel"
                        maxLength={20}
                        className="h-11"
                        error={errors.phone?.message}
                        {...register('phone')}
                    />
                </div>

                <div className="grid gap-4 sm:grid-cols-2">
                    <CampoCuenta
                        id="password"
                        etiqueta="Contraseña"
                        type={tipoContrasena}
                        autoComplete="new-password"
                        className="h-11 pr-12"
                        ayuda="Al menos 8 caracteres."
                        error={errors.password?.message}
                        {...register('password')}
                        accion={
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon"
                                className="absolute inset-y-0 right-0 h-full w-11"
                                aria-label={
                                    mostrarContrasena
                                        ? 'Ocultar contraseñas'
                                        : 'Mostrar contraseñas'
                                }
                                onClick={() =>
                                    setMostrarContrasena((visible) => !visible)
                                }
                            >
                                {mostrarContrasena ? (
                                    <EyeOff aria-hidden="true" />
                                ) : (
                                    <Eye aria-hidden="true" />
                                )}
                            </Button>
                        }
                    />
                    <CampoCuenta
                        id="password_confirmation"
                        etiqueta="Confirmar contraseña"
                        type={tipoContrasena}
                        autoComplete="new-password"
                        className="h-11"
                        error={errors.password_confirmation?.message}
                        {...register('password_confirmation')}
                    />
                </div>

                <FieldError>
                    {errors.root?.['envio']?.message || errorServidor}
                </FieldError>
                <Button
                    type="submit"
                    size="lg"
                    disabled={isSubmitting}
                    className="min-h-11 w-full rounded-sm"
                >
                    {isSubmitting && (
                        <Loader2 className="animate-spin" aria-hidden="true" />
                    )}
                    {isSubmitting ? 'Creando cuenta…' : 'Crear cuenta'}
                </Button>
            </form>
            <FieldSeparator className="[&>[data-slot=separator]]:h-px">
                o
            </FieldSeparator>
            <GoogleButton variante="completo" />
            <p className="text-sm text-muted-foreground">
                ¿Ya tienes cuenta?{' '}
                <Link
                    href="/auth/login"
                    className="inline-flex min-h-11 items-center font-semibold text-primary underline underline-offset-4"
                >
                    Inicia sesión
                </Link>
            </p>
        </div>
    );
}

export default RegistroForm;
