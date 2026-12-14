# Flujos Publicos de Reservas y Actualizaciones Recientes

> Actualización operativa 2026-12-02: [Reservas, recepción y estancias](operacion.md). Las fichas enlazadas complementan este detalle técnico; documentado no equivale a funcionalmente validado.

## Alcance

Este documento complementa `arquitectura-reservaciones.md` con el comportamiento publico de reservas en Inertia, los pagos por Stripe, la cuenta de estancia, promociones y la disponibilidad de habitaciones ocupadas.

## 1. Reserva Publica de Habitacion

- **Descripcion de la Pantalla / Vista:** `/habitaciones/{slug}/reservar`, renderizada por `reservas/ReservarHabitacion`.
- **Disparador (Trigger):** Boton de reserva desde el detalle de una habitacion.
- **Flujo Paso a Paso:**
    1. `HabitacionController::mostrarReserva` obtiene el detalle de la habitacion con `ObtenerHabitacionDetalle`.
    2. Carga opciones publicas de reserva desde `ObtenerOpcionesReservaPublicaQuery`.
    3. Carga disponibilidad de la habitacion exacta con `ObtenerDiasAgotadosHabitacionQuery::porHabitacion`.
    4. Inertia entrega a React: `room`, `opcionesReserva`, `diasAgotadosHabitacion`, `ocupacionHabitacionPorDia` y `totalHabitacionesCategoria`.
    5. `ReservarHabitacion` inicializa `useCrearReservaForm` y usa `CalendarioRangoReserva` para fechas.
    6. El usuario completa el flujo por pasos:
        - Fechas y titular.
        - Huespedes.
        - Complementos y cuenta de estancia.
        - Confirmacion y metodo de pago.
    7. Al confirmar, el formulario envia `POST /reservas`.
    8. `ReservaController::crear` normaliza datos publicos y delega en `CrearReserva`.
    9. `CrearReserva` valida fechas, resuelve habitacion, calcula periodo, unidades, subtotal, promociones y totales.
    10. La reserva se crea con su detalle principal y los detalles adicionales seleccionados.

## 2. Bloqueo de Dias Ocupados en Calendario

- **Descripcion de la Pantalla / Vista:** Calendario de disponibilidad dentro de `ReservaPasoFechas` (`CalendarioRangoReserva`).
- **Disparador (Trigger):** Carga inicial de la pantalla de reserva o seleccion de fechas.
- **Flujo Paso a Paso:**
    1. El backend calcula ocupacion desde `reserva_detalles` activos y reservas legacy compatibles.
    2. Para la pantalla de reserva de una habitacion, se usa `porHabitacion`, no el total de la categoria.
    3. Cada noche ocupada se marca en `diasAgotadosHabitacion`.
    4. `CalendarioRangoReserva` (con el estado de `useCalendarioRango`) convierte esos dias en un `Set`.
    5. `esFechaDeshabilitada` bloquea fechas pasadas, fechas ocupadas y rangos que atraviesan una noche ocupada.
    6. `fechaEstaAgotada` aplica estilos de no disponible en el calendario.
    7. Si el usuario intenta seleccionar un rango con noches no disponibles, el sistema limpia el checkout y muestra alerta.

## 3. Reserva Publica de Espacio

- **Descripcion de la Pantalla / Vista:** `/espacios/{slug}/reservar`, renderizada por `EspacioReservar`.
- **Disparador (Trigger):** Boton de reserva desde el detalle de un espacio.
- **Flujo Paso a Paso:**
    1. El formulario usa componentes compartidos de `resources/js/modules/reservas`.
    2. El usuario selecciona fecha, hora, datos del titular y complementos.
    3. El backend resuelve el recurso con `ResolverIdEntidadPrincipal`.
    4. Para restaurante/espacios, `DisponibilidadRecursoQuery` valida conflictos de horario del recurso.
    5. `CalcularResumenRestauranteLogica` completa espacios sugeridos cuando aplica.
    6. La reserva se guarda con detalles normalizados, adicionales y estado segun politica de pago.

## 4. Pago de Reserva Publica

