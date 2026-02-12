<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Media
 * 
 * @property int $id
 * @property string|null $name
 * @property string|null $original_name
 * @property string|null $mime_type
 * @property int|null $size
 * @property string|null $models
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Media extends Model
{
	protected $table = 'medias';

	protected $casts = [
		'size' => 'int'
	];

	protected $fillable = [
		'name',
		'original_name',
		'mime_type',
		'size',
		'models'
	];
}
