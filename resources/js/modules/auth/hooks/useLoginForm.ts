import { zodResolver } from '@hookform/resolvers/zod';
import { router, usePage } from '@inertiajs/react';
import { useForm } from 'react-hook-form';
import type { LoginFormValues } from '../schemas/loginSchema';
import { loginSchema } from '../schemas/loginSchema';

export function useLoginForm() {
    const { flash } = usePage().props;
    const form = useForm<LoginFormValues>({
        resolver: zodResolver(loginSchema),
        defaultValues: { email: '', password: '', remember: false },
    });
    const {
        register,
        handleSubmit,
        setError,
        setValue,
        clearErrors,
        watch,
        formState: { errors, isSubmitting },
    } = form;

    const onSubmit = (data: LoginFormValues) => {
        clearErrors('root');

        return new Promise<void>((resolve) => {
            router.post('/auth/login', data, {
                onError: (errores) => {
                    if (errores['email']) {
                        setError('email', { message: errores['email'] });
                    }

                    if (errores['password']) {
                        setError('password', { message: errores['password'] });
                    }

                    if (errores['mensaje'] || errores['error']) {
                        setError('root.envio', {
                            message: errores['mensaje'] || errores['error'],
                        });
                    }
                },
                onNetworkError: () => {
                    setError('root.envio', {
                        message:
                            'No se pudo conectar. Revisa tu conexión e inténtalo de nuevo.',
                    });

                    return false;
                },
                onFinish: () => resolve(),
            });
        });
    };

    return {
        register,
        handleSubmit: handleSubmit(onSubmit),
        setValue,
        watch,
        errors,
        errorServidor: flash?.error,
        isSubmitting,
    };
}

export default useLoginForm;
