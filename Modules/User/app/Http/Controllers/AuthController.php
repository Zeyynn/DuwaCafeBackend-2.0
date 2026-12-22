<?php

namespace Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Modules\User\Enums\VerificationChannel;
use Modules\User\Http\Requests\LoginRequest;
use Modules\User\Http\Requests\RegisterRequest;
use Modules\User\Http\Requests\VerifyCodeRequest;
use Modules\User\Models\User;
use Modules\User\Models\VerificationCode;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): array
    {
        $input = $request->validated();

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => $input['password'],
            'phone_code' => $input['phone_code'],
            'phone_number' => $input['phone_number'],
            'email_verified_at' => null,
        ]);

        return [
            'status' => true,
            'message' => "Registered Succesfully!",
        ];
    }

    public function login(LoginRequest $request): array
    {
        $credentials = $request->validated();

        if (!auth()->attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials'],
            ]);
        }

        $user = auth()->user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'token' => $token,
            'token_type' => "Bearer"
        ];
    }

    public function sendEmailVerification(): array
    {
        $user = $this->authenticatedUser();
        $code = $this->issueVerificationCode($user, VerificationChannel::Email);

        return [
            'status' => true,
            'message' => 'Verification code sent to email.',
            'data' => ['code' => $code],
        ];
    }

    public function sendPhoneVerification(): array
    {
        $user = $this->authenticatedUser();
        $code = $this->issueVerificationCode($user, VerificationChannel::Phone);

        return [
            'status' => true,
            'message' => 'Verification code sent to phone.',
            'data' => ['code' => $code],
        ];
    }

    public function verifyEmail(VerifyCodeRequest $request): array
    {
        $user = $this->authenticatedUser();
        $this->consumeVerificationCode($user, VerificationChannel::Email, $request->validated()['code']);
        $user->forceFill(['email_verified_at' => now()])->save();

        return [
            'status' => true,
            'message' => 'Email verified successfully.',
        ];
    }

    public function verifyPhone(VerifyCodeRequest $request): array
    {
        $user = $this->authenticatedUser();
        $this->consumeVerificationCode($user, VerificationChannel::Phone, $request->validated()['code']);
        $user->forceFill(['phone_verified_at' => now()])->save();

        return [
            'status' => true,
            'message' => 'Phone verified successfully.',
        ];
    }

    protected function consumeVerificationCode(User $user, VerificationChannel $channel, string $code): VerificationCode
    {
        $verification = $user->verificationCodes()
            ->where('channel', $channel)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        $usable = $verification && $verification->attempts < VerificationCode::MAX_ATTEMPTS;

        if (! $usable || ! Hash::check($code, $verification->code_hash)) {
            if ($usable) {
                $verification->increment('attempts');
            }

            throw ValidationException::withMessages([
                'code' => ['This verification code is invalid or has expired.'],
            ]);
        }

        $verification->forceFill(['used_at' => now()])->save();

        return $verification;
    }

    protected function authenticatedUser(): User
    {
        $user = auth()->user();

        if (! $user) {
            throw ValidationException::withMessages([
                'auth' => ['You must be logged in to request a verification code.'],
            ]);
        }

        return $user;
    }

    protected function issueVerificationCode(User $user, VerificationChannel $channel): string
    {
        $code = (string) random_int(100000, 999999);

        VerificationCode::create([
            'user_id' => $user->id,
            'channel' => $channel,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(10),
        ]);

        return $code;
    }
}
