<?php

namespace App\Enums;

/**
 * Defines the types of profiles available in the system.
 * This enum provides a strict, type-safe way to handle profile roles.
 */
enum ProfileTypeEnum: string
{
    /**
     * Represents a student profile.
     * This is used for all individuals enrolled in academic programs.
     */
    case STUDENT  = "Student";

    /**
     * Represents an employee profile.
     * This is used for all administrative, teaching, and support staff.
     */
    case EMPLOYEE = "Employee";
}