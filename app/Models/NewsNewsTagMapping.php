<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class NewsNewsTagMapping
 * 
 * @property int $id
 * @property int|null $news_id
 * @property int|null $tag_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property News|null $news
 * @property NewsTag|null $news_tag
 *
 * @package App\Models
 */
class NewsNewsTagMapping extends Model
{
	protected $table = 'news_news_tag_mapping';

	protected $casts = [
		'news_id' => 'int',
		'tag_id' => 'int'
	];

	protected $fillable = [
		'news_id',
		'tag_id'
	];

	public function news()
	{
		return $this->belongsTo(News::class);
	}

	public function news_tag()
	{
		return $this->belongsTo(NewsTag::class, 'tag_id');
	}
}
