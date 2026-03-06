<?php

namespace App\Domain\Exceptions;

class DocumentImmutableException extends \DomainException
{
    public function __construct(string $statusKey, string $documentTypeName = '')
    {
        $context = $documentTypeName ? " ({$documentTypeName})" : '';
        parent::__construct(
            "El documento{$context} no puede ser editado en estado '{$statusKey}'. " .
            "Utilice acciones compensatorias (Devolución, Factura Rectificativa) para realizar correcciones."
        );
    }
}
