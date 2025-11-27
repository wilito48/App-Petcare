<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

/**
 * Servicio centralizado para manejo de archivos
 * Elimina duplicación de código en controllers
 */
class FileStorageService
{
    /**
     * Almacena un archivo en el disco especificado
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param string $disk
     * @return string Path del archivo almacenado
     */
    public function storeFile(UploadedFile $file, string $directory, string $disk = 'public'): string
    {
        return $file->store($directory, $disk);
    }

    /**
     * Elimina un archivo del disco especificado
     *
     * @param string|null $path
     * @param string $disk
     * @return bool
     */
    public function deleteFile(?string $path, string $disk = 'public'): bool
    {
        if (!$path) {
            return false;
        }

        // Si el path no incluye el prefijo del disco, lo agregamos
        $fullPath = str_starts_with($path, $disk . '/') ? $path : $disk . '/' . $path;

        return Storage::delete($fullPath);
    }

    /**
     * Reemplaza un archivo existente con uno nuevo
     * Elimina el archivo anterior y almacena el nuevo
     *
     * @param string|null $oldPath
     * @param UploadedFile $newFile
     * @param string $directory
     * @param string $disk
     * @return string Path del nuevo archivo
     */
    public function replaceFile(?string $oldPath, UploadedFile $newFile, string $directory, string $disk = 'public'): string
    {
        // Eliminar archivo anterior si existe
        if ($oldPath) {
            $this->deleteFile($oldPath, $disk);
        }

        // Almacenar nuevo archivo
        return $this->storeFile($newFile, $directory, $disk);
    }

    /**
     * Verifica si un archivo existe
     *
     * @param string $path
     * @param string $disk
     * @return bool
     */
    public function fileExists(string $path, string $disk = 'public'): bool
    {
        $fullPath = str_starts_with($path, $disk . '/') ? $path : $disk . '/' . $path;
        return Storage::exists($fullPath);
    }

    /**
     * Obtiene la URL pública de un archivo
     *
     * @param string $path
     * @param string $disk
     * @return string
     */
    public function getFileUrl(string $path, string $disk = 'public'): string
    {
        return Storage::disk($disk)->url($path);
    }
}
