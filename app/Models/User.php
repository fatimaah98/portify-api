<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enum\PackageRequestStatusEnum;
use App\Enum\RoleEnum;
use App\Enum\UserStatusEnum;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasVersion4Uuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable([
    "first_name",
    "last_name",
    "email",
    "phone",
    "email_verified_at",
    "phone_verified_at",
    "domain",
    "password",
    "status",
    "role",
])]
/* the api speaks a single fullname, so the two columns behind it stay out of every response */
#[Hidden(['password', 'remember_token', 'first_name', 'last_name'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens, HasVersion4Uuids;

    /* fullname is not a column, so it is appended to make sure a plain User in a response carries it */
    protected $appends = ["fullname"];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            "status" => UserStatusEnum::class,
            "role" => RoleEnum::class
        ];
    }

    /**
     * The whole name lives in first_name and last_name is a leftover, so this is the one place the
     * two columns are joined. Writers keep mapping fullname to first_name themselves.
     */
    protected function fullname(): Attribute
    {
        return Attribute::get(fn() => trim("$this->first_name $this->last_name"));
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class, 'user_id', "id");
    }

    public function services(): HasMany
    {
        return $this->hasMany(UserService::class, 'user_id');
    }


    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'user_skills', 'user_id', 'skill_id')
            ->withPivot('percent')
            ->withTimestamps();
    }

    public function address(): HasOne
    {
        return $this->hasOne(Address::class, 'user_id');
    }

    public function userSkills(): HasMany
    {
        return $this->hasMany(UserSkill::class, 'user_id');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'user_id');
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class, 'user_id');
    }

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class, 'user_id');
    }

    public function portfolio(): HasOne
    {
        return $this->hasOne(Portfolio::class, 'user_id');
    }

    public function activePackage(): HasOne
    {
        /* a renewal adds a second row, so the package that expires last is the active one */
        return $this->hasOne(UserPackage::class, 'user_id')->latest("expired_at");
    }

    public function packages(): HasMany
    {
        /* the whole history, which is what tells whether the free trial was ever used */
        return $this->hasMany(UserPackage::class, 'user_id');
    }

    public function packageRequests(): HasMany
    {
        /* paid package selections wait here until the admin reviews them */
        return $this->hasMany(PackageRequest::class, 'user_id');
    }

    public function pendingPackageRequest(): HasOne
    {
        /* the user's latest package selection that is still waiting for the admin */
        return $this->hasOne(PackageRequest::class, 'user_id')
            ->where("status", PackageRequestStatusEnum::PENDING)
            ->latest();
    }
}
