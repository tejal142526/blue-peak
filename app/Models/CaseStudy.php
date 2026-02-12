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
 * Class CaseStudy
 * 
 * @property int $id
 * @property string|null $card_content
 * @property string|null $card_image
 * @property int|null $card_image_size
 * @property string|null $title
 * @property string|null $header_data
 * @property string|null $image
 * @property int|null $image_size
 * @property string|null $case_study_image
 * @property int|null $case_study_image_size
 * @property string|null $content
 * @property string|null $content2
 * @property int|null $user_id
 * @property bool|null $is_inclusivity
 * @property string|null $inclusivity_sdg
 * @property string|null $inclusivity_content
 * @property bool|null $is_resilience
 * @property string|null $resilience_sdg
 * @property string|null $resilience_content
 * @property bool|null $is_climate_change
 * @property string|null $climate_sdg
 * @property string|null $climage_change_content
 * @property int|null $status
 * @property string|null $website_link
 * @property int|null $has_portfolio
 * @property int|null $portfolio_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Portfolio|null $portfolio
 * @property User|null $user
 * @property Collection|Portfolio[] $portfolios
 *
 * @package App\Models
 */
class CaseStudy extends Model
{
	use SoftDeletes;
	protected $table = 'case_studies';

	protected $casts = [
		'card_image_size' => 'int',
		'image_size' => 'int',
		'case_study_image_size' => 'int',
		'user_id' => 'int',
		'is_inclusivity' => 'bool',
		'is_resilience' => 'bool',
		'is_climate_change' => 'bool',
		'status' => 'int',
		'has_portfolio' => 'int',
		'portfolio_id' => 'int'
	];

	protected $fillable = [
		'card_content',
		'card_image',
		'card_image_size',
		'title',
		'header_data',
		'image',
		'image_size',
		'case_study_image',
		'case_study_image_size',
		'content',
		'content2',
		'user_id',
		'is_inclusivity',
		'inclusivity_sdg',
		'inclusivity_content',
		'is_resilience',
		'resilience_sdg',
		'resilience_content',
		'is_climate_change',
		'climate_sdg',
		'climage_change_content',
		'status',
		'website_link',
		'has_portfolio',
		'portfolio_id'
	];

	public function portfolio()
	{
		return $this->belongsTo(Portfolio::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function portfolios()
	{
		return $this->hasMany(Portfolio::class);
	}
}
