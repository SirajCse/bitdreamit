<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
	use HasFactory;
    protected $table = 'orders';
    protected $fillable = ['status','checkout_type','user_id','payment_status','custom_fields','attachment','package_name','package_price','package_id'];

    public function package(){
        return $this->hasOne('App\PricePlan','id','package_id');
    }
    public function user(){
        return $this->hasOne('App\User','id','user_id');
    }
    public function paymentlog(){
        return $this->hasOne('App\PaymentLogs','order_id','id');
    }
}
