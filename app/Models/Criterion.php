<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Criterion extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'type', 'weight'];

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class, 'criteria_id');
    }

    public function ahpComparisons1()
    {
        return $this->hasMany(AhpComparison::class, 'criteria_id_1');
    }

    public function ahpComparisons2()
    {
        return $this->hasMany(AhpComparison::class, 'criteria_id_2');
    }
}
