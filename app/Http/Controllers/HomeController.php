<?php
namespace App\Http\Controllers;
use App\Models\ClinicFee;
use Illuminate\Http\Request;
class HomeController extends Controller { public function index(){ $fees=ClinicFee::where('is_active',true)->orderBy('category')->orderBy('service_name')->get(); return view('home',compact('fees')); } }
