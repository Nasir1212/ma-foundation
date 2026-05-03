<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExchangeRate;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class CurrencyController extends Controller
{
   public function getExchangeRates()
{
    $rateRecord = ExchangeRate::where('base_code', 'USD')->first();

    
    if (!$rateRecord || $rateRecord->updated_at->lt(Carbon::today())) {
        $apiKey = '3425365e7df19da29da5eeee';
        $response = Http::get("https://v6.exchangerate-api.com/v6/{$apiKey}/latest/USD");

        if ($response->successful()) {
            $rateRecord = ExchangeRate::updateOrCreate(
                ['base_code' => 'USD'],
                ['rates' => $response->json()['conversion_rates']]
            );
        }
    }

    return response()->json($rateRecord->rates);
}
}
