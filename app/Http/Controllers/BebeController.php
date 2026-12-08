<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Carbon\Carbon;

class BebeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $embarazo = $user->embarazo;
        $semana = 0;

        if ($embarazo) {
            $semana = Carbon::parse($embarazo->fecha_ultima_menstruacion)->diffInWeeks(now());
        }

        // Base de datos de frutas y datos según la semana
        $datosSemanas = [
            4 => ['fruta' => 'Amapola', 'emoji' => '🌺', 'tamano' => '0.1 cm', 'hito' => 'Implantación del embrión.', 'cuerpo' => 'Aún no hay cambios visibles.', 'consejo' => 'Comienza a tomar ácido fólico.'],
            8 => ['fruta' => 'Frambuesa', 'emoji' => '🍓', 'tamano' => '1.6 cm', 'hito' => 'El corazón ya late.', 'cuerpo' => 'Posibles náuseas y cansancio.', 'consejo' => 'Descansa mucho y mantente hidratada.'],
            12 => ['fruta' => 'Ciruela pasa', 'emoji' => '🍑', 'tamano' => '5.4 cm', 'hito' => 'Fin del 1er trimestre. Riesgo de aborto disminuye significativamente.', 'cuerpo' => 'Energía puede mejorar y las náuseas disminuir.', 'consejo' => 'Es un buen momento para contar la noticia.'],
            16 => ['fruta' => 'Aguacate', 'emoji' => '🥑', 'tamano' => '11.6 cm', 'hito' => 'Ya puedes sentir pequeños movimientos.', 'cuerpo' => 'El útero empieza a crecer.', 'consejo' => 'Empieza a usar ropa cómoda de maternidad.'],
            20 => ['fruta' => 'Plátano', 'emoji' => '🍌', 'tamano' => '25 cm', 'hito' => 'Ecografía morfológica.', 'cuerpo' => 'La barriga ya es más notoria.', 'consejo' => 'Habla y canta a tu bebé, ya te escucha.'],
            24 => ['fruta' => 'Mazorca de maíz', 'emoji' => '🌽', 'tamano' => '30 cm', 'hito' => 'Los pulmones se desarrollan.', 'cuerpo' => 'Posibles calambres en las piernas.', 'consejo' => 'Estira las piernas antes de dormir.'],
            28 => ['fruta' => 'Berenjena', 'emoji' => '🍆', 'tamano' => '37 cm', 'hito' => 'Abre los ojos y parpadea.', 'cuerpo' => 'Dificultad para dormir.', 'consejo' => 'Usa almohadas para apoyar la barriga.'],
            32 => ['fruta' => 'Piña', 'emoji' => '🍍', 'tamano' => '42 cm', 'hito' => 'Los huesos se endurecen.', 'cuerpo' => 'Aumento de peso y retención de líquidos.', 'consejo' => 'Eleva las piernas al descansar.'],
            36 => ['fruta' => 'Melón', 'emoji' => '🍈', 'tamano' => '47 cm', 'hito' => 'El bebé se encaja para el parto.', 'cuerpo' => 'Presión en la pelvis.', 'consejo' => 'Prepara tu bolso para el hospital.'],
            40 => ['fruta' => 'Sandía', 'emoji' => '🍉', 'tamano' => '50 cm', 'hito' => '¡Listo para nacer!', 'cuerpo' => 'Contracciones de Braxton Hicks.', 'consejo' => 'Mantén la calma y respira.'],
        ];

        // Buscar los datos de la semana más cercana hacia abajo
        $datosActuales = $datosSemanas[4]; // Por defecto
        foreach ($datosSemanas as $sem => $datos) {
            if ($semana >= $sem) {
                $datosActuales = $datos;
            }
        }

        // Calcular trimestre
        $trimestre = $semana <= 13 ? '1er Trimestre' : ($semana <= 26 ? '2do Trimestre' : '3er Trimestre');

        // Calcular progreso de trimestres
        $progreso1 = min(100, max(0, ($semana / 13) * 100));
        $progreso2 = min(100, max(0, (($semana - 13) / 13) * 100));
        $progreso3 = min(100, max(0, (($semana - 26) / 14) * 100));

        return Inertia::render('DesarrolloBebe', [
            'semana' => $semana,
            'trimestre' => $trimestre,
            'datos' => $datosActuales,
            'progreso1' => $progreso1,
            'progreso2' => $progreso2,
            'progreso3' => $progreso3,
            'nombreBebe' => $embarazo ? ($embarazo->nombre_bebe ?? 'Tu bebé') : 'Tu bebé'
        ]);
    }
}