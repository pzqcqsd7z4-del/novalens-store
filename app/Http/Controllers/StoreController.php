<?php
namespace App\Http\Controllers;
use App\Models\{Product,Category};
use Illuminate\Http\Request;
class StoreController extends Controller {
 public const SORTS=['recentes'=>'Mais recentes','preco_asc'=>'Preço: mais baixo','preco_desc'=>'Preço: mais alto','nome'=>'Nome (A–Z)'];
 public function index(Request $r){
  $search=trim((string)$r->query('q'));
  $sort=array_key_exists((string)$r->query('ordem'),self::SORTS)?$r->query('ordem'):'recentes';
  $products=Product::with('category')
   ->when($search!=='',function($q)use($search){
    // Escapa % e _ para que sejam pesquisados como texto normal no LIKE.
    $like='%'.addcslashes(mb_substr($search,0,100),'\\%_').'%';
    $q->where(fn($w)=>$w->where('name','like',$like)->orWhere('description','like',$like));
   })
   ->when($r->filled('categoria'),fn($q)=>$q->whereHas('category',fn($c)=>$c->where('slug',$r->query('categoria'))))
   ->when($r->boolean('disponiveis'),fn($q)=>$q->where('stock','>',0))
   ->when($sort==='preco_asc',fn($q)=>$q->orderBy('price')->orderBy('id'))
   ->when($sort==='preco_desc',fn($q)=>$q->orderByDesc('price')->orderBy('id'))
   ->when($sort==='nome',fn($q)=>$q->orderBy('name')->orderBy('id'))
   ->when($sort==='recentes',fn($q)=>$q->latest()->orderByDesc('id'))
   ->paginate(9)->withQueryString();
  return view('store.index',['products'=>$products,'categories'=>Category::orderBy('name')->get(),'sorts'=>self::SORTS,'sort'=>$sort]);
 }
 public function show(Product $product){
  $product->load('category');
  $related=Product::where('category_id',$product->category_id)->whereKeyNot($product->id)->where('stock','>',0)->inRandomOrder()->limit(3)->get();
  return view('store.show',compact('product','related'));
 }
}
