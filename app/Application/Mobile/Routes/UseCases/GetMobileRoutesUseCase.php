<?php

declare(strict_types=1);

namespace App\Application\Mobile\Routes\UseCases;

use App\Models\Route as EloquentRoute;

class GetMobileRoutesUseCase
{
    /**
     * Get routes assigned to the authenticated employee.
     *
     * @return array<int, array<string, mixed>>
     */
    public function execute(int $employeeId): array
    {
        $routes = EloquentRoute::forActiveCompany()
            ->where('employee_id', $employeeId)
            ->with([
                'employee',
                'documents.status',
                'documents.lines',
                'documents.partner.addresses',
                'documents.partner.contacts',
            ])
            ->get();

        return $routes->map(function (\Illuminate\Database\Eloquent\Model $modelRoute): array {
            /** @var EloquentRoute $route */
            $route = $modelRoute;

            /** @var \App\Models\Employee|null $employee */
            $employee = $route->employee;

            $documents = $route->documents->map(function (\Illuminate\Database\Eloquent\Model $modelDoc): array {
                /** @var \App\Models\Document $doc */
                $doc = $modelDoc;

                /** @var object{sort_order: int, delivery_status: string, delivery_notes: string|null, delivered_at: string|null}|null $pivot */
                $pivot = $doc->getAttribute('pivot');

                /** @var \App\Models\DocumentStatus|null $status */
                $status = $doc->status;

                /** @var \App\Models\Partner|null $partner */
                $partner = $doc->partner;

                /** @var \App\Models\Address|null $address */
                $address = $partner ? $partner->addresses->first() : null;

                /** @var \App\Models\Contact|null $contact */
                $contact = $partner ? $partner->contacts->first() : null;

                $lines = $doc->lines->map(function (\Illuminate\Database\Eloquent\Model $modelLine): array {
                    /** @var \App\Models\DocumentLine $line */
                    $line = $modelLine;

                    return [
                        'id' => (string) $line->id,
                        'name' => $line->name ?? 'Concepto de Servicio',
                        'description' => $line->description,
                        'quantity' => (float) $line->quantity,
                        'processed_quantity' => (float) $line->quantity,
                        'unit_price' => (float) $line->unit_price,
                        'discount_percent' => (float) $line->discount_percent,
                        'line_subtotal' => (float) $line->line_subtotal,
                        'tax_amount' => (float) $line->tax_amount,
                        'line_total' => (float) $line->line_total,
                    ];
                })->all();

                return [
                    'id' => (string) $doc->id,
                    'code' => $doc->number_serie ?? $doc->external_reference ?? ('ALB-'.$doc->id),
                    'number_serie' => $doc->number_serie ?? '',
                    'title' => $doc->notes ?? 'Servicio Técnico',
                    'description' => $doc->notes ?? 'Sin descripción.',
                    'status' => $pivot ? $pivot->delivery_status : 'pending',
                    'client' => [
                        'id' => $partner ? (string) $partner->id : '0',
                        'name' => $doc->partner_snapshot['name'] ?? ($partner ? $partner->name : 'Consumidor Final'),
                        'phone' => $contact ? $contact->phone : '+34 600 000 000',
                        'email' => $contact ? $contact->email : 'cliente@empresa.com',
                        'address' => $address ? trim($address->street.' '.$address->street_2.', '.$address->city) : 'Calle Falsa 123',
                        'latitude' => $address ? (float) $address->latitude : 40.4167,
                        'longitude' => $address ? (float) $address->longitude : -3.7037,
                    ],
                    'subtotal' => (float) $doc->subtotal,
                    'tax_total' => (float) $doc->tax_total,
                    'total' => (float) $doc->total,
                    'total_paid' => 0.0,
                    'balance' => (float) $doc->total,
                    'issue_date' => $doc->issue_date ? $doc->issue_date->toDateString() : '',
                    'due_date' => $doc->due_date ? $doc->due_date->toDateString() : '',
                    'estimated_duration_minutes' => 60,
                    'scheduled_time' => '10:00',
                    'notes' => $pivot ? $pivot->delivery_notes : null,
                    'is_signed' => $pivot ? ($pivot->delivery_status === 'delivered') : false,
                    'priority' => 'medium',
                    'lines' => $lines,
                    'images' => [],
                ];
            })->all();

            return [
                'id' => (string) $route->id,
                'company_id' => $route->company_id,
                'code' => $route->code,
                'status' => $route->status->value,
                'employee_id' => $route->employee_id,
                'notes' => $route->notes,
                'created_by' => $route->created_by,
                'updated_by' => $route->updated_by,
                'created_at' => $route->created_at ? $route->created_at->toIso8601String() : null,
                'updated_at' => $route->updated_at ? $route->updated_at->toIso8601String() : null,
                'employee' => $employee ? [
                    'id' => $employee->id,
                    'full_name' => $employee->first_name.' '.$employee->last_name,
                ] : null,
                'documents' => $documents,
            ];
        })->all();
    }
}
