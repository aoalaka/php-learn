<?php

/**
 * Authentication-related helpers.
 */

/**
 * Hash a plaintext password using PHP's password_hash.
 *
 * Notes:
 * - Uses PASSWORD_DEFAULT (algorithm may change across PHP versions for better security).
 * - To verify later, use password_verify($plain, $hash).
 *
 * @param string $password Plaintext password
 * @return string          A secure password hash
 */
function hashPassword($password)
{
    return password_hash($password, PASSWORD_DEFAULT);
}