<?php
protected function redirectTo($request)
{
    if (! $request->expectsJson()) {
        return route('login')->with('error', 'You must be logged in to access this page.');
    }
}
