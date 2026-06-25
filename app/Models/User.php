<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['tenant_id', 'node_id', 'role', 'full_name', 'email', 'mobile', 'password', 'avatar', 'status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function node()
    {
        return $this->belongsTo(Node::class);
    }

    public function getDisplayRoleAttribute()
    {
        if ($this->role !== 'node_manager') {
            return ucwords(str_replace('_', ' ', $this->role)); 
        }

        if ($this->node) {
            return ucfirst($this->node->type) . ' Manager';
        }

        return 'Node Manager';
    }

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
        ];
    }
}
