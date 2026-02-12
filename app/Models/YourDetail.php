<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class YourDetail
 * 
 * @property int $id
 * @property string|null $name
 * @property string|null $email
 * @property string|null $phone_number
 * @property string|null $company
 * @property string|null $address
 * @property string|null $country
 * @property int|null $grievance_details_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property GrievanceDetail|null $grievance_detail
 *
 * @package App\Models
 */
class YourDetail extends Model
{
	protected $table = 'your_details';

	protected $casts = [
		'grievance_details_id' => 'int'
	];

	protected $fillable = [
		'name',
		'email',
		'phone_number',
		'company',
		'address',
		'country',
		'grievance_details_id'
	];

	public function grievance_detail()
	{
		return $this->belongsTo(GrievanceDetail::class, 'grievance_details_id');
	}
}
