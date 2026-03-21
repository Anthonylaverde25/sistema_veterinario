# Plan de Implementación: Actualización y Edición de Documentos (Estándar ERP)

Este plan define las reglas y el flujo de interfaz para la actualización de documentos comerciales (Facturas, Albaranes, Pedidos, etc.), asegurando el cumplimiento de normativas de trazabilidad, inmutabilidad y estándares de ERP.

## 1. Principios de Inmutabilidad por Estado

La regla principal es que la edición directa de un documento está estrictamente condicionada a su estado en el ciclo de vida.

### 1.1 Borrador (Draft)
* **Regla Fundamental:** Aplica como estado inicial obligatorio a **todo tipo de documento** (Facturas, Albaranes de Venta, Albaranes de Compra, Pedidos).
* **Comportamiento:** Libre edición. El usuario tiene acceso total para modificar líneas de artículos, cantidades, precios, cliente/proveedor, fechas e impuestos. Ningún stock físico ni saldo contable se ve afectado o reservado en esta fase.

### 1.2 Validado / Aprobado (Validated)
* **Regla:** Estado intermedio firme pero no ejecutado. **Importante:** en el caso de Albaranes, "Validado" no significa "Entregado" (el stock no se ha movido o solo está reservado).
* **Comportamiento:** El formulario de edición se desactiva. 
* **Acción permitida:** Para realizar cambios, el usuario debe ejecutar la acción explícita **[Revertir a Borrador]**. Esto cancela la validación, devuelve el documento al estado `Draft` y habilita nuevamente la edición total sin alterar inventarios ni fiscalidad histórica.

### 1.3 Albaranes de Venta (Delivery Orders)
* **Regla Fundamental (Entregado / Delivered):** Estricta inmutabilidad para preservar el historial físico del inventario. Representa la confirmación de **movimiento de stock de salida real**.
* **Comportamiento:** Son inmutables en cantidades, artículos y cliente una vez que la mercancía ha sido "Entregada" al cliente. Permitir editar este albarán rompe el cuadre de almacén e histórico de envíos.
* **Acción permitida:** Las correcciones exigirán acciones compensatorias (Albarán de Devolución de Cliente).

### 1.4 Albaranes de Compra (Purchase Receipts)
* **Regla Fundamental (Recibido / Received):** Estricta inmutabilidad de ingreso. Representa la confirmación de **recepción de mercancía del proveedor.**
* **Comportamiento:** Una vez que el estado cambia a "Recibido", la mercancía ya está sumada a tu inventario. No se debe poder editar la cantidad original ni el proveedor.
* **Acción permitida:** Si se recibió de más o la mercancía viene defectuosa y hay que devolverla, se utiliza la **Devolución a Proveedor**, nunca se le resta cantidad al albarán original recibido.

### 1.5 Emitido (Issued) - Facturas de Venta
* **Regla Fundamental:** Estricta inmutabilidad contable y legal. Representa hechos fiscales reportados o reportables.
* **Comportamiento:** Una vez emitidas (asignado un número de serie legal), no se puede alterar el importe, cliente o líneas. 
* **Acción permitida:** Los cambios exigen crear una **Factura Rectificativa**. Solo se permite editar metadatos internos (notas, etiquetas). 

### 1.5 Emitido (Issued) - Facturas de Compra / Proveedor
* **Regla Fundamental:** Aunque el documento sea de un tercero, en el ERP asume inmutabilidad tras ser "Asentado" (contabilizado).
* **Comportamiento:** Una vez registrado, no se pueden alterar importes ni impuestos para evitar descuadres en los libros de IVA/Impuestos o Cuentas por Pagar.
* **Acción permitida:** Cualquier cambio sobre una factura de compra ya contabilizada debe gestionarse mediante una **Nota de Crédito de Proveedor** (Factura Rectificativa de Compra).

## 2. Manejo de Errores y Excepciones (Caso Albaranes Entregados/Recibidos)

