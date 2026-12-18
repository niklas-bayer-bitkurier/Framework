<?php

namespace Framework\Services\Results;

/**
 * Represents the result of a logout process.
 */
readonly class LogoutResult extends Result
{
    /**
     * Initializes a new instance of the {@see LogoutResult} class.
     *
     * @param ResultCode $code The code that identifies the result.
     */
    private function __construct(ResultCode $code)
    {
        parent::__construct($code);
    }

    /**
     * Creates a logout result that indicates a success.
     *
     * @return LogoutResult An object that represents the logout success.
     */
    public static function success(): LogoutResult
    {
        return new self(ResultCode::SUCCESS);
    }

    /**
     * Creates a logout result that indicates a failure.
     *
     * @return LogoutResult An object that represents the logout failure.
     */
    public static function couldNotLogout(): LogoutResult
    {
        return new self(ResultCode::COULD_NOT_LOGOUT);
    }
}