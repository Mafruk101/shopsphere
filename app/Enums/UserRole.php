<?php

namespace App\Enums;

enum UserRole: string
{
    case Customer = 'customer';
    case Admin = 'admin';
}

// PHP enums provide:
// - A fixed list of valid roles.
// - Better readability.
// - Fewer spelling mistakes.
// - Easier maintenance when new roles are introduced.
