<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Services\UserService;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {
        // Todo el módulo solo para admin autenticado y verificado
        $this->middleware(['auth', 'verified', 'role:admin']);
    }

    public function index()
    {
        if (!Gate::allows('admin-users')) {
            return view('layouts.404NotFound');
        }
        $users = User::with('roles')->get();
        return view('users.usersList', compact('users'));
    }

    public function create()
    {
        $this->authorize('create', User::class);
        return view('users.newUser');
    }

    public function show(User $user)
    {
        $this->authorize('view', $user);
        return view('users.userShow', compact('user'));
    }

    public function store(StoreUserRequest $request)
    {
        $this->authorize('create', User::class);

        $validated = $request->validated();
        
        // Resolver rol
        $role = $request->filled('role') 
            ? $request->role 
            : ((int)$request->admin === 1 ? 'admin' : 'client');

        try {
            $this->userService->createUser($validated, $role);
            return redirect()->route('user.index')->with('message', '¡Usuario creado con éxito!');
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => 'Error al crear usuario: ' . $e->getMessage()])->withInput();
        }
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);
        return view('users.userEdit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $this->authorize('update', $user);

        $validated = $request->validated();

        // Resolver rol
        $role = $request->filled('role') 
            ? $request->role 
            : ((int)$request->admin === 1 ? 'admin' : 'client');

        try {
            $this->userService->updateUser($user, $validated, $role);
            return redirect()->route('user.index')->with('message', '¡Usuario modificado con éxito!');
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => 'Error al actualizar usuario: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        try {
            $this->userService->deleteUser($user);
            return redirect()->route('user.index')->with('message', '¡Usuario eliminado con éxito!');
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => 'Error al eliminar usuario: ' . $e->getMessage()]);
        }
    }
}
