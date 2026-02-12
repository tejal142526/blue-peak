<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class InternalGrievance
 * 
 * @property int $id
 * @property string $situation_detail
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class InternalGrievance extends Model
{
	protected $table = 'internal_grievance';

	protected $fillable = [
		'situation_detail'
	];
}
