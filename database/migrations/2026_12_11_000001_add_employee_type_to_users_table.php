<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_type', 40)->nullable()->index();
        });

        if (Schema::hasTable('roles') && Schema::hasTable('model_has_roles')) {
            $legacyRoleId = DB::table('roles')->where('name', 'kasir')->value('id');
            $employeeRoleId = DB::table('roles')->where('name', 'karyawan')->value('id');
            if ($legacyRoleId && $employeeRoleId) {
                $legacyAssignments = DB::table('model_has_roles')->where('role_id', $legacyRoleId)->get();
                foreach ($legacyAssignments as $assignment) {
                    $exists = DB::table('model_has_roles')->where('role_id', $employeeRoleId)
                        ->where('model_type', $assignment->model_type)->where('model_id', $assignment->model_id)->exists();
                    if (! $exists) {
                        DB::table('model_has_roles')->insert([
                            'role_id' => $employeeRoleId,
                            'model_type' => $assignment->model_type,
                            'model_id' => $assignment->model_id,
                        ]);
                    }
                }
                DB::table('model_has_roles')->where('role_id', $legacyRoleId)->delete();
                DB::table('roles')->where('id', $legacyRoleId)->delete();
            }
        }

        DB::table('users')->where('role', 'kasir')->update([
            'role' => 'karyawan',
            'employee_type' => 'admin_pesanan',
            'job_title' => 'Admin Pesanan dan Pembayaran',
        ]);

        foreach ([1 => 'admin_pesanan', 2 => 'pengadaan', 3 => 'pengiriman', 4 => 'packing_qc'] as $number => $type) {
            DB::table('users')->whereIn('email', ["karyawan{$number}@ayamqu.id", "karyawan{$number}@laukita.id"])->where('role', 'karyawan')->update([
                'employee_type' => $type,
                'job_title' => match ($type) {
                    'admin_pesanan' => 'Admin Pesanan dan Pembayaran',
                    'pengadaan' => 'Pengadaan dan Persiapan',
                    'pengiriman' => 'Pengiriman',
                    default => 'Packing dan Quality Control',
                },
            ]);
        }

        foreach (DB::table('users')->where('role', 'karyawan')->whereNull('employee_type')->get(['id', 'job_title']) as $user) {
            $title = mb_strtolower((string) $user->job_title);
            $type = match (true) {
                str_contains($title, 'admin pesanan'), str_contains($title, 'kasir') => 'admin_pesanan',
                str_contains($title, 'belanja'), str_contains($title, 'logistik'), str_contains($title, 'pengadaan'), str_contains($title, 'persiapan') => 'pengadaan',
                str_contains($title, 'kurir'), str_contains($title, 'pengiriman') => 'pengiriman',
                str_contains($title, 'packing'), str_contains($title, 'quality control') => 'packing_qc',
                default => null,
            };

            if ($type) {
                DB::table('users')->where('id', $user->id)->update(['employee_type' => $type]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['employee_type']);
            $table->dropColumn('employee_type');
        });
    }
};
