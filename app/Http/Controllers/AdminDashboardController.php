<?php
namespace App\Http\Controllers;
use App\Models\{Order,OrderItem,Product,RepairRequest};
use Illuminate\Support\Facades\DB;
class AdminDashboardController extends Controller {
 public const LOW_STOCK=5;
 public function __invoke(){
  // Uma consulta agregada por tabela, em vez de carregar linhas para o PHP.
  $orders=Order::selectRaw('COUNT(*) AS total_orders')
   ->selectRaw("SUM(CASE WHEN status = 'pendente' THEN 1 ELSE 0 END) AS pending_orders")
   ->selectRaw('COALESCE(SUM(CASE WHEN status IN ('.implode(',',array_fill(0,count(Order::SALE_STATUSES),'?')).') THEN total ELSE 0 END),0) AS revenue',Order::SALE_STATUSES)
   ->first();
  $topProducts=OrderItem::query()
   ->join('orders','orders.id','=','order_items.order_id')
   ->whereIn('orders.status',Order::SALE_STATUSES)
   ->groupBy('order_items.name')
   ->select('order_items.name')
   ->selectRaw('SUM(order_items.quantity) AS units')
   ->selectRaw('SUM(order_items.quantity * order_items.unit_price) AS amount')
   ->orderByDesc('units')->limit(5)->get();
  return view('admin.dashboard',[
   'totalOrders'=>(int)$orders->total_orders,
   'pendingOrders'=>(int)$orders->pending_orders,
   'revenue'=>(float)$orders->revenue,
   'productCount'=>Product::count(),
   'lowStock'=>Product::with('category')->where('stock','<=',self::LOW_STOCK)->orderBy('stock')->orderBy('name')->limit(8)->get(),
   'openRepairs'=>RepairRequest::whereIn('status',RepairRequest::OPEN_STATUSES)->count(),
   'topProducts'=>$topProducts,
   'recentOrders'=>Order::with('user')->latest()->limit(5)->get(),
   'lowStockLimit'=>self::LOW_STOCK,
  ]);
 }
}
