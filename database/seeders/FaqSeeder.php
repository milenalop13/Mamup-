<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder {
    public function run(): void {
        $faqs = [
            ['categoria' => 'Salud', 'pregunta' => '¿Con qué frecuencia debo sentir los movimientos del bebé?', 'respuesta' => 'A partir de la semana 28, deberías sentir movimientos todos los días. Si notas una disminución repentina, contacta a tu médico.'],
            ['categoria' => 'Salud', 'pregunta' => '¿Es seguro tener relaciones durante el embarazo?', 'respuesta' => 'En un embarazo de bajo riesgo, sí es seguro. Consulta con tu médico si tienes alguna complicación.'],
            ['categoria' => 'Nutrición', 'pregunta' => '¿Puedo tomar café?', 'respuesta' => 'Se recomienda limitar la cafeína a menos de 200 mg al día (aproximadamente una taza de café).'],
            ['categoria' => 'Ejercicio', 'pregunta' => '¿Qué ejercicio es mejor?', 'respuesta' => 'Caminar, nadar y yoga prenatal son excelentes opciones. Evita deportes de contacto o riesgo de caídas.'],
            ['categoria' => 'Parto', 'pregunta' => '¿Cómo sé si estoy en trabajo de parto?', 'respuesta' => 'Las contracciones regulares y dolorosas, la ruptura de la fuente o el tapón mucoso son señales. Acude a urgencias si son cada 5 minutos.'],
        ];
        foreach ($faqs as $faq) {
            DB::table('faqs')->insert(array_merge($faq, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}