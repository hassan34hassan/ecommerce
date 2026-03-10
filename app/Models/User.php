<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable {
    protected $fillable = ['name','email','password','is_suspended'];
    protected $hidden   = ['password'];
    public function roles()   { return $this->belongsToMany(Role::class,'role_user')->withTimestamps(); }
    public function isAdmin() { return $this->roles()->where('name','admin')->exists(); }
    public function orders()  { return $this->hasMany(Order::class); }
    public function address() { return $this->hasOne(Address::class); }
    public function reviews() { return $this->hasMany(Review::class); }
}
