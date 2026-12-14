<?php
namespace App\Http\Controllers;
use App\Models\{Order,Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
class AdminOrderController extends Controller {
 public function index(Request $r){
  $status=$r->query('estado');
  return view('admin.orders',[
   'orders'=>Order::with(['user','items'])
    ->when(array_key_exists((string)$status,Order::STATUSES),fn($q)=>$q->where('status',$status))
    ->latest()->paginate(15)->withQueryString(),
   'status'=>$status,
  ]);
 }
 public function update(Request $request,Order $order){
  $data=$request->validate(['status'=>['required',Rule::in(array_keys(Order::STATUSES))]]);
  DB::transaction(function()use($order,$data){
   // Bloqueia a encomenda para que dois pedidos simultâneos não devolvam o stock duas vezes.
   $order=Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
   if($order->status===$data['status'])return;
   if($order->status==='cancelada'){
    throw ValidationException::withMessages(['status'=>'Uma encomenda cancelada não pode ser reaberta. Cria uma nova encomenda.']);
   }
   if($data['status']==='cancelada'){
    // Devolve ao stock as unidades dos produtos que ainda existem.
    $items=$order->items()->whereNotNull('product_id')->orderBy('product_id')->get();
    Product::whereIn('id',$items->pluck('product_id'))->orderBy('id')->lockForUpdate()->get();
    foreach($items as $item){Product::whereKey($item->product_id)->increment('stock',$item->quantity);}
   }
   $order->update(['status'=>$data['status']]);
  });
  return back()->with('success','Estado da encomenda atualizado.');
 }
}
