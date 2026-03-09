<x-ogys-layout
    orgSlug="{{ $org->slug }}"
    eventSlug="{{ $event->slug }}"
    orgName="{{ $org->name }}"
    title="本取り組みについて"
    subtitle="王将お子様弁当寄贈の概要と注意事項"
>
    <style>
        :root{
            --ogys-bg:#f6f4f7;
            --ogys-card:#ffffff;
            --ogys-text:#141414;
            --ogys-muted:#6f6f73;
            --ogys-line:#ddd7dd;
            --ogys-shadow:0 1px 2px rgba(0,0,0,.04);
            --ogys-radius:14px;
            --ogys-link:#6d28d9;
            --ogys-soft:#fafafa;
            --ogys-soft-green:#f0fdf4;
            --ogys-soft-blue:#eff6ff;
        }

        .ogys-wrap{
            padding:8px 10px 18px;
            min-height:100%;
            background:var(--ogys-bg);
            box-sizing:border-box;
        }

        .info-card{
            margin-bottom:10px;
            padding:12px;
            border:1px solid var(--ogys-line);
            border-radius:var(--ogys-radius);
            background:var(--ogys-card);
            box-shadow:var(--ogys-shadow);
        }

        .info-heading{
            margin:0 0 10px;
            font-size:18px;
            line-height:1.3;
            font-weight:800;
            color:var(--ogys-text);
        }

        .info-text{
            margin:0 0 10px;
            font-size:13px;
            line-height:1.7;
            color:#444;
        }

        .info-text:last-child{
            margin-bottom:0;
        }

        .info-note{
            margin:8px 0 0;
            font-size:12px;
            line-height:1.7;
            color:var(--ogys-muted);
        }

        .info-list{
            margin:0;
            padding-left:1.2em;
            font-size:13px;
            line-height:1.7;
            color:#444;
        }

        .info-list li + li{
            margin-top:4px;
        }

        .info-link{
            color:var(--ogys-link);
            text-decoration:underline;
            word-break:break-all;
        }

        .info-hero{
            margin:10px 0 12px;
        }

        .info-hero-image{
            display:block;
            width:100%;
            height:auto;
            border-radius:12px;
            border:1px solid var(--ogys-line);
            background:#fff;
        }

        .info-hero-caption{
            margin-top:5px;
            font-size:11px;
            line-height:1.4;
            color:var(--ogys-muted);
            text-align:center;
        }

        .info-badge{
            display:inline-block;
            margin-top:6px;
            padding:4px 9px;
            font-size:11px;
            line-height:1.2;
            font-weight:700;
            border-radius:999px;
            background:#fff1f2;
            color:#be123c;
            border:1px solid #fecdd3;
        }

        .contact-main{
            margin-top:10px;
            padding:12px;
            border:1px solid var(--ogys-line);
            border-radius:12px;
            background:var(--ogys-soft);
        }

        .contact-main-label{
            margin:0 0 4px;
            font-size:11px;
            line-height:1.4;
            color:var(--ogys-muted);
            font-weight:700;
            letter-spacing:.04em;
        }

        .contact-mail{
            display:inline-block;
            font-size:14px;
            line-height:1.6;
            font-weight:700;
            color:var(--ogys-link);
            text-decoration:none;
            word-break:break-all;
        }

        .contact-links-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:10px;
            margin-top:12px;
        }

        .contact-link-card{
            display:block;
            padding:12px;
            border:1px solid var(--ogys-line);
            border-radius:12px;
            background:#fff;
            text-decoration:none;
            box-shadow:var(--ogys-shadow);
        }

        .contact-link-title{
            font-size:13px;
            line-height:1.5;
            font-weight:800;
            color:var(--ogys-text);
        }

        .contact-link-sub{
            margin-top:4px;
            font-size:12px;
            line-height:1.5;
            color:var(--ogys-muted);
            word-break:break-all;
        }

        .contact-qr-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:10px;
            margin-top:12px;
        }

        .contact-qr-item{
            text-align:center;
        }

        .contact-qr-image{
            display:block;
            width:100%;
            height:auto;
            border:1px solid var(--ogys-line);
            border-radius:12px;
            background:#fff;
        }

        .contact-qr-label{
            margin-top:6px;
            font-size:12px;
            line-height:1.5;
            color:var(--ogys-text);
            font-weight:700;
        }

        .contact-qr-handle{
            margin-top:2px;
            font-size:11px;
            line-height:1.4;
            color:var(--ogys-muted);
            word-break:break-all;
        }

        .soft-box{
            margin-top:10px;
            padding:10px 12px;
            border:1px solid var(--ogys-line);
            border-radius:10px;
            background:var(--ogys-soft);
        }

        .soft-box.green{
            background:var(--ogys-soft-green);
            border-color:#bbf7d0;
        }

        .soft-box.blue{
            background:var(--ogys-soft-blue);
            border-color:#bfdbfe;
        }

        .back-wrap{
            margin-top:12px;
        }

        .back-link-bottom{
            display:flex;
            align-items:center;
            justify-content:center;
            min-height:38px;
            border:1px solid var(--ogys-line);
            border-radius:10px;
            background:#fff;
            color:var(--ogys-muted);
            text-decoration:none;
            font-size:13px;
            font-weight:700;
            box-shadow:var(--ogys-shadow);
        }

        @media (max-width: 380px){
            .ogys-wrap{
                padding:7px 8px 14px;
            }

            .info-heading{
                font-size:16px;
            }

            .info-text,
            .info-list{
                font-size:12px;
            }

            .contact-mail{
                font-size:13px;
            }

            .contact-link-title{
                font-size:12px;
            }

            .contact-link-sub,
            .contact-qr-label{
                font-size:11px;
            }

            .contact-qr-handle,
            .info-hero-caption,
            .info-badge{
                font-size:10px;
            }

            .back-link-bottom{
                min-height:34px;
                font-size:12px;
            }
        }

        .contact-mail-line{
    margin:10px 0 0;
    font-size:13px;
    line-height:1.7;
    color:#444;
}

