<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Partners: CIF y VAT_NUMBER únicos por empresa
        Schema::table('partners', function (Blueprint $table) {
            $table->unique(['company_id', 'cif'], 'partners_company_cif_unique');
            $table->unique(['company_id', 'vat_number'], 'partners_company_vat_unique');
        });

        // Companies: CIF único global
        Schema::table('companies', function (Blueprint $table) {
            $table->unique('cif', 'companies_cif_unique');
        });

        // Contacts: Email único por entidad (polimórfica)
        Schema::table('contacts', function (Blueprint $table) {
            $table->unique(['contactable_type', 'contactable_id', 'email'], 'contacts_entity_email_unique');
        });

        // Bank Accounts: Número de cuenta único por entidad (polimórfica)
        Schema::table('bank_accounts', function (Blueprint $table) {
            $table->unique(['bankable_type', 'bankable_id', 'account_number'], 'bank_accounts_entity_number_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->dropUnique('partners_company_cif_unique');
            $table->dropUnique('partners_company_vat_unique');
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->dropUnique('companies_cif_unique');
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->dropUnique('contacts_entity_email_unique');
        });

        Schema::table('bank_accounts', function (Blueprint $table) {
            $table->dropUnique('bank_accounts_entity_number_unique');
        });
    }
};
