<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ─── Relationships ───────────────────────────────────────────────────────

    public function teacherProfile(): HasOne
    {
        return $this->hasOne(TeacherProfile::class);
    }

    public function studentProfile(): HasOne
    {
        return $this->hasOne(StudentProfile::class);
    }

    /** Kelas yang dibuat oleh user ini (sebagai guru/admin) */
    public function createdClassrooms(): HasMany
    {
        return $this->hasMany(Classroom::class, 'created_by');
    }

    /** Kelas yang diajar oleh guru ini (via class_teachers) */
    public function taughtClassrooms(): BelongsToMany
    {
        return $this->belongsToMany(
            Classroom::class,
            'class_teachers',
            'teacher_id',
            'classroom_id'
        )->withPivot('is_coordinator', 'joined_at');
    }

    /** Kelas yang diikuti murid ini (via class_members) */
    public function enrolledClassrooms()
    {
        return $this->belongsToMany(Classroom::class, 'class_members', 'student_id', 'classroom_id')
            ->withPivot('status', 'joined_at');
    }

    public function questionBanks(): HasMany
    {
        return $this->hasMany(QuestionBank::class, 'created_by');
    }

    public function assessmentAttempts(): HasMany
    {
        return $this->hasMany(AssessmentAttempt::class, 'student_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function materialProgress(): HasMany
    {
        return $this->hasMany(MaterialProgress::class, 'student_id');
    }

    public function assignmentSubmissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class, 'student_id');
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    /** Nama tampilan: dari username jika ada, fallback ke profil atau email */
    public function getDisplayNameAttribute(): string
    {
        return $this->username ?: (($this->role === 'teacher' ? $this->teacherProfile?->full_name : $this->studentProfile?->full_name) ?: $this->email);
    }

    /** Inisial 2 huruf untuk avatar */
    public function getInitialsAttribute(): string
    {
        $name = $this->display_name;
        $words = explode(' ', trim($name));
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($name, 0, 2));
    }
}
