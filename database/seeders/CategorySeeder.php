<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companyId = 1;

        $categories = [
            'Tecnología' => [
                'Computadoras' => 'Laptops, Desktops y Servidores',
                'Periféricos' => 'Teclados, Mouses, Monitores',
                'Componentes' => 'Discos Duros, RAM, Tarjetas de Video',
                'Redes' => 'Routers, Switches, Cableado',
                'Software' => 'Licencias, Antivirus, Sistemas Operativos',
            ],
            'Mobiliario' => [
                'Sillas' => 'Ergonómicas, Ejecutivas, Gamer',
                'Escritorios' => 'De pie, Esquineros, Modulares',
                'Almacenamiento' => 'Estanterías, Archiveros',
                'Accesorios' => 'Soportes de monitor, Lámparas',
            ],
            'Servicios Profesionales' => [
                'Consultoría' => 'Asesoría estratégica y técnica',
                'Desarrollo' => 'Desarrollo de software a medida',
                'Soporte Técnico' => 'Mantenimiento y reparación',
                'Capacitación' => 'Cursos y talleres',
            ],
            'Oficina' => [
                'Papelería' => 'Papel, Bolígrafos, Carpetas',
                'Consumibles' => 'Tinta, Tóner, Cartuchos',
                'Limpieza' => 'Artículos de limpieza y mantenimiento',
            ],
        ];

        foreach ($categories as $parentName => $children) {
            $parent = \App\Models\Category::firstOrCreate(
                ['company_id' => $companyId, 'name' => $parentName],
                ['description' => "Categoría principal de $parentName", 'is_active' => true]
            );

            foreach ($children as $childName => $description) {
                \App\Models\Category::firstOrCreate(
                    ['company_id' => $companyId, 'name' => $childName, 'parent_id' => $parent->id],
                    ['description' => $description, 'is_active' => true]
                );
            }
        }
    }
}