- **Descripcion de la Pantalla / Vista:** Paso de confirmacion en reserva y pagina de pago publica.
- **Disparador (Trigger):** Reserva con `canal_pago_reserva = stripe` o seleccion de pago con tarjeta.
- **Flujo Paso a Paso:**
    1. El frontend envia tipo y canal de pago.
    2. `ReservaController` asegura valores por defecto: `abono_50`, `stripe` y origen `publico`.
    3. `CrearReserva::prepararConPasarela` cotiza la reserva **sin persistirla** y, si no requiere Stripe, la crea directamente.
    4. Si corresponde Stripe, `CrearIntentoPagoStripe::ejecutarParaPreparacion` genera el PaymentIntent y deja un borrador de `PagoTransaccion` (`reserva_id` y `cuenta_id` nulos) con los datos necesarios para reconstruir la reserva en `request_payload`.
    5. La API responde `reserva: null` + `stripe_pago` (incluye `payment_intent_id`); aun no existe la reserva.
    6. El frontend confirma la tarjeta en Stripe y solo avanza cuando el PaymentIntent esta en `succeeded`; despues llama a `POST /pagos/stripe/reservas/finalizar`.
    7. `FinalizarReservaPasarela` verifica el estado en Stripe, reconstruye la reserva desde el borrador, la vincula a la transaccion y `ConfirmarPagoStripe` aplica el pago a la cuenta y confirma la reserva. El webhook `payment_intent.succeeded` funciona como respaldo del mismo flujo.

## 5. Promociones y Complementos

- **Descripcion de la Pantalla / Vista:** Paso `Complementos & Experiencias` del flujo de reserva.
- **Disparador (Trigger):** Usuario selecciona servicios, espacios adicionales o promocion.
- **Flujo Paso a Paso:**
    1. `ObtenerOpcionesReservaPublicaQuery` carga servicios, espacios y promociones disponibles.
    2. `ReservaPasoServicios` permite seleccionar complementos.
    3. El payload envia `servicios_adicionales`, `espacios_adicionales` y `promocion_id`.
    4. `ValidarSeleccionAdicionales` resuelve entidades y tarifas.
    5. `AplicarPromocionReserva` calcula descuento o precio de paquete.
    6. Los adicionales se guardan como detalles hijos del detalle principal.

## 6. Cuenta de Estancia

- **Descripcion de la Pantalla / Vista:** Seccion de cuenta de estancia dentro del paso de complementos (`ReservaPasoServicios`).
- **Disparador (Trigger):** El cliente solicita una cuenta para cargar consumos durante su estancia.
- **Flujo Paso a Paso:**
    1. El usuario activa `solicita_cuenta`.
    2. Puede indicar `limite_cuenta_solicitado`.
    3. El backend guarda la intencion en la reserva.
    4. Los Interactors de cuentas pueden abrir, sincronizar o cerrar cuenta segun avance operativo.
    5. Los pagos de pasarela quedan vinculados a la cuenta cuando la reserva ya tiene una cuenta abierta.

## Componentes Frontend Principales

```
resources/js/pages/reservas/ReservarHabitacion.tsx
resources/js/modules/reservas/components/ReservaPasoCliente.tsx
resources/js/modules/reservas/components/ReservaPasoFechas.tsx
resources/js/modules/reservas/components/ReservaPasoServicios.tsx
resources/js/modules/reservas/components/ReservaPasoPago.tsx
resources/js/modules/reservas/components/ReservaResumenSidebar.tsx
resources/js/modules/reservas/components/ReservaConfirmada.tsx
resources/js/modules/shared/components/booking/CalendarioRangoReserva.tsx
resources/js/modules/reservas/components/StripePaymentForm.tsx
resources/js/modules/reservas/hooks/useCrearReservaForm.ts
resources/js/modules/reservas/hooks/usePagoReserva.ts
resources/js/modules/reservas/hooks/useCancelarReserva.ts
```

## Backend Principal

```
app/Http/Controllers/Habitaciones/HabitacionController.php
app/Http/Controllers/Reservas/ReservaController.php
app/Interactors/Reservas/Gestion/CrearReserva.php
app/BusinessLogic/Reservas/Support/ParsearPayloadReserva.php
app/BusinessLogic/Reservas/Resolutores/ResolverHabitacionDisponibleLogica.php
app/BusinessLogic/Reservas/Validaciones/ValidarFechasReserva.php
app/BusinessLogic/Reservas/Calculos/AplicarPromocionReserva.php
app/Repository/Queries/Reservas/ObtenerDiasAgotadosHabitacionQuery.php
app/Repository/Queries/Reservas/DisponibilidadRecursoQuery.php
```

## Actualizaciones Recientes

- Se agrego flujo publico Inertia por pasos para habitaciones.
- Se agrego persistencia de borrador de reserva en frontend.
- Se agregaron complementos: servicios adicionales, espacios adicionales y promociones.
- Se agrego solicitud de cuenta de estancia desde la reserva publica.
- Se integro pago publico con Stripe y confirmacion por webhook.
- Se agrego normalizacion de politica de pago para reservas publicas.
- Se agrego disponibilidad por habitacion exacta para bloquear dias ocupados en el calendario.
- Se mantiene compatibilidad con `reservas` legacy y `reserva_detalles` normalizado para calcular ocupacion.
