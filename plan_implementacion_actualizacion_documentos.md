# Plan de Implementación: Actualización y Edición de Documentos (Estándar ERP)

Este plan define las reglas y el flujo de interfaz para la actualización de documentos comerciales (Facturas, Albaranes, Pedidos, etc.), asegurando el cumplimiento de normativas de trazabilidad, inmutabilidad y estándares de ERP.

## 1. Principios de Inmutabilidad por Estado

La regla principal es que la edición directa de un documento está estrictamente condicionada a su estado en el ciclo de vida.

### 1.1 Borrador (Draft)
* **Regla Fundamental:** Aplica como estado inicial obligatorio a **todo tipo de documento** (Facturas, Albaranes de Venta, Albaranes de Compra, Pedidos).
* **Comportamiento:** Libre edición. El usuario tiene acceso total para modificar líneas de artículos, cantidades (ej. ajustar la cantidad a despachar antes de mover de estante), precios, cliente/proveedor, fechas e impuestos. Ningún stock físico ni saldo contable se ve afectado o reservado en esta fase.

### 1.2 Validado / Aprobado (Validated)
* **Regla:** Estado intermedio firme pero no ejecutado. **Importante:** en el caso de Albaranes, "Validado" no significa "Entregado" (el stock no se ha movido o solo está reservado).
* **Comportamiento:** El formulario de edición se desactiva. 
* **Acción permitida:** Para realizar cambios (ej. corregir un monto o cambiar unidad antes del envío), el usuario debe ejecutar la acción explícita **[Revertir a Borrador]**. Esto cancela la validación, devuelve el documento al estado `Draft` y habilita nuevamente la edición total sin alterar inventarios ni fiscalidad histórica.

### 1.3 Albaranes de Venta (Delivery Orders)
* **Regla Fundamental (Entregado / Delivered):** Estricta inmutabilidad para preservar el historial físico del inventario. Representa la confirmación de **movimiento de stock de salida real**.
* **Comportamiento:** Son inmutables en cantidades, artículos y cliente una vez que la mercancía ha sido "Entregada" al cliente. Permitir editar este albarán rompe el cuadre de almacén e histórico de envíos.
* **Acción permitida:** Las correcciones exigirán acciones compensatorias (Albarán de Devolución de Cliente).

### 1.4 Albaranes de Compra (Purchase Receipts)
* **Regla Fundamental (Recibido / Received):** Estricta inmutabilidad de ingreso. Representa la confirmación de **recepción de mercancía del proveedor.**
* **Comportamiento:** Una vez que el estado cambia a "Recibido", la mercancía ya está sumada a tu inventario. No se debe poder editar la cantidad original ni el proveedor, porque altera el coste promedio de los productos y transacciones previas.
* **Acción permitida:** Si se recibió de más o la mercancía viene defectuosa y hay que devolverla, se utiliza la **Devolución a Proveedor**, nunca se le resta cantidad al albarán original recibido.

### 1.5 Emitido (Issued) - Facturas de Venta
* **Regla Fundamental:** Estricta inmutabilidad contable y legal. Representa hechos fiscales reportados o reportables.
* **Comportamiento:** Una vez emitidas (asignado un número de serie legal), no se puede alterar el importe, cliente o líneas. 
* **Acción permitida:** Los cambios exigen crear una **Factura Rectificativa**. Solo se permite editar metadatos internos (notas, etiquetas). Para Pedidos, un estatus equivalente (facturado/aceptado) requiere emitir una nueva versión de presupuesto en vez de alterar el anterior.

### 1.5 Emitido (Issued) - Facturas de Compra / Proveedor
* **Regla Fundamental:** Aunque el documento sea de un tercero, en el ERP asume inmutabilidad tras ser "Asentado" (contabilizado).
* **Comportamiento:** Una vez registrado (estado emitido/asentado), no se pueden alterar importes ni impuestos para evitar descuadres en los libros de IVA/Impuestos o Cuentas por Pagar.
* **Acción permitida:** Cualquier cambio sobre una factura de compra ya contabilizada debe gestionarse mediante una **Nota de Crédito de Proveedor** (Factura Rectificativa de Compra).

## 2. Manejo de Errores y Excepciones (Caso Albaranes Entregados/Recibidos)

