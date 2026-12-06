# Páginas, recursos y acciones de restaurante

Contraste: **2026-12-02**. Referencias al esquema actual; no se declara ejecución de pruebas.

[Flujo del operador](operacion.md) · [Cocina y buffet](../cocina/operacion.md) · [Contratos completos por caso de uso](../auditoria/trazabilidad-casos-uso.md)

La cuenta y el pago se comparten con el dominio Cuentas. Pedido/PedidoItem conservan la operación de restaurante. Los valores de estado, las relaciones y las firmas siguientes proceden del archivo enlazado; no son nuevas tablas ni API propuestas.

## AutoPedido

**Fuente:** [app/Filament/Pages/Restaurante/AutoPedido.php](../../app/Filament/Pages/Restaurante/AutoPedido.php)

**Operaciones públicas declaradas:**

```php
public function getPlatosProperty(RestauranteRepositorioInterface $repositorio): Collection
public function getMesasProperty(RestauranteRepositorioInterface $repositorio): Collection
public function agregarAlCarrito(int $platoId, RestauranteRepositorioInterface $repositorio): void
public function cambiarCantidad(int $platoId, int $delta): void
public function eliminarDelCarrito(int $platoId): void
public function vaciarCarrito(): void
public function calcularSubtotal(): float
public function confirmarYEnviarPedido(
        RestauranteRepositorioInterface $repositorio,
        ConfirmarPedidoKiosko $confirmarPedido
    ): void
public function getCategoriasProperty(ObtenerCategoriasMenuQuery $categoriasQuery): Collection
public static function canAccess(): bool
```

