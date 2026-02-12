<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class PressRelease
 * 
 * @property int $id
 * @property string|null $title
 * @property string|null $image
 * @property int|null $image_size
 * @property string|null $content
 * @property string|null $url
 * @property bool|null $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 *
 * @package App\Models
 */
class PressRelease extends Model
{
	use SoftDeletes;
	protected $table = 'press_releases';

	protected $casts = [
		'image_size' => 'int',
		'status' => 'bool'
	];

	protected $fillable = [
		'title',
		'image',
		'image_size',
		'content',
		'url',
		'status'
	];
}
