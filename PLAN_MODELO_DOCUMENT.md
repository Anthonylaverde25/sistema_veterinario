# Plan de Implementacion: Modelo `Document`

## 1) Objetivo
Disenar e implementar el modulo `Document` para generacion de documentos de negocio (factura, pedido, presupuesto, etc.) usando la base existente:

- `document_types`
- `number_series`

con soporte explicito para flujos de:

- venta (`sale`)
- compra (`purchase`)

con enfoque DDD + Clean Architecture:

- Controllers: solo HTTP
- Use Cases: reglas de negocio y creacion de entidades
- Repositories: solo persistencia de entidades

## 2) Decision clave de modelado
Mantener ambos campos en `documents`:

- `document_type_id`
- `number_series_id` (nullable; obligatorio solo al emitir venta)
- `operation` (`sale|purchase`)

Motivo:
- `document_type_id` define el tipo funcional del documento (incluido draft).
- `number_series_id` define de donde salio la numeracion propia (documentos emitidos por la empresa).
- `operation` permite diferenciar el contexto comercial (factura de venta vs factura de compra).
- Permite trazabilidad y consistencia de negocio.

Nota de diseno:
- Para compras, el numero fiscal principal lo entrega el proveedor.
- Por lo tanto, no es obligatorio crear series fiscales de compra en `number_series`.
- Para evitar columnas en null en la cabecera comun, los datos propios de compra se guardan en una tabla 1:1 especifica.

## 3) Modelo de datos propuesto

### 3.1 Tabla `documents`
Campos sugeridos:

- `id`
- `company_id` FK -> `companies`
- `document_type_id` FK -> `document_types`
- `number_series_id` FK nullable -> `number_series`
- `operation` string index (`sale`, `purchase`)
- `partner_id` FK nullable -> `partners`
- `status` string index (`draft`, `issued`, `cancelled`)
- `issue_date` date nullable (Fecha de emision oficial)
- `due_date` date nullable (Fecha de vencimiento oficial)
- `year` smallint nullable
- `series` string nullable (Prefijo: ej. 'A', 'F001'. NULL en compras si no se desea separar)
- `number` unsignedBigInteger nullable (Secuencial: 1, 2, 3. NULL en compras si no se desea separar)
- `number_serie` string nullable (El número completo del documento: ej. 'A-001' o el nro del proveedor)
- `external_reference` string nullable (Referencia adicional, e.g. nro pedido cliente)
- `currency_id` FK -> `currencies`
- `exchange_rate` decimal(18,8) default 1
- `subtotal` decimal(18,4) default 0
- `discount_total` decimal(18,4) default 0
- `tax_total` decimal(18,4) default 0
- `total` decimal(18,4) default 0
- `partner_snapshot` json nullable
- `billing_snapshot` json nullable
- `notes` text nullable
- `meta` json nullable
- `created_by` FK -> `users` (Usuario que creó el borrador)
- `issued_by` FK nullable -> `users` (Usuario que emitió el documento legalmente)
- timestamps + softDeletes

Indices/constraints:
- index: `company_id`, `status`, `issue_date`, `partner_id`
- unique recomendado:
  - `unique(company_id, document_type_id, year, series, number)` para numeracion propia (venta)
  - opcional adicional: `unique(company_id, number_serie)`

### 3.2 Tabla `document_lines`
Campos sugeridos:

- `id`
- `document_id` FK -> `documents`
- `item_id` FK nullable -> `items`
- `position` unsignedInteger default 0
- `name` string (Nombre del producto/servicio: snapshot o manual)
- `description` string/text nullable (Detalles adicionales)
- `quantity` decimal(18,4)
- `unit_price` decimal(18,4)
- `discount_percent` decimal(8,4) default 0
- `discount_amount` decimal(18,4) default 0
- `line_subtotal` decimal(18,4) (Base imponible de la línea: Qty * Price - Discount)
- `tax_amount` decimal(18,4) default 0 (Suma neta de impuestos: ∑ADD - ∑SUBTRACT)
- `line_total` decimal(18,4) (Monto final: subtotal + tax_amount)
- `meta` json nullable
- timestamps

### 3.3 Tabla `document_line_taxes`
Para soportar múltiples impuestos por línea (IVA + Recargo - Retención).

- `id`
- `document_line_id` FK -> `document_lines`
- `tax_rate_id` FK -> `tax_rates`
- `name` string (Snapshot del nombre del impuesto)
- `percentage` decimal(8,4) (Snapshot del porcentaje)
- `tax_operation` string (`add`, `subtract`)
- `base_amount` decimal(18,4) (Base sobre la que se calculó)
- `tax_amount` decimal(18,4) (Monto calculado: base * percentage)

### 3.4 Lógica de Numeración
- **Ventas (`operation=sale`)**:
  - `number_series_id` es **obligatorio**.
  - El sistema extrae `series`, incrementa `number` y genera la cadena final `number_serie`.
- **Compras (`operation=purchase`)**:
  - `number_series_id` es **NULL**.
  - El usuario ingresa directamente el número del proveedor en `number_serie`.
  - Los campos `series` y `number` pueden quedar en NULL o usarse para guardar el desglose si se desea.
- **Consulta unificada**: Siempre se muestra y busca por `number_serie`.

### 3.5 Tabla `document_tax_summaries`
Desglose agrupado de impuestos para el pie del documento.

- `id`
- `document_id` FK -> `documents`
- `tax_rate_id` FK nullable -> `tax_rates`
- `name` string (Snapshot del nombre)
- `rate` decimal(8,4)
- `tax_operation` string (`add`, `subtract`)
- `base_amount` decimal(18,4) (Suma de bases imponibles que usan este impuesto)
- `tax_amount` decimal(18,4) (Monto total del impuesto)
- timestamps

