<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable =['name','skill','bio','adress_id'];
    /** @use HasFactory<\Database\Factories\UsersFactory> */
    use HasFactory;

    public function adress() {
        return $this->belongsTo(Adress::class);
    }
}
