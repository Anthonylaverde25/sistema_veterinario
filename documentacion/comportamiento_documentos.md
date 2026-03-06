# Sistema de Documentos Transaccionales

Este documento resume la lógica de comportamiento de los documentos en el ERP. 

> [!IMPORTANT]
> En este contexto, **"Documentos"** se refiere estrictamente a registros de transacciones comerciales (ventas y compras). No deben confundirse con documentos de identidad (DNI, Pasaporte) ni con documentos puramente operativos o administrativos que no tengan una naturaleza contable o de inventario.

## 1. DocumentType (La Matriz)
El `DocumentType` es la entidad que define qué **puede** ser un documento y cómo debe comportarse.

*   **Módulos Principales**: Se agrupan principalmente en `SALES` (Ventas/Ingresos) y `PURCHASES` (Compras/Gastos).
*   **Códigos Identificadores**: 
    *   `INV`, `DLV`, `QUO` para Ventas.
    *   `PINV`, `PDLV`, `PORD` para Compras.
*   **Configuración (`settings`)**: Campo JSON que dicta la lógica de negocio:
    *   `affects_stock`: Indica si el documento debe mover inventario.
    *   `stock_direction`: Define si suma (`increment`) o resta (`decrement`).
    *   `is_financial`: Define si el documento impacta en cuentas por cobrar/pagar.
    *   `requires_partner`: Determina si el documento necesita obligatoriamente un Cliente o Proveedor asociado.


## 1.1 Documentos a emplear
A continuación se detallan los documentos nativos con los que trabaja el sistema, clasificados por su rol en el ciclo de compra/venta:

*   **Factura**: Documento fiscal principal. Disponible tanto para **Venta** como para **Compra**.
*   **Albarán / Remito**: Documento de entrega o recepción de mercancía. El sistema trata "Albarán" y "Remito" como el mismo concepto operativo. Disponible para **Venta** y **Compra**.
*   **Presupuesto**: Documento de valoración previa. Disponible para **Venta** y **Compra**.
*   **Ticket**: Comprobante simplificado. Disponible de momento únicamente para **Venta**.
*   **Pedido**: Formalización de solicitud de productos o servicios. Disponible de momento únicamente para **Compra**.

### Tabla de Códigos de Documento
A continuación se detallan los códigos (`code`) utilizados en la base de datos para cada tipo de documento:

| Tipo de Documento | Código Venta | Código Compra |
| :--- | :--- | :--- |
| **Factura** | `INV` | `PINV` |
| **Albarán** | `DLV` | `PDLV` |
| **Remito** | `REM` | - |
| **Presupuesto** | `QUO` | `PQUO`* |
| **Ticket** | `TKT` | - |
| **Pedido** | - | `PORD` |
| **Factura Rectificativa** | `CRN` | - |

*\*Nota: El código `PQUO` se asume para presupuestos de compra según la convención del sistema si no está explícitamente en el seeder.*

## 2. Document (La Instancia)
Es el registro individual de una transacción.

*   **Identidad**: Se vincula mediante `document_type_id`.
*   **Operación (`operation`)**: Campo técnico para filtrado rápido: `sale` o `purchase`.
    *   **Lógica de Seguridad**: El frontend **no** envía este campo. El backend lo determina automáticamente basándose en el atributo `module` del `DocumentType` seleccionado. Esto garantiza la integridad de los datos y evita que un tipo de venta se registre erróneamente como una compra.
*   **Estados Principales** (Adaptados al ciclo de vida de cada documento): 
    *   **Facturas de Venta**: Borrador (`draft`), Emitida / Abierta (`issued`), Parcialmente Cobrada (`partially_collected`), Cobrada (`collected`), Anulada / Rectificada (`cancelled`).
    *   **Facturas de Compra**: Borrador (`draft`), Validada / Abierta (`validated`), Parcialmente Pagada (`partially_paid`), Pagada (`paid`), Anulada / Cancelada (`cancelled`).
    *   **Albaranes de Venta**: Borrador (`draft`), Listo para Preparar (`ready`), En Tránsito (`shipped`), Entregado (`delivered`), Facturado (`invoiced`), Cancelado (`cancelled`).
    *   **Albaranes de Compra**: Borrador (`draft`), Recibido (`delivered`), Facturado (`invoiced`), Cancelado (`cancelled`).
*   **Trazabilidad**: Registra quién creó, emitió, actualizó o anuló el documento mediante campos `_by` y `_at`.

## 3. Resumen de Agrupación
| Categoría | Módulo | Operación | Tipos Comunes |
| :--- | :--- | :--- | :--- |
| **Ingresos** | `SALES` | `sale` | Factura, Albarán, Presupuesto |
| **Gastos** | `PURCHASES` | `purchase` | Factura de Compra, Pedido |
