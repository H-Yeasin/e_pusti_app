<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use App\Services\BdappsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use RuntimeException;

class BdappsController extends Controller
{
    public function __construct(private BdappsService $bdapps) {}

    public function requestOtp(Request $request)
    {
        $data = $request->validate([
            'phone'   => ['required', 'regex:/^(\+?88)?01[68]\d{8}$/'],
            'consent' => ['accepted'], // user agreed to the subscription charge
        ]);

        $phone = '88' . substr($data['phone'], -11);

        try {
            $result = $this->bdapps->requestOtp($phone);
        } catch (RuntimeException $e) {
            report($e);
            return response()->json(['message' => 'Could not send OTP.'], 422);
        }

        $id = (string) Str::uuid();
        Cache::put("otp:{$id}", [
            'phone'     => $phone,
            'reference' => $result['referenceNo'],
        ], now()->addMinutes(5));

        return response()->json(['request_id' => $id]);
    }

    public function verifyOtp(Request $request)
    {
        $data = $request->validate([
            'request_id' => ['required', 'uuid'],
            'otp'        => ['required', 'digits_between:4,8'],
        ]);

        $key = "otp:{$data['request_id']}";
        $pending = Cache::get($key);
        abort_if(! $pending, 422, 'OTP expired. Request a new one.');

        Cache::add("{$key}:tries", 0, now()->addMinutes(5));
        abort_if(Cache::increment("{$key}:tries") > 5, 429, 'Too many attempts.');

        try {
            $result = $this->bdapps->verifyOtp($pending['reference'], $data['otp']);
        } catch (RuntimeException $e) {
            report($e);
            return response()->json(['message' => 'Verification failed.'], 422);
        }

        abort_if(empty($result['subscriberId']), 502, 'Invalid response from bdapps.');

        $subscriber = Subscriber::updateOrCreate(['phone' => $pending['phone']], [
            'subscriber_id'       => $result['subscriberId'],
            'subscription_status' => BdappsService::cleanStatus($result['subscriptionStatus'] ?? null),
        ]);

        Cache::forget($key);

        return response()->json([
            'token'      => $subscriber->createToken('flutter')->plainTextToken,
            'subscriber' => $subscriber,
        ]);
    }

    public function status(Request $request)
    {
        $subscriber = $this->subscriber($request);

        try {
            $this->sync($subscriber);
        } catch (RuntimeException $e) {
            report($e);
            return response()->json(['message' => 'Could not check status.'], 502);
        }

        return response()->json(['status' => $subscriber->subscription_status]);
    }

    public function unsubscribe(Request $request)
    {
        $subscriber = $this->subscriber($request);

        try {
            $result = $this->bdapps->unsubscribe($subscriber->subscriber_id);
        } catch (RuntimeException $e) {
            report($e);
            return response()->json(['message' => 'Could not unsubscribe.'], 502);
        }

        $subscriber->update([
            'subscription_status' => BdappsService::cleanStatus($result['subscriptionStatus'] ?? null),
        ]);

        return response()->json(['status' => $subscriber->subscription_status]);
    }

    public function notify(Request $request, string $secret)
    {
        $expected = (string) config('bdapps.notify_secret');
        abort_unless($expected !== '' && hash_equals($expected, $secret), 404);

        $subscriber = Subscriber::where('subscriber_id', (string) $request->input('subscriberId'))->first();

        // Don't trust the posted status; ask bdapps for the real one.
        if ($subscriber) {
            $this->sync($subscriber);
        }

        return response()->json(['statusCode' => 'S1000', 'statusDetail' => 'Success']);
    }

    private function sync(Subscriber $subscriber): void
    {
        $result = $this->bdapps->status($subscriber->subscriber_id);

        $subscriber->update([
            'subscription_status' => BdappsService::cleanStatus($result['subscriptionStatus'] ?? null),
        ]);
    }

    private function subscriber(Request $request): Subscriber
    {
        abort_unless($request->user() instanceof Subscriber, 403);

        return $request->user();
    }
}
