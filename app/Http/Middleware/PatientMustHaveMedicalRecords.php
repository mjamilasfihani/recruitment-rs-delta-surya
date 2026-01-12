<?php

namespace App\Http\Middleware;

use App\Repositories\PatientRepository;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PatientMustHaveMedicalRecords
{
    /**
     * Create a new middleware instance.
     *
     * @return void
     */
    public function __construct(
        protected PatientRepository $patients,
    ) {
        // nothing todo...
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $status = $this->patients->find($request->segment(3))->vitality()->exists();

        abort_unless($status, code: Response::HTTP_NOT_FOUND);

        return $next($request);
    }
}
