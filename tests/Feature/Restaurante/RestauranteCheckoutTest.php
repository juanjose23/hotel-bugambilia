<?php

declare(strict_types=1);

test('los pedidos a domicilio ya no se aceptan por las rutas antiguas', function (): void {
    $this->get('/restaurante/checkout')->assertNotFound();
    $this->postJson('/restaurante/pedido', [])->assertNotFound();
});
