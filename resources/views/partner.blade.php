<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Current – Partners</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-[#002e40] antialiased">
<header
    class="px-[max(1.5rem,5vw,calc((100%-108rem)/2))] grid items-center gap-12 py-20 lg:grid-cols-[minmax(0,1fr)_32rem] lg:py-40">
    <section>
        <h1 class="text-5xl leading-[1.1] font-extrabold tracking-tight sm:text-6xl xl:text-[5.25rem]">
            Put your company on the board.</h1>
        <p class="mt-6 max-w-3xl text-lg leading-relaxed font-bold text-[#526871]">Pledge any amount and join the 2026
            rankings.
            Every dollar funds a verified cleanup project,
            and every partner appears on the leaderboard.</p>
        <a href="#pledge"
           class="mt-8 inline-flex items-center gap-2 rounded-full bg-[#01cbe1] px-10 py-6 text-xl font-extrabold text-[#002e40] transition hover:bg-[#002e40] hover:text-white focus-visible:outline-4 focus-visible:outline-offset-4 focus-visible:outline-[#01cbe1] after:content-['→']">Become
            a Blue Current partner</a>
    </section>
    <section class="rounded-2xl bg-[#002e40] p-8 text-white sm:p-14">
        <h2 class="font-sans text-6xl font-bold tracking-tight">$1.2M</h2>
        <p class="mt-1 text-lg text-white/85">raised of a $1.5M goal</p>
        <progress value="84" max="100"
                  class="block h-2 w-full appearance-none overflow-hidden rounded-full border-0 bg-[#315362] [&::-webkit-progress-bar]:bg-[#315362] [&::-webkit-progress-value]:rounded-full [&::-webkit-progress-value]:bg-[#01cbe1] [&::-moz-progress-bar]:rounded-full [&::-moz-progress-bar]:bg-[#01cbe1] mt-8">
            84%
        </progress>
        <p class="mt-5 flex justify-between gap-4 border-b border-white/15 pb-8 text-sm">
            <span>84% of goal reached</span>
            <span class="font-extrabold text-[#01cbe1]">$230k to go</span>
        </p>
        <dl class="mt-8 grid grid-cols-2 gap-6">
            <div class="flex flex-col">
                <dt class="text-3xl font-bold">8</dt>
                <dd class="mt-1 text-sm text-white/85">partner companies</dd>
            </div>
            <div class="flex flex-col">
                <dt class="text-3xl font-bold">14</dt>
                <dd class="mt-1 text-sm text-white/85">cleanup projects supported</dd>
            </div>
        </dl>
    </section>
</header>
<main>

    <section class="px-[max(1.5rem,5vw,calc((100%-108rem)/2))] bg-[#effafc] py-24">
        <h2 class="text-4xl font-extrabold tracking-tight lg:text-5xl">What partnering looks like</h2>
        <p class="mt-4 max-w-2xl text-lg leading-relaxed font-bold text-[#526871]">There are no tiers and no rankings.
            You pledge what fits your company, and every pledge counts toward the
            same goal.</p>

        <ol class="mt-10 grid list-none gap-5 [counter-reset:step] sm:grid-cols-2 xl:grid-cols-4">
            <li class="rounded-xl border border-[#dfe8eb] bg-white p-7 [counter-increment:step] before:mb-6 before:flex before:size-11 before:items-center before:justify-center before:rounded-lg before:bg-[#ccf4f8] before:font-extrabold before:content-[counter(step)] last:before:bg-[#01cbe1]">
                <h3 class="text-xl font-extrabold">Choose your pledge</h3>
                <p class="mt-3 leading-relaxed text-[#526871]">Any amount, in US dollars. Tell us your company name,
                    industry and a one-line tagline.</p>
            </li>
            <li class="rounded-xl border border-[#dfe8eb] bg-white p-7 [counter-increment:step] before:mb-6 before:flex before:size-11 before:items-center before:justify-center before:rounded-lg before:bg-[#ccf4f8] before:font-extrabold before:content-[counter(step)] last:before:bg-[#01cbe1]">
                <h3 class="text-xl font-extrabold">We confirm the donation</h3>
                <p class="mt-3 leading-relaxed text-[#526871]">We only count confirmed donations, so we check yours in
                    before it is added to the total.</p>
            </li>
            <li class="rounded-xl border border-[#dfe8eb] bg-white p-7 [counter-increment:step] before:mb-6 before:flex before:size-11 before:items-center before:justify-center before:rounded-lg before:bg-[#ccf4f8] before:font-extrabold before:content-[counter(step)] last:before:bg-[#01cbe1]">
                <h3 class="text-xl font-extrabold">It funds verified cleanup</h3>
                <p class="mt-3 leading-relaxed text-[#526871]">Every dollar goes to one of the verified cleanup projects
                    Blue Current supports.</p>
            </li>
            <li class="rounded-xl border border-[#dfe8eb] bg-white p-7 [counter-increment:step] before:mb-6 before:flex before:size-11 before:items-center before:justify-center before:rounded-lg before:bg-[#ccf4f8] before:font-extrabold before:content-[counter(step)] last:before:bg-[#01cbe1]">
                <h3 class="text-xl font-extrabold">You join our partners</h3>
                <p class="mt-3 leading-relaxed text-[#526871]">Your name, tagline and industry appear on the partners
                    page at the next weekly update.</p>
            </li>
        </ol>
    </section>

    <section id="pledge"
             class="px-[max(1.5rem,5vw,calc((100%-108rem)/2))] grid scroll-mt-8 items-start gap-12 py-24 lg:grid-cols-[minmax(0,1fr)_25rem] lg:gap-12">

        <form method="POST" action="#" class="grid gap-x-5 gap-y-6 sm:grid-cols-2">
            @csrf
            <h2 class="text-4xl font-bold tracking-tight sm:col-span-2 lg:text-5xl">Become an ocean partner</h2>
            <p class="-mt-4 text-lg text-[#526871] sm:col-span-2">Fill in your details and see what your pledge adds to
                the 2026 goal.</p>

            <fieldset class="relative grid grid-cols-2 gap-3 sm:col-span-2 sm:grid-cols-4">
                <legend class="mb-3 text-sm font-bold">Pledge amount (USD)</legend>
                <button type="button" data-amount="10000" aria-pressed="false"
                        class="cursor-pointer rounded-full border border-[#dfe8eb] py-3.5 text-lg font-bold transition hover:border-[#002e40] aria-pressed:border-[#002e40] aria-pressed:bg-[#002e40] aria-pressed:text-white">
                    $10K
                </button>
                <button type="button" data-amount="50000" aria-pressed="false"
                        class="cursor-pointer rounded-full border border-[#dfe8eb] py-3.5 text-lg font-bold transition hover:border-[#002e40] aria-pressed:border-[#002e40] aria-pressed:bg-[#002e40] aria-pressed:text-white">
                    $50K
                </button>
                <button type="button" data-amount="100000" aria-pressed="true"
                        class="cursor-pointer rounded-full border border-[#dfe8eb] py-3.5 text-lg font-bold transition hover:border-[#002e40] aria-pressed:border-[#002e40] aria-pressed:bg-[#002e40] aria-pressed:text-white">
                    $100K
                </button>
                <button type="button" data-amount="250000" aria-pressed="false"
                        class="cursor-pointer rounded-full border border-[#dfe8eb] py-3.5 text-lg font-bold transition hover:border-[#002e40] aria-pressed:border-[#002e40] aria-pressed:bg-[#002e40] aria-pressed:text-white">
                    $250K
                </button>

                <label for="amount" class="col-span-full mt-3 text-sm text-[#526871]">Or enter your own amount</label>
                <span class="pointer-events-none absolute bottom-0 left-5 flex h-13 items-center font-bold">$</span>
                <input id="amount" name="amount" type="number" min="1" value="100000" required
                       class="col-span-full -mt-1 h-13 w-full rounded-lg border border-[#dfe8eb] bg-white pr-4 pl-10 text-lg font-semibold outline-none focus:border-[#01cbe1] focus:ring-3 focus:ring-[#01cbe1]/25">
            </fieldset>

            <div>
                <label for="company" class="text-sm font-bold">Company name</label>
                <input id="company" name="company" type="text" required
                       class="mt-2 block h-13 w-full rounded-lg border border-[#dfe8eb] bg-white px-4 outline-none focus:border-[#01cbe1] focus:ring-3 focus:ring-[#01cbe1]/25">
            </div>

            <div>
                <label for="industry" class="text-sm font-bold">Industry</label>
                <input id="industry" name="industry" type="text" required
                       class="mt-2 block h-13 w-full rounded-lg border border-[#dfe8eb] bg-white px-4 outline-none focus:border-[#01cbe1] focus:ring-3 focus:ring-[#01cbe1]/25">
            </div>

            <div class="sm:col-span-2">
                <label for="tagline" class="text-sm font-bold">Tagline</label>
                <p class="mt-1 text-sm text-[#526871]">One line, shown under your name on the partners page</p>
                <input id="tagline" name="tagline" type="text" maxlength="80"
                       class="mt-2 block h-13 w-full rounded-lg border border-[#dfe8eb] bg-white px-4 outline-none focus:border-[#01cbe1] focus:ring-3 focus:ring-[#01cbe1]/25">
            </div>

            <div>
                <label for="contact_name" class="text-sm font-bold">Contact name</label>
                <input id="contact_name" name="contact_name" type="text" required
                       class="mt-2 block h-13 w-full rounded-lg border border-[#dfe8eb] bg-white px-4 outline-none focus:border-[#01cbe1] focus:ring-3 focus:ring-[#01cbe1]/25">
            </div>

            <div>
                <label for="email" class="text-sm font-bold">Work email</label>
                <input id="email" name="email" type="email" required
                       class="mt-2 block h-13 w-full rounded-lg border border-[#dfe8eb] bg-white px-4 outline-none focus:border-[#01cbe1] focus:ring-3 focus:ring-[#01cbe1]/25">
            </div>

            <label class="flex items-start gap-3 text-sm text-[#526871] sm:col-span-2">
                <input type="checkbox" name="consent" required class="mt-0.5 size-5 shrink-0 accent-[#002e40]">
                I agree that my company name, industry and tagline are shown publicly on the partners page.
            </label>

            <button type="submit"
                    class="mt-2 inline-flex cursor-pointer items-center gap-2 justify-self-start rounded-full bg-[#01cbe1] px-8 py-5 text-2xl font-extrabold text-[#002e40] transition hover:bg-[#002e40] hover:text-white focus-visible:outline-4 focus-visible:outline-offset-4 focus-visible:outline-[#01cbe1] sm:col-span-2">
                Pledge <span id="pledge-label">$100,000</span> &rarr;
            </button>
            <p class="-mt-2 text-sm text-[#526871] sm:col-span-2">No payment yet. We contact you to confirm.</p>
        </form>

        <aside class="space-y-5 lg:sticky lg:top-8">
            <section class="rounded-2xl bg-[#002e40] p-8 text-white">
                <p class="text-sm font-bold tracking-wide text-[#01cbe1] uppercase">Your contribution</p>
                <h2 id="contribution" class="mt-4 text-5xl font-extrabold tracking-tight">+$100,000</h2>
                <p class="mt-1 text-white/85">toward the 2026 goal</p>
                <progress id="goal-bar" value="91" max="100"
                          class="block h-2 w-full appearance-none overflow-hidden rounded-full border-0 bg-[#315362] [&::-webkit-progress-bar]:bg-[#315362] [&::-webkit-progress-value]:rounded-full [&::-webkit-progress-value]:bg-[#01cbe1] [&::-moz-progress-bar]:rounded-full [&::-moz-progress-bar]:bg-[#01cbe1] mt-6">
                    91%
                </progress>
                <p class="mt-4 text-sm">With your pledge: <span id="new-total">$1.3M</span> raised, <span id="goal-pct"
                                                                                                          class="font-bold text-[#01cbe1]">91% of goal</span>
                </p>
                <p id="remaining" class="mt-1 text-sm text-white/70">Still $130K to go</p>
            </section>

            <section class="overflow-hidden rounded-xl border border-[#dfe8eb]">
                <p class="border-b border-[#dfe8eb] bg-[#f5f8f9] px-5 py-3 text-xs font-bold tracking-wide text-[#526871] uppercase">
                    Preview on the partners page</p>
                <article class="bg-[#effafc] px-5 py-4">
                    <h3 id="preview-name" class="truncate text-lg font-extrabold">Your company</h3>
                    <p id="preview-industry" class="truncate text-sm font-semibold text-[#007c8a]">Your industry</p>
                    <p id="preview-tagline" class="mt-1 truncate text-sm text-[#526871]">Your tagline</p>
                </article>
            </section>

            <p class="text-sm leading-relaxed text-[#526871]">Only confirmed donations are counted. The partners page
                updates weekly.</p>
        </aside>
    </section>

</main>
</body>
