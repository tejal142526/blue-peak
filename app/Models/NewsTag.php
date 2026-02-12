<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class NewsTag
 * 
 * @property int $id
 * @property string|null $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|News[] $news
 *
 * @package App\Models
 */
class NewsTag extends Model
{
	protected $table = 'news_tags';

	protected $fillable = [
		'name'
	];

	public function news()
	{
		return $this->belongsToMany(News::class, 'news_news_tag_mapping', 'tag_id')
					->withPivot('id')
					->withTimestamps();
	}
}