Tanto si un albarán de venta fue marcado como *Entregado (Delivered)* como si un albarán de compra fue marcado como *Recibido (Received)*, ante una discrepancia física (ej. mercancía faltante o dañada):

### 2.1 El Estándar ERP (Acciones Compensatorias)
* **No se edita** el albarán original para corregir manualmente la cantidad.
* **Flujo de Ventas (Devolución de Cliente):** Se genera un **Albarán de Devolución** tipo `entrada_devolucion` (+ Stock). Registra "Salieron 10, regresaron 2".
* **Flujo de Compras (Devolución a Proveedor):** Se genera un **Albarán de Salida por Devolución** tipo `salida_devolucion_proveedor` (- Stock). Registra "Recibimos 10, devolvimos 2 al proveedor".

### 2.2 Naturaleza del "Documento de Devolución"
En la arquitectura del ERP, un Documento de Devolución no es un módulo o tabla completamente nueva, sino **otro Albarán (Documento de Movimiento de Inventario)**, pero configurado de forma inversa y explícitamente vinculado al original.

### 2.3 Excepción Pragmática ("Error de Clic en Entrega")
* **Acción correcta:** Se permite un botón de **[Revertir Entrega / Anular Envio]** que anula el movimiento de stock temporalmente para editar libremente después, **únicamente si** se cumplen condiciones estrictas:
  1. La acción original es muy reciente.
  2. **No existe ninguna factura** ni documento posterior vinculado a ese albarán. Si el albarán ya fue facturado parcial o totalmente, la reversión se bloquea permanentemente.

## 3. Comportamiento y Flujo de la Interfaz (UI)

La premisa de interacción es: **"Ver primero, Editar después (si el estado lo permite)"**.

### 3.1 Vista Base de Lectura (`view/:id`)
* Al seleccionar un documento, el usuario es dirigido a una vista en modo lectura, inmutable y formateada (lista para impresión/exportación).
* **Topbar Dinámico:** Mostrará acciones contextuales basadas en el estado.

### 3.2 Acciones Condicionales (Lifecycle Actions)
Las acciones disponibles en el Topbar cambian dinámicamente según el módulo (`SALES` o `PURCHASES`) y el estado actual del documento.

**Módulo de Ventas (SALES):**
* **Albarán Borrador:** `[Validar Salida]` `[Editar]` `[Eliminar]`
* **Albarán Validado:** `[Registrar Entrega al Cliente]` `[Revertir a Borrador]`
* **Albarán Entregado:** `[Crear Factura]` `[Gestionar Devolución de Cliente]` `[Revertir Entrega]` *(Se ocultan `[Editar]` y `[Revertir a Borrador]`)*.
* **Factura Borrador:** `[Validar / Emitir]` `[Editar]` `[Eliminar]`
* **Factura Emitida:** `[Registrar Cobro]` `[Crear Factura Rectificativa]` *(Se oculta `[Editar]`)*.

**Módulo de Compras (PURCHASES):**
* **Albarán Borrador:** `[Validar Recepción]` `[Editar]` `[Eliminar]`
* **Albarán Validado:** `[Registrar Ingreso a Almacén]` `[Revertir a Borrador]`
* **Albarán Recibido:** `[Crear Factura de Proveedor]` `[Gestionar Devolución a Proveedor]` `[Revertir Recepción]` *(Se ocultan `[Editar]` y `[Revertir a Borrador]`)*.
* **Factura Borrador:** `[Asentar Factura]` `[Editar]` `[Eliminar]`
* **Factura Asentada:** `[Registrar Pago]` `[Crear Nota de Crédito de Proveedor]` *(Se oculta `[Editar]`)*.
### 3.3 Transición al Modo Edición
* Si el documento está en un estado que permite edición total (ej. Borrador) y el usuario pulsa **[Editar]**, el sistema utilizará la misma interfaz fluida del creador de documentos (`DocumentCreatePage`), inicializándola con los datos existentes recuperados de la API.

## 5. Gestión de Pagos, Consignación y Normalización de Deuda

