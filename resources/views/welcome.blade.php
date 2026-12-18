<!DOCTYPE html>
<html lang="en" class="scroll-smooth motion-reduce:scroll-auto">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoicing: send invoices, record payments, issue receipts</title>
    <meta name="description" content="Invoicing for freelancers and small businesses that bill in naira. Send invoices as PDFs, record part-payments and issue a receipt for every payment.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;700;800&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; }
        .headline { font-family: 'Bricolage Grotesque', ui-sans-serif, system-ui, sans-serif; letter-spacing: -0.02em; }
        .figures { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased">

    <header class="border-b border-slate-200">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
            <a href="{{ route('home') }}" class="headline text-xl font-extrabold text-slate-900">Invoicing</a>

            <nav class="flex items-center gap-6 text-sm font-medium">
                <a href="#what-it-does" class="hidden hover:text-indigo-600 sm:inline">What it does</a>
                <a href="#how-it-works" class="hidden hover:text-indigo-600 sm:inline">How it works</a>

                @auth
                    <a href="{{ route('dashboard') }}"
                       class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">Open dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-indigo-600">Log in</a>
                    <a href="{{ route('register') }}"
                       class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white hover:bg-indigo-700">Create account</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        {{-- Hero --}}
        <section class="overflow-x-clip">
            <div class="mx-auto grid max-w-6xl items-center gap-16 px-5 py-16 lg:grid-cols-2 lg:py-24">
                <div>
                    <h1 class="headline text-4xl font-extrabold leading-[1.05] text-slate-900 sm:text-5xl lg:text-6xl">
                        Send the invoice. Get paid. Hand over the receipt.
                    </h1>

                    <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-600">
                        Invoicing for freelancers and small businesses that bill in naira. See what you're owed,
                        record part-payments as they arrive, and email PDFs your customers can keep.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-5">
                        @auth
                            <a href="{{ route('dashboard') }}"
                               class="rounded-lg bg-indigo-600 px-6 py-3 font-semibold text-white hover:bg-indigo-700">Open dashboard</a>
                        @else
                            <a href="{{ route('register') }}"
                               class="rounded-lg bg-indigo-600 px-6 py-3 font-semibold text-white hover:bg-indigo-700">Create your account</a>
                            <a href="{{ route('login') }}"
                               class="font-medium text-slate-700 underline underline-offset-4 hover:text-indigo-600">Log in</a>
                        @endauth
                    </div>
                </div>

                {{-- The product itself: an invoice, with the receipt for its part-payment --}}
                <div class="relative mx-auto w-full max-w-md lg:max-w-none" aria-hidden="true">
                    <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-xl sm:p-8">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="headline text-2xl font-extrabold text-slate-900">Invoice</p>
                                <p class="figures text-sm text-slate-500">INV-0002</p>
                            </div>
                            <span class="rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-semibold text-blue-700">Sent</span>
                        </div>

                        <div class="mt-6 text-sm">
                            <p class="text-slate-500">Bill to</p>
                            <p class="font-semibold text-slate-900">Bright Schools</p>
                            <p class="text-slate-600">5 Aba Road, Port Harcourt</p>
                        </div>

                        <table class="figures mt-6 w-full text-left text-sm">
                            <thead class="border-b border-slate-200 text-slate-500">
                                <tr>
                                    <th class="py-2 font-medium">Description</th>
                                    <th class="py-2 font-medium">Qty</th>
                                    <th class="py-2 text-right font-medium">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr>
                                    <td class="py-2">Monthly hosting</td>
                                    <td class="py-2">2</td>
                                    <td class="py-2 text-right">₦30,000.00</td>
                                </tr>
                                <tr>
                                    <td class="py-2">Support hours</td>
                                    <td class="py-2">4</td>
                                    <td class="py-2 text-right">₦20,000.00</td>
                                </tr>
                            </tbody>
                        </table>

                        <dl class="figures mt-4 space-y-1 border-t border-slate-200 pt-4 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-slate-500">Total</dt>
                                <dd>₦50,000.00</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-slate-500">Paid so far</dt>
                                <dd class="text-emerald-700">₦20,000.00</dd>
                            </div>
                            <div class="flex justify-between text-base font-bold text-slate-900">
                                <dt>Balance due</dt>
                                <dd>₦30,000.00</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-4 w-64 rounded-lg border border-emerald-200 bg-emerald-50 p-4 shadow-lg sm:absolute sm:-bottom-10 sm:-left-8 sm:mt-0">
                        <p class="headline font-bold text-emerald-800">Receipt</p>
                        <p class="figures text-xs text-emerald-700">RCT-0002 for INV-0002</p>
                        <p class="figures mt-2 text-xl font-bold text-emerald-900">₦20,000.00</p>
                        <p class="text-xs text-emerald-800">Received by transfer. ₦30,000.00 still due.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- What it does --}}
        <section id="what-it-does" class="border-y border-slate-200 bg-slate-50">
            <div class="mx-auto grid max-w-6xl gap-12 px-5 py-20 lg:grid-cols-[1fr_1.4fr]">
                <div>
                    <h2 class="headline text-3xl font-bold text-slate-900 sm:text-4xl lg:sticky lg:top-8">
                        Built around how you actually get paid
                    </h2>
                </div>

                <dl class="divide-y divide-slate-200 border-y border-slate-200">
                    <div class="py-6">
                        <dt class="headline text-lg font-bold text-slate-900">Invoices with as many items as you need</dt>
                        <dd class="mt-1 text-slate-600">Add a line for each job or product. Line totals and the invoice total are worked out for you, exact to the kobo.</dd>
                    </div>
                    <div class="py-6">
                        <dt class="headline text-lg font-bold text-slate-900">Part-payments that add up</dt>
                        <dd class="mt-1 text-slate-600">A customer pays ₦30,000 of ₦80,000? Record it. The invoice turns paid by itself when the balance reaches zero, and you can't record more than what's owed.</dd>
                    </div>
                    <div class="py-6">
                        <dt class="headline text-lg font-bold text-slate-900">A receipt for every payment</dt>
                        <dd class="mt-1 text-slate-600">Each payment gets its own numbered receipt showing how much is still owed after it.</dd>
                    </div>
                    <div class="py-6">
                        <dt class="headline text-lg font-bold text-slate-900">PDFs and email</dt>
                        <dd class="mt-1 text-slate-600">Open any invoice or receipt as a PDF, or email it to your customer with the PDF attached.</dd>
                    </div>
                    <div class="py-6">
                        <dt class="headline text-lg font-bold text-slate-900">Overdue, flagged for you</dt>
                        <dd class="mt-1 text-slate-600">Sent invoices past their due date show as overdue, so late payers don't slip by.</dd>
                    </div>
                    <div class="py-6">
                        <dt class="headline text-lg font-bold text-slate-900">Private to your account</dt>
                        <dd class="mt-1 text-slate-600">Your customers, invoices and payments are visible only to you.</dd>
                    </div>
                </dl>
            </div>
        </section>

        {{-- Dashboard --}}
        <section class="mx-auto grid max-w-6xl items-center gap-12 px-5 py-20 lg:grid-cols-2">
            <div class="lg:order-2">
                <h2 class="headline text-3xl font-bold text-slate-900 sm:text-4xl">
                    Know what you're owed before the day starts
                </h2>
                <p class="mt-4 max-w-lg text-lg leading-relaxed text-slate-600">
                    Your dashboard adds up what you've received, what's still outstanding and what's overdue,
                    straight from your invoices and payments. There's nothing to update by hand.
                </p>
            </div>

            <div class="overflow-hidden rounded-lg border border-slate-200 bg-slate-50 shadow-lg lg:order-1" aria-hidden="true">
                <div class="flex items-center gap-1.5 border-b border-slate-200 bg-white px-4 py-3">
                    <span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                </div>

                <div class="figures grid grid-cols-2 gap-px bg-slate-200">
                    <div class="bg-white p-5">
                        <p class="text-xs text-slate-500">Received (all time)</p>
                        <p class="mt-1 text-xl font-bold text-green-600">₦100,000.00</p>
                    </div>
                    <div class="bg-white p-5">
                        <p class="text-xs text-slate-500">Received this month</p>
                        <p class="mt-1 text-xl font-bold text-green-600">₦20,000.00</p>
                    </div>
                    <div class="bg-white p-5">
                        <p class="text-xs text-slate-500">Outstanding</p>
                        <p class="mt-1 text-xl font-bold text-amber-600">₦65,000.00</p>
                    </div>
                    <div class="bg-white p-5">
                        <p class="text-xs text-slate-500">Overdue</p>
                        <p class="mt-1 text-xl font-bold text-red-600">₦35,000.00</p>
                        <p class="text-xs text-slate-500">1 invoice</p>
                    </div>
                </div>

                <ul class="figures divide-y divide-slate-100 bg-white text-sm">
                    <li class="grid grid-cols-[1fr_auto_auto] items-center gap-4 px-5 py-3">
                        <span>INV-0004 Bright Schools</span>
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">Draft</span>
                        <span>₦45,000.00</span>
                    </li>
                    <li class="grid grid-cols-[1fr_auto_auto] items-center gap-4 px-5 py-3">
                        <span>INV-0003 Adaeze Stores</span>
                        <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-700">Overdue</span>
                        <span>₦35,000.00</span>
                    </li>
                    <li class="grid grid-cols-[1fr_auto_auto] items-center gap-4 px-5 py-3">
                        <span>INV-0002 Bright Schools</span>
                        <span class="rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-semibold text-blue-700">Sent</span>
                        <span>₦30,000.00</span>
                    </li>
                </ul>
            </div>
        </section>

        {{-- How it works --}}
        <section id="how-it-works" class="border-y border-slate-200 bg-slate-50">
            <div class="mx-auto max-w-6xl px-5 py-20">
                <h2 class="headline max-w-2xl text-3xl font-bold text-slate-900 sm:text-4xl">
                    From first customer to final receipt in three steps
                </h2>

                <ol class="mt-12 grid gap-10 md:grid-cols-3">
                    <li class="border-t-2 border-slate-900 pt-5">
                        <span class="headline text-4xl font-extrabold text-indigo-600" aria-hidden="true">1</span>
                        <h3 class="headline mt-3 text-xl font-bold text-slate-900">Add a customer</h3>
                        <p class="mt-2 text-slate-600">Save their name, email and address once, then pick them on every invoice.</p>
                    </li>
                    <li class="border-t-2 border-slate-900 pt-5">
                        <span class="headline text-4xl font-extrabold text-indigo-600" aria-hidden="true">2</span>
                        <h3 class="headline mt-3 text-xl font-bold text-slate-900">Create and send the invoice</h3>
                        <p class="mt-2 text-slate-600">List what you sold, set a due date, then email it as a PDF.</p>
                    </li>
                    <li class="border-t-2 border-slate-900 pt-5">
                        <span class="headline text-4xl font-extrabold text-indigo-600" aria-hidden="true">3</span>
                        <h3 class="headline mt-3 text-xl font-bold text-slate-900">Record payments as they arrive</h3>
                        <p class="mt-2 text-slate-600">Part or full. Every payment gets a receipt you can send straight away.</p>
                    </li>
                </ol>
            </div>
        </section>

        {{-- Closing call to action --}}
        <section class="bg-indigo-600">
            <div class="mx-auto flex max-w-6xl flex-col items-start gap-6 px-5 py-16 md:flex-row md:items-center md:justify-between">
                <h2 class="headline max-w-xl text-3xl font-bold text-white sm:text-4xl">Send your first invoice today</h2>

                <div class="flex flex-wrap items-center gap-5">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="rounded-lg bg-white px-6 py-3 font-semibold text-indigo-700 hover:bg-indigo-50">Open dashboard</a>
                    @else
                        <a href="{{ route('register') }}"
                           class="rounded-lg bg-white px-6 py-3 font-semibold text-indigo-700 hover:bg-indigo-50">Create your account</a>
                        <a href="{{ route('login') }}"
                           class="font-medium text-white underline underline-offset-4 hover:text-indigo-100">Log in</a>
                    @endauth
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-5 py-8 text-sm text-slate-500">
            <p>© {{ date('Y') }} Invoicing</p>

            <div class="flex gap-6">
                @guest
                    <a href="{{ route('login') }}" class="hover:text-indigo-600">Log in</a>
                    <a href="{{ route('register') }}" class="hover:text-indigo-600">Create account</a>
                @endguest
            </div>
        </div>
    </footer>
</body>
</html>