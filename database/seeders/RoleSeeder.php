<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear roles
        $roles = ['admin', 'vet', 'client'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // Permisos del sistema (completos y actualizados)
        $permissions = [
            // Usuarios
            'manage-users', 'view-users', 'create-users', 'update-users', 'delete-users',
            
            // Mascotas
            'manage-pets', 'view-pets', 'create-pets', 'update-pets', 'delete-pets', 'view-own-pets',
            
            // Dueños
            'manage-owners', 'view-owners', 'create-owners', 'update-owners', 'delete-owners',
            
            // Productos
            'manage-products', 'view-products', 'create-products', 'update-products', 'delete-products',
            
            // Tratamientos
            'manage-treatments', 'view-treatments', 'create-treatments', 'update-treatments', 'delete-treatments', 'view-own-treatments',
            
            // Citas
            'manage-appointments', 'view-appointments', 'create-appointments', 'update-appointments', 'delete-appointments', 'schedule-appointments', 'view-own-appointments',
            
            // Ventas
            'manage-sales', 'view-sales', 'create-sales', 'update-sales', 'delete-sales', 'process-sales',
            
            // Proveedores
            'manage-proveedores', 'view-proveedores', 'create-proveedores', 'update-proveedores', 'delete-proveedores',
            
            // Reportes
            'view-reports', 'view-financial-reports', 'view-inventory-reports', 'view-customer-reports',
            
            // Adopciones
            'manage-adoptions', 'view-adoptions', 'create-adoptions', 'update-adoptions', 'delete-adoptions', 'apply-adoptions', 'approve-adoptions',
            
            // Vacunas
            'manage-vaccinations', 'view-vaccinations', 'create-vaccinations', 'update-vaccinations', 'delete-vaccinations',
            
            // Órdenes de compra
            'manage-orders', 'view-orders', 'create-orders', 'update-orders', 'delete-orders',
            
            // Configuración de empresa
            'manage-company-settings', 'view-company-settings',
            
            // Dashboard y estadísticas
            'view-dashboard', 'view-statistics',
            
            // Machine Learning (nuevos)
            'view-ml-predictions', 'manage-ml-models', 'train-ml-models', 'view-ml-reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ========================================
        // ADMIN - Todos los permisos
        // ========================================
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminRole->syncPermissions(Permission::all());
        }

        // ========================================
        // VETERINARIO - Permisos operativos
        // ========================================
        $vetRole = Role::where('name', 'vet')->first();
        if ($vetRole) {
            $vetRole->syncPermissions([
                // Mascotas
                'view-pets', 'manage-pets', 'create-pets', 'update-pets',
                
                // Tratamientos
                'manage-treatments', 'view-treatments', 'create-treatments', 'update-treatments', 'delete-treatments',
                
                // Citas
                'manage-appointments', 'view-appointments', 'create-appointments', 'update-appointments', 'schedule-appointments',
                
                // Vacunas
                'manage-vaccinations', 'view-vaccinations', 'create-vaccinations', 'update-vaccinations',
                
                // Dueños (solo ver)
                'view-owners',
                
                // Productos (solo ver)
                'view-products',
                
                // Reportes
                'view-reports', 'view-customer-reports',
                
                // Adopciones
                'view-adoptions', 'update-adoptions',
                
                // Dashboard
                'view-dashboard', 'view-statistics',
                
                // ML (solo ver predicciones)
                'view-ml-predictions', 'view-ml-reports',
            ]);
        }

        // ========================================
        // CLIENTE - Permisos limitados
        // ========================================
        $clientRole = Role::where('name', 'client')->first();
        if ($clientRole) {
            $clientRole->syncPermissions([
                // Solo sus propias mascotas
                'view-own-pets',
                
                // Solo sus propios tratamientos
                'view-own-treatments',
                
                // Citas
                'schedule-appointments', 'view-own-appointments',
                
                // Vacunas (solo ver)
                'view-vaccinations',
                
                // Adopciones
                'apply-adoptions', 'view-adoptions',
                
                // Productos (tienda online)
                'view-products',
            ]);
        }

        $this->command->info('✅ Roles y permisos creados exitosamente!');
        $this->command->info('📊 Total permisos: ' . Permission::count());
        $this->command->info('👥 Total roles: ' . Role::count());
    }
}