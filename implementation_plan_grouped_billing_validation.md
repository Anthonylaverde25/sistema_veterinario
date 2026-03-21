# Plan de Implementación: Validación de Albaranes en Facturación Agrupada

**Responsable:** JARVIS (AI Agent)
**Aprobado por:** Señor Anthony

## 🎯 Contexto y Problema
Actualmente, el sistema de facturación agrupada presenta tres debilidades críticas:
1. El backend ignora el filtro `status` enviado por el frontend (busca `status_key`).
2. El backend ignora el flag `only_billable`, devolviendo potencialmente albaranes ya facturados.
3. No existe una validación que impida facturar albaranes en estado "borrador" (sin número de serie oficial).

## 🚀 Acciones

### 1. Backend (`apiFinal`)
- **Controlador (`DocumentCrudController.php`):** Mapear el parámetro `status` a `status_key` antes de pasarlo al servicio.
- **Repositorio (`EloquentDocumentRepositoryCrud.php`):** 
    - Implementar lógica para el flag `only_billable`.
    - Un albarán se considera facturable si:
        - Su `document_type_code` es 'DLV'.
        - Tiene un `number_serie` asignado (no nulo).
        - Tiene al menos una línea con `quantity > processed_quantity`.
- **Caso de Uso (`BatchConvertDocumentsUseCase.php`):** Añadir validación para que no se procesen documentos en estado 'draft'.

### 2. Frontend (`erpViteReact`)
- Verificar que las peticiones a la API incluyan los parámetros correctos (ya verificado, el frontend envía `status` y `only_billable`).

## 🧪 Validación (Estrategia)
1. Intentar listar albaranes en la pantalla de Facturación Agrupada y verificar que NO aparezcan borradores.
2. Verificar que solo aparezcan albaranes con número de serie.
3. Verificar que albaranes totalmente facturados (`processed_quantity == quantity` en todas las líneas) desaparezcan de la lista.
4. Ejecutar `laravel-doctor` para asegurar calidad de código.

---
*JARVIS Protocol: "Elegancia técnica y precisión funcional".*
