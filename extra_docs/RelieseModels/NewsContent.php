<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class NewsContent
 * 
 * @property int $id
 * @property int|null $news_id
 * @property string|null $description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property News|null $news
 *
 * @package App\Models
 */
class NewsContent extends Model
{
	protected $table = 'news_content';

	protected $casts = [
		'news_id' => 'int'
	];

	protected $fillable = [
		'news_id',
		'description'
	];

	public function news()
	{
		return $this->belongsTo(News::class);
	}
}
