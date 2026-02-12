<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Fund
 * 
 * @property int $id
 * @property string $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Portfolio[] $portfolios
 *
 * @package App\Models
 */
class Fund extends Model
{
	protected $table = 'funds';

	protected $fillable = [
		'name'
	];

	public function portfolios()
	{
		return $this->hasMany(Portfolio::class);
	}
}
