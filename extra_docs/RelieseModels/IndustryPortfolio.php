<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class IndustryPortfolio
 * 
 * @property int $id
 * @property int|null $portfolio_id
 * @property int|null $industry_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Industry|null $industry
 * @property Portfolio|null $portfolio
 *
 * @package App\Models
 */
class IndustryPortfolio extends Model
{
	protected $table = 'industry_portfolio';

	protected $casts = [
		'portfolio_id' => 'int',
		'industry_id' => 'int'
	];

	protected $fillable = [
		'portfolio_id',
		'industry_id'
	];

	public function industry()
	{
		return $this->belongsTo(Industry::class);
	}

	public function portfolio()
	{
		return $this->belongsTo(Portfolio::class);
	}
}
