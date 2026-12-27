<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ClinicFee extends Model { protected $fillable=['service_name','category','price','is_active']; protected $casts=['price'=>'decimal:2','is_active'=>'boolean']; }
