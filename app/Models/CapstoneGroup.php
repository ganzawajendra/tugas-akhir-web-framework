<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CapstoneGroup extends Model
{
    protected $table = 'capstone_groups';

    protected $fillable = [
        'group_name',
        'useCaseId',
        'leaderId',
        'status',
        'submittedAt'
    ];

    public function useCase(){
        return $this->belongsTo(UseCase::class, 'useCaseId');
    }

    public function leader(){
        return $this->belongsTo(User::class, 'leaderId');
    }

    public function members(){
        return $this->hasMany(User::class, 'capstone_group_id');
    }

}
