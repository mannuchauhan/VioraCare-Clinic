<?php
namespace App\Http\Controllers;
use App\Models\Appointment;
use Illuminate\Http\Request;
class AppointmentController extends Controller {
 public function store(Request $request){ $data=$request->validate(['name'=>'required|string|max:120','phone'=>'required|string|max:20','preferred_date'=>'nullable|date|after_or_equal:today','visit_type'=>'required|in:General consultation,Follow-up,Other enquiry','message'=>'nullable|string|max:1000']); Appointment::create($data+['status'=>'pending']); return back()->with('success','Thank you! Your appointment request has been received. The clinic team will contact you.'); }
}
