<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Phone extends Model
{
    use HasFactory;
    protected $fillable = ['number', 'id_contact'];
    public function contact()
    {
        return $this->belongsTo(Contact::class, "id_contact");
    }
}
