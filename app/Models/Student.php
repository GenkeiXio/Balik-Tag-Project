<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';
    protected $primaryKey = 'student_id';

    public $timestamps = true;

    protected $fillable = [
        'name',
        'grade',
        'section',
        'phone',
        'facebook',
    ];

    // Make created_at and updated_at Carbon instances
    protected $dates = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(Item::class, 'student_id');
    }
}