## 4) Reglas de negocio (Use Cases)

## 4.1 CreateDraftDocumentUseCase
- Crea documento en `draft`.
- `number_series_id`, `series`, `number`, `number_serie` pueden ser null.
- Valida pertenencia por tenant (`company_id`) de:
  - `document_type_id`
  - `operation` valido (`sale|purchase`)
  - `partner_id` (si viene)
  - `currency_id`

## 4.2 IssueDocumentUseCase (critico)
Operacion transaccional:
1. Cargar `Document` draft.
2. Validar `operation = sale` (este caso de uso emite numeracion propia).
3. Validar `number_series_id` y que pertenezca a la misma `company_id`.
4. Validar consistencia:
   - `number_series.document_type_id == document.document_type_id`
5. Bloquear fila de `number_series` (`lockForUpdate`).
6. Incrementar `current_number`.
7. Generar desglose en `document_tax_summaries`:
   - Agrupar impuestos de todas las líneas.
   - Crear una fila por cada tipo de impuesto único.
8. Persistir Snapshot de líneas:
   - Asegurar que cada línea tenga su `name`, `unit_price`, etc., aunque el `item_id` sea null.
9. Setear en documento:
   - `year`, `series`, `number`, `number_serie`, `issue_date`, `status=issued`, `issued_by`.
10. Guardar y confirmar transaccion.

## 4.3 RegisterPurchaseDocumentUseCase
Operacion para compras:
1. Cargar `Document` draft.
2. Validar `operation = purchase`.
3. Capturar el número de factura del proveedor como un string único.
4. Generar desglose en `document_tax_summaries` (basado en lo ingresado en las líneas).
5. Actualizar documento:
   - `number_serie` (Ej: "FACT-2024-ABC-99")
   - `status=issued`
6. Guardar y confirmar.

## 4.4 UpdateDraftDocumentUseCase
- Solo permite editar si `status=draft`.
- Recalcula totales de cabecera desde lineas.

## 4.5 CancelDocumentUseCase
- Marca `status=cancelled`.
- Politica de negocio: definir si se permite cancelar solo `issued`.

## 5) Diseño DDD (sugerido)

### Entidades dominio
- `Document`
- `DocumentLine`

### DTOs dominio
- `CreateDocumentData`
- `UpdateDocumentData`
- `IssueDocumentData` (ventas)
- `RegisterPurchaseDocumentData` (compras)

### Repositorio dominio
- `DocumentRepositoryInterface`
  - `create(Document $entity): Document`
  - `update(Document $entity): Document`
  - `find(int $id): ?Document`
  - `delete/cancel(...)` segun politica

Regla: repositorio NO recibe DTOs.

## 6) API sugerida (fase inicial)
- `POST /api/documents` -> crear draft
- `GET /api/documents/{id}`
- `GET /api/documents` (filtros por status, fecha, tipo, partner, operation)
- `PUT /api/documents/{id}` -> update draft
- `POST /api/documents/{id}/issue` -> emitir venta (numeracion propia)
- `POST /api/documents/{id}/register-purchase` -> registrar compra (numero proveedor)
- `POST /api/documents/{id}/cancel` -> cancelar

## 7) Plan de implementacion por fases

### Fase 1: Base de datos
- Crear migracion `documents`.
- Crear migracion `document_lines`.
- Crear migracion `document_tax_summaries`.
- Agregar indices y uniques.

### Fase 2: Dominio + aplicacion
- Crear entidad `Document` y `DocumentLine`.
- Crear interfaces de repositorio.
- Implementar `CreateDraftDocumentUseCase`, `IssueDocumentUseCase`, `RegisterPurchaseDocumentUseCase`.

### Fase 3: Infraestructura
- Implementar repositorio Eloquent.
- Manejar transaccion y lock en emision de venta.

### Fase 4: HTTP
- Crear FormRequests.
- Crear `DocumentCrudController` y acciones `issue` + `register-purchase`.
- Crear Resources para respuesta.

### Fase 5: pruebas
- Feature tests:
- crea draft
- emite venta y genera numero secuencial
- no permite emitir venta sin serie
- registra compra con numero proveedor
- no permite registrar compra sin `number_serie`
- no permite editar issued
- concurrencia basica de emision de venta (si aplica)

## 8) Riesgos y mitigacion
- Riesgo: numeracion duplicada en concurrencia de venta.
  - Mitigacion: `DB::transaction + lockForUpdate + unique index`.
- Riesgo: inconsistencia `document_type_id` vs `number_series_id` en venta.
  - Mitigacion: validacion en UseCase antes de emitir.
- Riesgo: perder numero fiscal real de compra.
  - Mitigacion: persistir el numero de proveedor en `number_serie` como dato obligatorio en el proceso de registro de compra.
- Riesgo: perdida historica por cambios en partner/item.
  - Mitigacion: snapshot en `documents` y `document_lines`.

## 9) Dudas para cerrar antes de codificar
1. Estados definitivos del documento (`draft/issued/cancelled/...`).
2. Si `partner_id` sera obligatorio en todos los tipos.
3. Formato final de `number_serie` (ej: `INV-A-2026-000001`).
4. Politica de edicion: si `issued` es 100% inmutable.
5. Si se requiere soporte multi-moneda desde v1.
6. Confirmar obligatoriedad de `number_serie` al registrar compras.
7. Definir si compras tendran tambien numeracion interna opcional (adicional al numero proveedor).

## 10) Recomendacion final
Implementar primero flujo minimo robusto:

- Crear draft
- Emitir ventas con numeracion segura
- Registrar compras con numero proveedor
- Bloquear edicion de emitidos

Luego ampliar con impuestos avanzados, pagos y trazabilidad extra.
