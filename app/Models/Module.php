<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = ['nome', 'slug', 'order'];

    protected static function boot()
    {
        parent::boot();
        
        static::addGlobalScope('order', function ($query) {
            $query->orderBy('order', 'asc');
        });
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
