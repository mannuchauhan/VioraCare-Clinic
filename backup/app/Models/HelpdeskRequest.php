<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class HelpdeskRequest extends Model { protected $fillable=['name','contact','request_type','description','status']; }
