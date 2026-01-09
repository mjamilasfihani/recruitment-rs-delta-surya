<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GeneralException extends Exception
{
    /**
     * Create the exception instance.
     *
     * @param  string  $message  [required] The Exception message to throw.
     * @return void
     */
    public function __construct(string $message)
    {
        parent::__construct($message);
    }

    /**
     * Render the exception as an HTTP response.
     */
    public function render(Request $request): Response
    {
        $message = $this->getMessage();

        if ($request->fullUrlIs(url('/api*'))) {
            return response()->json(['message' => $message], 500);
        }

        return back()->with(['error' => $message]);
    }
}
