<!DOCTYPE html>
<html lang="en">
{{-- 
[] Use Universal file for CSS
[] Make page dynamic + user must login
[] Use where needed components instead of having everything in this file
    Nav
    footer
[x] Add skeleton in case of slow internet
[x] Add lazy loading

--}}
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Name of company · Blue Current</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- This is pure for the demo, obviously will be organized after. --}}
    <style>
        .btn,
        .link {
            font-size: 14px
        }

        .btn,
        .col-amount,
        .col-date {
            white-space: nowrap
        }

        .footer__links a:hover,
        .nav__links a:hover,
        body {
            color: var(--text)
        }

        :root {
            --brand: #3BB8D0;
            --brand-dark: #1C8FA6;
            --text: #111111;
            --text-muted: #8A8A8A;
            --text-soft: #555555;
            --border: #EAEAEA;
            --divider: #F2F2F2;
            --surface: #F2F2F2;
            --radius: 12px;
            --container: 880px
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        body {
            font-family: Inter, Helvetica, Arial, sans-serif;
            background: #fff;
            -webkit-font-smoothing: antialiased
        }

        a {
            color: inherit;
            text-decoration: none
        }

        ul {
            list-style: none
        }

        .container {
            max-width: var(--container);
            margin: 0 auto;
            padding: 0 20px
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 36px;
            padding: 0 16px;
            border-radius: 999px;
            font-weight: 500;
            transition: background .15s, border-color .15s
        }

        .btn--primary {
            background: var(--brand);
            color: #fff;
            font-weight: 600
        }

        .btn--primary:hover {
            background: var(--brand-dark)
        }

        .btn--outline {
            border: 1px solid #e5e5e5
        }

        .btn__avatar,
        .profile__avatar {
            border-radius: 50%;
            object-fit: cover
        }

        .btn--outline:hover {
            border-color: #cfcfcf
        }

        .btn--profile {
            padding-left: 8px
        }

        .btn__avatar {
            width: 20px;
            height: 20px
        }

        .link {
            color: var(--brand);
            font-weight: 500
        }

        .link:hover {
            color: var(--brand-dark)
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 8px
        }

        .logo__mark {
            display: grid;
            place-items: center;
            flex-shrink: 0
        }

        .logo__mark>img {
            grid-area: 1/1
        }

        .logo__wave {
            transform: translateY(2px)
        }

        .logo__text {
            font-size: 11px;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: .5px
        }

        .stat__label,
        .table th {
            letter-spacing: .8px;
            text-transform: uppercase;
            font-weight: 600
        }

        .nav {
            border-bottom: 1px solid #f0f0f0
        }

        .nav__inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 80px;
            gap: 24px
        }

        .nav__links {
            display: flex;
            gap: 24px;
            font-size: 14px;
            color: var(--text-soft)
        }

        .nav__actions {
            display: flex;
            gap: 12px
        }

        .profile {
            display: flex;
            align-items: flex-start;
            gap: 32px;
            padding: 60px 0 40px
        }

        .profile__avatar {
            width: 120px;
            height: 120px;
            background: #eaf6ff;
            flex-shrink: 0
        }

        .profile__info {
            flex: 1;
            padding-top: 12px
        }

        .profile__name {
            font-size: 32px;
            font-weight: 600;
            line-height: 1.2
        }

        .profile__meta {
            margin-top: 6px;
            font-size: 14px;
            color: var(--text-muted)
        }

        .profile__action {
            margin-top: 12px;
            height: 40px;
            padding: 0 20px
        }

        .badges {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-top: 16px
        }

        .badge img {
            display: block;
            width: 26px;
            height: 26px
        }

        .badge--more {
            width: auto;
            height: 24px;
            padding: 0 10px;
            display: grid;
            place-items: center;
            background: var(--surface);
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-soft)
        }

        .col-date,
        .footer__brand,
        .footer__copy,
        .stat__label,
        .table th,
        th.col-date {
            color: var(--text-muted)
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px
        }

        .stat {
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px
        }

        .stat__label {
            font-size: 11px
        }

        .stat__value {
            margin-top: 10px;
            font-size: 24px;
            font-weight: 600
        }

        .challenges {
            padding: 56px 0 96px
        }

        .section-head {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            margin-bottom: 24px
        }

        .footer__brand,
        .footer__inner {
            align-items: center;
            display: flex
        }

        .section-head h2 {
            font-size: 18px;
            font-weight: 600
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px
        }

        .table th {
            padding-bottom: 12px;
            border-bottom: 1px solid #e5e5e5;
            font-size: 11px;
            text-align: left
        }

        .table td {
            padding: 16px 0;
            border-bottom: 1px solid var(--divider);
            vertical-align: top
        }

        .table tbody tr:last-child td {
            border-bottom: none
        }

        .table td:first-child {
            padding-right: 24px
        }

        .col-date {
            width: 25%
        }

        .col-amount {
            width: 140px;
            text-align: right !important;
            font-weight: 500
        }

        th.col-amount {
            font-weight: 600
        }

        .footer {
            border-top: 1px solid #f0f0f0;
            padding: 32px 0 28px
        }

        .footer__inner {
            justify-content: space-between;
            gap: 24px;
            font-size: 13px
        }

        .footer__brand {
            gap: 10px
        }

        .footer__links {
            display: flex;
            align-items: center;
            gap: 24px;
            color: var(--text-soft)
        }

        .footer__note {
            margin-top: 40px;
            font-size: 12px;
            color: #a3a3a3
        }

        @media (max-width:900px) {
            .nav__links {
                display: none
            }

            .stats {
                grid-template-columns: repeat(2, 1fr)
            }
        }

        @media (max-width:600px) {

            .col-date,
            .nav__actions .btn--primary {
                display: none
            }

            .profile {
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 16px;
                padding-top: 40px
            }

            .profile__info {
                padding-top: 0
            }

            .badges {
                justify-content: center
            }

            .profile__action {
                margin-top: 0
            }

            .stat {
                padding: 18px
            }

            .stat__value {
                font-size: 20px
            }

            .footer__inner {
                flex-direction: column;
                align-items: flex-start
            }

            .footer__links {
                flex-wrap: wrap;
                gap: 16px
            }
        }
    </style>
    <x-skeleton />