.contact-mail-label{
    display:inline-block;
    margin-right:8px;
    font-size:11px;
    font-weight:700;
    color:var(--ogys-muted);
    letter-spacing:.04em;
}

.contact-mail-link{
    color:var(--ogys-link);
    text-decoration:none;
    font-weight:700;
    word-break:break-all;
}

.contact-sns-row{
    display:flex;
    gap:8px;
    margin-top:10px;
    flex-wrap:wrap;
}

.contact-sns-chip{
    display:inline-flex;
    align-items:center;
    min-height:34px;
    padding:0 12px;
    border:1px solid var(--ogys-line);
    border-radius:999px;
    background:#fff;
    color:var(--ogys-text);
    text-decoration:none;
    font-size:12px;
    font-weight:700;
    box-shadow:var(--ogys-shadow);
}

.contact-qr-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:10px;
    margin-top:12px;
}

.contact-qr-item{
    text-align:center;
}

.contact-qr-image{
    display:block;
    width:100%;
    height:auto;
    border:1px solid var(--ogys-line);
    border-radius:12px;
    background:#fff;
}

.contact-qr-label{
    margin-top:6px;
    font-size:11px;
    line-height:1.4;
    color:var(--ogys-muted);
    font-weight:700;
}

@media (max-width: 380px){
    .contact-mail-line,
    .contact-sns-chip{
        font-size:12px;
    }

    .contact-qr-label{
        font-size:10px;
    }
}

    </style>

    <div class="ogys-wrap">

        <section class="info-card">
            <h2 class="info-heading">王将「お子様弁当」寄贈について</h2>

            <div class="info-hero">
                <img
                    src="{{ asset('images/ogys/bento.jpg') }}"
                    alt="王将お子様弁当のイメージ"
                    class="info-hero-image"
                >
                <div class="info-hero-caption">王将お子様弁当（イメージ）</div>
                <div class="info-badge">王将 × けやきが丘地域食堂</div>
            </div>

            <p class="info-text">
                このお弁当は、株式会社王将フードサービス様が、学校給食のない長期休みに、
                子どもたちへ温かい食事を届けたいという思いで実施されている寄贈企画です。
            </p>

            <p class="info-text">
                けやきが丘地域食堂では、この取り組みの趣旨に賛同し、
                地域の子どもたちへお弁当を届けるお手伝いを、
                <strong>無償のボランティア</strong>として行っています。
            </p>

            <p class="info-text">
                お弁当は<strong>すべて無料</strong>で配布しています。
            </p>
        </section>

        <section class="info-card">
            <h2 class="info-heading">対象</h2>

            <p class="info-text">
                主に、支援を必要としている
                <strong>子ども・若者（最大20歳まで）</strong>が対象です。
            </p>

            <p class="info-text">
                ただし、子どもと一緒に食事をする保護者やスタッフなど、
                必要最小限の大人への配布は可能です。
            </p>

            <p class="info-note">
                より多くの子どもたちに届くよう、必要な方への利用を優先していただけますようお願いいたします。
            </p>
        </section>

        <section class="info-card">
            <h2 class="info-heading">配布について</h2>

            <ul class="info-list">
                <li>お弁当は <strong>無料配布</strong> です。</li>
                <li>お弁当は <strong>袋に入れてお渡しします（袋不要）</strong>。</li>
                <li>容器は <strong>電子レンジ対応</strong> です。</li>
                <li>受け取り時間は、予約時に指定された時間をご確認ください。</li>
            </ul>
        </section>

        <section class="info-card">
            <h2 class="info-heading">アレルギー情報</h2>

            <p class="info-text">主なアレルゲン</p>

            <ul class="info-list">
                <li>小麦</li>
                <li>卵</li>
                <li>大豆</li>
                <li>豚</li>
                <li>鶏</li>
                <li>ゴマ</li>
                <li>乳（カルピス）</li>
            </ul>

            <p class="info-text" style="margin-top:10px;">
                詳しくはこちら<br>
                <a
                    href="https://www.ohsho.co.jp/menu/allergy/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="info-link"
                >
                    https://www.ohsho.co.jp/menu/allergy/
                </a>
            </p>
        </section>

        <section class="info-card">
            <h2 class="info-heading">衛生について</h2>

            <ul class="info-list">
                <li>受取から <strong>2時間以内</strong> にお召し上がりください。</li>
                <li>可能であれば電子レンジで温めてください。</li>
                <li>高温多湿を避けて保管してください。</li>
                <li>食中毒防止のため、長時間の持ち歩きや放置には十分ご注意ください。</li>
            </ul>
        </section>

        <section class="info-card">
            <h2 class="info-heading">ご利用にあたってのお願い</h2>

            <p class="info-text">
                この取り組みは、王将様、店舗スタッフの皆様、地域のボランティアの協力で成り立っています。
            </p>

            <ul class="info-list">
                <li>多くの方にご利用いただけるよう、必要な数のみご予約ください。</li>
                <li>やむを得ずキャンセルする場合は、できるだけ早めにご連絡ください。</li>
                <li>温かいお気持ちでご利用いただけますと幸いです。</li>
            </ul>
        </section>

        <section class="info-card">
            <h2 class="info-heading">写真について</h2>

            <p class="info-text">
                活動記録のため、配布の様子を撮影する場合があります。
            </p>

            <p class="info-text">
                撮影が可能な方は、お声がけいただけると嬉しいです。
                公開を伴う場合は、必要に応じて事前に確認いたします。
            </p>
        </section>

        <section class="info-card">
            <h2 class="info-heading">お手伝い募集</h2>

            <p class="info-text">
                配布や準備をお手伝いしていただける方を募集しています。
                ご興味のある方は、ぜひお気軽にお声がけください。
            </p>

            <div class="soft-box green">
                <p class="info-text" style="margin:0;">
                    地域の中で、無理のない形で一緒に支えていただけると嬉しいです。
                </p>
            </div>
        </section>

