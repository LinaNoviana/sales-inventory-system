<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Employee extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'employee';
    protected $primaryKey = 'employee_id';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'employee_created_at';
    const UPDATED_AT = 'employee_updated_at';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'employee_id',
        'employee_name',
        'employee_email',
        'employee_password',
        'employee_role',
        'employee_phone',
        'employee_photo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'employee_password',
        'employee_remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'employee_password' => 'hashed',
        ];
    }

    // --- Auth Overrides ---
    public function getAuthPassword() { return $this->employee_password; }
    public function getRememberTokenName() { return 'employee_remember_token'; }

    // --- Backward Compatibility Accessors ---
    public function getNameAttribute() { return $this->employee_name; }
    public function setNameAttribute($value) { $this->employee_name = $value; }

    public function getEmailAttribute() { return $this->employee_email; }
    public function setEmailAttribute($value) { $this->employee_email = $value; }

    public function getRoleAttribute() { return $this->employee_role; }
    public function setRoleAttribute($value) { $this->employee_role = $value; }

    public function getPasswordAttribute() { return $this->employee_password; }
    public function setPasswordAttribute($value) { $this->employee_password = $value; }

    public function getPhoneAttribute() { return $this->employee_phone; }
    public function setPhoneAttribute($value) { $this->employee_phone = $value; }

    public function getPhotoAttribute() { return $this->employee_photo; }
    public function setPhotoAttribute($value) { $this->employee_photo = $value; }

    public function getCreatedAtAttribute() { return $this->employee_created_at; }

    public function customers()
    {
        return $this->hasMany(Customer::class, 'employee_id');
    }

    /**
     * Automatically generate custom employee_id on creation.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->employee_id)) {
                $prefix = $model->role === 'admin' ? 'ADM' : 'SLS';
                
                $latest = self::where('employee_id', 'like', $prefix . '%')
                            ->orderByRaw('CAST(SUBSTRING(employee_id, 4) AS UNSIGNED) DESC')
                            ->first();

                $nextNumber = 1;
                if ($latest) {
                    $nextNumber = intval(substr($latest->employee_id, 3)) + 1;
                }

                $model->employee_id = $prefix . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
            }
        });
    }
}
