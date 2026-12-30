<?php

namespace App\Http\Traits;

use Illuminate\Support\Facades\Auth;

/**
 * Reusable helper untuk semua Admin Departemen controller.
 * Mendukung mode impersonation oleh Admin Support.
 */
trait DepartemenHelper
{
    /**
     * Ambil ID departemen dari session impersonation (jika ada) atau dari user yang login.
     */
    protected function getDepartemenId(): string
    {
        return session('impersonate_dept_id', Auth::user()->id_departemen);
    }
}
