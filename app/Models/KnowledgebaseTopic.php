<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class KnowledgebaseTopic extends Model
{
	use HasFactory;
    protected $table = 'knowledgebase_topics';
    protected $fillable = ['title','status'];
}
