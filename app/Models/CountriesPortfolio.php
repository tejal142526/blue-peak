<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CountriesPortfolio
 * 
 * @property int $id
 * @property int|null $portfolio_id
 * @property int|null $country_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Country|null $country
 * @property Portfolio|null $portfolio
 *
 * @package App\Models
 */
class CountriesPortfolio extends Model
{
	protected $table = 'countries_portfolio';

	protected $casts = [
		'portfolio_id' => 'int',
		'country_id' => 'int'
	];

	protected $fillable = [
		'portfolio_id',
		'country_id'
	];

	public function country()
	{
		return $this->belongsTo(Country::class);
	}

	public function portfolio()
	{
		return $this->belongsTo(Portfolio::class);
	}
}
