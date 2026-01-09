<?php

if (! function_exists('app_name')) {
    /**
     * Get the application default name value.
     *
     * @return string
     */
    function app_name()
    {
        return config()->string('app.name', 'Laravel');
    }
}

if (! function_exists('app_information')) {
    /**
     * Get the application default information value.
     *
     * @return string
     */
    function app_information()
    {
        return config()->string('app.information', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit.');
    }
}

if (! function_exists('home_path')) {
    /**
     * The path to your application's "home" route.
     *
     * @param  string|null  $guard
     * @return string
     */
    function home_path($guard = null)
    {
        return auth($guard)->check() ? route('dashboard', absolute: false) : route('index');
    }
}

if (! function_exists('html_lang')) {
    /**
     * Supply the HTML's lang tag.
     *
     * @return string
     */
    function html_lang()
    {
        return str(app()->getLocale())->replace('_', '-')->toString();
    }
}

if (! function_exists('str_encrypt')) {
    /**
     * Encrypt a string without serialization.
     *
     * @param  string  $value
     * @return string
     */
    function str_encrypt($value)
    {
        return bin2hex(encrypt($value, serialize: false));
    }
}

if (! function_exists('str_decrypt')) {
    /**
     * Decrypt the given string without unserialization.
     *
     * @param  string  $value
     * @return string
     */
    function str_decrypt($value)
    {
        return decrypt(hex2bin($value), unserialize: false);
    }
}
