<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Appointment extends Model { protected $fillable=['name','phone','preferred_date','visit_type','message','status']; protected $casts=['preferred_date'=>'date']; }
