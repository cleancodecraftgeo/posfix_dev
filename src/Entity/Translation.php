<?php

namespace Domain\Entity;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Translation extends Model
{
    use HasFactory;
    use HasUlids;

    protected $guarded = [];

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
}
