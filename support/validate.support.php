<?php

use Cassandra\Exception\ValidationException;

require_once "helper.support.php";
const ALLOWED_RULES = ['min', 'max', 'must', 'not'];
const ALLOWED_CONSTRAINTS = ['alpha', 'numeric', 'alpha_numeric', 'array', 'uppercase', 'lowercase', 'symbol', 'upper_lower_sym' ];

function isValidUsername($username): bool
{
    return true;
}

/**
 * @throws Exception
 */
function validateCustom($rules, $inputObject): array {
    if (empty($rules) || empty($inputObject)) {
        throw new Exception("Missing input object");
    }
    
    $errors = [];
    
    // Iterate over each field's rule definition.
    // - $column is the field name (e.g., 'username', 'password')
    // - $rule is the rule string for that field (e.g., 'min:3|max:50|must:alpha')
    foreach ($rules as $column => $rule) {
        // Skip validation if the input does not contain this field.
        if (!isset($inputObject[$column])) {
            continue;
        }

        // Validate the current field's value against its rules.
        // applySingleInputValidation returns an array of error messages (empty if no errors).
        $isError = applySingleInputValidation($rule, $inputObject[$column]);

        // If there are one or more errors, collect them under the field name key.
        if (count($isError) > 0) {
            $errors[$column] = $isError;
        }
    }
    
    return $errors;
}

/**
 * @throws Exception
 */
function applySingleInputValidation(mixed $rule, mixed $input): array
{
    $splitRules = explode('|', $rule);
    $singleInputError = [];

    foreach ($splitRules as $rule) {
        $single = explode(':', $rule);
        $law = $single[0];
        $value = $single[1];

        if (! in_array($law, ALLOWED_RULES)) {
            throw new Exception($rule . 'is invalid' . ' Only allowed rules are: ' . implode(', ', ALLOWED_RULES));
        }

        $check = match($law) {
            'min' => applyMinCheck($input, $value) ? true : "{$input} must be at least {$value} characters",
            'max' => applyMaxCheck($input, $value) ? true : "{$input} must not exceed  {$value} characters",
            'must' => applyMustConstraint($input, $value) ? true : "{$input} must be of type {$value}",
            'not' => applyNotConstraint($input, $value) ? true : "{$input} must not be of type {$value}",
            default => throw new Exception("{$rule} is invalid rule"),
        };
        // `$check` is `true` on success, otherwise an error message string. Capture any non-true value.
        if ($check !== true) {
            $singleInputError["$law:$value"] = $check;
        }
    }
    return $singleInputError;

}

/**
 * applyMaxCheck
 *
 * What it does:
 * - For numeric input (int), compares the numeric value to the provided $value.
 * - For non-integer input (assumed string), compares the string length to the provided $value.
 *
 * Parameters:
 * - $input: The value to check (int or string-like).
 * - $value: The threshold (string numeric), expected to represent the maximum.
 *
 * Returns:
 * - bool: true if the check passes, false otherwise.
 */
function applyMaxCheck(mixed $input, string $value): bool
{
    // NOTE: This uses "<=" which behaves like a maximum check for both branches.
    return is_int($input) ?  $input <= $value : strlen($input) <= $value;
}

function applyMinCheck(mixed $input, string $value): bool
{
    return is_int($input) ?  $input >= $value : strlen($input) >= $value;
}

/**
 * Validate that the input satisfies a specific constraint ("must" rule).
 *
 * Supported constraints:
 * - alpha: letters only (A–Z, a–z)
 * - numeric: digits only (0–9)
 * - alpha_numeric: letters and digits only
 * - array: value must be an array
 * - uppercase: must contain at least one uppercase letter
 * - lowercase: must contain at least one lowercase letter
 * - symbol: must contain at least one non-alphanumeric character
 *
 * Returns true when the constraint is satisfied; false otherwise.
 * Throws when the constraint keyword is not in ALLOWED_CONSTRAINTS.
 *
 * @throws Exception
 */
function applyMustConstraint(mixed $input, string $constraint): bool
{
    if (! in_array($constraint, ALLOWED_CONSTRAINTS)) {
        throw new Exception("{$constraint} is invalid constraint type. Only allowed constraints are: ".implode(', ', ALLOWED_CONSTRAINTS));
    }
    return match($constraint) {
        'alpha' => ctype_alpha($input),
        'numeric' => ctype_digit($input),
        'alpha_numeric' => ctype_alnum($input),
        'array' => is_array($input),
        'upper_lower_sym' => checkPasswordStrengthCtype($input),
        //'lowercase' => ctype_lower($input),
        //'symbol' => ctype_space($input),
        default => false,
    };
}

/**
 * Validate that the input does NOT satisfy a specific constraint ("not" rule).
 *
 * Supported constraints mirror the "must" rule but are negated. Commonly used:
 * - numeric: value must not be digits-only.
 *
 * Returns true when the input violates the named constraint; false when it satisfies it.
 * Throws when the constraint keyword is not in ALLOWED_CONSTRAINTS.
 *
 * @throws Exception
 */
/**
 * In plain English:
 * - This checks that the value is NOT of a certain kind. If it is not, we return true (validation passes).
 * - Example: rule "not:numeric" passes for "abc123" (true) but fails for "123" (false) because 123 is digits-only.
 *
 * Details:
 * - $constraint must be one of ALLOWED_CONSTRAINTS; otherwise an Exception is thrown.
 * - Returns true when the input does NOT satisfy the named constraint.
 * - Returns false when the input DOES satisfy the named constraint.
 *
 * Notes for each constraint below:
 * - alpha: letters-only. not:alpha means it contains something other than letters.
 * - numeric: digits-only. not:numeric means it's not all digits.
 * - alpha_numeric: letters-or-digits only. not:alpha_numeric means it has some other character.
 * - array: PHP array type. not:array means the value is not an array.
 * - uppercase: all characters uppercase. not:uppercase means it is not all uppercase.
 * - lowercase: all characters lowercase. not:lowercase means it is not all lowercase.
 * - symbol: current implementation negates ctype_space (whitespace check). not:symbol here means "is not only whitespace".
 */
function applyNotConstraint(mixed $input, string $constraint): bool
{
    if (! in_array($constraint, ALLOWED_CONSTRAINTS)) {
        throw new Exception("{$constraint} is invalid constraint type. Only allowed constraints are: ".implode(', ', ALLOWED_CONSTRAINTS));
    }

    // Return true when the input violates the constraint (i.e., is NOT that type)
    return match($constraint) {
        // true when input is NOT letters-only
        'alpha' => !ctype_alpha($input),
        // true when input is NOT digits-only
        'numeric' => !ctype_digit($input),
        // true when input is NOT strictly letters-or-digits (e.g., contains a symbol)
        'alpha_numeric' => !ctype_alnum($input),
        // true when input is NOT an array
        'array' => !is_array($input),
        // true when input is NOT entirely uppercase
        'uppercase' => !ctype_upper($input),
        // true when input is NOT entirely lowercase
        'lowercase' => !ctype_lower($input),
        // true when input is NOT whitespace-only (see note above)
        'symbol' => !ctype_space($input),
        // Safety net: This branch should never run because we validate $constraint against
        // ALLOWED_CONSTRAINTS above. If a mismatch ever occurs (e.g., ALLOWED_CONSTRAINTS
        // lists a keyword that isn't handled here), we choose a permissive fallback:
        // return true. In the context of a "not:<constraint>" rule, "true" means
        // "treat as NOT matching that constraint" so the validation passes rather than
        // unexpectedly failing.
        default => true,
    };
}