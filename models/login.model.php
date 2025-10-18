<?php

/**
 * Check credentials against the data source (stub implementation).
 *
 * Expected real behavior:
 * - Look up the user by username in the database.
 * - Verify the provided hashed password with the stored hash (use password_verify on the plaintext before hashing, or compare hashes if upstream hashed consistently).
 * - Optionally check user status (active/blocked) and other constraints.
 * - Return true if credentials are valid; false otherwise.
 *
 * Parameters:
 * @param string $username
 * @param string $password Hash of the plaintext password (as produced by hashPassword)
 * @return bool            True if authenticated; false otherwise
 */
function isAuthenticated($username, $password): bool
{
    // TODO: Replace this stub with actual DB checks and password verification.
    return true;
}