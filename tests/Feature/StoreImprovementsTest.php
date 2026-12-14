<?php
namespace Tests\Feature;
use App\Models\{Category,Order,Product,User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class StoreImprovementsTest extends TestCase {
 use RefreshDatabase;
 private function product(array $attrs=[]):Product{
  $category=Category::firstOrCreate(['slug'=>'capas'],['name'=>'Capas']);
  return Product::create(array_merge(['category_id'=>$category->id,'name'=>'Produto','price'=>10,'stock'=>5],$attrs));
 }
 private function admin():User{$u=User::factory()->create();$u->is_admin=true;$u->save();return $u;}
 private function orderFor(Product $p,int $qty,string $status='pendente'):Order{
  $order=Order::create(['user_id'=>User::factory()->create()->id,'customer_name'=>'Cliente','address'=>'Rua de Teste 10, Porto','total'=>$p->price*$qty,'status'=>$status]);
  $order->items()->create(['product_id'=>$p->id,'name'=>$p->name,'quantity'=>$qty,'unit_price'=>$p->price]);
  return $order;
 }
 public function test_search_matches_description():void{
  $this->product(['name'=>'Tripé','description'=>'Ideal para fotografia noturna']);
  $this->product(['name'=>'Cabo']);
  $this->get('/?q=noturna')->assertOk()->assertSee('Tripé')->assertDontSee('>Cabo<',false);
 }
 public function test_search_treats_percent_as_text():void{
  $this->product(['name'=>'Capa azul']);
  $this->get('/?q=%25')->assertOk()->assertSee('Não encontramos produtos');
 }
 public function test_sort_by_price_ascending():void{
  $this->product(['name'=>'Produto Caro','price'=>99]);
  $this->product(['name'=>'Produto Barato','price'=>1]);
  $this->get('/?ordem=preco_asc')->assertOk()->assertSeeInOrder(['Produto Barato','Produto Caro']);
 }
 public function test_only_available_filter_hides_sold_out():void{
  $this->product(['name'=>'Esgotadíssimo','stock'=>0]);
  $this->product(['name'=>'Com stock','stock'=>3]);
  $this->get('/?disponiveis=1')->assertSee('Com stock')->assertDontSee('Esgotadíssimo');
 }
 public function test_cancelling_order_returns_stock_once():void{
  $p=$this->product(['stock'=>3]);$order=$this->orderFor($p,2);$admin=$this->admin();
  $this->actingAs($admin)->patch("/admin/encomendas/{$order->id}",['status'=>'cancelada'])->assertSessionHasNoErrors();
  $this->actingAs($admin)->patch("/admin/encomendas/{$order->id}",['status'=>'cancelada']);
  $this->assertSame(5,$p->fresh()->stock);
  $this->assertSame('cancelada',$order->fresh()->status);
 }
 public function test_cancelled_order_cannot_be_reopened():void{
  $p=$this->product();$order=$this->orderFor($p,1,'cancelada');
  $this->actingAs($this->admin())->patch("/admin/encomendas/{$order->id}",['status'=>'pendente'])->assertSessionHasErrors('status');
  $this->assertSame('cancelada',$order->fresh()->status);
  $this->assertSame(5,$p->fresh()->stock);
 }
 public function test_dashboard_shows_revenue_without_cancelled_orders():void{
  $p=$this->product(['name'=>'Rato','price'=>20]);
  $this->orderFor($p,2);$this->orderFor($p,5,'cancelada');
  $this->actingAs($this->admin())->get('/admin')->assertOk()->assertSee('40,00 €')->assertDontSee('140,00 €');
 }
 public function test_customer_cannot_open_dashboard():void{
  $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
 }
}
