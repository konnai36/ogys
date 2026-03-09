@props([
    'title' => '弁当予約システム',
    'subtitle' => null,
    'status' => null,
    'statusClass' => 'closed',
    'now' => null,
    'mode' => null,
    'orgSlug' => null,
    'eventSlug' => null,
    'orgName' => null,
])

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="icon" href="{{ asset('images/ogys/favicon.ico') }}" sizes="any">
<link rel="icon" type="image/png" href="{{ asset('images/ogys/favicon.ico') }}">
<link rel="apple-touch-icon" href="{{ asset('images/ogys/favicon.ico') }}">

<title>{{ $title }}</title>

<style>
:root{
    --ogys-bg: #f5f5f7;
    --ogys-card: #ffffff;
    --ogys-text: #141414;
    --ogys-muted: #6f6f73;
    --ogys-line: #ddd7dd;
    --ogys-shadow: 0 1px 2px rgba(0, 0, 0, .04);

    --ogys-admin-soft: #eef8f4;
    --ogys-admin-line: #cfe3da;
    --ogys-admin-text: #315f50;

    --ogys-open-soft: #eff8f1;
    --ogys-open-line: #cfe3d5;
    --ogys-open-text: #4d7a5c;

    --ogys-closed-soft: #f5f5f6;
    --ogys-closed-text: #9a9aa0;

    --ogys-shell-width: 420px;
    --ogys-header-bg: rgba(245, 245, 247, .94);
    --ogys-footer-bg: rgba(245, 245, 247, .96);
}

html,
body{
    margin: 0;
    padding: 0;
    background: var(--ogys-bg);
    color: var(--ogys-text);
    font-family: sans-serif;
}

body{
    min-height: 100dvh;
}

.ogys-shell{
    min-height: 100dvh;
    display: flex;
    flex-direction: column;
}

.ogys-header-wrap{
    position: sticky;
    top: 0;
    z-index: 100;
    background: var(--ogys-header-bg);
    backdrop-filter: blur(8px);
    border-bottom: 1px solid #e7e4e7;
}

.ogys-header,
.ogys-footer{
    max-width: var(--ogys-shell-width);
    margin: 0 auto;
    box-sizing: border-box;
}

.ogys-header{
    padding: 6px 10px 8px;
}

.ogys-topbar{
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    margin-bottom: 6px;
}

.ogys-brand{
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
    color: inherit;
    text-decoration: none;
}

.ogys-brand:hover .ogys-brand-text{
    text-decoration: underline;
    text-decoration-thickness: 1px;
    text-underline-offset: 2px;
}

.ogys-logo{
    width: 28px;
    height: 28px;
    object-fit: contain;
    flex-shrink: 0;
    border-radius: 6px;
}

.ogys-brand-text{
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    font-size: 14px;
    font-weight: 800;
    color: #333;
}

.ogys-user{
    display: flex;
    align-items: center;
    gap: 6px;
    min-width: 0;
    flex-shrink: 0;
}

.ogys-avatar{
    width: 24px;
    height: 24px;
    border-radius: 50%;
    object-fit: cover;
    object-position: center;
    border: 1px solid #ddd;
    flex-shrink: 0;
}

.ogys-name{
    max-width: 84px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    font-size: 11px;
    color: #555;
}

.ogys-role{
    display: inline-flex;
    align-items: center;
    min-height: 20px;
    padding: 0 7px;
    border-radius: 999px;
    border: 1px solid var(--ogys-admin-line);
    background: var(--ogys-admin-soft);
    color: var(--ogys-admin-text);
    font-size: 10px;
    font-weight: 800;
    line-height: 1;
    white-space: nowrap;
}

.ogys-pagebar{
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 8px;
}

.ogys-page-main{
    min-width: 0;
    flex: 1 1 auto;
}

.ogys-page-kicker{
    margin-bottom: 1px;
    font-size: 11px;
    line-height: 1.15;
    font-weight: 700;
    color: var(--ogys-muted);
}

.ogys-page-title{
    margin: 0;
    font-size: 17px;
    line-height: 1.15;
    font-weight: 800;
    letter-spacing: -.01em;
    color: var(--ogys-text);
}

.ogys-page-subtitle{
    margin-top: 2px;
    font-size: 10px;
    line-height: 1.3;
    color: var(--ogys-muted);
}

.ogys-page-meta{
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 4px;
    flex-shrink: 0;
}

.ogys-now{
    font-size: 10px;
    line-height: 1.2;
    color: var(--ogys-muted);
    text-align: right;
    white-space: nowrap;
}

