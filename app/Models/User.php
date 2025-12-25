<?php

namespace App\Models;

use App\Notifications\ResetPassword;
use App\Notifications\VerifyEmail;
use Illuminate\Database\Eloquent\Casts\AsCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable //, MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;
    protected $guarded = [];
    protected $table = 'users';
    protected $dates = ['deleted_at'];
    public $timestamps = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'last_name',
        'first_name',
        'company_name',
        'email',
        'phone',
        'address',
        'website',
        'description',
        'password',
        'photo',
        'type',
        'country_id',
        'deleted_at'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'photo',
        'remember_token',
        'deleted_at'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime'
    ];

    protected $appends = [
        'photo_url', 'active', 'name'
    ];

    public function getAttribute($key)
    {
        if(array_key_exists($prefixedKey = 'pst_'.$key, $this->attributes)) {
            return $this->attributes[$prefixedKey];
        }

        return parent::getAttribute($key);
    }

    public function attributesToArray()
    {
        $attributes = parent::attributesToArray();

        $mutated = [];
        foreach ($attributes as $key => $value) {
            $mutated[preg_replace('/^pst_/', '', $key)] = $value;
        }

        return $mutated;
    }


    public function getActiveAttribute()
    {
        return $this->getAttributeValue('deleted_at') == null ? true : false;
    }

    public function getPhotoUrlAttribute()
    {
        if($this->getAttributeValue('type') == 2){
            if($this->getAttributeValue('company_name') == null){
                $name = $this->getAttributeValue('first_name'). ' ' . $this->getAttributeValue('last_name');
            }else{
                $name = $this->getAttributeValue('company_name') ;
            }
        }else{
            $name = $this->getAttributeValue('first_name'). ' ' . $this->getAttributeValue('last_name');
        }

        $name = str_replace('/','', $name) ;

        return  empty($this->getAttributeValue('photo')) ?
            vsprintf('https://www.gravatar.com/avatar/%s.jpg?s=200&d=%s&rounded=true',
                [
                    md5(strtolower($this->email)),
                    $name ? urlencode("https://ui-avatars.com/api/$name").'/128' : 'mp',
                ]
            )
            : $this->getAttributeValue('photo');
    }

    public function getNameAttribute(){
        if($this->getAttributeValue('type') == 2){
            if($this->getAttributeValue('company_name') == null){
                return $this->getAttributeValue('first_name'). ' ' . $this->getAttributeValue('last_name');
            }else{
                return  $this->getAttributeValue('company_name');
            }

        }else{
            return $this->getAttributeValue('first_name'). ' ' . $this->getAttributeValue('last_name');
        }
    }

    /**
     * Get the oauth providers.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function oauthProviders()
    {
        return $this->hasMany(OAuthProvider::class);
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPassword($token));
    }

    /**
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifyEmail);
    }

    public function user_type()
    {
        return $this->hasOne(UserType::class, 'id', 'type');
    }

    public function country()
    {
        return $this->hasOne(Country::class, 'id', 'country_id');
    }

    public function advertisements()
    {
        return $this->hasMany(Advertisement::class, 'user_id','id');
    }

    public function xml()
    {
        return $this->hasOne(SyncData::class,'user_id', 'id')->distinct(['user_id']);
    }

    public function banners()
    {
        return $this->hasMany(Banner::class,'user_id', 'id');
    }

    public function user_invitation(){
        return $this->hasOne( UserInvitation::class ,'user_id','id');
    }

    public function sales_representatives(){
        return $this->hasMany(SalesRep::class,'dealer_id','id');
    }

}