<section class="info-card">
    <h2 class="info-heading">お問い合わせ・SNS</h2>

    <p class="info-text">
        ご不明な点やご相談は、メールまたはSNSからお気軽にご連絡ください。
    </p>

    <p class="contact-mail-line">
        <span class="contact-mail-label">メール</span>
        <a href="mailto:keyaki.community.kitchen@gmail.com" class="contact-mail-link">
            keyaki.community.kitchen@gmail.com
        </a>
    </p>

    <div class="contact-sns-row">
        <a
            href="https://lin.ee/tHW65GE"
            target="_blank"
            rel="noopener noreferrer"
            class="contact-sns-chip"
        >
            LINE公式アカウント
        </a>

        <a
            href="https://www.instagram.com/keyaki.community.kitchen/"
            target="_blank"
            rel="noopener noreferrer"
            class="contact-sns-chip"
        >
            @keyaki.community.kitchen
        </a>
    </div>

    <div class="contact-qr-grid">
        <div class="contact-qr-item">
            <img
                src="{{ asset('images/ogys/Official_Line_account.png') }}"
                alt="LINE公式アカウントQRコード"
                class="contact-qr-image"
            >
            <div class="contact-qr-label">LINE</div>
        </div>

        <div class="contact-qr-item">
            <img
                src="{{ asset('images/ogys/Instagram.png') }}"
                alt="Instagram QRコード"
                class="contact-qr-image"
            >
            <div class="contact-qr-label">Instagram</div>
        </div>
    </div>
</section>

        <div class="back-wrap">
            <a
                href="{{ route('event.home', ['org' => $org->slug, 'event' => $event->slug]) }}"
                class="back-link-bottom"
            >
                予約画面へ戻る
            </a>
        </div>

    </div>
</x-ogys-layout>