**Dependencias de aplicación:** [CalcularSubtotalCarrito](../../app/BusinessLogic/Restaurante/Cobro/CalcularSubtotalCarrito.php); [VerificarRestauranteActivo](../../app/BusinessLogic/Restaurante/Mesas/VerificarRestauranteActivo.php); [ConfirmarPedidoKiosko](../../app/Interactors/Restaurante/Pedidos/ConfirmarPedidoKiosko.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [Plato](../../app/Repository/Models/Restaurante/Plato.php); [User](../../app/Repository/Models/User.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerCategoriasMenuQuery](../../app/Repository/Queries/Restaurante/Platos/ObtenerCategoriasMenuQuery.php)

## BuffetsCocina

**Fuente:** [app/Filament/Pages/Restaurante/BuffetsCocina.php](../../app/Filament/Pages/Restaurante/BuffetsCocina.php)

**Operaciones públicas declaradas:**

```php
public function table(Table $table): Table
```

**Dependencias de aplicación:** [VerGuiaAction](../../app/Filament/Shared/Actions/VerGuiaAction.php); [BuffetMenuForm](../../app/Filament/Shared/Forms/BuffetMenuForm.php); [GestionarBuffet](../../app/Interactors/Restaurante/Cocina/GestionarBuffet.php); [OrganizarServicioBuffet](../../app/Interactors/Restaurante/Cocina/OrganizarServicioBuffet.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Moneda](../../app/Repository/Models/Monedas/Moneda.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [Buffet](../../app/Repository/Models/Restaurante/Buffet.php); [BuffetPlato](../../app/Repository/Models/Restaurante/BuffetPlato.php); [Stock](../../app/Repository/Models/Shared/Stock.php); [ExistenciasCocinaRepositorio](../../app/Repository/Persistencia/Restaurante/ExistenciasCocinaRepositorio.php); [MenuBuffetCocinaQuery](../../app/Repository/Queries/Restaurante/Cocina/MenuBuffetCocinaQuery.php)

## CocinaPedidos

**Fuente:** [app/Filament/Pages/Restaurante/CocinaPedidos.php](../../app/Filament/Pages/Restaurante/CocinaPedidos.php)

**Operaciones públicas declaradas:**

```php
public function boot(
        ObtenerPedidosCocinaQuery $pedidosQuery,
        ObtenerOpcionesSustitutosQuery $sustitutosQuery,
        MarcarItemPedidoListo $marcarItemListo,
        MarcarItemServido $marcarItemServido,
        AnularItemPedido $anularItemPedido,
        EnviarPedidoACocina $enviarACocina,
        AnalizarFaltantesPedidoCocina $analizarFaltantes,
        AutorizarSustitucionIngrediente $autorizarSustitucion,
    ): void
public function mount(): void
public function cargarPedidos(): void
public function updatedAreaSeleccionada(): void
public function sustituirRetiroAction(): Action
public function seleccionarLotesAction(): Action
public function confirmarRetiroComanda(int $itemId, string $confirmacion): void
public function marcarItemListo(int $itemId): void
public function marcarItemServido(int $itemId): void
public function anularItemPedido(int $itemId): void
public function prepararAlimento(int $pedidoId): void
public function autorizarSustitucionesEIniciar(): void
public function opcionesSustitutos(int $varianteOriginalId): array
public function sustitucionForm(Schema $schema): Schema
public function tiempoTranscurrido(Pedido $pedido): string
public static function canAccess(): bool
```

**Dependencias de aplicación:** [SeleccionLotes](../../app/BusinessLogic/Restaurante/Cocina/SeleccionLotes.php); [VerificarRestauranteActivo](../../app/BusinessLogic/Restaurante/Mesas/VerificarRestauranteActivo.php); [SolicitudResource](../../app/Filament/Resources/Compras/Solicitudes/SolicitudResource.php); [ProcesoCocinaResource](../../app/Filament/Resources/Restaurante/ProcesoCocinaResource/ProcesoCocinaResource.php); [MermaGlobalDiariaAction](../../app/Filament/Shared/Actions/Restaurante/MermaGlobalDiariaAction.php); [SolicitudAbastecimientoCocinaAction](../../app/Filament/Shared/Actions/Restaurante/SolicitudAbastecimientoCocinaAction.php); [SeleccionLotesForm](../../app/Filament/Shared/Schemas/Restaurante/SeleccionLotesForm.php); [AnularItemPedido](../../app/Interactors/Restaurante/Cocina/AnularItemPedido.php); [AutorizarSustitucionIngrediente](../../app/Interactors/Restaurante/Cocina/AutorizarSustitucionIngrediente.php); [ConfirmarRetiroComanda](../../app/Interactors/Restaurante/Cocina/ConfirmarRetiroComanda.php); [MarcarItemPedidoListo](../../app/Interactors/Restaurante/Cocina/MarcarItemPedidoListo.php); [MarcarItemServido](../../app/Interactors/Restaurante/Cocina/MarcarItemServido.php); [SustituirIngredienteEnPreparacion](../../app/Interactors/Restaurante/Cocina/SustituirIngredienteEnPreparacion.php); [EnviarPedidoACocina](../../app/Interactors/Restaurante/Pedidos/EnviarPedidoACocina.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [PedidoItem](../../app/Repository/Models/Restaurante/PedidoItem.php); [User](../../app/Repository/Models/User.php); [AnalizarFaltantesPedidoCocina](../../app/Repository/Queries/Restaurante/Cocina/AnalizarFaltantesPedidoCocina.php); [ObtenerOpcionesSustitutosQuery](../../app/Repository/Queries/Restaurante/Cocina/ObtenerOpcionesSustitutosQuery.php); [ObtenerItemPedidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerItemPedidoQuery.php); [ObtenerPedidosCocinaQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerPedidosCocinaQuery.php)

## ConciliacionRecetasCocina

**Fuente:** [app/Filament/Pages/Restaurante/ConciliacionRecetasCocina.php](../../app/Filament/Pages/Restaurante/ConciliacionRecetasCocina.php)

**Operaciones públicas declaradas:**

```php
public function mount(DiagnosticarConciliacionRecetas $diagnosticar): void
public static function shouldRegisterNavigation(): bool
public static function canAccess(): bool
```

**Dependencias de aplicación:** [VerificarRestauranteActivo](../../app/BusinessLogic/Restaurante/Mesas/VerificarRestauranteActivo.php); [RegistrarReglaTransformacionMateriaPrima](../../app/Interactors/Restaurante/Cocina/RegistrarReglaTransformacionMateriaPrima.php); [Producto](../../app/Repository/Models/Catalogos/Producto.php); [ProductoVariante](../../app/Repository/Models/Catalogos/ProductoVariante.php); [User](../../app/Repository/Models/User.php); [DiagnosticarConciliacionRecetas](../../app/Repository/Queries/Restaurante/Cocina/DiagnosticarConciliacionRecetas.php)

## ControlCocina

**Fuente:** [app/Filament/Pages/Restaurante/ControlCocina.php](../../app/Filament/Pages/Restaurante/ControlCocina.php)

**Operaciones públicas declaradas:**

```php
public static function canAccess(): bool
```

**Dependencias de aplicación:** [ControlOperacionCocinaQuery](../../app/Repository/Queries/Restaurante/Cocina/ControlOperacionCocinaQuery.php)

## GestionMesas

**Fuente:** [app/Filament/Pages/Restaurante/GestionMesas.php](../../app/Filament/Pages/Restaurante/GestionMesas.php)

**Operaciones públicas declaradas:**

```php
public function boot(
        ObtenerMapaMesasQuery $mapaMesas,
        CambiarEstadoMesa $cambiarEstado,
        SepararMesas $separarMesasInteractor,
        ReimprimirComanda $reimprimirComandaInteractor,
        ObtenerReservasRestauranteQuery $reservasQuery,
        ObtenerComandasMesaConDetalleQuery $comandasMesaDetalleQuery,
        RestauranteRepositorioInterface $repositorio,
        ConfirmarLlegadaReservaMesa $confirmarLlegadaReserva,
        CancelarReservaMesa $cancelarReservaMesa,
        RegistrarSolicitudLimpieza $registrarSolicitudLimpieza,
        AbrirCuentaYConsumoRestaurante $abrirCuentaYConsumoRestaurante,
    ): void
public function mount(): void
public function hydrate(): void
public function recargarMesas(): void
public function updatedFiltroMesa(): void
public function updatedFiltroEstado(): void
public function updatedOrdenarPor(): void
public function cambiarVistaModo(string $modo): void
public function obtenerMesasAgrupadasPorZona(): array
public function unirMesasAction(): Action
public function moverCuentaAction(): Action
public function aplicarDescuentoAction(): Action
public function finalizarPedidoPagadoAction(): Action
public function cobrarCuentaAction(): Action
public function cambiarEstadoMesa(int $mesaId, EstadoEspacio|int|string $nuevoEstado): void
public function confirmarLlegadaReserva(int $mesaId): void
public function cancelarReservaMesa(int $mesaId): void
public function solicitarLimpiezaMesa(int $mesaId): void
public function marcarMesaLimpia(int $mesaId): void
public function reservarMesa(int $mesaId): void
public function separarMesas(int $mesaId): void
public function reimprimir(int $pedidoId, ?string $area = null): void
public function verComandasMesa(int $mesaId): void
public function cerrarDetallePedido(): void
public function irACobrarDesdeDetalle(): void
public function iniciarCobroMesa(int $mesaId): void
public function obtenerConfiguracionEstiloMesa(EstadoEspacio $estado): array
public static function canAccess(): bool
```

**Dependencias de aplicación:** [VerificarRestauranteActivo](../../app/BusinessLogic/Restaurante/Mesas/VerificarRestauranteActivo.php); [EstadoEspacio](../../app/Enums/HabitacionesEspacios/EstadoEspacio.php); [TipoEspacio](../../app/Enums/HabitacionesEspacios/TipoEspacio.php); [EstadoLimpieza](../../app/Enums/Limpieza/EstadoLimpieza.php); [TipoReserva](../../app/Enums/Reservas/TipoReserva.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [ReservaResource](../../app/Filament/Resources/Reservas/ReservaResource.php); [CobrarCuentaAction](../../app/Filament/Shared/Actions/Cuentas/CobrarCuentaAction.php); [AplicarDescuentoPedidoAction](../../app/Filament/Shared/Actions/Restaurante/AplicarDescuentoPedidoAction.php); [FinalizarPedidoPagadoAction](../../app/Filament/Shared/Actions/Restaurante/FinalizarPedidoPagadoAction.php); [MoverCuentaMesaAction](../../app/Filament/Shared/Actions/Restaurante/MoverCuentaMesaAction.php); [UnirMesasAction](../../app/Filament/Shared/Actions/Restaurante/UnirMesasAction.php); [RegistrarSolicitudLimpieza](../../app/Interactors/Limpieza/Ejecucion/RegistrarSolicitudLimpieza.php); [ReimprimirComanda](../../app/Interactors/Restaurante/Cocina/ReimprimirComanda.php); [AbrirCuentaYConsumoRestaurante](../../app/Interactors/Restaurante/Cuentas/AbrirCuentaYConsumoRestaurante.php); [CambiarEstadoMesa](../../app/Interactors/Restaurante/Mesas/CambiarEstadoMesa.php); [CancelarReservaMesa](../../app/Interactors/Restaurante/Mesas/CancelarReservaMesa.php); [ConfirmarLlegadaReservaMesa](../../app/Interactors/Restaurante/Mesas/ConfirmarLlegadaReservaMesa.php); [SepararMesas](../../app/Interactors/Restaurante/Mesas/SepararMesas.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Espacio](../../app/Repository/Models/Espacios/Espacio.php); [SolicitudLimpieza](../../app/Repository/Models/Limpieza/SolicitudLimpieza.php); [Reserva](../../app/Repository/Models/Reservas/Reserva.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerMapaMesasQuery](../../app/Repository/Queries/Restaurante/Mesas/ObtenerMapaMesasQuery.php); [ObtenerReservasRestauranteQuery](../../app/Repository/Queries/Restaurante/Mesas/ObtenerReservasRestauranteQuery.php); [ObtenerComandasMesaConDetalleQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerComandasMesaConDetalleQuery.php); [MonedaHelper](../../app/Support/Barcode/Support/MonedaHelper.php)

## MateriaPrimaCocina

**Fuente:** [app/Filament/Pages/Restaurante/MateriaPrimaCocina.php](../../app/Filament/Pages/Restaurante/MateriaPrimaCocina.php)

**Operaciones públicas declaradas:**

```php
public function mount(): void
public function form(Schema $schema): Schema
public function resumenPreparacion(): array
public function guardar(): void
public function table(Table $table): Table
public static function shouldRegisterNavigation(): bool
public function obtenerStockCocinaListado(): Collection
public function obtenerHistorialTransformacionesListado(): Collection
public static function canAccess(): bool
```

**Dependencias de aplicación:** [VerificarRestauranteActivo](../../app/BusinessLogic/Restaurante/Mesas/VerificarRestauranteActivo.php); [UbicacionCocina](../../app/Enums/Restaurante/UbicacionCocina.php); [MontoMonedaColumn](../../app/Filament/Shared/Columns/MontoMonedaColumn.php); [ProductoSelect](../../app/Filament/Shared/Forms/ProductoSelect.php); [ProductoVarianteSelect](../../app/Filament/Shared/Forms/ProductoVarianteSelect.php); [SeleccionLotesForm](../../app/Filament/Shared/Schemas/Restaurante/SeleccionLotesForm.php); [TransformarMateriaPrimaCocina](../../app/Interactors/Restaurante/Cocina/TransformarMateriaPrimaCocina.php); [Ubicacion](../../app/Repository/Models/Catalogos/Ubicacion.php); [TransformacionMateriaPrima](../../app/Repository/Models/Restaurante/TransformacionMateriaPrima.php); [Stock](../../app/Repository/Models/Shared/Stock.php); [User](../../app/Repository/Models/User.php); [ControlOperacionCocinaQuery](../../app/Repository/Queries/Restaurante/Cocina/ControlOperacionCocinaQuery.php); [ObtenerHistorialTransformacionesCocina](../../app/Repository/Queries/Restaurante/Cocina/ObtenerHistorialTransformacionesCocina.php)

## PantallaPedidos

**Fuente:** [app/Filament/Pages/Restaurante/PantallaPedidos.php](../../app/Filament/Pages/Restaurante/PantallaPedidos.php)

**Operaciones públicas declaradas:**

```php
public static function shouldRegisterNavigation(): bool
public function boot(
        ObtenerPedidosPantallaQuery $pantallaQuery,
        MarcarItemServido $marcarItemServido,
        MarcarItemPedidoListo $marcarItemListo,
        AnularItemPedido $anularItemPedido,
    ): void
public function mount(): void
public function cargarPedidos(): void
public function tiempoTranscurrido(Pedido $pedido): string
public function marcarItemListo(int $itemId): void
public function marcarItemServido(int $itemId): void
public function anularItemPedido(int $itemId): void
public function cobrarCuentaAction(): Action
public function iniciarCobroPedido(int $pedidoId): void
public static function canAccess(): bool
```

**Dependencias de aplicación:** [VerificarRestauranteActivo](../../app/BusinessLogic/Restaurante/Mesas/VerificarRestauranteActivo.php); [CobrarCuentaAction](../../app/Filament/Shared/Actions/Cuentas/CobrarCuentaAction.php); [AnularItemPedido](../../app/Interactors/Restaurante/Cocina/AnularItemPedido.php); [MarcarItemPedidoListo](../../app/Interactors/Restaurante/Cocina/MarcarItemPedidoListo.php); [MarcarItemServido](../../app/Interactors/Restaurante/Cocina/MarcarItemServido.php); [AbrirCuentaYConsumoRestaurante](../../app/Interactors/Restaurante/Cuentas/AbrirCuentaYConsumoRestaurante.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [User](../../app/Repository/Models/User.php); [ObtenerPedidosPantallaQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerPedidosPantallaQuery.php)

## RecepcionesCocina

**Fuente:** [app/Filament/Pages/Restaurante/RecepcionesCocina.php](../../app/Filament/Pages/Restaurante/RecepcionesCocina.php)

**Operaciones públicas declaradas:**

```php
public static function canAccess(): bool
public function table(Table $table): Table
```

**Dependencias de aplicación:** [RecibirDespachoCocina](../../app/Interactors/Restaurante/Cocina/RecibirDespachoCocina.php); [DespachoCocina](../../app/Repository/Models/Restaurante/DespachoCocina.php); [ObtenerRecepcionesCocina](../../app/Repository/Queries/Restaurante/Cocina/ObtenerRecepcionesCocina.php)

## ReportesRestaurante

**Fuente:** [app/Filament/Pages/Restaurante/ReportesRestaurante.php](../../app/Filament/Pages/Restaurante/ReportesRestaurante.php)

**Operaciones públicas declaradas:**

```php
public function boot(
        ObtenerReportesRestauranteQuery $reportesQuery,
        GenerarReporteRestaurante $generarReporte,
    ): void
public function mount(): void
public function cargarReportes(): void
public function table(Table $table): Table
public static function canAccess(): bool
```

**Dependencias de aplicación:** [VerificarRestauranteActivo](../../app/BusinessLogic/Restaurante/Mesas/VerificarRestauranteActivo.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [EstadoBadgeColumn](../../app/Filament/Shared/Columns/EstadoBadgeColumn.php); [FechaStandardColumn](../../app/Filament/Shared/Columns/FechaStandardColumn.php); [MontoMonedaColumn](../../app/Filament/Shared/Columns/MontoMonedaColumn.php); [GenerarReporteRestaurante](../../app/Interactors/Restaurante/Reportes/GenerarReporteRestaurante.php); [User](../../app/Repository/Models/User.php); [ObtenerReportesRestauranteQuery](../../app/Repository/Queries/Restaurante/Reportes/ObtenerReportesRestauranteQuery.php)

## CreatePedido

**Fuente:** [app/Filament/Resources/Restaurante/PedidoResource/Pages/CreatePedido.php](../../app/Filament/Resources/Restaurante/PedidoResource/Pages/CreatePedido.php)

**Operaciones públicas declaradas:**

```php
public function mount(): void
```

**Dependencias de aplicación:** [PedidoResource](../../app/Filament/Resources/Restaurante/PedidoResource/PedidoResource.php); [RegistrarClienteRapidoAction](../../app/Filament/Shared/Actions/Restaurante/RegistrarClienteRapidoAction.php); [AbrirPedidoMesa](../../app/Interactors/Restaurante/Pedidos/AbrirPedidoMesa.php); [EnviarPedidoACocina](../../app/Interactors/Restaurante/Pedidos/EnviarPedidoACocina.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [User](../../app/Repository/Models/User.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [ObtenerColaboradorPorUsuarioQuery](../../app/Repository/Queries/Restaurante/Mesas/ObtenerColaboradorPorUsuarioQuery.php)

## EditPedido

**Fuente:** [app/Filament/Resources/Restaurante/PedidoResource/Pages/EditPedido.php](../../app/Filament/Resources/Restaurante/PedidoResource/Pages/EditPedido.php)

**Operaciones públicas declaradas:**

```php
// Métodos heredados/configuración; consultar la fuente.
```

**Dependencias de aplicación:** [EstadoCuenta](../../app/Enums/Cuentas/EstadoCuenta.php); [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [PantallaPedidos](../../app/Filament/Pages/Restaurante/PantallaPedidos.php); [PedidoResource](../../app/Filament/Resources/Restaurante/PedidoResource/PedidoResource.php); [CobrarCuentaAction](../../app/Filament/Shared/Actions/Cuentas/CobrarCuentaAction.php); [PagarPedidoAction](../../app/Filament/Shared/Actions/Restaurante/PagarPedidoAction.php); [RegistrarClienteRapidoAction](../../app/Filament/Shared/Actions/Restaurante/RegistrarClienteRapidoAction.php); [TransferirPedidoACuenta](../../app/Interactors/Cuentas/Gestion/TransferirPedidoACuenta.php); [ReenviarItemsPendientesACocina](../../app/Interactors/Restaurante/Cocina/ReenviarItemsPendientesACocina.php); [AbrirCuentaYConsumoRestaurante](../../app/Interactors/Restaurante/Cuentas/AbrirCuentaYConsumoRestaurante.php); [EnviarPedidoACocina](../../app/Interactors/Restaurante/Pedidos/EnviarPedidoACocina.php); [RecalcularTotalesPedido](../../app/Interactors/Restaurante/Pedidos/RecalcularTotalesPedido.php); [ResolverFaltanteStockPedido](../../app/Interactors/Restaurante/Pedidos/ResolverFaltanteStockPedido.php); [SepararPedido](../../app/Interactors/Restaurante/Pedidos/SepararPedido.php); [ProductoVariante](../../app/Repository/Models/Catalogos/ProductoVariante.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [Plato](../../app/Repository/Models/Restaurante/Plato.php); [MonedaHelper](../../app/Support/Barcode/Support/MonedaHelper.php)

## ListPedidos

**Fuente:** [app/Filament/Resources/Restaurante/PedidoResource/Pages/ListPedidos.php](../../app/Filament/Resources/Restaurante/PedidoResource/Pages/ListPedidos.php)

**Operaciones públicas declaradas:**

```php
public function getTabs(): array
```

**Dependencias de aplicación:** [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [PedidoResource](../../app/Filament/Resources/Restaurante/PedidoResource/PedidoResource.php); [ContarPedidosPorEstadoQuery](../../app/Repository/Queries/Restaurante/Pedidos/ContarPedidosPorEstadoQuery.php)

## PedidoResource

**Fuente:** [app/Filament/Resources/Restaurante/PedidoResource/PedidoResource.php](../../app/Filament/Resources/Restaurante/PedidoResource/PedidoResource.php)

**Operaciones públicas declaradas:**

```php
public static function form(Schema $schema): Schema
public static function table(Table $table): Table
public static function getRelations(): array
public static function getPages(): array
public static function shouldRegisterNavigation(): bool
public static function canViewAny(): bool
```

**Dependencias de aplicación:** [VerificarRestauranteActivo](../../app/BusinessLogic/Restaurante/Mesas/VerificarRestauranteActivo.php); [CreatePedido](../../app/Filament/Resources/Restaurante/PedidoResource/Pages/CreatePedido.php); [EditPedido](../../app/Filament/Resources/Restaurante/PedidoResource/Pages/EditPedido.php); [ListPedidos](../../app/Filament/Resources/Restaurante/PedidoResource/Pages/ListPedidos.php); [PedidoForm](../../app/Filament/Resources/Restaurante/PedidoResource/Schemas/PedidoForm.php); [PedidoTable](../../app/Filament/Resources/Restaurante/PedidoResource/Tables/PedidoTable.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php)

## PedidoForm

**Fuente:** [app/Filament/Resources/Restaurante/PedidoResource/Schemas/PedidoForm.php](../../app/Filament/Resources/Restaurante/PedidoResource/Schemas/PedidoForm.php)

**Operaciones públicas declaradas:**

```php
public static function configure(Schema $schema): Schema
```

**Dependencias de aplicación:** [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [ProductoResource](../../app/Filament/Resources/Catalogos/Productos/ProductoResource.php); [PlatoResource](../../app/Filament/Resources/Restaurante/PlatoResource/PlatoResource.php); [SelectorCuenta](../../app/Filament/Shared/Forms/SelectorCuenta.php); [Cliente](../../app/Repository/Models/Clientes/Cliente.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Persona](../../app/Repository/Models/Personas/Persona.php); [ObtenerMonedaPredeterminadaQuery](../../app/Repository/Queries/Monedas/ObtenerMonedaPredeterminadaQuery.php); [BuscarClientesRapidoQuery](../../app/Repository/Queries/Restaurante/Pedidos/BuscarClientesRapidoQuery.php); [ObtenerDatosPedidoFormQuery](../../app/Repository/Queries/Restaurante/Pedidos/ObtenerDatosPedidoFormQuery.php); [ObtenerStockDisponibleRestauranteQuery](../../app/Repository/Queries/Restaurante/Stock/ObtenerStockDisponibleRestauranteQuery.php); [MonedaHelper](../../app/Support/Barcode/Support/MonedaHelper.php)

## PedidoTable

**Fuente:** [app/Filament/Resources/Restaurante/PedidoResource/Tables/PedidoTable.php](../../app/Filament/Resources/Restaurante/PedidoResource/Tables/PedidoTable.php)

**Operaciones públicas declaradas:**

```php
public static function configure(Table $table): Table
```

**Dependencias de aplicación:** [EstadoCuenta](../../app/Enums/Cuentas/EstadoCuenta.php); [EstadoItemPedido](../../app/Enums/Restaurante/EstadoItemPedido.php); [EstadoPedido](../../app/Enums/Restaurante/EstadoPedido.php); [CobrarCuentaAction](../../app/Filament/Shared/Actions/Cuentas/CobrarCuentaAction.php); [FinalizarPedidoPagadoAction](../../app/Filament/Shared/Actions/Restaurante/FinalizarPedidoPagadoAction.php); [PagarPedidoAction](../../app/Filament/Shared/Actions/Restaurante/PagarPedidoAction.php); [EstadoBadgeColumn](../../app/Filament/Shared/Columns/EstadoBadgeColumn.php); [FechaStandardColumn](../../app/Filament/Shared/Columns/FechaStandardColumn.php); [MontoMonedaColumn](../../app/Filament/Shared/Columns/MontoMonedaColumn.php); [FiltroEstado](../../app/Filament/Shared/Filters/FiltroEstado.php); [AnularTodosItemsActivos](../../app/Interactors/Restaurante/Cocina/AnularTodosItemsActivos.php); [MarcarTodosItemsServidos](../../app/Interactors/Restaurante/Cocina/MarcarTodosItemsServidos.php); [ReenviarItemsPendientesACocina](../../app/Interactors/Restaurante/Cocina/ReenviarItemsPendientesACocina.php); [CancelarPedido](../../app/Interactors/Restaurante/Pedidos/CancelarPedido.php); [CargarPedidoACuenta](../../app/Interactors/Restaurante/Pedidos/CargarPedidoACuenta.php); [EnviarPedidoACocina](../../app/Interactors/Restaurante/Pedidos/EnviarPedidoACocina.php); [SepararPedido](../../app/Interactors/Restaurante/Pedidos/SepararPedido.php); [Cuenta](../../app/Repository/Models/Cuentas/Cuenta.php); [Pedido](../../app/Repository/Models/Restaurante/Pedido.php); [RestauranteRepositorioInterface](../../app/Repository/Persistencia/Restaurante/RestauranteRepositorioInterface.php); [MonedaHelper](../../app/Support/Barcode/Support/MonedaHelper.php)

## CreatePlato

**Fuente:** [app/Filament/Resources/Restaurante/PlatoResource/Pages/CreatePlato.php](../../app/Filament/Resources/Restaurante/PlatoResource/Pages/CreatePlato.php)

**Operaciones públicas declaradas:**

```php
// Métodos heredados/configuración; consultar la fuente.
```

**Dependencias de aplicación:** [PlatoResource](../../app/Filament/Resources/Restaurante/PlatoResource/PlatoResource.php)

## EditPlato

**Fuente:** [app/Filament/Resources/Restaurante/PlatoResource/Pages/EditPlato.php](../../app/Filament/Resources/Restaurante/PlatoResource/Pages/EditPlato.php)

**Operaciones públicas declaradas:**

```php
// Métodos heredados/configuración; consultar la fuente.
```

**Dependencias de aplicación:** [PlatoResource](../../app/Filament/Resources/Restaurante/PlatoResource/PlatoResource.php)

## ListPlatos

**Fuente:** [app/Filament/Resources/Restaurante/PlatoResource/Pages/ListPlatos.php](../../app/Filament/Resources/Restaurante/PlatoResource/Pages/ListPlatos.php)

**Operaciones públicas declaradas:**

```php
// Métodos heredados/configuración; consultar la fuente.
```

**Dependencias de aplicación:** [PlatoResource](../../app/Filament/Resources/Restaurante/PlatoResource/PlatoResource.php)

## ViewPlato

**Fuente:** [app/Filament/Resources/Restaurante/PlatoResource/Pages/ViewPlato.php](../../app/Filament/Resources/Restaurante/PlatoResource/Pages/ViewPlato.php)

**Operaciones públicas declaradas:**

```php
// Métodos heredados/configuración; consultar la fuente.
```

**Dependencias de aplicación:** [PlatoResource](../../app/Filament/Resources/Restaurante/PlatoResource/PlatoResource.php)

## PlatoResource

**Fuente:** [app/Filament/Resources/Restaurante/PlatoResource/PlatoResource.php](../../app/Filament/Resources/Restaurante/PlatoResource/PlatoResource.php)

**Operaciones públicas declaradas:**

```php
public static function form(Schema $schema): Schema
public static function infolist(Schema $schema): Schema
public static function table(Table $table): Table
public static function getRelations(): array
public static function getEloquentQuery(): Builder
public static function getPages(): array
public static function shouldRegisterNavigation(): bool
public static function canViewAny(): bool
```

**Dependencias de aplicación:** [VerificarRestauranteActivo](../../app/BusinessLogic/Restaurante/Mesas/VerificarRestauranteActivo.php); [RecetaRelationManager](../../app/Filament/Resources/Restaurante/PlatoResource/RelationManagers/RecetaRelationManager.php); [PlatoForm](../../app/Filament/Resources/Restaurante/PlatoResource/Schemas/PlatoForm.php); [PlatoInfolist](../../app/Filament/Resources/Restaurante/PlatoResource/Schemas/PlatoInfolist.php); [PlatoTable](../../app/Filament/Resources/Restaurante/PlatoResource/Tables/PlatoTable.php); [PoliticasRelationManager](../../app/Filament/Shared/RelationManagers/PoliticasRelationManager.php); [PreciosRelationManager](../../app/Filament/Shared/RelationManagers/PreciosRelationManager.php); [Plato](../../app/Repository/Models/Restaurante/Plato.php)

## RecetaRelationManager

**Fuente:** [app/Filament/Resources/Restaurante/PlatoResource/RelationManagers/RecetaRelationManager.php](../../app/Filament/Resources/Restaurante/PlatoResource/RelationManagers/RecetaRelationManager.php)

**Operaciones públicas declaradas:**

```php
public function form(Schema $schema): Schema
public function table(Table $table): Table
```

**Dependencias de aplicación:** [ProductoKit](../../app/Repository/Models/Inventario/ProductoKit.php); [Plato](../../app/Repository/Models/Restaurante/Plato.php); [ObtenerVariantesRecetaQuery](../../app/Repository/Queries/Restaurante/Platos/ObtenerVariantesRecetaQuery.php)

## PlatoForm

**Fuente:** [app/Filament/Resources/Restaurante/PlatoResource/Schemas/PlatoForm.php](../../app/Filament/Resources/Restaurante/PlatoResource/Schemas/PlatoForm.php)

**Operaciones públicas declaradas:**

```php
public static function configure(Schema $schema): Schema
```

**Dependencias de aplicación:** [GenerarCodigoPlato](../../app/Actions/Restaurante/Platos/GenerarCodigoPlato.php); [AreaCocina](../../app/Enums/Restaurante/AreaCocina.php); [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [SincronizarGaleriaPlatoImagenes](../../app/Interactors/Restaurante/Platos/SincronizarGaleriaPlatoImagenes.php); [ObtenerCatalogoPlatoQuery](../../app/Repository/Queries/Restaurante/Platos/ObtenerCatalogoPlatoQuery.php)

## PlatoInfolist

**Fuente:** [app/Filament/Resources/Restaurante/PlatoResource/Schemas/PlatoInfolist.php](../../app/Filament/Resources/Restaurante/PlatoResource/Schemas/PlatoInfolist.php)

**Operaciones públicas declaradas:**

```php
public static function configure(Schema $schema): Schema
```

**Dependencias de aplicación:** [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php)

## PlatoTable

**Fuente:** [app/Filament/Resources/Restaurante/PlatoResource/Tables/PlatoTable.php](../../app/Filament/Resources/Restaurante/PlatoResource/Tables/PlatoTable.php)

**Operaciones públicas declaradas:**

```php
public static function configure(Table $table): Table
```

**Dependencias de aplicación:** [CalcularCostoPlato](../../app/BusinessLogic/Restaurante/Platos/CalcularCostoPlato.php); [CatalogoTipo](../../app/Enums/Catalogos/CatalogoTipo.php); [AreaCocina](../../app/Enums/Restaurante/AreaCocina.php); [EstadoGeneral](../../app/Enums/Shared/EstadoGeneral.php); [EstadoBadgeColumn](../../app/Filament/Shared/Columns/EstadoBadgeColumn.php); [FechaStandardColumn](../../app/Filament/Shared/Columns/FechaStandardColumn.php); [FiltroCategoria](../../app/Filament/Shared/Filters/FiltroCategoria.php); [Plato](../../app/Repository/Models/Restaurante/Plato.php)

## CreateProcesoCocina

**Fuente:** [app/Filament/Resources/Restaurante/ProcesoCocinaResource/Pages/CreateProcesoCocina.php](../../app/Filament/Resources/Restaurante/ProcesoCocinaResource/Pages/CreateProcesoCocina.php)

**Operaciones públicas declaradas:**

```php
// Métodos heredados/configuración; consultar la fuente.
```

**Dependencias de aplicación:** [ProcesoCocinaResource](../../app/Filament/Resources/Restaurante/ProcesoCocinaResource/ProcesoCocinaResource.php); [ProcesarProcesoCocina](../../app/Interactors/Restaurante/Cocina/ProcesarProcesoCocina.php)

## EditProcesoCocina

**Fuente:** [app/Filament/Resources/Restaurante/ProcesoCocinaResource/Pages/EditProcesoCocina.php](../../app/Filament/Resources/Restaurante/ProcesoCocinaResource/Pages/EditProcesoCocina.php)

**Operaciones públicas declaradas:**

```php
// Métodos heredados/configuración; consultar la fuente.
```

**Dependencias de aplicación:** [SeleccionLotes](../../app/BusinessLogic/Restaurante/Cocina/SeleccionLotes.php); [ProcesoCocinaResource](../../app/Filament/Resources/Restaurante/ProcesoCocinaResource/ProcesoCocinaResource.php); [ReporteCostosCocinaAction](../../app/Filament/Shared/Actions/Restaurante/ReporteCostosCocinaAction.php); [SeleccionLotesForm](../../app/Filament/Shared/Schemas/Restaurante/SeleccionLotesForm.php); [ConfirmarProduccionCocina](../../app/Interactors/Restaurante/Cocina/ConfirmarProduccionCocina.php); [ProcesarProcesoCocina](../../app/Interactors/Restaurante/Cocina/ProcesarProcesoCocina.php); [ProductoVariante](../../app/Repository/Models/Catalogos/ProductoVariante.php); [ProcesoCocina](../../app/Repository/Models/Restaurante/ProcesoCocina.php); [ControlOperacionCocinaQuery](../../app/Repository/Queries/Restaurante/Cocina/ControlOperacionCocinaQuery.php); [GuiaRecetaCocinaQuery](../../app/Repository/Queries/Restaurante/Cocina/GuiaRecetaCocinaQuery.php)

## ListProcesosCocina

**Fuente:** [app/Filament/Resources/Restaurante/ProcesoCocinaResource/Pages/ListProcesosCocina.php](../../app/Filament/Resources/Restaurante/ProcesoCocinaResource/Pages/ListProcesosCocina.php)

**Operaciones públicas declaradas:**

```php
// Métodos heredados/configuración; consultar la fuente.
```

**Dependencias de aplicación:** [ProcesoCocinaResource](../../app/Filament/Resources/Restaurante/ProcesoCocinaResource/ProcesoCocinaResource.php)

## ProcesoCocinaResource

**Fuente:** [app/Filament/Resources/Restaurante/ProcesoCocinaResource/ProcesoCocinaResource.php](../../app/Filament/Resources/Restaurante/ProcesoCocinaResource/ProcesoCocinaResource.php)

**Operaciones públicas declaradas:**

```php
public static function form(Schema $schema): Schema
public static function table(Table $table): Table
public static function getRelations(): array
public static function getPages(): array
public static function shouldRegisterNavigation(): bool
public static function canViewAny(): bool
```

**Dependencias de aplicación:** [VerificarRestauranteActivo](../../app/BusinessLogic/Restaurante/Mesas/VerificarRestauranteActivo.php); [CreateProcesoCocina](../../app/Filament/Resources/Restaurante/ProcesoCocinaResource/Pages/CreateProcesoCocina.php); [EditProcesoCocina](../../app/Filament/Resources/Restaurante/ProcesoCocinaResource/Pages/EditProcesoCocina.php); [ListProcesosCocina](../../app/Filament/Resources/Restaurante/ProcesoCocinaResource/Pages/ListProcesosCocina.php); [ProcesoCocinaForm](../../app/Filament/Resources/Restaurante/ProcesoCocinaResource/Schemas/ProcesoCocinaForm.php); [ProcesoCocinaTable](../../app/Filament/Resources/Restaurante/ProcesoCocinaResource/Tables/ProcesoCocinaTable.php); [ProcesoCocina](../../app/Repository/Models/Restaurante/ProcesoCocina.php)

## ProcesoCocinaForm

**Fuente:** [app/Filament/Resources/Restaurante/ProcesoCocinaResource/Schemas/ProcesoCocinaForm.php](../../app/Filament/Resources/Restaurante/ProcesoCocinaResource/Schemas/ProcesoCocinaForm.php)

**Operaciones públicas declaradas:**

```php
public static function configure(Schema $schema): Schema
```

**Dependencias de aplicación:** [Plato](../../app/Repository/Models/Restaurante/Plato.php); [ProcesoCocina](../../app/Repository/Models/Restaurante/ProcesoCocina.php); [GuiaRecetaCocinaQuery](../../app/Repository/Queries/Restaurante/Cocina/GuiaRecetaCocinaQuery.php); [ObtenerDatosProcesoCocinaQuery](../../app/Repository/Queries/Restaurante/Cocina/ObtenerDatosProcesoCocinaQuery.php)

## ProcesoCocinaTable

**Fuente:** [app/Filament/Resources/Restaurante/ProcesoCocinaResource/Tables/ProcesoCocinaTable.php](../../app/Filament/Resources/Restaurante/ProcesoCocinaResource/Tables/ProcesoCocinaTable.php)

**Operaciones públicas declaradas:**

```php
public static function configure(Table $table): Table
```

**Dependencias de aplicación:** [ReporteCostosCocinaAction](../../app/Filament/Shared/Actions/Restaurante/ReporteCostosCocinaAction.php); [FechaStandardColumn](../../app/Filament/Shared/Columns/FechaStandardColumn.php); [MontoMonedaColumn](../../app/Filament/Shared/Columns/MontoMonedaColumn.php); [ProcesoCocina](../../app/Repository/Models/Restaurante/ProcesoCocina.php)

## CreateZonaDelivery

**Fuente:** [app/Filament/Resources/Restaurante/ZonaDeliveryResource/Pages/CreateZonaDelivery.php](../../app/Filament/Resources/Restaurante/ZonaDeliveryResource/Pages/CreateZonaDelivery.php)

**Operaciones públicas declaradas:**

```php
// Métodos heredados/configuración; consultar la fuente.
```

**Dependencias de aplicación:** [ZonaDeliveryResource](../../app/Filament/Resources/Restaurante/ZonaDeliveryResource/ZonaDeliveryResource.php)

## EditZonaDelivery

**Fuente:** [app/Filament/Resources/Restaurante/ZonaDeliveryResource/Pages/EditZonaDelivery.php](../../app/Filament/Resources/Restaurante/ZonaDeliveryResource/Pages/EditZonaDelivery.php)

**Operaciones públicas declaradas:**

```php
// Métodos heredados/configuración; consultar la fuente.
```

**Dependencias de aplicación:** [ZonaDeliveryResource](../../app/Filament/Resources/Restaurante/ZonaDeliveryResource/ZonaDeliveryResource.php)

## ListZonasDelivery

**Fuente:** [app/Filament/Resources/Restaurante/ZonaDeliveryResource/Pages/ListZonasDelivery.php](../../app/Filament/Resources/Restaurante/ZonaDeliveryResource/Pages/ListZonasDelivery.php)

**Operaciones públicas declaradas:**

```php
// Métodos heredados/configuración; consultar la fuente.
```

**Dependencias de aplicación:** [ZonaDeliveryResource](../../app/Filament/Resources/Restaurante/ZonaDeliveryResource/ZonaDeliveryResource.php)

## ZonaDeliveryForm

**Fuente:** [app/Filament/Resources/Restaurante/ZonaDeliveryResource/Schemas/ZonaDeliveryForm.php](../../app/Filament/Resources/Restaurante/ZonaDeliveryResource/Schemas/ZonaDeliveryForm.php)

**Operaciones públicas declaradas:**

```php
public static function configure(Schema $schema): Schema
```

**Dependencias de aplicación:** [MonedaHelper](../../app/Support/Barcode/Support/MonedaHelper.php)

## ZonaDeliveryTable

**Fuente:** [app/Filament/Resources/Restaurante/ZonaDeliveryResource/Tables/ZonaDeliveryTable.php](../../app/Filament/Resources/Restaurante/ZonaDeliveryResource/Tables/ZonaDeliveryTable.php)

**Operaciones públicas declaradas:**

```php
public static function configure(Table $table): Table
```

**Dependencias de aplicación:** [ZonaDelivery](../../app/Repository/Models/Restaurante/ZonaDelivery.php)

## ZonaDeliveryResource

**Fuente:** [app/Filament/Resources/Restaurante/ZonaDeliveryResource/ZonaDeliveryResource.php](../../app/Filament/Resources/Restaurante/ZonaDeliveryResource/ZonaDeliveryResource.php)

**Operaciones públicas declaradas:**

```php
public static function form(Schema $schema): Schema
public static function table(Table $table): Table
public static function getPages(): array
public static function shouldRegisterNavigation(): bool
public static function canViewAny(): bool
```

**Dependencias de aplicación:** [VerificarRestauranteActivo](../../app/BusinessLogic/Restaurante/Mesas/VerificarRestauranteActivo.php); [CreateZonaDelivery](../../app/Filament/Resources/Restaurante/ZonaDeliveryResource/Pages/CreateZonaDelivery.php); [EditZonaDelivery](../../app/Filament/Resources/Restaurante/ZonaDeliveryResource/Pages/EditZonaDelivery.php); [ListZonasDelivery](../../app/Filament/Resources/Restaurante/ZonaDeliveryResource/Pages/ListZonasDelivery.php); [ZonaDeliveryForm](../../app/Filament/Resources/Restaurante/ZonaDeliveryResource/Schemas/ZonaDeliveryForm.php); [ZonaDeliveryTable](../../app/Filament/Resources/Restaurante/ZonaDeliveryResource/Tables/ZonaDeliveryTable.php); [ZonaDelivery](../../app/Repository/Models/Restaurante/ZonaDelivery.php)
