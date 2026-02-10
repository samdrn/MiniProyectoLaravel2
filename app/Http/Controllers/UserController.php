<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use Carbon\Carbon;

class UserController extends Controller
{
    /**
     * LISTAR USUARIOS
     * GET /api/v1/users
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Filtro por username
        if ($request->username) {
            $query->where('username', 'like', "%{$request->username}%");
        }

        // Filtro por email
        if ($request->email) {
            $query->where('email', 'like', "%{$request->email}%");
        }

        // Soft delete filtro
        if ($request->trashed == 'true') {
            $query->onlyTrashed();
        }

        $users = $query->get();

        return UserResource::collection($users);
    }

    /**
     * CREAR USUARIO
     * POST /api/v1/users
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();

        $data['password'] = Str::random(8);

        // hiring_date automático
        if (!isset($data['hiring_date'])) {
            $data['hiring_date'] = Carbon::now();
        }

        $user = User::create($data);

        return response()->json(UserResource::make($user), 201);
    }

    /**
     * MOSTRAR DETALLE
     * GET /api/v1/users/{id}
     */
    public function show($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'Usuario no encontrado.'
            ], 404);
        }

        return UserResource::make($user);
    }

    /**
     * PUT COMPLETO
     */
    public function update(UpdateUserRequest $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'Usuario no encontrado.'
            ], 404);
        }

        $user->update($request->validated());

        return UserResource::make($user);
    }

    /**
     * PATCH PARCIAL
     */
    public function partialUpdate(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'Usuario no encontrado.'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'lastname' => 'sometimes|string|max:255',
            'username' => "sometimes|unique:users,username,$id",
            'email' => "sometimes|email|unique:users,email,$id"
        ]);

        $user->update($validated);

        return UserResource::make($user);
    }

    /**
     * SOFT DELETE
     */
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'Usuario no encontrado.'
            ], 404);
        }

        $user->delete();

        return response()->json([
            'message' => 'El usuario ha sido eliminado correctamente.'
        ]);
    }

    /**
     * RESTORE
     */
    public function restore($id)
    {
        $user = User::onlyTrashed()->find($id);

        if (!$user) {
            return response()->json([
                'message' => 'Usuario no encontrado.'
            ], 404);
        }

        $user->restore();

        return response()->json([
            'message' => 'Usuario restaurado correctamente.'
        ]);
    }
}
