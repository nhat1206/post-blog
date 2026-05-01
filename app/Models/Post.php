<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property string $title
 * @property string $content
 */
class Post extends Model
{
    use SoftDeletes, HasFactory;    

    protected $fillable = [
        'title',
        'content',
        'author_id'
    ];

    public function author() {
        return $this->belongsTo(User::class, 'author_id');
    }
}
