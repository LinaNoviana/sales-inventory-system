<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Delivery extends Model
{
    use HasFactory;

    protected $table = 'delivery';
    protected $primaryKey = 'delivery_id';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'delivery_created_at';
    const UPDATED_AT = 'delivery_updated_at';

    protected $fillable = [
        'delivery_id',
        'order_id',
        'delivery_status',
        'delivery_type',
        'delivery_note',
        'delivery_resi',
    ];

    // --- Backward Compatibility Accessors for old column names ---
    public function getStatusAttribute() { return $this->delivery_status; }
    public function setStatusAttribute($value) { $this->delivery_status = $value; }

    public function getTypeAttribute() { return $this->delivery_type; }
    public function setTypeAttribute($value) { $this->delivery_type = $value; }

    public function getLocationAttribute() { return $this->delivery_type; }
    public function setLocationAttribute($value) { $this->delivery_type = $value; }

    public function getNoteAttribute() { return $this->delivery_note; }
    public function setNoteAttribute($value) { $this->delivery_note = $value; }

    public function getResiAttribute() { return $this->delivery_resi; }
    public function setResiAttribute($value) { $this->delivery_resi = $value; }

    public function getCreatedAtAttribute() { return $this->delivery_created_at; }

    // Accessors for old column names (with tracking_ prefix)
    public function getTrackingIdAttribute() { return $this->delivery_id; }
    public function setTrackingIdAttribute($value) { $this->delivery_id = $value; }

    public function getTrackingStatusAttribute() { return $this->delivery_status; }
    public function setTrackingStatusAttribute($value) { $this->delivery_status = $value; }

    public function getTrackingTypeAttribute() { return $this->delivery_type; }
    public function setTrackingTypeAttribute($value) { $this->delivery_type = $value; }

    public function getTrackingLocationAttribute() { return $this->delivery_type; }
    public function setTrackingLocationAttribute($value) { $this->delivery_type = $value; }

    public function getTrackingNoteAttribute() { return $this->delivery_note; }
    public function setTrackingNoteAttribute($value) { $this->delivery_note = $value; }

    public function getTrackingCreatedAtAttribute() { return $this->delivery_created_at; }
    public function getTrackingUpdatedAtAttribute() { return $this->delivery_updated_at; }

    public function getTrackingUrlAttribute()
    {
        $service = strtolower($this->delivery_type ?? '');
        if (str_contains($service, 'shopee') || str_contains($service, 'spx')) {
            return 'https://spx.co.id/id';
        } elseif (str_contains($service, 'jne')) {
            return 'https://jne.co.id/tracking-package';
        } elseif (str_contains($service, 'j&t') || str_contains($service, 'jet')) {
            return 'https://jet.co.id/track';
        }
        return null;
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    /**
     * Generate a unique 6-character uppercase alphanumeric delivery ID.
     */
    public static function generateId(): string
    {
        do {
            $id = strtoupper(Str::random(6));
        } while (self::where('delivery_id', $id)->exists());

        return $id;
    }
}
