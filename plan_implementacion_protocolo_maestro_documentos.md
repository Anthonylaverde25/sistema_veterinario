# 📋 Plan de Implementación: Protocolo Maestro de Flujo de Documentos

Este plan detalla la ejecución técnica para unificar el ciclo de vida de los documentos (Presupuestos, Albaranes, Facturas) integrando logística, fiscalidad y finanzas.

**Autor:** JARVIS (AI Assistant)
**Aprobación:** Señor Anthony
**Estado:** Pendiente de Aprobación

---

## 🎯 Objetivos
1.  **Estandarización de Estados:** Implementar la jerarquía `Borrador -> Validado -> [Entregado/Emitido] -> ... -> Facturado/Cobrado`.
2.  **Control de Reversibilidad:** Permitir el puente `Borrador ↔ Validado` para correcciones técnicas.
3.  **Inmutabilidad Transaccional:** Bloqueo estricto tras la ejecución comercial.
4.  **Cascada de Saneamiento:** Distribución inteligente de pagos desde Albaranes hacia Facturas hijas.
5.  **Cierre Automático:** Trigger para facturación final por consignación total.

---

## 🛠️ Fase 1: Backend (apiFinal)

### 1.1 Estructura de Datos y Estados
- **Acción:** Actualizar `DocumentStatusSeeder`.
    - Crear el estado `pending_invoice` (Pendiente de Facturar).
    - Renombrar o ajustar `approved` por `validated` en flujos de Factura si es necesario (manteniendo compatibilidad).
    - Actualizar la tabla pivot `document_type_status` para reflejar las nuevas transiciones permitidas.
- **Validación:** Ejecutar el seeder y verificar la tabla `document_statuses`.

### 1.2 Lógica de Negocio en el Dominio
- **Entidad `Document`:**
    - Actualizar `canBeInvoiced()` para incluir el estado `pending_invoice`.
    - Añadir métodos de ayuda para identificar si un documento está en estado "comercialmente ejecutable" (`delivered` o `issued`).
- **Caso de Uso `UpdateDocumentUseCase`:**
    - **Regla Borrador ↔ Validado:** Permitir edición total en `draft` y edición parcial (campos no críticos: notas, referencias externas, fechas de vencimiento) en `validated`.
    - **Regla de Inmutabilidad:** Bloquear cualquier cambio en líneas o importes una vez el estado sea `>= delivered` o `>= issued`.
    - **Rollback Protection:** Mantener la restricción de no volver a `draft` si existen documentos hijos.

### 1.3 Finanzas e Inteligencia de Pagos
- **Caso de Uso `RecordPaymentUseCase` (Cascada de Saneamiento):**
    - **Estrategia Split (Recomendada):** Al recibir un pago para un Albarán:
        1. Identificar facturas hijas con `balance > 0`.
        2. Crear registros de `document_payments` vinculados a las facturas hasta agotarlas.
        3. El remanente se registra como un pago vinculado al Albarán (Saldo en Reserva).
    - **Trigger de Cierre Forzado:** Si tras un pago, el `total_reserva` del Albarán + `total_facturado` >= `total_documento`, disparar un evento para generar la factura final (opcional en esta fase o manual mediante un botón de "Cerrar y Facturar").

---

## 🎨 Fase 2: Frontend (erpViteReact)

### 2.1 Visualización y UX
- **Componentes de Estado:** Actualizar el mapeo de colores e iconos para incluir `pending_invoice`.
- **Formulario de Edición:**
    - Implementar lógica de "Solo Lectura" condicionada al estado.
    - Si el estado es `validated`, deshabilitar selectores de productos y cantidades, pero permitir edición de campos informativos.
    - Si el estado es `delivered` / `issued`, deshabilitar todo el formulario excepto el registro de pagos/devoluciones.

### 2.2 Gestión de Pagos
- **Interfaz de Consignación:** Al registrar un pago en un Albarán, mostrar un resumen de la "Cascada Sugerida" (ej: "Se aplicarán $30 a la factura F-2024-001 y $20 quedarán en reserva").

---

## 🛡️ Fase 3: Validación y Calidad
1.  **Pruebas Unitarias (Backend):**
    - Test de transición `draft` -> `validated` -> `draft`.
    - Test de error al intentar editar líneas en `delivered`.
    - Test de "Cascada de Saneamiento": Verificar que un pago de $50 se divide correctamente entre factura hija y albarán.
2.  **Herramientas Obligatorias:**
    - Ejecutar `laravel-doctor` (Larastan + Pint).
    - Ejecutar `react-doctor` en el frontend.

---

## 📅 Cronograma Sugerido
1.  **Día 1:** Refactorización de Estados y Semillas + Lógica de Inmutabilidad en Dominio.
2.  **Día 2:** Implementación de Cascada de Saneamiento en `RecordPaymentUseCase`.
3.  **Día 3:** Ajustes en Frontend y Validación Final.

---

**Señor Anthony, ¿está de acuerdo con este plan para proceder con la Fase 1?**
