<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Auth;

class VicidialLiveAgent extends Model
{
	protected $connection = 'mysql2';
    protected  $table="vicidial_live_agents";
 
    // protected static function boot()
    // {
    //     parent::boot();

    //     static::addGlobalScope('campaign_id', function(Builder $builder) {
    //         $listids = Auth::user()->campaign;
    //         $builder->whereIn('campaign_id',explode(",", $listids));
    //     });
    // }
}
