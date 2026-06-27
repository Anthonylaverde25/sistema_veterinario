<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CurrencySeeder::class,
            CompanySeeder::class,
            ModuleSeeder::class,
            FileTypeSeeder::class,
            UserSeeder::class,
            DepartmentSeeder::class,
            JobPositionSeeder::class,
            DepartmentFileSeeder::class,
            PaymentMethodSeeder::class,
            CashRegisterSeeder::class,
            StoreSeeder::class,
            DocumentTypeSeeder::class,
            DocumentStatusSeeder::class,
            NumberSeriesSeeder::class,
            TaxTypeSeeder::class,
            TaxRateSeeder::class,
            FamilySeeder::class,
            PartnerSeeder::class,
            UnitTypeSeeder::class,
            UnitSeeder::class,
            CategorySeeder::class,
            ItemSeeder::class,
            InventoryStockSeeder::class,
            StockMovementSeeder::class,
            DocumentSeeder::class,
            CancellationReasonSeeder::class,
            ItemReturnReasonSeeder::class,
            RectificationTypeSeeder::class,
            RectificationModalitySeeder::class,
            \Database\Seeders\Admin\AdminModuleSeeder::class,
            \Database\Seeders\Admin\AdminTenantCompanySeeder::class,
        ]);
    }
}
