import { Link } from '@inertiajs/react';
import { Eye, EyeOff, Loader2 } from 'lucide-react';
import { useState } from 'react';
import { useAccesoCodigoForm } from '@/modules/clientes/hooks/useAccesoCodigoForm';
import { Button } from '@/modules/shared/components/ui/button';
import { Checkbox } from '@/modules/shared/components/ui/checkbox';
import {
    Field,
    FieldError,
    FieldLabel,
    FieldSeparator,
} from '@/modules/shared/components/ui/field';
import { Input } from '@/modules/shared/components/ui/input';
import {
    Tabs,
    TabsContent,
    TabsList,
    TabsTrigger,
} from '@/modules/shared/components/ui/tabs';
import { useLoginForm } from '../../hooks/useLoginForm';
import { GoogleButton } from '../GoogleButton';

export function LoginForm() {
    const [mostrarContrasena, setMostrarContrasena] = useState(false);
    const cuenta = useLoginForm();
    const reserva = useAccesoCodigoForm();

    return (
        <div className="space-y-5">
            <Tabs defaultValue="password">
                <TabsList
                    aria-label="Método de acceso"
                    className="grid h-auto w-full grid-cols-2 rounded-sm border border-border p-1"
                >
                    <TabsTrigger
                        value="password"
                        className="min-h-11 rounded-sm px-1 text-sm"
                    >
                        Cuenta
                    </TabsTrigger>
                    <TabsTrigger
                        value="codigo"
                        className="min-h-11 rounded-sm px-1 text-sm"
                    >
                        Código de reserva
                    </TabsTrigger>
                </TabsList>
                <TabsContent value="password">
                    <form
                        onSubmit={cuenta.handleSubmit}
                        noValidate
                        className="space-y-4"
                    >
                        <Field
                            data-invalid={!!cuenta.errors.email}
                            className="gap-2"
                        >
                            <FieldLabel htmlFor="email">
                                Correo electrónico
                            </FieldLabel>
                            <Input
                                id="email"
                                type="email"
                                autoComplete="email"
                                aria-invalid={!!cuenta.errors.email}
                                aria-describedby={
                                    cuenta.errors.email
                                        ? 'login-email-error'
                                        : undefined
                                }
                                className="h-11"
                                {...cuenta.register('email')}
                            />
                            <FieldError
                                id="login-email-error"
                                errors={[cuenta.errors.email]}
                            />
                        </Field>
                        <Field
                            data-invalid={!!cuenta.errors.password}
                            className="gap-2"
                        >
                            <FieldLabel htmlFor="password">
                                Contraseña
                            </FieldLabel>
                            <div className="relative">
                                <Input
                                    id="password"
                                    type={
                                        mostrarContrasena ? 'text' : 'password'
                                    }
                                    autoComplete="current-password"
                                    aria-invalid={!!cuenta.errors.password}
                                    aria-describedby={
                                        cuenta.errors.password
                                            ? 'login-password-error'
                                            : undefined
                                    }
                                    className="h-11 pr-12"
                                    {...cuenta.register('password')}
                                />
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="icon"
                                    onClick={() =>
                                        setMostrarContrasena(
                                            (visible) => !visible,
                                        )
                                    }
                                    aria-label={
                                        mostrarContrasena
                                            ? 'Ocultar contraseña'
                                            : 'Mostrar contraseña'
                                    }
                                    className="absolute inset-y-0 right-0 h-full w-11"
                                >
                                    {mostrarContrasena ? (
                                        <EyeOff aria-hidden="true" />
                                    ) : (
                                        <Eye aria-hidden="true" />
                                    )}
                                </Button>
                            </div>
                            <FieldError
                                id="login-password-error"
                                errors={[cuenta.errors.password]}
                            />
                        </Field>
                        <div className="flex items-center gap-2">
                            <Checkbox
                                id="remember"
                                checked={cuenta.watch('remember')}
                                onCheckedChange={(checked) =>
                                    cuenta.setValue(
                                        'remember',
                                        checked === true,
                                    )
                                }
                            />
                            <FieldLabel htmlFor="remember">
                                Recordar mi sesión
                            </FieldLabel>
                        </div>
                        <Button
                            type="submit"
                            size="lg"
                            disabled={cuenta.isSubmitting}
                            className="h-11 w-full rounded-sm"
                        >
                            {cuenta.isSubmitting && (
                                <Loader2
                                    className="animate-spin"
                                    aria-hidden="true"
                                />
                            )}
                            {cuenta.isSubmitting
                                ? 'Iniciando sesión…'
                                : 'Iniciar sesión'}
                        </Button>
                    </form>
                    <FieldError>
                        {cuenta.errors.root?.['envio']?.message ||
                            cuenta.errorServidor}
                    </FieldError>
                    <FieldSeparator className="my-5 [&>[data-slot=separator]]:h-px">
                        o
                    </FieldSeparator>
                    <GoogleButton variante="completo" />
                </TabsContent>
                <TabsContent value="codigo">
                    <p className="mb-4 text-sm leading-relaxed text-muted-foreground">
                        Encuentra el código en tu confirmación para consultar la
                        reserva.
                    </p>
                    <form
                        onSubmit={reserva.handleSubmit}
                        noValidate
                        className="space-y-4"
                    >
                        <Field
                            data-invalid={!!reserva.errors.codigo}
                            className="gap-2"
                        >
                            <FieldLabel htmlFor="codigo">
                                Código de confirmación
                            </FieldLabel>
                            <Input
                                id="codigo"
                                autoCapitalize="characters"
                                placeholder="Ej. RES-2026-ABCD"
                                aria-invalid={!!reserva.errors.codigo}
                                aria-describedby={
                                    reserva.errors.codigo
                                        ? 'login-code-error'
                                        : undefined
                                }
                                className="h-11 uppercase placeholder:normal-case"
                                {...reserva.register('codigo')}
                            />
                            <FieldError
                                id="login-code-error"
                                errors={[reserva.errors.codigo]}
                            />
                        </Field>
                        <Button
                            type="submit"
                            size="lg"
                            disabled={reserva.isSubmitting}
                            className="h-11 w-full rounded-sm"
                        >
                            {reserva.isSubmitting && (
                                <Loader2
                                    className="animate-spin"
                                    aria-hidden="true"
                                />
                            )}
                            {reserva.isSubmitting
                                ? 'Verificando reserva…'
                                : 'Acceder a mi reserva'}
                        </Button>
                    </form>
                </TabsContent>
            </Tabs>
            <p className="text-sm text-muted-foreground">
                ¿Aún no tienes cuenta?{' '}
                <Link
                    href="/auth/registro"
                    className="font-semibold text-primary underline underline-offset-4"
                >
                    Crea una cuenta
                </Link>
            </p>
        </div>
    );
}

export default LoginForm;
