<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class User
 * 
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property int|null $user_type
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property string|null $profile_photo_path
 * @property int|null $otp
 * @property int|null $otp_verified
 * @property Carbon|null $created_otp_timestamp
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|CaseStudy[] $case_studies
 * @property Collection|News[] $news
 * @property Collection|Portfolio[] $portfolios
 *
 * @package App\Models
 */
class User extends Model
{
	protected $table = 'users';

	protected $casts = [
		'email_verified_at' => 'datetime',
		'user_type' => 'int',
		'two_factor_confirmed_at' => 'datetime',
		'otp' => 'int',
		'otp_verified' => 'int',
		'created_otp_timestamp' => 'datetime'
	];

	protected $hidden = [
		'password',
		'two_factor_secret',
		'remember_token'
	];

	protected $fillable = [
		'name',
		'email',
		'email_verified_at',
		'password',
		'user_type',
		'two_factor_secret',
		'two_factor_recovery_codes',
		'two_factor_confirmed_at',
		'remember_token',
		'profile_photo_path',
		'otp',
		'otp_verified',
		'created_otp_timestamp'
	];

	public function case_studies()
	{
		return $this->hasMany(CaseStudy::class);
	}

	public function news()
	{
		return $this->hasMany(News::class);
	}

	public function portfolios()
	{
		return $this->hasMany(Portfolio::class);
	}
}
