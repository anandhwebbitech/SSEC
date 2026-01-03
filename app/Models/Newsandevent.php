<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Newsandevent extends Model
{
    //
      protected $fillable = [
        'title', 'image', 'status','event_date','description'
    ];
    public function images()
    {
        return $this->hasMany(EventImage::class, 'newsandevent_id');
    }
}
