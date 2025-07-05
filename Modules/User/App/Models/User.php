<?php

namespace Modules\User\App\Models;

use App\Traits\UploadFileTrait;
use Cviebrock\EloquentSluggable\Sluggable;
use EloquentFilter\Filterable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Modules\Area\App\Models\City;
use Modules\Area\App\Models\Country;
use Modules\Area\App\Models\State;
use Modules\User\App\Filters\UserFilter;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Cog\Contracts\Ban\Bannable as BannableInterface;
use Cog\Laravel\Ban\Traits\Bannable;
use Modules\UserNotification\App\Models\UserDatabaseNotification;

class User extends Authenticatable implements JWTSubject, MustVerifyEmail, BannableInterface
{
    use HasFactory, Notifiable, Filterable, UploadFileTrait, Sluggable, Bannable;


    protected $table = 'users';

    // Constants
    const FILES_DIRECTORY = 'users';
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;
    const ACTIVE = 1;
    const INACTIVE = 0;

    // Attributes

    protected $fillable = [
        'name',
        'slug',
        'email',
        'password',
        'image',
        'nationality_id',
        'country_id',
        'city_id',
        'status',
        'active',
        'blocked',
        'password_updated_at',
        'created_by',
        'updated_by',
        'last_login_at',
        'verified_at',
    ];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = [
        'verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    protected $appends = ['image_url'];




    /****************************   File Upload    **********************************************/
    protected function getImageUrlAttribute()
    {
        return $this->image ? $this->getFileAttribute($this->image) : null;
    }



    /**************************** End  File Upload    ********************************************/
    /****************************   JWT Authentication   *****************************************/
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }
    /****************************  End JWT Authentication   ***************************************/

    /****************************  Notification  *************************************************/
    public function routeNotificationForFcm($notification)
    {
        return $this->fcmTokens()->pluck('token')->toArray() ?? '';
    }

    public function fcmTokens()
    {
        return $this->hasMany(FcmToken::class);
    }
    /****************************  End Notification   **************************************/

    /****************************  Mutators  *************************************************/
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }
    /****************************  End Mutators ********************************************/
    /****************************  Slug *************************************************/
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['name', 'id'],
                'separator' => '-',
            ],
        ];
    }
    /****************************  End Slug *************************************************/

    //
    /*********************************Model Filter****************************************** */
    public function modelFilter()
    {
        return $this->provideFilter(UserFilter::class);
    }
    /*********************************End Relationships****************************************** */


    /************************************* Query Scopes **********************************************/

    /**
     * Scope a query to only include active user.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE)->where('active', self::STATUS_ACTIVE)->withoutBanned();
    }
    public function scopeApplyCommonRelations($query)
    {
        return $query->with([
            'profile',
            'phone',
            'userFiles',
            'nationality' => function ($query) {
                $query->select('id', 'code')->withTranslation();
            },
            'country' => function ($query) {
                $query->select('id', 'code')->withTranslation();
            },
            'city' => function ($query) {
                $query->select('cities.id', 'cities.state_id')->withTranslation();
            },
            'state' => function ($query) {
                $query->select('states.id')->withTranslation();
            },
        ]);
    }

    /**
     * Scope to apply common relations including groups.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeApplyCommonRelationsWithGroups($query)
    {
        return $query->with([
            'profile',
            'phone',
            'userFiles',
            'groups' => function ($query) {
                $query->select('groups.id', 'groups.name', 'groups.type', 'groups.status');
            },
            'nationality' => function ($query) {
                $query->select('id', 'code')->withTranslation();
            },
            'country' => function ($query) {
                $query->select('id', 'code')->withTranslation();
            },
            'city' => function ($query) {
                $query->select('cities.id', 'cities.state_id')->withTranslation();
            },
            'state' => function ($query) {
                $query->select('states.id')->withTranslation();
            },
        ]);
    }
    /************************************* End Query Scopes ******************************************/



    /*********************************Relationships****************************************** */
    public function profile()
    {
        return $this->hasOne(UserProfile::class, 'user_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
    public function nationality()
    {
        return $this->belongsTo(Country::class, 'nationality_id');
    }

    public function state()
    {
        return $this->hasOneThrough(
            State::class,
            City::class,
            'id',
            'id',
            'city_id',
            'state_id',

        );
    }


    // OTP
    public function otps()
    {
        return $this->hasMany(UserOTP::class, 'user_id');
    }

    public function phone()
    {
        return $this->hasOne(UserPhone::class);
    }


    /*********************************End Relationships*******************************************/


    public function notifications()
    {
        return $this->morphMany(UserDatabaseNotification::class, 'notifiable')->latest();
    }


    public function userFiles()
    {
        return $this->hasMany(UserFile::class);
    }








}