<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class GrievanceDetail
 * 
 * @property int $id
 * @property string|null $investment_project
 * @property string|null $involved_companies
 * @property string|null $location
 * @property string|null $affected_people
 * @property string|null $situation_detail
 * @property string|null $actions
 * @property string|null $resolve_problem
 * @property string|null $attachments
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|YourDetail[] $your_details
 *
 * @package App\Models
 */
class GrievanceDetail extends Model
{
	protected $table = 'grievance_details';

	protected $fillable = [
		'investment_project',
		'involved_companies',
		'location',
		'affected_people',
		'situation_detail',
		'actions',
		'resolve_problem',
		'attachments'
	];

	public function your_details()
	{
		return $this->hasMany(YourDetail::class, 'grievance_details_id');
	}
}
