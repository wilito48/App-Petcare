<?php

namespace App\Services;

use App\Models\User;
use App\Models\Owner;
use App\Mail\PasswordMailable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class UserService
{
    /**
     * Crear un nuevo usuario y asignar rol
     */
    public function createUser(array $data, string $role): User
    {
        return DB::transaction(function () use ($data, $role) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'admin'    => ($role === 'admin') ? 1 : 0,
            ]);

            // Asignar rol Spatie
            $user->syncRoles([$role]);

            // Sincronizar con Owner si es cliente
            if ($role === 'client') {
                $this->syncOwner($user);
            }

            // Enviar correo (silencioso)
            $this->sendWelcomeEmail($user, $data['password']);

            return $user;
        });
    }

    /**
     * Actualizar usuario existente
     */
    public function updateUser(User $user, array $data, string $role): User
    {
        return DB::transaction(function () use ($user, $data, $role) {
            $user->name  = $data['name'];
            $user->email = $data['email'];
            $user->admin = ($role === 'admin') ? 1 : 0;

            if (!empty($data['password'])) {
                $user->password = Hash::make($data['password']);
                $this->sendWelcomeEmail($user, $data['password']);
            }

            $user->save();

            // Sincronizar rol
            $user->syncRoles([$role]);

            // Sincronizar con Owner si es cliente
            if ($role === 'client') {
                $this->syncOwner($user);
            }

            return $user;
        });
    }

    /**
     * Eliminar usuario
     */
    public function deleteUser(User $user): void
    {
        DB::transaction(function () use ($user) {
            $user->syncRoles([]);
            $user->delete();
            // No eliminamos el Owner para mantener integridad histórica
        });
    }

    /**
     * Sincronizar datos del Usuario con el Owner correspondiente
     */
    private function syncOwner(User $user): void
    {
        $owner = $user->owner;

        if ($owner) {
            // Si ya tiene owner, actualizar datos si difieren
            if ($owner->nombre !== $user->name || $owner->correo !== $user->email) {
                $owner->update([
                    'nombre' => $user->name,
                    'correo' => $user->email,
                ]);
            }
        } else {
            // Buscar si existe un owner huérfano por correo
            $existingOwner = Owner::where('correo', $user->email)
                ->whereNull('user_id')
                ->first();

            if ($existingOwner) {
                $existingOwner->update([
                    'user_id' => $user->id,
                    'nombre'  => $user->name,
                    'correo'  => $user->email,
                ]);
            } else {
                // Crear nuevo owner
                Owner::create([
                    'user_id'   => $user->id,
                    'nombre'    => $user->name,
                    'correo'    => $user->email,
                    'telefono'  => '',
                    'direccion' => '',
                ]);
            }
        }
    }

    /**
     * Enviar correo de bienvenida/credenciales
     */
    private function sendWelcomeEmail(User $user, string $password): void
    {
        try {
            // Simulamos la estructura de datos que espera el Mailable
            $data = [
                'name' => $user->name,
                'email' => $user->email,
                'password' => $password
            ];
            Mail::to($user->email)->send(new PasswordMailable($data));
        } catch (\Throwable $e) {
            // Log error if needed, but don't block execution
        }
    }
}
