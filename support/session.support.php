<?php

/**
 * Session helper utilities.
 *
 * Notes:
 * - session_start() is called when this file is loaded; ensure this file is included early.
 * - These helpers are thin wrappers around $_SESSION for readability and consistency.
 */
session_start();

/**
 * Store a value in the session under the given key.
 * Overwrites any existing value for the same key.
 *
 * @param string $key   The session key
 * @param mixed  $value The value to store (will be serialized by PHP session handler)
 * @return void
 */
function createSession($key, $value): void
{
    $_SESSION[$key] = $value;
}

/**
 * Retrieve a value from the session.
 *
 * @param string $key The session key to fetch
 * @return mixed|null The stored value if present; null if not set
 */
function getSession($key)
{
    return $_SESSION[$key] ?? null;
}

/**
 * Remove a single key from the session store.
 *
 * @param string $key The session key to remove
 * @return void
 */
function deleteSession($key): void
{
    unset($_SESSION[$key]);
}

/**
 * Destroy the current session and its data.
 * Use with care: this logs the user out and clears all session entries.
 *
 * @return void
 */
function clearAllSession(): void
{
    session_destroy();
}