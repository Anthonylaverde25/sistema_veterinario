<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Company;
use App\Models\Contact;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Empresa 1: Empresa Principal
        $ars = \App\Models\Currency::where('code', 'ARS')->first();
        $usd = \App\Models\Currency::where('code', 'USD')->first();

        $company1 = Company::create([
            'name' => 'Tech Solutions Argentina S.A.',
            'cif' => '30-71234567-8',
            'website' => 'https://techsolutions.com.ar',
            'brand_color' => '#007bff',
            'base_currency_id' => $ars->id ?? null,
        ]);

        $company1->settings()->create([
            'max_users' => 10,
            'timezone' => 'America/Argentina/Buenos_Aires',
        ]);

        // Crear direcciones para la empresa 1
        $company1->addresses()->createMany([
            [
                'street' => 'Av. Corrientes 1234',
                'street_2' => 'Piso 5, Oficina 502',
                'city' => 'Buenos Aires',
                'state' => 'CABA',
                'postal_code' => '1043',
                'country' => 'Argentina',
                'default' => true,
            ],
            [
                'street' => 'Av. Santa Fe 5678',
                'street_2' => 'Local 3',
                'city' => 'Buenos Aires',
                'state' => 'CABA',
                'postal_code' => '1425',
                'country' => 'Argentina',
                'default' => false,
            ],
            [
                'street' => 'Calle Florida 432',
                'street_2' => 'Local 12',
                'city' => 'Buenos Aires',
                'state' => 'CABA',
                'postal_code' => '1005',
                'country' => 'Argentina',
                'default' => false,
            ],
        ]);

        // Crear contactos para la empresa 1
        $company1->contacts()->createMany([
            [
                'email' => 'contacto@techsolutions.com.ar',
                'phone' => '+54 11 4567-8901',
                'default' => true,
            ],
            [
                'email' => 'ventas@techsolutions.com.ar',
                'phone' => '+54 11 4567-8902',
                'default' => false,
            ],
        ]);

        // Empresa 2
        $company2 = Company::create([
            'name' => 'Inversiones del Sur S.R.L.',
            'cif' => '30-65432109-4',
            'website' => 'https://inversiones-sur.com.ar',
            'brand_color' => '#28a745',
            'base_currency_id' => $ars->id ?? null,
        ]);

        $company2->settings()->create([
            'max_users' => 50, // Cliente VIP
            'timezone' => 'America/Argentina/Cordoba',
        ]);

        $company2->addresses()->createMany([
            [
                'street' => 'San Martín 987',
                'street_2' => null,
                'city' => 'Córdoba',
                'state' => 'Córdoba',
                'postal_code' => '5000',
                'country' => 'Argentina',
                'default' => true,
            ],
            [
                'street' => 'Av. Colón 456',
                'street_2' => 'Piso 1',
                'city' => 'Córdoba',
                'state' => 'Córdoba',
                'postal_code' => '5000',
                'country' => 'Argentina',
                'default' => false,
            ],
            [
                'street' => 'Bv. Chacabuco 123',
                'street_2' => null,
                'city' => 'Córdoba',
                'state' => 'Córdoba',
                'postal_code' => '5000',
                'country' => 'Argentina',
                'default' => false,
            ],
        ]);

        // Crear contactos para la empresa 2
        $company2->contacts()->create([
            'email' => 'info@inversiones-sur.com.ar',
            'phone' => '+54 351 123-4567',
            'default' => true,
        ]);

        // Empresa 3
        $company3 = Company::create([
            'name' => 'Comercial Norte S.A.',
            'cif' => '30-98765432-1',
            'website' => null,
            'brand_color' => '#dc3545',
        ]);

        $company3->settings()->create([
            // Defaults will be used (3 users, etc)
        ]);

        $company3->addresses()->createMany([
            [
                'street' => 'Belgrano 456',
                'street_2' => 'Galpón 2',
                'city' => 'Rosario',
                'state' => 'Santa Fe',
                'postal_code' => '2000',
                'country' => 'Argentina',
                'default' => true,
            ],
            [
                'street' => 'Mitre 789',
                'street_2' => null,
                'city' => 'Rosario',
                'state' => 'Santa Fe',
                'postal_code' => '2001',
                'country' => 'Argentina',
                'default' => false,
            ],
            [
                'street' => 'Laprida 321',
                'street_2' => 'Oficina Central',
                'city' => 'Rosario',
                'state' => 'Santa Fe',
                'postal_code' => '2002',
                'country' => 'Argentina',
                'default' => false,
            ],
        ]);

        // Crear contactos para la empresa 3
        $company3->contacts()->createMany([
            [
                'email' => 'administracion@comercialnorte.com',
                'phone' => '+54 341 555-1234',
                'default' => true,
            ],
            [
                'email' => 'logistica@comercialnorte.com',
                'phone' => '+54 341 555-1235',
                'default' => false,
            ],
            [
                'email' => 'ventas@comercialnorte.com',
                'phone' => '+54 341 555-1236',
                'default' => false,
            ],
        ]);

        // Empresa 4
        $company4 = Company::create([
            'name' => 'Logística Express S.A.',
            'cif' => '30-11223344-5',
            'website' => 'https://logisticaexpress.com.ar',
            'brand_color' => '#ffc107',
        ]);

        $company4->settings()->create([
            'max_users' => 5,
        ]);

        $company4->addresses()->createMany([
            [
                'street' => 'Ruta Nacional 9, Km 45',
                'street_2' => 'Parque Industrial',
                'city' => 'Pilar',
                'state' => 'Buenos Aires',
                'postal_code' => '1629',
                'country' => 'Argentina',
                'default' => true,
            ],
            [
                'street' => 'Calle 10, Lote 5',
                'street_2' => null,
                'city' => 'Pilar',
                'state' => 'Buenos Aires',
                'postal_code' => '1629',
                'country' => 'Argentina',
                'default' => false,
            ],
            [
                'street' => 'Av. Tratado del Pilar 200',
                'street_2' => 'Oficina 10',
                'city' => 'Pilar',
                'state' => 'Buenos Aires',
                'postal_code' => '1630',
                'country' => 'Argentina',
                'default' => false,
            ],
        ]);

        // Crear contactos para la empresa 4
        $company4->contacts()->createMany([
            [
                'email' => 'despacho@logisticaexpress.com.ar',
                'phone' => '+54 230 456-7890',
                'default' => true,
            ],
            [
                'email' => 'atencion@logisticaexpress.com.ar',
                'phone' => '+54 230 456-7891',
                'default' => false,
            ],
        ]);

        // Empresa 5
        $company5 = Company::create([
            'name' => 'Servicios Profesionales del Oeste',
            'cif' => '30-55667788-9',
            'website' => null,
            'brand_color' => '#17a2b8',
            'base_currency_id' => $usd->id ?? null,
        ]);

        $company5->settings()->create([
            // Defaults
        ]);

        $company5->addresses()->createMany([
            [
                'street' => 'Av. Rivadavia 12345',
                'street_2' => null,
                'city' => 'Mendoza',
                'state' => 'Mendoza',
                'postal_code' => '5500',
                'country' => 'Argentina',
                'default' => true,
            ],
            [
                'street' => 'San Juan 678',
                'street_2' => 'Piso 3',
                'city' => 'Mendoza',
                'state' => 'Mendoza',
                'postal_code' => '5501',
                'country' => 'Argentina',
                'default' => false,
            ],
            [
                'street' => 'Las Heras 432',
                'street_2' => null,
                'city' => 'Mendoza',
                'state' => 'Mendoza',
                'postal_code' => '5500',
                'country' => 'Argentina',
                'default' => false,
            ],
        ]);

        // Crear contactos para la empresa 5
        $company5->contacts()->createMany([
            [
                'email' => 'contacto@serviciosprofoeste.com',
                'phone' => '+54 261 789-0123',
                'default' => true,
            ],
            [
                'email' => 'consultoria@serviciosprofoeste.com',
                'phone' => '+54 261 789-0124',
                'default' => false,
            ],
        ]);

        // Empresa 6: Distribuidora Solo Ventas S.A.
        $company6 = Company::create([
            'name' => 'Distribuidora Solo Ventas S.A.',
            'cif' => '30-11111111-6',
            'website' => 'https://soloventas.com.ar',
            'brand_color' => '#6f42c1',
            'base_currency_id' => $ars->id ?? null,
        ]);

        $company6->settings()->create([
            'max_users' => 5,
        ]);

        $company6->addresses()->create([
            'street' => 'Av. Independencia 600',
            'street_2' => null,
            'city' => 'Mar del Plata',
            'state' => 'Buenos Aires',
            'postal_code' => '7600',
            'country' => 'Argentina',
            'default' => true,
        ]);

        $company6->contacts()->create([
            'email' => 'administracion@soloventas.com.ar',
            'phone' => '+54 223 456-7890',
            'default' => true,
        ]);

        // Empresa 7: Importadora Solo Compras S.R.L.
        $company7 = Company::create([
            'name' => 'Importadora Solo Compras S.R.L.',
            'cif' => '30-22222222-7',
            'website' => 'https://solocompras.com.ar',
            'brand_color' => '#fd7e14',
            'base_currency_id' => $ars->id ?? null,
        ]);

        $company7->settings()->create([
            'max_users' => 5,
        ]);

        $company7->addresses()->create([
            'street' => 'Av. de Mayo 700',
            'street_2' => null,
            'city' => 'Buenos Aires',
            'state' => 'CABA',
            'postal_code' => '1084',
            'country' => 'Argentina',
            'default' => true,
        ]);

        $company7->contacts()->create([
            'email' => 'compras@solocompras.com.ar',
            'phone' => '+54 11 9876-5432',
            'default' => true,
        ]);

        $this->command->info('✅ Se crearon 7 empresas con sus direcciones y contactos asociados');
        $this->command->info('📍 Total de direcciones creadas: '.Address::count());
        $this->command->info('📧 Total de contactos creados: '.Contact::count());
    }
}
