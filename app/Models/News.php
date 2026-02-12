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
 * Class News
 * 
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $author
 * @property string|null $image
 * @property int|null $image_size
 * @property int|null $user_id
 * @property string|null $meta_title
 * @property string|null $meta_tags
 * @property string|null $meta_description
 * @property int $status
 * @property int|null $type
 * @property string|null $banner_image
 * @property int|null $banner_image_size
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property User|null $user
 * @property Collection|NewsContent[] $news_contents
 * @property Collection|NewsTag[] $news_tags
 *
 * @package App\Models
 */
class News extends Model
{
	use SoftDeletes;
	protected $table = 'news';

	protected $casts = [
		'image_size' => 'int',
		'user_id' => 'int',
		'status' => 'int',
		'type' => 'int',
		'banner_image_size' => 'int'
	];

	protected $fillable = [
		'title',
		'slug',
		'author',
		'image',
		'image_size',
		'user_id',
		'meta_title',
		'meta_tags',
		'meta_description',
		'status',
		'type',
		'banner_image',
		'banner_image_size'
	];

	public function user()
	{
		return $this->belongsTo(User::class);
	}

	public function news_contents()
	{
		return $this->hasMany(NewsContent::class);
	}

	public function news_tags()
	{
		return $this->belongsToMany(NewsTag::class, 'news_news_tag_mapping', 'news_id', 'tag_id')
					->withPivot('id')
					->withTimestamps();
	}
}