Esta sección define cómo coexisten los pagos recibidos y la facturación parcial por líneas, manteniendo la integridad de la deuda comercial y fiscal.

### 5.1 El Albarán como "Hucha" (Consignación)
Los pagos registrados directamente sobre un Albarán (antes de ser facturados) se tratan como **Consignaciones o Anticipos Vinculados**.
* **Propósito:** El dinero queda "reservado" para cubrir la deuda de las próximas líneas que se facturen de ese mismo documento.

### 5.2 Lógica de Cascada y Flexibilidad de Conciliación
Para evitar que el cliente aparezca con una deuda fiscal (factura pendiente) y un saldo a favor (pago en albarán) simultáneamente, el sistema aplicará una **Cascada de Saneamiento Sugerida**:
1. **Detección:** Al recibir un pago en el Albarán, el sistema identifica facturas "Hijas" (emitidas desde ese albarán) que estén pendientes.
2. **Propuesta (Flexibilidad):** El sistema **sugiere** aplicar el pago a esas facturas primero, pero permite al usuario **desactivar** esta opción para ese pago específico (Toggle/Checkbox de "Consignación Pura").
3. **Reserva:** Solo el excedente del pago (o el total si se eligió no conciliar) permanece como consignación en el Albarán.

### 5.3 El Trigger de Liquidación (Conversión Automática)
El sistema debe monitorizar la "Deuda Comercial Neta" del Albarán:
* **Cálculo:** `(Total Albarán) - (Total Facturado) - (Total Consignado)`.
* **Acción Automática:** Si el `Total Consignado` alcanza el 100% de lo que falta por facturar, el sistema debe:
    1. Generar la Factura final automáticamente.
    2. Liquidar la consignación contra esa factura.
    3. Cerrar el Albarán como `Facturado`.

### 5.4 Normalización de Deuda Real
* **Ejemplo Mixto:** Albarán de $100. Facturamos $30 (F-1 pendiente). Cliente paga $50 al Albarán.
* **Si se acepta Cascada:** $30 saldan F-1 y $20 quedan en reserva. Deuda Real Neta: $50.
* **Si se rechaza Cascada (Consignación Pura):** F-1 sigue debiendo $30 y el Albarán tiene $50 en reserva. Deuda Real Neta: $80 (30 fiscal + 50 por facturar).

### 5.5 Aislamiento de Saldos (Manual Override)
Si el usuario decide NO conciliar un pago con una factura existente del Albarán:
* **Deuda Fiscal:** La factura sigue apareciendo como `Emitida` (Deuda pendiente).
* **Crédito Comercial:** El Albarán muestra un "Saldo en Reserva" que no toca las facturas previas.
* **Liquidación Posterior:** El usuario podrá, en cualquier momento posterior, entrar a la Factura y "atraer" el saldo en reserva del Albarán para saldarla manualmente.

---

## 6. Fases Técnicas de Implementación (Actualizado)

### Fase 1: Preparación (Backend & Datos)
* Modificar endpoints del backend para asegurar que la consulta de un documento único devuelva la estructura jerárquica completa necesaria para inicializar el formulario.
* Afinar la semántica de la interfaz para reconocer las diferencias entre un "Albarán Validado" vs "Albarán Entregado".

### Fase 2: Adaptación del Motor de Creación (`DocumentCreateContext`)
* Refactorizar `DocumentCreateContext` para que pueda recibir opcionalmente un `documentId`.

### Fase 3: Lógica de Pagos y Conciliación (Backend)
* Implementar el servicio de **Cascada Sugerida** en el `RecordPaymentUseCase`.
* Desarrollar la lógica de **Liquidación de Consignaciones** al convertir documentos.

### Fase 4: Interfaz de Conciliación (Frontend)
* Añadir el Checkbox de "Consignación Pura / No conciliar con facturas" en el modal de registro de pago de Albaranes.
* Crear el componente visual de "Saldo en Reserva" en la vista de Detalles de Albarán.
