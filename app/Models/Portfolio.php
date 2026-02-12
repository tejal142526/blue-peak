<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Portfolio
 * 
 * @property int $id
 * @property int|null $portfolio_status
 * @property int|null $fund_id
 * @property string|null $region
 * @property string|null $card_content
 * @property string|null $title
 * @property string|null $image
 * @property int|null $image_size
 * @property string|null $detail_image
 * @property int|null $detail_image_size
 * @property string|null $investment_ticket
 * @property Carbon|null $investment_date
 * @property string|null $overview
 * @property string|null $footprint_content_1
 * @property string|null $footprint_content_2
 * @property string|null $footprint_content_3
 * @property string|null $website_url
 * @property int|null $user_id
 * @property bool|null $has_case_study
 * @property int|null $case_study_id
 * @property int|null $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property CaseStudy|null $case_study
 * @property Fund|null $fund
 * @property User|null $user
 * @property Collection|CaseStudy[] $case_studies
 * @property Collection|CountriesPortfolio[] $countries_portfolios
 * @property Collection|Industry[] $industries
 *
 * @package App\Models
 */
class Portfolio extends Model
{
	use SoftDeletes;
	protected $table = 'portfolio';

	protected $casts = [
		'portfolio_status' => 'int',
		'fund_id' => 'int',
		'image_size' => 'int',
		'detail_image_size' => 'int',
		'investment_date' => 'datetime',
		'user_id' => 'int',
		'has_case_study' => 'bool',
		'case_study_id' => 'int',
		'status' => 'int'
	];

	protected $fillable = [
		'portfolio_status',
		'fund_id',
		'region',
		'card_content',
		'title',
		'image',
		'image_size',
		'detail_image',
		'detail_image_size',
		'investment_ticket',
		'investment_date',
		'overview',
		'footprint_content_1',
		'footprint_content_2',
		'footprint_content_3',
		'website_url',
		'user_id',
		'has_case_study',
		'case_study_id',
		'status'
	];

	public function case_study()
	{
		return $this->belongsTo(CaseStudy::class);
	}

	public function fund()
	{
		return $this->belongsTo(Fund::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function case_studies()
	{
		return $this->hasMany(CaseStudy::class);
	}

	public function countries_portfolios()
	{
		return $this->hasMany(CountriesPortfolio::class);
	}

	public function industries()
	{
		return $this->belongsToMany(Industry::class)
					->withPivot('id')
					->withTimestamps();
	}
}
