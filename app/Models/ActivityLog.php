<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $primaryKey = 'logs_id';
    
    const CREATED_AT = 'logs_created_at';
    const UPDATED_AT = 'logs_updated_at';

    protected $fillable = [
        'employee_id',
        'logs_action_type',
        'logs_model_type',
        'logs_id_target',
        'logs_description',
    ];

    protected $casts = [
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
