<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppLicence extends Model
{
    use HasFactory;
    protected $table = 'app_licences';
    protected $fillable = ['company_name','licence','type','expired_date','status','config','old_config','version','note'];

    protected $dates=['expired_date'];

}
