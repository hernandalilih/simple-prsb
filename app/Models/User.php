<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;

#[Fillable(['sdm_id', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    //relasi ke data SDM
    public function sdm(): BelongsTo
    {
        return $this->belongsTo(Sdm::class, 'sdm_id');
    }

    //relasi ke beberapa role
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Memeriksa apakah pengguna memiliki role tertentu
    public function hasRole(string $slug): bool
    {
        return $this->roles()
            ->where('slug', $slug)
            ->exists();
    }

    // Memberikan satu atau beberapa role kepada pengguna
    public function assignRole(string|array $roles): void
    {
        $slugs = (array) $roles;

        $roleIds = Role::whereIn('slug', $slugs)
            ->pluck('id');

        $this->roles()->syncWithoutDetaching($roleIds);
    }

    // Menghapus role tertentu dari pengguna
    public function removeRole(string $slug): void
    {
        $role = Role::where('slug', $slug)->first();

        if ($role) {
            $this->roles()->detach($role->id);
        }
    }

}
