<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $table = "tasks";
    protected $fillable = ["task", "is_done", "id_list"];

    public function list()
    {
        return $this->belongsTo(Lists::class, 'id_list');
    }

}
