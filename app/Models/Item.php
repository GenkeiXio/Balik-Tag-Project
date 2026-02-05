<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table = 'items';
    protected $primaryKey = 'item_id';

    // Enable timestamps so created_at & updated_at are Carbon instances
    public $timestamps = true;

    protected $fillable = [
        'student_id',
        'item_type',
        'brand',
        'model',
        'color',
        'casing',
        'stickers',
        'description',
        'qr_uid',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
