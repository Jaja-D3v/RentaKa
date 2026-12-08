<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Payment extends Model { protected $fillable=['landlord_id','tenant_user_id','method','status','amount_centavos','provider_reference','paid_at']; protected function casts():array{return ['paid_at'=>'datetime'];} }
