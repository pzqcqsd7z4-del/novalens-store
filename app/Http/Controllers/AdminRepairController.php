<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\RepairRequest;
class AdminRepairController extends Controller {
 public function index(Request $r){
  $status=$r->query('estado');
  return view('admin.repairs',[
   'repairs'=>RepairRequest::when(array_key_exists((string)$status,RepairRequest::STATUSES),fn($q)=>$q->where('status',$status))
    ->latest()->paginate(15)->withQueryString(),
   'status'=>$status,
  ]);
 }
 public function update(Request $request, RepairRequest $repair){
  $data=$request->validate(['status'=>['required',Rule::in(array_keys(RepairRequest::STATUSES))]]);
  $repair->update($data);
  return back()->with('success','Estado do pedido atualizado.');
 }
}
