<?php

namespace App\Http\Controllers;

use App\Helpers\Encryption;
use App\Helpers\Service;
use App\Helpers\Util;
use App\Models\PlanEstudioCurso;
use App\Models\Facultad;
use App\Models\Especialidad;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Exception;

class PlanEstudioCursoController extends Controller
{
    public function vistaPlanEstudioCursos()
    {
        return view('plan-estudio-cursos.index');
    }

    //OBTENER LAS FACULTADES
    public function listaFacultades(Request $request)
    {
        try {
            $facultades = Facultad::select('id', 'codigo', 'nombre')
                ->get()
                ->map(function ($facultad) {
                    return [
                        'id' => Encryption::encriptar($facultad->id),
                        'codigo' => $facultad->codigo,
                        'nombre' => $facultad->nombre,
                    ];
                });
            return response()->json(Service::responseSuccess('Hay datos', $facultades));
        } catch (Exception $e) {
            return response()->json(Service::responseError('Error Servidor', $e->getMessage()));
        }

    }   

    //OBTENER LAS ESPECIALIDADES SEGUN LA FACULTAD
    public function listaEspecialidades(Request $request)
    {
        try {
            $facultadId = Encryption::desencriptar($request->facultad_id);

            $especialidades = Especialidad::where('facultad_id', $facultadId)
                ->select('id', 'codigo', 'nombre')
                ->get()
                ->map(function ($especialidad) {
                    return [
                        'id' => Encryption::encriptar($especialidad->id),
                        'codigo' => $especialidad->codigo,
                        'nombre' => $especialidad->nombre,
                    ];
                });
            return response()->json(Service::responseSuccess('Hay datos', $especialidades));
        } catch (Exception $e) {
            return response()->json(Service::responseError('Error Servidor', $e->getMessage()));
        }
    }

     //OBTENER LOS n_codplan  SEGUN EL PLAN DE ESTUDIO, FACULTAD Y ESPECIALIDAD
    public function listaN_codplan(Request $request)
    {
        try {            
            $facultadId = Encryption::desencriptar($request->facultad_id);
            $especialidadId = Encryption::desencriptar($request->especialidad_id);
            $n_codplan = PlanEstudioCurso::select('n_codplan')
                   ->where('facultad_id', $facultadId)
                    ->where('especialidad_id', $especialidadId)
                    ->distinct()
                    ->get()
                    ->map(function ($item) {
                        return [
                            'n_codplan' => $item->n_codplan,
                        ];
                    });        

            return response()->json(Service::responseSuccess('Hay datos', $n_codplan));
        } catch (Exception $e) {
            return response()->json(Service::responseError('Error Servidor', $e->getMessage()));
        }
        
    }

    //OBTENER LOS CURSOS SEGUN EL PLAN DE ESTUDIO, FACULTAD Y ESPECIALIDAD
    public function listaCursos(Request $request)
    {
        try {            
            $facultadId = Encryption::desencriptar($request->facultad_id);
            $especialidadId = Encryption::desencriptar($request->especialidad_id);
            $n_codplan = $request->n_codplan;
            $cursos = PlanEstudioCurso::where('facultad_id', $facultadId)
                    ->where('especialidad_id', $especialidadId)
                    ->where('n_codplan', $n_codplan)
                    ->get()
                    ->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'c_codcur' => $item->c_codcur,
                            'c_nomcur' => $item->c_nomcur,
                            'n_ciclo' => $item->n_ciclo,
                            'estado' => $item->estado,
                        ];
                    });        

            return response()->json(Service::responseSuccess('Hay datos', $cursos));
        } catch (Exception $e) {
            return response()->json(Service::responseError('Error Servidor', $e->getMessage()));
        }
        
    }

    // TOGGLE ESTADO DEL CURSO (ACTIVAR/DESACTIVAR)
    public function toggleEstadoCurso(Request $request)
    {
        try {
            $cursoId = $request->curso_id;
            $curso = PlanEstudioCurso::find($cursoId);
                        
            if (!$curso) {
                return response()->json(Service::responseError('Curso no encontrado', null));
            }
            $curso->estado = $curso->estado == 1 ? 0 : 1;
            $curso->save();

            $estadoTexto = $curso->estado == 1 ? 'Activo' : 'Inactivo';

            return response()->json(Service::responseSuccess('Estado actualizado correctamente', [
                'id' => $curso->id,
                'estado' => $curso->estado,
                'estado_texto' => $estadoTexto
            ]));

        } catch (Exception $e) {
            return response()->json(Service::responseError('Error Servidor', $e->getMessage()));
        }
    }





}


    


