<?php
namespace App\Http\Controllers;
use App\Models\Appointment; use App\Models\HelpdeskRequest; use App\Models\ClinicFee; use Illuminate\Http\Request;
class AdminController extends Controller {
 public function login(){return view('auth.login');}
 public function authenticate(Request $r){$data=$r->validate(['email'=>'required|email','password'=>'required|string']); if(hash_equals((string)env('ADMIN_EMAIL','admin@vioracare.test'),$data['email']) && hash_equals((string)env('ADMIN_PASSWORD','ChangeThis@123'),$data['password'])){$r->session()->regenerate();$r->session()->put('clinic_admin',true);return redirect()->route('admin.dashboard');} return back()->withErrors(['email'=>'Invalid admin login details.'])->onlyInput('email');}
 public function logout(Request $r){$r->session()->forget('clinic_admin');$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('admin.login');}
 public function dashboard(){return view('admin.dashboard',['appointments'=>Appointment::latest()->take(8)->get(),'requests'=>HelpdeskRequest::latest()->take(8)->get(),'appointmentCount'=>Appointment::count(),'openRequests'=>HelpdeskRequest::where('status','open')->count(),'fees'=>ClinicFee::orderBy('category')->orderBy('service_name')->get()]);}
 public function appointmentStatus(Request $r, Appointment $appointment){$d=$r->validate(['status'=>'required|in:pending,confirmed,completed,cancelled']);$appointment->update($d);return back()->with('admin_success','Appointment status updated.');}
 public function helpdeskStatus(Request $r, HelpdeskRequest $helpdeskRequest){$d=$r->validate(['status'=>'required|in:open,in_progress,resolved']);$helpdeskRequest->update($d);return back()->with('admin_success','Helpdesk status updated.');}
 public function feeStore(Request $r){$d=$r->validate(['service_name'=>'required|string|max:160','category'=>'required|in:Consultation,Procedure,Diagnostic,Imaging','price'=>'required|numeric|min:0|max:1000000']);ClinicFee::create($d+['is_active'=>true]);return back()->with('admin_success','New fee added.');}
 public function feeDelete(ClinicFee $fee){$fee->delete();return back()->with('admin_success','Fee removed.');}
}
