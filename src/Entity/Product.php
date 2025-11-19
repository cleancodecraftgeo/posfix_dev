<?php

namespace Domain\Entity;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
class Product extends Model
{
    use HasFactory;
    use HasUlids;
    use SoftDeletes;

    protected $guarded = [];
    protected $keyType = 'string';
    public $incrementing = false;

    protected static function booted()
    {
        static::creating(static function($model){
            if(empty($model->id)){
                $model->id = Str::ulid();
            }   
        });
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function translate(){
        return $this->morphMany(Translation::class, 'model');
    }

}
