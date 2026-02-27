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
            FileTypeSeeder::class,
            UserSeeder::class,
            DepartmentSeeder::class,
            DepartmentFileSeeder::class,
            PaymentMethodSeeder::class,
            StoreSeeder::class,
            BankAccountSeeder::class,
            DocumentCategorySeeder::class,
            DocumentTypeSeeder::class,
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
        ]);
    }
}
