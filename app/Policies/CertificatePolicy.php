<?php

namespace App\Policies;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;

class CertificatePolicy
{
    /**
     * Determine whether the user can view any certificates.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isInstructor();
    }

    /**
     * Determine whether the user can view the certificate document.
     */
    public function view(User $user, Certificate $certificate): bool
    {
        return $user->isAdmin()
            || $user->id === $certificate->user_id
            || $certificate->course->instructors()->where('users.id', $user->id)->exists();
    }

    /**
     * Determine whether the user can revoke the certificate.
     */
    public function revoke(User $user, Certificate $certificate): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can approve or reject certificate requests for a course.
     */
    public function approveForCourse(User $user, Course $course): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isInstructor()) {
            return $course->instructors()->where('users.id', $user->id)->exists()
                || (int) $course->created_by_user_id === (int) $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the certificate.
     */
    public function delete(User $user, Certificate $certificate): bool
    {
        return $user->isAdmin();
    }
}
