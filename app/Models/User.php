<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enum\PackageRequestStatusEnum;
use App\Enum\RoleEnum;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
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
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens, HasVersion4Uuids;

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
            "role" => RoleEnum::class
        ];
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
        /* paid plans have no gateway yet, so every request waits here until it is activated by hand */
        return $this->hasMany(PackageRequest::class, 'user_id');
    }

    public function pendingPackageRequest(): HasOne
    {
        /* what the panel shows as "waiting for the payment to be confirmed" */
        return $this->hasOne(PackageRequest::class, 'user_id')
            ->where("status", PackageRequestStatusEnum::PENDING)
            ->latest();
    }
}
