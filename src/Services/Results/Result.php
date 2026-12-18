<?php

namespace Framework\Services\Results;

/**
 * Represents the base class for session service results.
 */
readonly abstract class Result
{
    /**
     * @var ResultCode Represents the code that identifies the result.
     */
    public ResultCode $code;

    /**
     * Initializes a new instance of the {@see Result} class.
     *
     * @param ResultCode $code The code that identifies the result.
     */
    protected function __construct(ResultCode $code)
    {
        $this->code = $code;
    }

    /**
     * Determines whether the result represents a success.
     *
     * @return bool True if the result represents a success; otherwise, false.
     */
    public function isSuccess(): bool
    {
        return $this->code === ResultCode::SUCCESS;
    }
}