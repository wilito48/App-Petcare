<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Crear rol admin si no existe
        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        // Definir TODOS los permisos del sistema (debe coincidir con RoleSeeder)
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

        // Crear permisos si no existen
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Sincronizar todos los permisos con el rol admin
        $adminRole->syncPermissions($permissions);

        // Crear o actualizar el usuario administrador
        $user = User::updateOrCreate(
            ['email' => 'admin@petcare.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('Admin1!'),
                'admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // Asignar rol de administrador
        $user->syncRoles([$adminRole->id]);

        $this->command->info('✅ Usuario administrador creado exitosamente!');
        $this->command->info('📧 Email: admin@petcare.com');
        $this->command->info('🔑 Contraseña: Admin1!');
        $this->command->info('👑 Rol: admin');
        $this->command->info('🔐 Permisos: ' . count($permissions) . ' permisos asignados');
    }
}