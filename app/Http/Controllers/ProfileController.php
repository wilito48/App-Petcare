<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules\Password as PasswordRule;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Requests\UpdatePasswordRequest;

class ProfileController extends Controller
{
    /**
     * Muestra el formulario de perfil del usuario.
     */
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    /**
     * Actualiza la información del perfil del usuario.
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        try {
            $validated = $request->validated();

            /** @var User $user */
            $user = $request->user();

            // Manejo de la foto de perfil
            if ($request->hasFile('profile_photo')) {
                // Eliminar la foto anterior si existe
                if ($user->profile_photo_path) {
                    Storage::delete('public/' . $user->profile_photo_path);
                }

                // Guardar la nueva imagen
                $path = $request->file('profile_photo')->store('profile-photos', 'public');

                // Redimensionar (opcional, requiere intervention/image)
                try {
                    Image::make(storage_path('app/public/' . $path))
                        ->fit(200, 200)
                        ->save();
                } catch (\Throwable $e) {
                    Log::error('Error al procesar la imagen de perfil: ' . $e->getMessage());
                }

                $validated['profile_photo_path'] = $path;
            }

            $user->update($validated);

            Log::info("Usuario {$user->id} actualizó su perfil", [
                'id' => $user->id,
                'email' => $user->email,
            ]);

            return back()->with('success', 'Perfil actualizado correctamente.');
        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->validator->getMessageBag())
                ->withInput($request->except('password', 'password_confirmation'));
        } catch (\Throwable $e) {
            Log::error('Error al actualizar perfil: ' . $e->getMessage());
            return back()->with('error', 'Error al actualizar el perfil. Por favor, intente nuevamente.');
        }
    }

    /**
     * Elimina la foto de perfil del usuario.
     */
    public function removePhoto(Request $request)
    {
        try {
            /** @var User $user */
            $user = $request->user();

            if ($user->profile_photo_path) {
                Storage::delete('public/' . $user->profile_photo_path);
            }

            $user->profile_photo_path = null;
            $user->save();

            return response()->json(['success' => true]);
        } catch (\Throwable $e) {
            Log::error('Error al eliminar la foto de perfil: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Actualiza la contraseña del usuario.
     */
public function updatePassword(UpdatePasswordRequest $request): \Illuminate\Http\RedirectResponse
{
    try {
        $validated = $request->validated();

        /** @var \App\Models\User $user */
        $user = $request->user();

        // Verifica manualmente la contraseña actual
        if (!\Illuminate\Support\Facades\Hash::check($validated['current_password'], $user->password)) {
            return back()
                ->withErrors(['current_password' => 'La contraseña actual no es correcta.'])
                ->withInput($request->except('password', 'password_confirmation', 'current_password'));
        }

        // Cierra otras sesiones con la contraseña ACTUAL (aún válida)
        \Illuminate\Support\Facades\Auth::logoutOtherDevices($validated['current_password']);

        // Actualiza a la nueva contraseña
        $user->forceFill([
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
        ])->save();

        // Refresca la sesión actual por seguridad
        $request->session()->regenerate();

        \Illuminate\Support\Facades\Log::info("Usuario {$user->id} actualizó su contraseña");
        return back()->with('success', 'Contraseña actualizada correctamente.');
    } catch (\Illuminate\Validation\ValidationException $e) {
        return back()
            ->withErrors($e->validator->getMessageBag())
            ->withInput($request->except('password', 'password_confirmation', 'current_password'));
    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Log::error('Error al actualizar contraseña: '.$e->getMessage(), ['user_id' => optional($request->user())->id]);
        return back()->with('error', 'Error al actualizar la contraseña. Por favor, intente nuevamente.');
    }
}

}
