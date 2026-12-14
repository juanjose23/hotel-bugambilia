<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\BusinessLogic\Usuarios\ConstruirDatosCliente;
use App\Exceptions\YaTieneCuentaException;
use App\Http\Controllers\Controller;
use App\Http\Requests\CambiarContrasenaRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegistroRequest;
use App\Interactors\Usuarios\Clientes\RegistrarCliente;
use App\Interactors\Usuarios\Credenciales\CambiarContrasena;
use App\Repository\Models\User;
use App\Support\Barcode\Support\UsuarioAutenticado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

final class AuthController extends Controller
{
    public function __construct(
        private readonly RegistrarCliente $registrarCliente,
        private readonly CambiarContrasena $cambiarContrasena,
        private readonly ConstruirDatosCliente $construirDatosCliente,
    ) {}

    public function mostrarLogin(Request $request): SymfonyResponse|Response
    {
        if (Auth::check()) {
            /** @var User|null $user */
            $user = Auth::user();

            if ($user !== null && $user->esAdmin()) {
                return Inertia::location('/admin');
            }

            return redirect()->route('home');
        }

        $reserva = $request->query('reserva');
        $ruta = is_string($reserva) && strlen($reserva) <= 2048 ? parse_url($reserva, PHP_URL_PATH) : null;
        if (is_string($reserva) && is_string($ruta)
            && preg_match('~^/(?:(?:habitaciones|espacios|promociones|servicios)/[A-Za-z0-9_-]+/reservar|restaurante/reservar|servicios/[A-Za-z0-9_-]+)$~D', $ruta) === 1
            && ($reserva === $ruta || str_starts_with($reserva, $ruta.'?'))
            && ! preg_match('/[\x00-\x20\\\\]/', $reserva)) {
            $request->session()->put('url.intended', $reserva);
        }

        return Inertia::render('auth/IniciarSesion');
    }

    public function iniciarSesion(LoginRequest $request): SymfonyResponse
    {
        $credenciales = $request->validated();
        $recordar = (bool) $request->boolean('remember');

        if (Auth::attempt($credenciales, $recordar)) {
            $request->session()->regenerate();
            /** @var User|null $user */
            $user = Auth::user();

            if ($user !== null && $user->esAdmin()) {
                $intended = $request->session()->get('url.intended');
                $request->session()->forget('url.intended');

                $intendedStr = is_string($intended) ? $intended : '';
                $destino = str_contains($intendedStr, '/admin') ? $intendedStr : '/admin';

                return Inertia::location($destino);
            }

            return redirect()->intended(route('home'))->with('exito', '¡Bienvenido de vuelta!');
        }

        throw ValidationException::withMessages([
            'email' => ['Las credenciales ingresadas no coinciden con nuestros registros.'],
        ]);
    }

    public function mostrarRegistro(): SymfonyResponse|Response
    {
        if (Auth::check()) {
            /** @var User|null $user */
            $user = Auth::user();

            if ($user !== null && $user->esAdmin()) {
                return Inertia::location('/admin');
            }

            return redirect()->route('home');
        }

        return Inertia::render('auth/Registro');
    }

    public function registrar(RegistroRequest $request): RedirectResponse
    {
        $datosValidados = $request->validated();
        /** @var array<string, mixed> $datosValidados */
        $tipoPersona = $this->resolverTipoPersona($datosValidados);
        $datosCliente = $this->construirDatosCliente->construir($datosValidados, $tipoPersona);

        try {
            $resultado = $this->registrarCliente->ejecutar($datosCliente, UsuarioAutenticado::id());
            Auth::login($resultado['user']);
            $request->session()->regenerate();

            return redirect()->intended(route('home'))->with('exito', '¡Registro completado exitosamente!');
        } catch (YaTieneCuentaException $e) {
            Log::warning('Ya existe una cuenta con ese email: '.$e->getMessage());

            throw ValidationException::withMessages([
                'email' => ['Ya existe una cuenta vinculada a este correo electrónico. Por favor inicie sesión.'],
            ]);
        } catch (RuntimeException $e) {
            Log::warning('Ya existe una cuenta con ese email: '.$e->getMessage());

            return back()->with('warning', $e->getMessage());
        } catch (\Throwable $e) {
            Log::error('Error al registrar cliente: '.$e->getMessage(), ['exception' => $e]);

            return back()->with('error', 'Ocurrió un error inesperado al procesar el registro.');
        }
    }

    public function mostrarCambiarContrasena(): RedirectResponse|Response
    {
        $usuario = Auth::user();

        if ($usuario === null) {
            return redirect()->route('login');
        }

        if (! $usuario->password_change_required) {
            return redirect('/');
        }

        return Inertia::render('auth/CambiarContrasena');
    }

    public function cambiarContrasena(CambiarContrasenaRequest $request): RedirectResponse
    {
        $usuario = Auth::user();

        if ($usuario === null) {
            return redirect()->route('login');
        }

        $validado = $request->validated();

        $currentPassword = is_string($validado['current_password'] ?? null) ? $validado['current_password'] : '';
        $newPassword = is_string($validado['password'] ?? null) ? $validado['password'] : '';

        $this->cambiarContrasena->ejecutar($usuario, $currentPassword, $newPassword);

        return redirect('/')->with('exito', 'Contraseña actualizada exitosamente.');
    }

    public function cerrarSesion(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('info', 'Sesión cerrada correctamente.');
    }

    /**
     * Extrae el tipo de persona de los datos validados, con fallback a 'natural'.
     *
     * @param  array<string, mixed>  $datos
     */
    private function resolverTipoPersona(array $datos): string
    {
        return isset($datos['tipo_persona']) && is_string($datos['tipo_persona'])
            ? $datos['tipo_persona']
            : 'natural';
    }
}
