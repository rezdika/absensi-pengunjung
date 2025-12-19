<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Visitor extends Model
{
    protected $fillable = [
        'name',
        'phone', 
        'email',
        'institution_type',
        'institution_name',
        'photo_path',
        'visit_time'
    ];

    protected $casts = [
        'visit_time' => 'datetime'
    ];

    public function getFormattedVisitTimeAttribute()
    {
        return $this->visit_time->format('d/m/Y H:i');
    }

    public static function getTodayCount()
    {
        return self::whereDate('visit_time', Carbon::today())->count();
    }

    public static function getTodayVisitors()
    {
        return self::whereDate('visit_time', Carbon::today())
                   ->orderBy('visit_time', 'desc')
                   ->get();
    }
}
