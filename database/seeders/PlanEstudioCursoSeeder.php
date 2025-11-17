<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PlanEstudioCurso;

class PlanEstudioCursoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cursos = [// algunos registros          
            ['n_codplan' => 2025, 'c_codfac' => 'S', 'c_codesp' => 'S1', 'c_codcur' => 'PESG5012', 'c_nomcur' => 'COMUNICACIÓN ORAL Y ESCRITA I', 'n_ciclo' => 1, 'estado' => 1, 'facultad_id' => 1, 'especialidad_id' => 1],
            ['n_codplan' => 2025, 'c_codfac' => 'S', 'c_codesp' => 'S2', 'c_codcur' => 'PESG5012', 'c_nomcur' => 'COMUNICACIÓN ORAL Y ESCRITA I', 'n_ciclo' => 1, 'estado' => 1, 'facultad_id' => 1, 'especialidad_id' => 2],
            ['n_codplan' => 2025, 'c_codfac' => 'S', 'c_codesp' => 'S1', 'c_codcur' => 'PESG5013', 'c_nomcur' => 'MÉTODOS DE ESTUDIO', 'n_ciclo' => 1, 'estado' => 1, 'facultad_id' => 1, 'especialidad_id' => 1],
            ['n_codplan' => 2025, 'c_codfac' => 'S', 'c_codesp' => 'S2', 'c_codcur' => 'PESG5013', 'c_nomcur' => 'MÉTODOS DE ESTUDIO', 'n_ciclo' => 1, 'estado' => 1, 'facultad_id' => 1, 'especialidad_id' => 2],
            ['n_codplan' => 2025, 'c_codfac' => 'S', 'c_codesp' => 'S1', 'c_codcur' => 'PCTS5021', 'c_nomcur' => 'BIOLOGÍA', 'n_ciclo' => 2, 'estado' => 1, 'facultad_id' => 1, 'especialidad_id' => 1],
            ['n_codplan' => 2023, 'c_codfac' => 'S', 'c_codesp' => 'S1', 'c_codcur' => 'PCTS5022', 'c_nomcur' => 'QUÍMICA GENERAL', 'n_ciclo' => 2, 'estado' => 1, 'facultad_id' => 1, 'especialidad_id' => 1],
            ['n_codplan' => 2023, 'c_codfac' => 'S', 'c_codesp' => 'S1', 'c_codcur' => 'PCTS5031', 'c_nomcur' => 'MORFOFISIOLOGÍA DEL ORGANISMO HUMANO', 'n_ciclo' => 3, 'estado' => 1, 'facultad_id' => 1, 'especialidad_id' => 1],
            ['n_codplan' => 2025, 'c_codfac' => 'S', 'c_codesp' => 'S1', 'c_codcur' => 'PCTS5041', 'c_nomcur' => 'ATENCIÓN PRIMARIA Y COMUNIDAD', 'n_ciclo' => 4, 'estado' => 1, 'facultad_id' => 1, 'especialidad_id' => 1],
            ['n_codplan' => 2025, 'c_codfac' => 'S', 'c_codesp' => 'S1', 'c_codcur' => 'PCTS5051', 'c_nomcur' => 'EPIDEMIOLOGÍA', 'n_ciclo' => 5, 'estado' => 1, 'facultad_id' => 1, 'especialidad_id' => 1],
            ['n_codplan' => 2025, 'c_codfac' => 'S', 'c_codesp' => 'S1', 'c_codcur' => 'PCTS5061', 'c_nomcur' => 'GESTIÓN DE LA CALIDAD', 'n_ciclo' => 6, 'estado' => 1, 'facultad_id' => 1, 'especialidad_id' => 1],
            ['n_codplan' => 2025, 'c_codfac' => 'S', 'c_codesp' => 'S1', 'c_codcur' => 'PCTS5071', 'c_nomcur' => 'ANÁLISIS DE BASES DE DATOS EN SALUD Y BIG DATA', 'n_ciclo' => 7, 'estado' => 1, 'facultad_id' => 1, 'especialidad_id' => 1],
            ['n_codplan' => 2025, 'c_codfac' => 'S', 'c_codesp' => 'S1', 'c_codcur' => 'PCTS5081', 'c_nomcur' => 'SALUD PÚBLICA', 'n_ciclo' => 8, 'estado' => 1, 'facultad_id' => 1, 'especialidad_id' => 1],
            ['n_codplan' => 2025, 'c_codfac' => 'S', 'c_codesp' => 'S1', 'c_codcur' => 'PCTT5071', 'c_nomcur' => 'FORMULACIÓN DE PROYECTO DE EMPRENDIMIENTO', 'n_ciclo' => 7, 'estado' => 1, 'facultad_id' => 1, 'especialidad_id' => 1],

        ];

       PlanEstudioCurso::insert($cursos);
    }
}
