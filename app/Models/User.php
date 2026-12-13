<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'avatar_path',
        'employee_type',
        'role',
        'job_title',
        'is_active',
        'password',
    ];

    public const EMPLOYEE_TYPES = [
        'admin_pesanan' => 'Admin Pesanan dan Pembayaran',
        'pengadaan' => 'Pengadaan dan Persiapan',
        'pengiriman' => 'Pengiriman',
        'packing_qc' => 'Packing dan Quality Control',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    public function isOwner(): bool
    {
        return $this->role === 'owner' || $this->hasRole('owner');
    }

    public function isJuruMasak(): bool
    {
        return $this->role === 'juru_masak' || $this->hasRole('juru_masak');
    }

    public function isKaryawan(): bool
    {
        return $this->role === 'karyawan' || $this->hasRole('karyawan');
    }

    public function isPelanggan(): bool
    {
        return $this->role === 'pelanggan' || $this->hasRole('pelanggan');
    }

    public function isEmployeeType(string $type): bool
    {
        return $this->isKaryawan() && $this->employee_type === $type;
    }

    public function assignedTasks(): HasMany
    {
        return $this->hasMany(EmployeeTask::class, 'assigned_to');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(CustomerAddress::class)
            ->orderByDesc('is_default')
            ->orderByDesc('updated_at');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }
}
