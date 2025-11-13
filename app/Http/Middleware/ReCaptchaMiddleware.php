<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use ReCaptcha\ReCaptcha;
use ReCaptcha\RequestMethod\CurlPost;

class ReCaptchaMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $recaptcha = new ReCaptcha(config('recaptcha.secret'), new CurlPost());
        $gRecaptchaResponse = $request->recaptcha_token;

        $resp = $recaptcha->setExpectedHostname(config('session.domain'))
            ->setExpectedAction('message')
            ->setScoreThreshold(0.5)
            ->verify($gRecaptchaResponse);

        if (!$resp->isSuccess()) {
            return response()->json(['error' => 'An error occured'], 403);
        }
        return $next($request);
    }
}
