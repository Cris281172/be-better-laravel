<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\Gender;
use App\Models\Challenge\Challenge;
use App\Models\Food\BodyMeasurement;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'verification_expires_at',
        'verification_code',
        'email_verified_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
            'verification_expires_at' => 'datetime',
            'gender' => Gender::class
        ];
    }

    public function goals()
    {
        return $this->hasMany(Goal::class);
    }
    public function challenges(){
        return $this->hasMany(Challenge::class);
    }
    public function trainings()
    {
        return $this->belongsToMany(Training::class, 'training_users', 'user_id', 'training_id');
    }
    public function trainingSessions(){
        return $this->hasMany(TrainingSession::class);
    }
    public function activeTrainingSessionID()
    {
        $activeSession = $this->trainingSessions()->where('finished_at', null)->first();

        return $activeSession ? $activeSession->id : null;
    }
    public function bodyMeasurement(){
        return $this->hasOne(BodyMeasurement::class, 'user_id', 'id');
    }
    public function fitnessGoal(){
        return $this->hasOne(FitnessGoal::class, 'user_id', 'id');
    }
}
