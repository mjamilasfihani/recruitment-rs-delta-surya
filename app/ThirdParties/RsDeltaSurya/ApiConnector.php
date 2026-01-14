<?php

namespace App\ThirdParties\RsDeltaSurya;

use App\Exceptions\GeneralException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Throwable;

class ApiConnector
{
    /**
     * Instance of http client request.
     *
     * @var PendingRequest<false>
     */
    protected $request;

    /**
     * Create an api connector instance.
     *
     * @param  PendingRequest<false>  $request
     * @return void
     */
    public function __construct(PendingRequest $request)
    {
        $this->request = $request;
    }

    /**
     * Get the http client request url.
     */
    public function baseUrl()
    {
        return config()->string('services.rs-delta-surya.url');
    }

    /**
     * Get the http client request credentials.
     */
    public function credentials()
    {
        return Arr::only(config()->array('services.rs-delta-surya'), ['email', 'password']);
    }

    /**
     * Attempt to authenticate the http client request's credentials.
     */
    public function authenticate()
    {
        try {
            when(
                fn () => AccessToken::valid()->doesntExist(),
                fn () => AccessToken::create($this->request->post('/auth', $this->credentials())->json()),
            );
        } catch (Throwable $th) {
            Log::error($th->getMessage());
            throw new GeneralException(__('There is a problem. Please try again later.'));
        }
    }

    /**
     * Get the instance of http client request's valid token.
     */
    public function token()
    {
        return AccessToken::valid()->firstOrFail();
    }

    /**
     * Get the instance of http client request that injected with token.
     */
    public function request()
    {
        return $this->request->withToken(...$this->token()->redeem());
    }
}
