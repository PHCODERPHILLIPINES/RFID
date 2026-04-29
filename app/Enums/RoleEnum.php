<?php

namespace App\Enums;

/**
 * Defines the roles for users within the system.
 * This enum provides a type-safe way to manage user permissions.
 */
enum RoleEnum: string
{
    /**
     * Represents the highest level of administrative access.
     * A Super Admin has all permissions and overrides all other roles.
     */
    case SUPER_ADMIN = 'Super Admin';

    /**
     * Represents an administrative role.
     * Admins have broad access to manage system settings and data.
     */
    case ADMIN       = 'Admin';

    /**
     * Represents a limited-access role for viewing reports and data.
     * Viewers cannot make any changes to the system.
     */
    case VIEWER      = 'Viewer';

    /**
     * Represents the role for individuals using the gate scanners.
     * Scanners have limited permissions, primarily for recording entries and exits.
     */
    case SCANNER     = 'Scanner';
}