Tanto si un albarán de venta fue marcado como *Entregado (Delivered)* como si un albarán de compra fue marcado como *Recibido (Received)*, ante una discrepancia física (ej. mercancía faltante o dañada):

### 2.1 El Estándar ERP (Acciones Compensatorias)
* **No se edita** el albarán original para corregir manualmente la cantidad.
* **Flujo de Ventas (Devolución de Cliente):** Se genera un **Albarán de Devolución** tipo `entrada_devolucion` (+ Stock). Registra "Salieron 10, regresaron 2".
* **Flujo de Compras (Devolución a Proveedor):** Se genera un **Albarán de Salida por Devolución** tipo `salida_devolucion_proveedor` (- Stock). Registra "Recibimos 10, devolvimos 2 al proveedor".

### 2.2 Naturaleza del "Documento de Devolución"
En la arquitectura del ERP, un Documento de Devolución no es un módulo o tabla completamente nueva, sino **otro Albarán (Documento de Movimiento de Inventario)**, pero configurado de forma inversa y explícitamente vinculado al original.

* **Albarán de Venta Orginal:** Tipo `salida_cliente` (Resta de stock).
* **Albarán de Devolución:** Tipo `entrada_devolucion` (Suma de stock). 
* El sistema reutiliza la misma lógica, esquema de la base de datos y validaciones de inventario existentes, agregando únicamente la clave de vinculación (`parent_document_id` o similar) y manejando adecuadamente el tipo de operación.

### 2.3 Excepción Pragmática ("Error de Clic en Entrega")
* Los sistemas modernos contemplan errores humanos recientes u omisiones al registrar una entrega.
* **Acción correcta:** Se permite un botón de **[Revertir Entrega / Anular Envio]** que anula el movimiento de stock temporalmente para editar libremente después, **únicamente si** se cumplen condiciones estrictas:
  1. La acción original es muy reciente.
  2. **No existe ninguna factura** ni documento posterior vinculado a ese albarán. Si el albarán ya fue facturado parcial o totalmente, la reversión se bloquea permanentemente, obligando al flujo formal de Factura Rectificativa + Devolución.

## 3. Comportamiento y Flujo de la Interfaz (UI)

La premisa de interacción es: **"Ver primero, Editar después (si el estado lo permite)"**.

### 3.1 Vista Base de Lectura (`view/:id`)
* Al seleccionar un documento, el usuario es dirigido a una vista en modo lectura, inmutable y formateada (lista para impresión/exportación).
* **Topbar Dinámico:** Mostrará acciones contextuales (Lifecycle Actions) en lugar de un botón genérico de guardar, basadas en el estado.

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

## 4. Fases Técnicas de Implementación

### Fase 1: Preparación (Backend & Datos)
* Modificar endpoints del backend para asegurar que la consulta de un documento único devuelva la estructura jerárquica completa (cabecera, líneas, impuestos, totales) necesaria para inicializar el formulario en el frontend.
* Afinar la semántica de la interfaz (tanto estática como backend) para reconocer las diferencias entre un "Albarán Validado" vs "Albarán Entregado".

### Fase 2: Adaptación del Motor de Creación (`DocumentCreateContext`)
* Refactorizar `DocumentCreateContext` para que pueda recibir opcionalmente un `documentId`.
* Si existe `documentId`, enganchar la petición (fetch) a la API, parsear la respuesta y utilizar la función `reset()` de `react-hook-form` para poblar el formulario interactivo con los datos del documento en edición.

### Fase 3: Reglas de UI y Seguridad (Frontend)
* Actualizar el `Topbar` en la vista de Detalles/Lectura para que renderice dinámica y condicionalmente los botones según el estado actual del flujo del documento.
* Implementar 'Guards' o candados en el frontend: Redirigir a la vista de lectura (o mostrar componente con advertencia) si un usuario teclea mal o intenta forzar la navegación por URL a la ruta de edición de un documento bloqueado por estado ("Entregado", "Emitido").

### Fase 4: Enrutamiento y Conexión
* Definir e inyectar la nueva ruta de edición en la SPA, por ejemplo: `/sales/edit/:type/:id`.
* Conectar la acción del botón de la vista de lectura para transicionar fluidamente a dicha nueva ruta.
