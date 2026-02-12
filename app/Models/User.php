<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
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
