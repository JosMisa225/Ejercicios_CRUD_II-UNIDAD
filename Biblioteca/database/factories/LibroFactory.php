<?php

namespace Database\Factories;

use App\Models\Libro;
use Illuminate\Database\Eloquent\Factories\Factory;

class LibroFactory extends Factory
{
    protected $model = Libro::class;

    public function definition(): array
    {
        return [
            'codigo' => fake()->unique()->numerify('LIB-####'),
            'titulo' => fake()->randomElement([
                'La casa de la lluvia', 'El faro del olvido', 'Cartas desde el puerto',
                'La ciudad de los espejos', 'El último verano', 'Historias del río',
                'El jardín de las horas', 'Memorias de un viajero', 'La sombra del volcán',
                'El camino de piedra', 'Cuentos de la montaña', 'La isla de cristal',
                'El reloj de arena', 'Voces del bosque', 'La luna sobre el valle',
            ]),
            'autor' => fake('es_ES')->firstName() . ' ' . fake('es_ES')->lastName()
                . ' ' . fake('es_ES')->lastName(),
            'anio_publicacion' => fake()->numberBetween(1450, (int) date('Y')),
        ];
    }
}
