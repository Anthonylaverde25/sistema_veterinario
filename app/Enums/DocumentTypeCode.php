<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Enumeración para los códigos de tipos de documento oficiales.
 *
 * Centraliza los códigos hardcoded para evitar errores tipográficos
 * y mejorar la trazabilidad en todo el sistema.
 */
enum DocumentTypeCode: string
{
    // Ventas (Sales)
    case QUOTE = 'QUO';             // Presupuesto
    case PURCHASE_ORDER = 'PORD';   // Pedido de Venta
    case DELIVERY_NOTE = 'DLV';     // Albarán de Venta
    case INVOICE = 'INV';           // Factura de Venta
    case CREDIT_NOTE = 'CRN';        // Factura Rectificativa (Venta)
    case TICKET = 'TKT';            // Ticket / Comprobante Simplificado (POS)

    // Compras (Purchases)
    case PURCHASE_QUOTE = 'PQUO';   // Presupuesto de Compra
    case PURCHASE_DELIVERY_NOTE = 'PDLV'; // Albarán de Compra
    case PURCHASE_INVOICE = 'PINV'; // Factura de Compra
    case PURCHASE_CREDIT_NOTE = 'PCN'; // Factura Rectificativa (Compra)

    // Logística / Otros
    case STOCK_DELIVERY = 'SDLV';   // Albarán de Stock / Traspaso
    case PRODUCTION_ORDER = 'PRORD'; // Orden de Producción
}
