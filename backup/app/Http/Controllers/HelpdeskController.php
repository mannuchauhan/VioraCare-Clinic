<?php
namespace App\Http\Controllers;
use App\Models\HelpdeskRequest;
use Illuminate\Http\Request;
class HelpdeskController extends Controller {
 public function store(Request $request){ $data=$request->validate(['name'=>'required|string|max:120','contact'=>'required|string|max:120','request_type'=>'required|in:Grievance / complaint,Itemized bill copy,Prescription / report copy,General enquiry','description'=>'required|string|max:2000']); HelpdeskRequest::create($data+['status'=>'open']); return back()->with('success','Your helpdesk request has been submitted successfully.'); }
}
