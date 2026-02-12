<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Industry
 * 
 * @property int $id
 * @property string|null $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Portfolio[] $portfolios
 *
 * @package App\Models
 */
class Industry extends Model
{
	protected $table = 'industries';

	protected $fillable = [
		'name'
	];

	public function portfolios()
	{
		return $this->belongsToMany(Portfolio::class)
					->withPivot('id')
					->withTimestamps();
	}
}
