<?php

namespace Framework\Services\Results;

use Framework\Models\Sessions\Session;

/**
 * Represents the result of a signup process.
 */
readonly class SignupResult extends Result
{
    /**
     * @var ?Session The session that resulted from the signup or null if the signup failed.
     */
    public ?Session $session;

    /**
     * Initializes a new instance of the {@see SignupResult} class.
     *
     * @param ResultCode $code The code that identifies the result.
     * @param ?Session $session The session that resulted from the signup or null if the signup failed.
     */
    private function __construct(ResultCode $code, ?Session $session = null)
    {
        parent::__construct($code);
        $this->session = $session;
    }

    /**
     * Creates a signup result that indicates a success with the specified session.
     *
     * @param Session $session The session that resulted from the signup.
     * @return SignupResult An object that represents the signup success.
     */
    public static function success(Session $session): SignupResult
    {
        return new self(ResultCode::SUCCESS, $session);
    }

    /**
     * Creates a signup result that indicates a failure occurred because the user trying to sign up already exists.
     *
     * @return SignupResult An object that represents the signup failure.
     */
    public static function userAlreadyExists(): SignupResult
    {
        return new self(ResultCode::USER_ALREADY_EXISTS);
    }

    /**
     * Creates a signup result that indicates a failure occurred by an internal error, e.g. a database error.
     *
     * @return SignupResult An object that represents the signup failure.
     */
    public static function internalError(): SignupResult
    {
        return new self(ResultCode::INTERNAL_ERROR);
    }
}