# Roadmap de TRON Checkout para WooCommerce

El objetivo es desarrollar un plugin que permita a una tienda WooCommerce recibir TRX y USDT (TRC-20) directamente en la billetera del comercio. Este repositorio contiene el laboratorio local. El código del plugin se desarrollará por separado.

## 0. Laboratorio local — completado

- [x] WordPress, WooCommerce y MariaDB en Docker Compose, con acceso desde el equipo local y volúmenes persistentes.
- [x] Tres productos virtuales de 9, 19 y 49 USD.
- [x] Carrito y checkout verificados con un pedido ficticio de 49 USD que quedó en espera.

## 1. Plugin instalable y checkout simulado — siguiente

- [ ] Crear el plugin PHP y registrarlo como método de pago de WooCommerce.
- [ ] Añadir ajustes para habilitar el método y configurar una dirección pública de recepción.
- [ ] Mostrar en el pedido pendiente el activo, la red, el destinatario y el importe de prueba.
- [ ] Probar el checkout clásico y el checkout de bloques usando pedidos de invitado y de clientes registrados.
- [ ] Empaquetar un primer ZIP instalable para el laboratorio.

## 2. Verificación de TRX en la red de pruebas

- [ ] Probar con una billetera de comprador y una del comercio en la red de pruebas de TRON.
- [ ] Permitir que el comprador indique el ID de la transacción desde su pedido.
- [ ] Comprobar en el servidor la confirmación, la transferencia de TRX, el destinatario y el importe en unidades enteras.
- [ ] Registrar la transferencia una sola vez y acreditar solo el pedido asociado, incluso si llegan solicitudes concurrentes.
- [ ] Verificar pagos correctos, insuficientes, no confirmados, repetidos y dirigidos a otra billetera. Probar reintentos cuando el proveedor no responde.

## 3. USDT (TRC-20) y beta

- [ ] Añadir un token TRC-20 de prueba y validar transferencias confirmadas del contrato configurado para esa red.
- [ ] Definir cómo fijar la cotización, su vigencia y el tratamiento de pagos tardíos o parciales.
- [ ] Revisar la seguridad y el manejo de estados. Probar la compatibilidad con el almacenamiento de pedidos HPOS.
- [ ] Documentar la configuración, el diagnóstico y los límites del plugin. Generar un ZIP para pruebas.

## 4. Evaluación para producción

- [ ] Validar la configuración de la red principal y el contrato oficial de USDT.
- [ ] Resolver la conciliación y el soporte ante errores antes de habilitar fondos reales.
- [ ] Evaluar la detección automática de transferencias una vez validado el flujo por ID.
