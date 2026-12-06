<?php

namespace App\Enums;

enum UserRole: string
{
    case STAFF_TU = 'staff-tu';
    case GURU = 'guru';
    case SISWA = 'siswa';
    case ORANG_TUA = 'orang-tua';
}
