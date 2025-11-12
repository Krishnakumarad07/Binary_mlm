<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Downline extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'ref_id', 'spillover_id', 'position'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function referrer()
    {
        return $this->belongsTo(User::class, 'ref_id');
    }

    public function parent()
    {
        return $this->belongsTo(User::class, 'spillover_id');
    }
}
