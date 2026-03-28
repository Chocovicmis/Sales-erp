<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{

protected $fillable = [

'category',
'exhibition_name',
'filled_by',

'card_image',

'company_name',
'person_name',

'contact1',
'contact2',

'email',
'website',

'address',
'other_info'

];

}