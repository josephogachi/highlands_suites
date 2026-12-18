<?php

namespace App\Policies;

// Decides who may use a part of the dashboard. Staff can view, add and edit inside the sections
// they were given. Only admins can delete.
abstract class SectionPolicy
{
    abstract protected function section(): string;

    private function allowed($user): bool
    {
        return (bool) $user?->hasSection($this->section());
    }

    private function adminOnly($user): bool
    {
        return (bool) $user?->is_admin;
    }

    public function viewAny($user): bool { return $this->allowed($user); }
    public function view($user, $model = null): bool { return $this->allowed($user); }
    public function create($user): bool { return $this->allowed($user); }
    public function update($user, $model = null): bool { return $this->allowed($user); }
    public function reorder($user): bool { return $this->allowed($user); }

    public function delete($user, $model = null): bool { return $this->adminOnly($user); }
    public function deleteAny($user): bool { return $this->adminOnly($user); }
    public function restore($user, $model = null): bool { return $this->adminOnly($user); }
    public function restoreAny($user): bool { return $this->adminOnly($user); }
    public function forceDelete($user, $model = null): bool { return $this->adminOnly($user); }
    public function forceDeleteAny($user): bool { return $this->adminOnly($user); }
}