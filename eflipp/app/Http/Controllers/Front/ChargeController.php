<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Yoco\YocoClient;
use Yoco\Exceptions\ApiKeyException;
use Yoco\Exceptions\DeclinedException;
use Yoco\Exceptions\InternalException;

class ChargeController extends Controller
{
    public function charge(Request $request)
    {
        Session::forget('session_id');
        $this->validate(request(), [
            'card_token' => 'required',
            'amountInCents' => 'required|int',
            'currency' => 'required'
        ]);

        $token = request()->input('card_token');
        $amountInCents = request()->input('amountInCents');
        $currency = request()->input('currency');
        // $metadata = request()->input('metadata') ?? [];

        $client = new YocoClient(config('yoco.secret_key'), config('yoco.public_key'));

        // note the keys in use
        $env = $client->keyEnvironment();
        Log::error("Using $env keys for payment");

        try {
            return response()->json(['charge_amount'=>$client->charge($token, $amountInCents, $currency)]);
        } catch (ApiKeyException $e) {
            Log::error("Failed to charge card with token $token, amount $currency $amountInCents : " . $e->getMessage());
            return response()->json(['charge_error' => $e], 400);
        } catch (DeclinedException $e) {
            Log::error("Failed to charge card with token $token, amount $currency $amountInCents : " . $e->getMessage());
            return response()->json(['charge_error' => $e], 400);
        } catch (InternalException $e) {
            Log::error("Failed to charge card with token $token, amount $currency $amountInCents : " . $e->getMessage());
            return response()->json(['charge_error' => $e], 400);
        }

    }
}
