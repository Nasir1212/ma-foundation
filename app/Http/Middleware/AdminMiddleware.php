<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next)
{
    // চেক করা হচ্ছে ইউজার লগইন আছে কিনা এবং সে এডমিন কিনা
    if (auth()->check() && auth()->user()->is_admin == 1) {
        return $next($request);
    }

    // এডমিন না হলে হোমপেজে পাঠিয়ে দেওয়া বা ৪-০-৩ এরর দেখানো
    return redirect('/')->with('error', 'আপনার এই পেজে প্রবেশের অনুমতি নেই।');
}
}
