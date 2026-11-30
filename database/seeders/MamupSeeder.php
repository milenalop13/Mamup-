<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MamupSeeder extends Seeder {
    public function run(): void {
        // VACUNAS
        $vacunas = [
            ['nombre' => 'Toxoide Tetánico-Diftérico (Td)', 'dirigido_a' => 'madre', 'edad_recomendada' => 'Semanas 27-36', 'descripcion' => 'Protege contra el tétanos y la difteria.'],
            ['nombre' => 'Vacuna contra la Influenza', 'dirigido_a' => 'madre', 'edad_recomendada' => 'Cualquier semana', 'descripcion' => 'Reduce el riesgo de complicaciones graves por gripe.'],
            ['nombre' => 'Vacuna contra la Tosferina (Tdap)', 'dirigido_a' => 'madre', 'edad_recomendada' => 'Semanas 27-36', 'descripcion' => 'Protege al bebé en sus primeros meses.'],
            ['nombre' => 'BCG', 'dirigido_a' => 'bebe', 'edad_recomendada' => 'Recién nacido', 'descripcion' => 'Protege contra la tuberculosis.'],
            ['nombre' => 'Hepatitis B (1ra dosis)', 'dirigido_a' => 'bebe', 'edad_recomendada' => 'Recién nacido', 'descripcion' => 'Primera dosis al nacer.'],
            ['nombre' => 'Pentavalente (1ra)', 'dirigido_a' => 'bebe', 'edad_recomendada' => '2 meses', 'descripcion' => 'Difteria, tétanos, tos ferina, Hib y Hepatitis B.'],
            ['nombre' => 'Polio (1ra)', 'dirigido_a' => 'bebe', 'edad_recomendada' => '2 meses', 'descripcion' => 'Protege contra la poliomielitis.'],
            ['nombre' => 'Neumococo (1ra)', 'dirigido_a' => 'bebe', 'edad_recomendada' => '2 meses', 'descripcion' => 'Protege contra neumonía y meningitis.'],
            ['nombre' => 'Rotavirus (1ra)', 'dirigido_a' => 'bebe', 'edad_recomendada' => '2 meses', 'descripcion' => 'Protege contra diarreas graves.'],
            ['nombre' => 'Pentavalente (2da)', 'dirigido_a' => 'bebe', 'edad_recomendada' => '4 meses', 'descripcion' => 'Refuerzo.'],
            ['nombre' => 'Polio (2da)', 'dirigido_a' => 'bebe', 'edad_recomendada' => '4 meses', 'descripcion' => 'Refuerzo.'],
            ['nombre' => 'Neumococo (2da)', 'dirigido_a' => 'bebe', 'edad_recomendada' => '4 meses', 'descripcion' => 'Refuerzo.'],
            ['nombre' => 'Rotavirus (2da)', 'dirigido_a' => 'bebe', 'edad_recomendada' => '4 meses', 'descripcion' => 'Refuerzo.'],
            ['nombre' => 'Pentavalente (3ra)', 'dirigido_a' => 'bebe', 'edad_recomendada' => '6 meses', 'descripcion' => 'Refuerzo.'],
            ['nombre' => 'Polio (3ra)', 'dirigido_a' => 'bebe', 'edad_recomendada' => '6 meses', 'descripcion' => 'Refuerzo.'],
            ['nombre' => 'Influenza (1ra)', 'dirigido_a' => 'bebe', 'edad_recomendada' => '6 meses', 'descripcion' => 'Primera dosis.'],
            ['nombre' => 'Influenza (2da)', 'dirigido_a' => 'bebe', 'edad_recomendada' => '7 meses', 'descripcion' => 'Segunda dosis.'],
            ['nombre' => 'Sarampión, Rubéola, Parotiditis (SRP)', 'dirigido_a' => 'bebe', 'edad_recomendada' => '12 meses', 'descripcion' => 'Triple viral.'],
            ['nombre' => 'Neumococo (Refuerzo)', 'dirigido_a' => 'bebe', 'edad_recomendada' => '12 meses', 'descripcion' => 'Refuerzo.'],
            ['nombre' => 'Varicela', 'dirigido_a' => 'bebe', 'edad_recomendada' => '15 meses', 'descripcion' => 'Protege contra la varicela.'],
            ['nombre' => 'Hepatitis A', 'dirigido_a' => 'bebe', 'edad_recomendada' => '18 meses', 'descripcion' => 'Protege contra la hepatitis A.'],
            ['nombre' => 'Pentavalente (Refuerzo)', 'dirigido_a' => 'bebe', 'edad_recomendada' => '18 meses', 'descripcion' => 'Refuerzo final.'],
            ['nombre' => 'Polio (Refuerzo)', 'dirigido_a' => 'bebe', 'edad_recomendada' => '18 meses', 'descripcion' => 'Refuerzo final.'],
        ];

        foreach ($vacunas as $v) {
            DB::table('vacunas')->insert(array_merge($v, ['created_at' => now(), 'updated_at' => now()]));
        }

        // CONSEJOS
        $consejos = [
            ['titulo' => 'Dormir bien en el 3er trimestre', 'contenido' => 'Usa almohadas de embarazo para apoyar la barriga. Duerme sobre el lado izquierdo para mejorar la circulación.', 'categoria' => 'Bienestar', 'icono' => '😴', 'rango_semanas' => 'Sem 28-40'],
            ['titulo' => 'Salud mental en el embarazo', 'contenido' => 'La ansiedad y los cambios de humor son normales. Practica mindfulness, habla sobre tus sentimientos.', 'categoria' => 'Bienestar', 'icono' => '🧠', 'rango_semanas' => 'Sem 1-40'],
            ['titulo' => 'Preparación para el parto', 'contenido' => 'Inscríbete en clases de preparación al parto. Aprenderás técnicas de respiración y posiciones.', 'categoria' => 'Parto', 'icono' => '📚', 'rango_semanas' => 'Sem 24-36'],
            ['titulo' => 'Yoga Prenatal', 'contenido' => 'El yoga prenatal fortalece el suelo pélvico, mejora la postura y reduce el estrés.', 'categoria' => 'Ejercicio', 'icono' => '🧘‍♀️', 'rango_semanas' => 'Sem 12-40'],
            ['titulo' => 'Alimentación equilibrada', 'contenido' => 'Incluye frutas, verduras, proteínas y lácteos. Evita alimentos crudos y alcohol.', 'categoria' => 'Nutrición', 'icono' => '🥗', 'rango_semanas' => 'Sem 1-40'],
        ];

        foreach ($consejos as $c) {
            DB::table('consejos')->insert(array_merge($c, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}