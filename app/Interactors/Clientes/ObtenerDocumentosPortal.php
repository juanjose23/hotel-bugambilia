<?php

declare(strict_types=1);

namespace App\Interactors\Clientes;

use App\Presenters\Clientes\CuentaPortalPresenter;
use App\Presenters\Clientes\PortalPresenter;
use App\Repository\Models\User;
use App\Repository\Persistencia\Tesoreria\TesoreriaRepositorio;
use App\Repository\Queries\Clientes\DocumentosPortalQuery;

final readonly class ObtenerDocumentosPortal
{
    public function __construct(
        private DocumentosPortalQuery $query,
        private CuentaPortalPresenter $cuentas,
        private PortalPresenter $cliente,
        private TesoreriaRepositorio $tesoreria,
    ) {}

    /** @return list<array<string, mixed>> */
    public function cuentas(User $user): array
    {
        $cuentas = [];
        foreach ($this->query->cuentas($user) as $cuenta) {
            $cuentas[] = $this->cuentas->presentar($cuenta, config('tesoreria.habilitado') === true && $this->tesoreria->reservaAdmitePago($cuenta));
        }

        return $cuentas;
    }

    /** @return array<string, mixed> */
    public function perfil(User $user): array
    {
        return $this->cliente->cliente($user, $user->persona?->cliente);
    }
}
