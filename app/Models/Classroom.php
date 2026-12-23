<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Classroom extends Model
{
    protected $fillable = [
        'name',
        'class_code',
        'description',
        'level',
        'status',
        'created_by',
    ];

    protected $appends = [
        'code',
        'color',
        'nama',
        'deskripsi',
        'pengajar',
    ];

    // ─── Accessors ────────────────────────────────────────────────────────────

    public function getNamaAttribute(): string
    {
        return $this->name ?? '';
    }

    public function getDeskripsiAttribute(): string
    {
        return $this->description ?? '';
    }

    public function getPengajarAttribute(): string
    {
        return $this->teachers->first()?->teacherProfile?->full_name 
            ?? $this->classTeachers->first()?->teacher?->teacherProfile?->full_name 
            ?? 'Guru Bahasa Jerman';
    }

    public function getCodeAttribute(): string
    {
        return $this->class_code ?? '';
    }

    public function getColorAttribute(): string
    {
        return match (strtoupper($this->level ?? '')) {
            'A1'    => 'blue',
            'A2'    => 'green',
            'B1'    => 'orange',
            'B2'    => 'purple',
            default => 'blue',
        };
    }

    public function getStudentsCountAttribute(): int
    {
        return $this->class_members_count ?? $this->classMembers()->where('status', 'active')->count();
    }

    public function getMaterialsCountAttribute(): int
    {
        return $this->materials_count ?? $this->materials()->count();
    }

    // ─── Relationships ───────────────────────────────────────────────────────

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Guru yang mengajar di kelas ini */
    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'class_teachers', 'classroom_id', 'teacher_id')
            ->withPivot('is_coordinator', 'joined_at');
    }

    /** Murid yang terdaftar di kelas ini */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'class_members', 'classroom_id', 'student_id')
            ->withPivot('status', 'joined_at');
    }

    public function classTeachers(): HasMany
    {
        return $this->hasMany(ClassTeacher::class);
    }

    public function classMembers(): HasMany
    {
        return $this->hasMany(ClassMember::class);
    }

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class);
    }

    public function progressReports(): HasMany
    {
        return $this->hasMany(ProgressReport::class);
    }
}
