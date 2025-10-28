<?php

namespace App\Models;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Post extends Model
{
  use HasFactory;

    protected $table = 'posts';

    protected $primarykey = 'id';

    protected $guarded = [];

    public function author()
    {
     return $this->belongsTo(User::class, 'user_id');
    }
}
