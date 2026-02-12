<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Sdg
 * 
 * @property int $id
 * @property string|null $sdg_name
 * @property string|null $image
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Sdg extends Model
{
	protected $table = 'sdg';

	protected $fillable = [
		'sdg_name',
		'image'
	];
}
