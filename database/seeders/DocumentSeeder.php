<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Currency;
use App\Models\Document;
use App\Models\DocumentLine;
use App\Models\DocumentLineTax;
use App\Models\DocumentType;
use App\Models\Item;
use App\Models\NumberSeries;
use App\Models\Partner;
use App\Models\TaxRate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = Company::all();
        if ($companies->isEmpty()) {
            return;
        }

        $currentYear = now()->year;

        foreach ($companies as $company) {
            $users = User::where('active_company_id', $company->id)->get();
            if ($users->isEmpty()) {
                $users = User::all();
            }

            $partners = Partner::where('company_id', $company->id)->get();
            $items = Item::where('company_id', $company->id)->get();
            $currencies = Currency::all();
            $docTypes = DocumentType::all();

            $vats = TaxRate::whereHas('taxType', fn ($q) => $q->where('code', 'vat'))->get();
            $withholdings = TaxRate::whereHas('taxType', fn ($q) => $q->where('code', 'withholding'))->get();

            // Create 10 documents per company (5 companies * 10 = 50 total)
            for ($i = 1; $i <= 10; $i++) {
                $operation = ($i % 2 === 0) ? 'sale' : 'purchase';
                $user = $users->random();
                $partner = $partners->isNotEmpty() ? $partners->random() : null;
                $currency = $currencies->random();

                // Filtrar los tipos de documentos según la operación
                $module = ($operation === 'sale') ? 'SALES' : 'PURCHASES';
                $filteredDocTypes = $docTypes->where('module', $module);

                if ($filteredDocTypes->isEmpty()) {
                    continue;
                }

                $docType = $filteredDocTypes->random();

                $year = $currentYear;
                $series = null;
                $number = $i; // Simplified incremental for seeder
                $numberSerie = null;
                $seriesId = null;

                if ($operation === 'sale') {
                    // Validamos si hay una serie para este tipo de documento
                    $numberSeriesModel = NumberSeries::where('company_id', $company->id)
                        ->where('document_type_id', $docType->id)
                        ->first();

                    $seriesId = $numberSeriesModel?->id;
                    $series = $numberSeriesModel?->name ?? 'A'; // Predeterminado 'A' si no hay serie
                    $numberSerie = "{$series}-".str_pad($number, 6, '0', STR_PAD_LEFT);
                } else {
                    // Para compras, el número principal es del proveedor, pero podemos llevar un control interno
                    $series = 'PUR';
                    $numberSerie = 'FACT-'.strtoupper(bin2hex(random_bytes(2))).'-'.rand(100, 999);
                }

                // Retrieve a valid random status from the mapped statuses for this docType
                $availableStatuses = $docType->statuses;
                $documentStatus = $availableStatuses->isNotEmpty() ? $availableStatuses->random() : null;
                $statusKey = $documentStatus ? $documentStatus->key : 'draft';

                $document = Document::create([
                    'company_id' => $company->id,
                    'document_type_id' => $docType->id,
                    'number_series_id' => $seriesId,
                    'operation' => $operation,
                    'item_type' => rand(0, 10) > 3 ? 'product' : 'service',
                    'partner_id' => $partner?->id,
                    'document_status_id' => $documentStatus?->id,
                    'issue_date' => now()->subDays(rand(0, 30)),
                    'due_date' => now()->addDays(rand(10, 60)),
                    'year' => $year,
                    'series' => $series,
                    'number' => $number,
                    'currency_id' => $currency->id,
                    'number_serie' => $numberSerie,
                    'created_by' => $user->id,
                    'issued_by' => $statusKey !== 'draft' ? $user->id : null,
                    'updated_by' => rand(0, 10) > 5 ? $users->random()->id : null,
                    'cancelled_by' => $statusKey === 'cancelled' ? $users->random()->id : null,
                    'cancelled_at' => $statusKey === 'cancelled' ? now()->subMinutes(rand(1, 1000)) : null,
                    'partner_snapshot' => ['name' => $partner?->name],
                    'billing_snapshot' => ['tax_id' => 'ID-'.rand(1000, 9999), 'address' => 'Fake St '.rand(1, 100)],
                ]);

                $numLines = rand(1, 4);
                $docSubtotal = 0;
                $docTaxTotal = 0;
                $docSummaries = [];

                for ($l = 1; $l <= $numLines; $l++) {
                    $item = $items->isNotEmpty() ? $items->random() : null;
                    $qty = rand(1, 5);
                    $price = rand(50, 500);
                    $lineSubtotal = $qty * $price;

                    $line = DocumentLine::create([
                        'document_id' => $document->id,
                        'item_id' => $item?->id,
                        'name' => $item?->name ?? "Product $l",
                        'quantity' => $qty,
                        'unit_price' => $price,
                        'line_subtotal' => $lineSubtotal,
                        'line_total' => $lineSubtotal,
                    ]);

                    $lineTaxSum = 0;

                    // IVA
                    if ($vats->isNotEmpty()) {
                        $vat = $vats->random();
                        $taxAmount = $lineSubtotal * ($vat->percentage / 100);
                        $lineTaxSum += $taxAmount;

                        $this->createLineTax($line, $vat, 'add', $lineSubtotal, $taxAmount);
                        $this->updateSummary($docSummaries, $vat, 'add', $lineSubtotal, $taxAmount);
                    }

                    // Retención (Random)
                    if (rand(0, 10) > 7 && $withholdings->isNotEmpty()) {
                        $ret = $withholdings->random();
                        $taxAmount = $lineSubtotal * ($ret->percentage / 100);
                        $lineTaxSum -= $taxAmount;

                        $this->createLineTax($line, $ret, 'subtract', $lineSubtotal, $taxAmount);
                        $this->updateSummary($docSummaries, $ret, 'subtract', $lineSubtotal, $taxAmount);
                    }

                    $line->update([
                        'tax_amount' => $lineTaxSum,
                        'line_total' => $lineSubtotal + $lineTaxSum,
                    ]);

                    $docSubtotal += $lineSubtotal;
                    $docTaxTotal += $lineTaxSum;
                }

                $document->update([
                    'subtotal' => $docSubtotal,
                    'tax_total' => $docTaxTotal,
                    'total' => $docSubtotal + $docTaxTotal,
                ]);

                foreach ($docSummaries as $summaryData) {
                    $document->taxSummaries()->create($summaryData);
                }
            }

            // --- Create random document relations (Trazabilidad) ---
            $docs = Document::where('company_id', $company->id)->get();
            if ($docs->count() >= 2) {
                // Link Albaranes to Invoices (Batch Conversion Example)
                $albaranes = $docs->filter(fn ($d) => in_array($d->documentType->code, ['DLV', 'PDLV']));
                $invoices = $docs->filter(fn ($d) => in_array($d->documentType->code, ['INV', 'PINV']));

                if ($albaranes->isNotEmpty() && $invoices->isNotEmpty()) {
                    $invoice = $invoices->first();
                    $selectedAlbaranes = $albaranes->take(2);
                    foreach ($selectedAlbaranes as $alb) {
                        DB::table('document_links')->insert([
                            'parent_document_id' => $alb->id,
                            'child_document_id' => $invoice->id,
                            'relation_type' => 'conversion',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        }
    }

    private function createLineTax($line, $rate, $op, $base, $amount)
    {
        DocumentLineTax::create([
            'document_line_id' => $line->id,
            'tax_rate_id' => $rate->id,
            'name' => $rate->name,
            'percentage' => $rate->percentage,
            'tax_operation' => $op,
            'base_amount' => $base,
            'tax_amount' => $amount,
        ]);
    }

    private function updateSummary(&$summaries, $rate, $op, $base, $amount)
    {
        $key = $rate->id;
        if (! isset($summaries[$key])) {
            $summaries[$key] = [
                'tax_rate_id' => $rate->id,
                'name' => $rate->name,
                'rate' => $rate->percentage,
                'tax_operation' => $op,
                'base_amount' => 0,
                'tax_amount' => 0,
            ];
        }
        $summaries[$key]['base_amount'] += $base;
        $summaries[$key]['tax_amount'] += $amount;
    }
}
