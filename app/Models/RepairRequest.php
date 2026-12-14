<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RepairRequest extends Model {
 public const STATUSES=['recebido'=>'Recebido','em_analise'=>'Em análise','orcamento_enviado'=>'Orçamento enviado','em_reparacao'=>'Em reparação','concluido'=>'Concluído','cancelado'=>'Cancelado'];
 public const OPEN_STATUSES=['recebido','em_analise','orcamento_enviado','em_reparacao'];
 protected $fillable=['user_id','customer_name','email','phone','device_type','brand_model','service_type','description','status'];
 public function user(){return $this->belongsTo(User::class);}
 public function statusLabel():string{return self::STATUSES[$this->status]??$this->status;}
}