</head>

<body>

    <!-- ============ NAV ============ -->
    <header class="nav">
        <div class="container nav__inner">
            <a href="#" class="logo">
                <span class="logo__mark">
                    <img loading="lazy" src="{{ asset('images/logo-circle.svg') }}" alt="" width="32" height="32">
                    <img loading="lazy" src="{{ asset('images/logo-wave.svg') }}" alt="" width="22.5" height="8.5"
                        class="logo__wave">
                </span>
                <span class="logo__text">BLUE<br>CURRENT</span>
            </a>

            <nav class="nav__links">
                <a href="#">Home</a>
                <a href="#">About us</a>
                <a href="#">Donation rankings</a>
                <a href="#">Donate</a>
            </nav>

            <div class="nav__actions">
                <a href="#" class="btn btn--primary">Help clean the ocean</a>
                <a href="#" class="btn btn--outline btn--profile">
                    <span class="sk-wrap sk sk--circle"><img loading="lazy" src="{{ asset('images/avatar-chicken-sm.svg') }}" alt="" width="20" height="20"
                        class="btn__avatar"></span>
                    Profile
                </a>
            </div>
        </div>
    </header>

    <main class="container" aria-busy="true">

        <!-- ============ PROFILE HEADER ============ -->
        <section class="profile">
            <span class="sk-wrap sk sk--circle"><img loading="lazy" src="{{ asset('images/avatar-chicken.svg') }}" alt="Avatar of Peckmind" width="120" height="120"
                class="profile__avatar"></span>

            <div class="profile__info">
                <h1 class="profile__name sk">Peckmind</h1>
                <p class="profile__meta sk">Member since March 2025</p>

                <ul class="badges">
                    <li class="badge sk sk--circle" title="First donation"><img loading="lazy" src="{{ asset('images/badges/badge-1.png') }}"alt="First donation" width="26" height="26"></li>
                    <li class="badge sk sk--circle" title="Holiday donor"><img loading="lazy" src="{{ asset('images/badges/badge-2.png') }}"alt="Holiday donor" width="26" height="26"></li>
                    <li class="badge sk sk--circle" title="Recycler"><img loading="lazy" src="{{ asset('images/badges/badge-3.png') }}"alt="Recycler" width="26" height="26"></li>
                    <li class="badge sk sk--circle" title="Top 50"><img loading="lazy" src="{{ asset('images/badges/badge-4.png') }}" alt="Top 50"width="26" height="26"></li>
                    {{-- badges achieved total - the last 4 achieved if less than 3 are achieved don't show this under. --}}
                    <li class="badge badge--more sk sk--pill">+8</li>
                </ul>
            </div>

            <a href="#" class="btn btn--outline profile__action sk sk--pill">Manage subscription</a>
        </section>

        <!-- ============ STATS ============ -->
        <section class="stats">
            <div class="stat">
                <p class="stat__label">Total donated</p>
                <p class="stat__value sk">€ 1.250,00</p>
            </div>
            <div class="stat">
                <p class="stat__label">Last donation</p>
                <p class="stat__value sk">€ 5,00</p>
            </div>
            <div class="stat">
                <p class="stat__label">Badges</p>
                <p class="stat__value sk">12</p>
            </div>
            <div class="stat">
                <p class="stat__label">Leaderboard</p>
                <p class="stat__value sk">#34</p>
            </div>
        </section>

        <!-- ============ CHALLENGES ============ -->
        <section class="challenges">
            <div class="section-head">
                <h2>Recent completed challenges</h2>
                <a href="#" class="link">View all</a>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>Challenge</th>
                        <th class="col-date">Completed</th>
                        <th class="col-amount">Donated</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="sk">Donate for the first time</span></td>
                        <td class="col-date"><span class="sk">a second ago</span></td>
                        <td class="col-amount"><span class="sk">€ 25,00</span></td>
                    </tr>
                    <tr>
                        <td><span class="sk">Donate a total of €100 or more</span></td>
                        <td class="col-date"><span class="sk">a minute ago</span></td>
                        <td class="col-amount"><span class="sk">€ 100,00</span></td>
                    </tr>
                    <tr>
                        <td><span class="sk">Donate a million</span></td>
                        <td class="col-date"><span class="sk">an hour ago</span></td>
                        <td class="col-amount"><span class="sk">€ 1.000.000,00</span></td>
                    </tr>
                    <tr>
                        <td><span class="sk">Donate on a holiday</span></td>
                        <td class="col-date"><span class="sk">a day ago</span></td>
                        <td class="col-amount"><span class="sk">€ 25,00</span></td>
                    </tr>
                </tbody>
            </table>
        </section>

    </main>

    <!-- ============ FOOTER ============ -->
    <footer class="footer">
        <div class="container footer__inner">
            <div class="footer__brand">
                <span class="logo__mark">
                    <img src="{{ asset('images/logo-circle-sm.svg') }}" alt="" width="28"
                        height="28">
                    <img src="{{ asset('images/logo-wave-sm.svg') }}" alt="" width="20.2" height="7.2"
                        class="logo__wave">
                </span>
                <span>Funding a cleaner ocean, together.</span>
            </div>

            <nav class="footer__links">
                <a href="#">About Blue Current</a>
                <a href="#">Contact</a>
                <a href="#">Privacy</a>
                <span class="footer__copy">&copy; {{ date('Y') }} Blue-Current</span>
            </nav>
        </div>
        <p class="container footer__note">Company names and figures shown are illustrative. All amounts in euros.</p>
    </footer>

</body>

</html>
