<?php

namespace App\Models;

use App\Models\Movie;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Comment extends Model
{
    use HasFactory;
    protected $fillable = ['movie_id', 'name', 'email', 'comment'];

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }
}
