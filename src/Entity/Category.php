<?php

namespace Domain\Entity;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;
    use SoftDeletes;
    use HasUlids;

    protected $fillable = [
        'id',
        'slug',
        'icon',
        'status',
        'image',
        'parent_id'
    ];

    public $incrementing = false;
    protected $keyType = 'string';

    protected static function booted()
    {
        static::creating(static function($model){
            if(empty($model->id)){
                $model->id = Str::ulid();
            }   
        });
    }

     public function translate(){
        return $this->morphMany(Translation::class, 'model');
    }
}
