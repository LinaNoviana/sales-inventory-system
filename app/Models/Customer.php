<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Primary Key configuration
     */
    protected $primaryKey = 'customer_id';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'customer_created_at';
    const UPDATED_AT = 'customer_updated_at';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'customer_id',
        'customer_name',
        'customer_email',
        'customer_password',
        'customer_type',
        'customer_status',
        'customer_phone_number',
        'customer_phone_code',
        'customer_address',
        'customer_country',
        'customer_city',
        'customer_business_name',
        'customer_npwp',
        'customer_photo',
        'employee_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'customer_password',
        'customer_remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'customer_password' => 'hashed',
        ];
    }
    
    // --- Auth Overrides ---
    public function getAuthPassword() { return $this->customer_password; }
    public function getRememberTokenName() { return 'customer_remember_token'; }

    // --- Backward Compatibility Accessors ---
    public function getNameAttribute() { return $this->customer_name; }
    public function setNameAttribute($value) { $this->customer_name = $value; }

    public function getEmailAttribute() { return $this->customer_email; }
    public function setEmailAttribute($value) { $this->customer_email = $value; }

    public function getPasswordAttribute() { return $this->customer_password; }
    public function setPasswordAttribute($value) { $this->customer_password = $value; }

    public function getTypeAttribute() { return $this->customer_type; }
    public function setTypeAttribute($value) { $this->customer_type = $value; }

    public function getStatusAttribute() { return $this->customer_status; }
    public function setStatusAttribute($value) { $this->customer_status = $value; }

    public function getPhoneAttribute() { return $this->customer_phone_number; }
    public function setPhoneAttribute($value) { $this->customer_phone_number = $value; }

    public function getPhoneCodeAttribute() { return $this->customer_phone_code; }
    public function setPhoneCodeAttribute($value) { $this->customer_phone_code = $value; }

    public function getAddressAttribute() { return $this->customer_address; }
    public function setAddressAttribute($value) { $this->customer_address = $value; }

    public function getCountryAttribute() { return $this->customer_country; }
    public function setCountryAttribute($value) { $this->customer_country = $value; }

    public function getCityAttribute() { return $this->customer_city; }
    public function setCityAttribute($value) { $this->customer_city = $value; }

    public function getBusinessNameAttribute() { return $this->customer_business_name; }
    public function setBusinessNameAttribute($value) { $this->customer_business_name = $value; }

    public function getNpwpPathAttribute() { return $this->customer_npwp; }
    public function setNpwpPathAttribute($value) { $this->customer_npwp = $value; }

    public function getPhotoAttribute() { return $this->customer_photo; }
    public function setPhotoAttribute($value) { $this->customer_photo = $value; }

    /**
     * Get the orders associated with the customer.
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    public function salesRep()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function isPersonal(): bool
    {
        return $this->type === 'personal';
    }

    public function isBusiness(): bool
    {
        return $this->type === 'business';
    }

    /**
     * Automatically generate custom customer_id on creation.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->customer_id)) {
                $prefix = $model->type === 'business' ? 'UBS' : 'UPS';
                
                $latest = self::where('customer_id', 'like', $prefix . '%')
                            ->orderByRaw('CAST(SUBSTRING(customer_id, 4) AS UNSIGNED) DESC')
                            ->first();

                $nextNumber = 1;
                if ($latest) {
                    $nextNumber = intval(substr($latest->customer_id, 3)) + 1;
                }

                $model->customer_id = $prefix . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Accessor for role, used by views to prevent returning null.
     */
    public function getCreatedAtAttribute()
    {
        return $this->customer_created_at;
    }

    public function getRoleAttribute()
    {
        return $this->type;
    }
}
