<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SocialAccount;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;
use App\Services\AuditLogService;

class LineAuthController extends Controller
{
    public function redirect(Request $request)
    {
        logger()->info('LINE redirect start', [
            'session_id' => $request->session()->getId(),
            'url' => $request->fullUrl(),
            'user_agent' => $request->userAgent(),
            'ip' => $request->ip(),
        ]);

        return Socialite::driver('line')->redirect();
    }

    public function callback(Request $request, AuditLogService $auditLogService)
    {
        logger()->info('LINE callback hit', [
            'session_id' => $request->session()->getId(),
            'url' => $request->fullUrl(),
            'query' => $request->query(),
            'user_agent' => $request->userAgent(),
            'ip' => $request->ip(),
        ]);

        try {
            $lineUser = Socialite::driver('line')->user();

            $provider = 'line';
            $providerUserId = (string) $lineUser->getId();
            $providerName = $lineUser->getName() ?: ($lineUser->getNickname() ?: 'LINEユーザー');
            $providerAvatar = $lineUser->getAvatar();
            $email = $lineUser->getEmail();

            logger()->info('LINE user fetched', [
                'provider_user_id' => $providerUserId,
                'provider_name' => $providerName,
                'email' => $email,
                'avatar' => $providerAvatar,
            ]);

            $user = DB::transaction(function () use (
                $provider,
                $providerUserId,
                $providerName,
                $providerAvatar,
                $email
            ) {
                // 1. すでにLINE連携済みなら、そのユーザーでログイン
                $social = SocialAccount::where('provider', $provider)
                    ->where('provider_user_id', $providerUserId)
                    ->first();

                if ($social) {
                    $social->update([
                        'provider_name' => $providerName,
                        'provider_avatar' => $providerAvatar,
                    ]);

                    logger()->info('LINE social account found and updated', [
                        'social_account_id' => $social->id,
                        'user_id' => $social->user_id,
                    ]);

                    return $social->user;
                }

                // 2. email があれば既存 users と紐付けを試みる
                $user = null;

                if (!empty($email)) {
                    $user = User::where('email', $email)->first();

                    if ($user) {
                        logger()->info('Existing user found by email', [
                            'user_id' => $user->id,
                            'email' => $email,
                        ]);
                    }
                }

                // 3. なければ新規 user 作成
                if (!$user) {
                    $user = User::create([
                        'name' => $providerName,
                        'email' => $email ?: null,
                        'password' => Hash::make(Str::random(32)),
                    ]);

                    logger()->info('New user created', [
                        'user_id' => $user->id,
                        'email' => $email,
                    ]);
                } else {
                    // 既存ユーザーでも name が空っぽに近ければ補う
                    if (blank($user->name)) {
                        $user->name = $providerName;
                        $user->save();
                    }
                }

                // 4. social_accounts を作成して紐付け
                $social = SocialAccount::create([
                    'user_id' => $user->id,
                    'provider' => $provider,
                    'provider_user_id' => $providerUserId,
                    'provider_name' => $providerName,
                    'provider_avatar' => $providerAvatar,
                ]);

                logger()->info('Social account linked', [
                    'social_account_id' => $social->id,
                    'user_id' => $user->id,
                    'provider' => $provider,
                    'provider_user_id' => $providerUserId,
                ]);

                return $user;
            });

            Auth::login($user, true);

            $auditLogService->logLogin(
                $user->id,
                'line',
                $lineUser->getId(),
                $request
            );

            $request->session()->regenerate();

            logger()->info('LINE login success', [
                'user_id' => $user->id,
                'session_id' => $request->session()->getId(),
            ]);

            return redirect()->route('event.home', [
                'org' => 'keyakigaoka',
                'event' => 'spring',
            ])->with('status', 'LINEでログインしました。');
        } catch (Throwable $e) {
            logger()->error('LINE callback failed', [
                'message' => $e->getMessage(),
                'class' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'session_id' => $request->session()->getId(),
                'query' => $request->query(),
                'user_agent' => $request->userAgent(),
                'ip' => $request->ip(),
            ]);

            return redirect()->route('login')->withErrors([
                'line_login' => 'LINEログインでエラーが発生しました。',
            ]);
        }
    }
}