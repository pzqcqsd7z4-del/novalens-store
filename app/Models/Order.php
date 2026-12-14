<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model {
 public const STATUSES=['pendente'=>'Pendente','em_preparacao'=>'Em preparação','enviada'=>'Enviada','concluida'=>'Concluída','cancelada'=>'Cancelada'];
 /** Estados que contam como venda (para totais do painel). */
 public const SALE_STATUSES=['pendente','em_preparacao','enviada','concluida'];
 protected $fillable=['user_id','customer_name','address','total','status'];
 protected function casts():array{return ['total'=>'decimal:2'];}
 public function items(){return $this->hasMany(OrderItem::class);}
 public function user(){return $this->belongsTo(User::class);}
 public function statusLabel():string{return self::STATUSES[$this->status]??$this->status;}
}
