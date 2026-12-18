<?php

namespace Framework\Services\Results;

/**
 * Represents session result identifier.
 */
enum ResultCode: string
{
    // General
    /**
     * Indicates that a session process was successful.
     */
    case SUCCESS = 'success';
    /**
     * Indicates that an internal error occurred during a session process.
     */
    case INTERNAL_ERROR = 'internal_error';

    // Login
    /**
     * Indicates that the user did not exist during a log int process.
     */
    case USER_DOES_NOT_EXIST = 'user_does_not_exist';
    /**
     * Indicates that wrong credentials were specified during a log in process.
     */
    case WRONG_CREDENTIALS = 'wrong_credentials';

    // Signup
    /**
     * Indicates that a user already exists during sign up process.
     */
    case USER_ALREADY_EXISTS = 'user_already_exists';

    // Logout
    /**
     * Indicates that a log-out process was not successful.
     */
    case COULD_NOT_LOGOUT = 'could_not_logout';
}