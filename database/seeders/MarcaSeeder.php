<?php

namespace Database\Seeders;

use App\Models\Marca;
use Illuminate\Database\Seeder;

class MarcaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $marcas = [
            ['nombre' => 'Nike',        'pais_origen' => 'Estados Unidos', 'anio_fundacion' => 1964, 'sitio_web' => 'https://www.nike.com',        'activa' => true],
            ['nombre' => 'adidas',      'pais_origen' => 'Alemania',       'anio_fundacion' => 1949, 'sitio_web' => 'https://www.adidas.com',      'activa' => true],
            ['nombre' => 'Puma',        'pais_origen' => 'Alemania',       'anio_fundacion' => 1948, 'sitio_web' => 'https://www.puma.com',        'activa' => true],
            ['nombre' => 'Converse',    'pais_origen' => 'Estados Unidos', 'anio_fundacion' => 1908, 'sitio_web' => 'https://www.converse.com',    'activa' => true],
            ['nombre' => 'Jordan',      'pais_origen' => 'Estados Unidos', 'anio_fundacion' => 1984, 'sitio_web' => 'https://www.nike.com/jordan', 'activa' => true],
            ['nombre' => 'New Balance', 'pais_origen' => 'Estados Unidos', 'anio_fundacion' => 1906, 'sitio_web' => 'https://www.newbalance.com', 'activa' => true],
            ['nombre' => 'Reebok',      'pais_origen' => 'Reino Unido',    'anio_fundacion' => 1958, 'sitio_web' => null,                          'activa' => false],
        ];

        foreach ($marcas as $marca) {
            // Si ya existe una marca con ese nombre la actualiza; si no, la crea
            Marca::updateOrCreate(['nombre' => $marca['nombre']], $marca);
        }
    }
}
