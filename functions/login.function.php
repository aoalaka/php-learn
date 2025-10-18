<?php
require_once("../support/auth.support.php");
require_once("../support/validate.support.php");
require_once("../models/login.model.php");
require_once("../support/helper.support.php");

/**
 * Handle user login: validate input, hash password, delegate to model, manage session, and redirect.
 *
 * Flow:
 * - Validate username with isValidUsername (early exit with error session + redirect on failure).
 * - Hash the provided password (never store/compare plaintext).
 * - Ask the model isAuthenticated($username, $hashed) to verify credentials.
 * - On success: create a session flag for the user and redirect to dashboard.
 * - On failure: ensure no user session remains, set error, and redirect to login.
 *
 * @param string $username
 * @param string $password Plaintext password from the form
 * @return void
 */
function login($username, $password): void
{
    // Validate username format before proceeding
    if (!isValidUsername($username)) {
        createSession('errors', ['login' => 'Invalid Username']);
        redirect("../views/login.view.php");
    }

    // Hash the provided password
    $hashPassword = hashPassword($password);

    // Delegate to the model to verify credentials
    if (isAuthenticated($username, $hashPassword)) {
        createSession($username, true);
        redirect("../views/dashboard.view.php");
    } else {
        // Defensive cleanup: in case any prior session exists, remove it.
        // Note: typically no session is created on failed auth, but this ensures a clean state.
        deleteSession($username);
        createSession('errors', ['login_failed' => 'Invalid Username or Password']);
        redirect("../views/login.view.php");
    }
}

/**
 * Log the user out by clearing the session, then redirect to login.
 * Consider moving to a dedicated logout handler if routes grow.
 *
 * @return void
 */
function logout(): void
{
    clearAllSession();
    redirect("../views/login.view.php");
}