.ogys-status{
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 22px;
    padding: 0 8px;
    border-radius: 999px;
    border: 1px solid var(--ogys-line);
    background: #fff;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

.ogys-status.open{
    color: var(--ogys-open-text);
    background: var(--ogys-open-soft);
    border-color: var(--ogys-open-line);
}

.ogys-status.closed{
    color: var(--ogys-closed-text);
    background: var(--ogys-closed-soft);
}

.ogys-mode-banner{
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 28px;
    margin-top: 6px;
    padding: 0 10px;
    border: 1px solid var(--ogys-admin-line);
    border-radius: 10px;
    background: var(--ogys-admin-soft);
    color: var(--ogys-admin-text);
    font-size: 12px;
    font-weight: 800;
    line-height: 1.2;
}

.ogys-main{
    width: 100%;
    max-width: var(--ogys-shell-width);
    margin: 0 auto;
    box-sizing: border-box;
    flex: 1 1 auto;
    padding-bottom: 56px;
}

.ogys-footer-wrap{
    position: sticky;
    bottom: 0;
    z-index: 90;
    background: var(--ogys-footer-bg);
    backdrop-filter: blur(8px);
    border-top: 1px solid #e7e4e7;
}

.ogys-footer{
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 36px;
    padding: 6px 10px;
    font-size: 10px;
    color: var(--ogys-muted);
    text-align: center;
    line-height: 1.3;
    letter-spacing: .04em;
}

.ogys-footer-org{
    font-weight: 700;
}

.ogys-footer-company{
    opacity: .9;
}

@media (max-width: 380px){
    .ogys-header{
        padding: 5px 8px 7px;
    }

    .ogys-logo{
        width: 24px;
        height: 24px;
    }

    .ogys-brand-text{
        font-size: 13px;
    }

    .ogys-name{
        max-width: 72px;
        font-size: 10px;
    }

    .ogys-role{
        min-height: 18px;
        padding: 0 6px;
        font-size: 9px;
    }

    .ogys-page-title{
        font-size: 15px;
    }

    .ogys-page-subtitle,
    .ogys-now{
        font-size: 9px;
    }

    .ogys-main{
        padding-bottom: 52px;
    }

    .ogys-footer{
        min-height: 34px;
        font-size: 9px;
    }
}
</style>
</head>

<body>
@php
    $user = auth()->user();
    $line = $user?->lineAccount;

    $displayName = $line?->provider_name ?? $user?->name;
    $avatarUrl = $line?->provider_avatar;

    $isAdmin = (bool) ($user?->is_admin ?? false);
    $isAdminMode = $mode === 'admin';

    $homeUrl = ($orgSlug && $eventSlug)
        ? route('event.home', ['org' => $orgSlug, 'event' => $eventSlug])
        : null;
@endphp

<div class="ogys-shell">
    <div class="ogys-header-wrap">
        <header class="ogys-header">
            <div class="ogys-topbar">
                @if($homeUrl)
                    <a href="{{ $homeUrl }}" class="ogys-brand">
                        <img
                            src="{{ asset('images/ogys/ohsho-logo.png') }}"
                            alt="餃子の王将"
                            class="ogys-logo"
                        >
                        <span class="ogys-brand-text">王将お子様弁当予約</span>
                    </a>
                @else
                    <div class="ogys-brand">
                        <img
                            src="{{ asset('images/ogys/ohsho-logo.png') }}"
                            alt="餃子の王将"
                            class="ogys-logo"
                        >
                        <span class="ogys-brand-text">王将お子様弁当予約</span>
                    </div>
                @endif

                <div class="ogys-user">
                    @if($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="" class="ogys-avatar">
                    @endif

                    @if($displayName)
                        <div class="ogys-name">{{ $displayName }}</div>
                    @endif

                    @if($isAdmin)
                        <div class="ogys-role">管理</div>
                    @endif
                </div>
            </div>

            <div class="ogys-pagebar">
                <div class="ogys-page-main">
                    <!--
                    @if($orgName)
                        <div class="ogys-page-kicker">{{ $orgName }}</div>
                    @endif
-->
                    <h1 class="ogys-page-title">{{ $title }}</h1>

                    @if($subtitle)
                        <div class="ogys-page-subtitle">{{ $subtitle }}</div>
                    @endif
                </div>

                <div class="ogys-page-meta">
                    @if($now)
                        <div class="ogys-now">{{ $now }}</div>
                    @endif

                    @if($status)
                        <div class="ogys-status {{ $statusClass }}">
                            {{ $status }}
                        </div>
                    @endif
                </div>
            </div>

            @if($isAdminMode)
                <div class="ogys-mode-banner">管理モード</div>
            @endif
        </header>
    </div>

    <main class="ogys-main">
        {{ $slot }} 
    </main>

    <div class="ogys-footer-wrap">
        <footer class="ogys-footer">
            @if($orgName)
                <div class="ogys-footer-org">{{ $orgName }}</div>
            @endif
            <div class="ogys-footer-company">OKAYU LLC</div>
        </footer>
    </div>
</div>
</body>
</html>