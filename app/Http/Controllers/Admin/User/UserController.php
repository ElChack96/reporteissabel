<?php

namespace App\Http\Controllers\Admin\User;

use App\Helpers\Encryption;
use App\Helpers\Service;
use App\Helpers\Util;
use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Modulo;
use App\Models\Permission;
use App\Models\SubModulo;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Testing\Fluent\Concerns\Has;


class UserController extends Controller
{

    public function index()
    {
        return view('admin.user.index');
    }

    public function serviceListaUsuarios(Request $request)
    {
        try {
            $users = User::select('id', 'name', 'lastname', 'genero', 'email', 'grado', 'status')
                ->get()
                ->map(function ($user) {
                    return [
                        'id' => Encryption::encriptar($user->id),
                        'nombres' => $user->name . ' ' . $user->lastname,
                        'genero' => Util::getGenero($user->genero),
                        'email' => $user->email,
                        'grado' => $user->grado,
                        'estado' => Util::getEstado($user->status),
                    ];
                });
            return response()->json(Service::responseSuccess('Hay datos', $users));
        } catch (Exception $e) {
            return response()->json(Service::responseError('Error Servidor', $e->getMessage()));
        }
    }

    public function serviceGetUsuario(Request $request)
    {
        try {
            $user = User::find(Encryption::desencriptar($request->id));
            if (!$user) {
                return response()->json(Service::responseError('Usuario no encontrado'));
            }

            Log::info("user => ", [$user]);

            $data = [
                'id' => Encryption::encriptar($user->id),
                'name' => $user->name,
                'lastname' => $user->lastname,
                'genero' => $user->genero,
                'email' => $user->email,
                'firma' => Storage::url($user->firma),
                'grado' => $user->grado,
                'status' => $user->status
            ];

            return response()->json(Service::responseSuccess('Usuario encontrado', $data));
        } catch (Exception $e) {
            return response()->json(Service::responseError('Ocurrió un error al buscar el usuario', $e));
        }
    }

    public function updateUser(Request $request)
    {
        if ($request->id == '') {
            try {
                $user = new User;
                $user->name = $request->name;
                $user->lastname = $request->lastname;
                $user->genero = $request->genero;
                $user->email = $request->email;
                if ($request->hasFile('firma')) {
                    $file = $request->file('firma');
                    if ($file->isValid()) {
                        $path = $file->store('signatures', 'public'); // Guarda en storage/app/public/signatures
                        $user->firma = $path;
                    } else {
                        return response()->json(Service::responseError('Archivo de firma no válido'), 400);
                    }
                }
                $user->grado = $request->grado;
                $user->status = $request->status;
                $user->password = Hash::make($request->password);
                $user->save();
                return response()->json(Service::responseSuccess('Usuario creado correctamente', []));
            } catch (Exception $exception) {
                return response()->json(Service::responseError('Error Servidor', $exception->getMessage()));
            }
        } else {
            try {
                $id = Encryption::desencriptar($request->id);
                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|max:255',
                    'lastname' => 'required|string|max:255',
                    'genero' => 'required|string|max:1',
                    'email' => 'required|string|email|max:255|unique:users,email,' . $id,
                    'grado' => 'nullable|string|max:250',
                    'firma' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
                    'status' => 'required|integer'
                ]);
                if ($validator->fails()) {
                    return response()->json(Service::responseError('Error de validación', $validator->errors()), 422);
                }
                $user = User::find($id);
                if (!$user) {
                    return response()->json(Service::responseError('Usuario no encontrado', []));
                }

                if ($request->hasFile('firma')) {
                    $file = $request->file('firma');
                    if ($file->isValid()) {
                        $path = $file->store('signatures', 'public'); // Guarda en storage/app/public/signatures
                        $user->firma = 'public/' . $path;
                    } else {
                        return response()->json(Service::responseError('Archivo de firma no válido'), 400);
                    }
                }

                if ($request->password != '') {
                    $user->password = Hash::make($request->password);
                }

                $user->name = $request->name;
                $user->lastname = $request->lastname;
                $user->genero = $request->genero;
                $user->email = $request->email;
                $user->grado = $request->grado;
                $user->status = $request->status;
                $user->save();
                return response()->json(Service::responseSuccess('Usuario actualizado correctamente', []));
            } catch (Exception $e) {
                return response()->json(Service::responseError('Error Servidor', $e->getMessage()));
            }
        }
    }

    public function permisos()
    {
        return view('admin.user.permisos');
    }

    public function buscarPermisos(Request $request)
    {
        $palabra = $request->palabra;
        $user = User::where('email', $palabra)->first();
        if ($user) {
            $html = '';
            $modulos = Modulo::where('estado', 'A')->get();
            $permisosUsuario = Permission::where('user_id', $user->id)->where('estado', 'A')->pluck('item_id')->toArray();

            foreach ($modulos as $modulo) {
                $html .= '<div class="col-12"><h2 class="card-title">______________ ' . $modulo->nombre . ' ______________</h2><br></div>';
                $submodulos = SubModulo::where('modulo_id', $modulo->id)->where('estado', 'A')->get();

                foreach ($submodulos as $submodulo) {
                    $html .= '<div class="col-12 ml-2"><span><h5 class="card-title">' . $submodulo->nombre . '</h5></span></div>';
                    $items = Item::where('submodulo_id', $submodulo->id)->where('estado', 'A')->get();
                    $html .= '<div class="col-12 ml-2"><div class="row">';

                    foreach ($items as $item) {
                        $checked = in_array($item->id, $permisosUsuario) ? 'checked' : '';
                        $html .= '
                    <div class="col">
                        <div class="custom-control custom-checkbox mb-3 check-xs">
                            <input type="checkbox" class="custom-control-input" name="items[]" id="item_' . $item->id . '" ' . $checked . '>
                            <label class="custom-control-label" for="item_' . $item->id . '">' . $item->nombre . '</label>
                        </div>
                    </div>';
                    }

                    $html .= '</div></div>';
                }

                $html .= '<br>';
            }
            $datos = [
                'html' => $html,
                'id' => Encryption::encriptar($user->id)
            ];

            return response()->json(Service::responseSuccess('Lista', $datos));
        } else {
            return response()->json(Service::responseError('Usuario no encontrado'));
        }
    }

    public function guardarPermisos(Request $request)
    {
        $id = Encryption::desencriptar($request->id);
        $permisosMarcados = $request->permisos;

        // Obtener todos los permisos actuales del usuario
        $permisosActuales = Permission::where('user_id', $id)->get();
        $permisosActualesIds = $permisosActuales->pluck('item_id')->toArray();

        // Iterar sobre los permisos marcados para crear o activar permisos
        foreach ($permisosMarcados as $itemId) {
            $permiso = Permission::where('user_id', $id)->where('item_id', $itemId)->first();

            if ($permiso) {
                // Si el permiso existe y está inactivo, activarlo
                if ($permiso->estado !== 'A') {
                    $permiso->estado = 'A';
                    $permiso->save();
                }
            } else {
                // Si el permiso no existe, crearlo
                Permission::create([
                    'user_id' => $id,
                    'item_id' => $itemId,
                    'estado' => 'A'
                ]);
            }
        }

        // Desactivar los permisos que no están en la lista de permisos marcados
        foreach ($permisosActuales as $permisoActual) {
            if (!in_array($permisoActual->item_id, $permisosMarcados)) {
                $permisoActual->estado = 'I'; // Asumiendo 'I' es el estado inactivo
                $permisoActual->save();
            }
        }

        return response()->json(Service::responseSuccess('Permisos guardados correctamente'));
    }
}
