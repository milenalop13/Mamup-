<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PospartoSeeder extends Seeder {
    public function run(): void {
        $temas = [
            ['categoria' => 'Recuperación Física', 'icono' => '🌿', 'titulo' => 'Descanso y cicatrización', 'contenido' => 'Es normal sentir cansancio. Intenta dormir cuando el bebé duerma.'],
            ['categoria' => 'Recuperación Física', 'icono' => '🌿', 'titulo' => 'Hemorragia posparto (loquios)', 'contenido' => 'Es el sangrado normal después del parto. Usa toallas sanitarias especiales.'],
            ['categoria' => 'Lactancia Materna', 'icono' => '🤱', 'titulo' => 'Primeros días de lactancia', 'contenido' => 'El calostro es el primer alimento. No te preocupes si al principio es poco.'],
        ];

        foreach ($temas as $t) {
            DB::table('consejos_posparto')->insert(array_merge($t, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}