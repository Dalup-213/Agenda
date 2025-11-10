<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Contact extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'email', 'address', 'is_group'];
    public function group()
    {
        return $this->belongsTo(Group::class, "is_group");
    }
    public function phones()
    {
        return $this->hasMany(Phone::class, "id_contact");
    }
}