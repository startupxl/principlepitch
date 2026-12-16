<?php
declare(strict_types=1);
/**
 * Essential pages (about, contact, privacy, terms, refunds, shipping, cookies, accessibility, credits) edited in Admin → Pages and stored in `items` (type 'page').
 * The copy below is the launch default: it renders until the owner saves an edit. It is a plain-language draft
 * for legal review, not legal advice. Keep the privacy wording in line with the "Is my data private?" FAQ.
 */
const PAGE_DEFAULT_DATE = '2026-12-16';   // keep the company details in step with COMPANY_DEFAULTS (core.php)

function page_defaults(): array {
    return [
        'about' => [
            'group' => 'company',
            'title' => 'About Principle Pitch',
            'nav'   => 'About',
            'desc'  => 'Principle Pitch is a workspace of 72+ structured-thinking frameworks that turns messy notes into decisions people say yes to. Who it is for and who runs it.',
            'body'  => <<<'MD'
**In short:** Principle Pitch is a workspace of 72+ proven frameworks, from SWOT to OKRs, that turns the mess in your head into a structure people say yes to. Every framework comes with a step-by-step guide, and on Pro and Team an AI coach walks you through every field.

## What it does

Big decisions rarely fail because the idea is bad. They fail because the thinking behind them never got an order. Principle Pitch gives that thinking an order: tell it what you're trying to do, and it points you to the frameworks that fit, such as deciding, persuading, diagnosing, prioritising or planning.

Each framework is a guided workspace with editable fields and a "how to fill this out" guide. Scores, forecasts and recommendations are computed directly from what you enter, using fixed rules rather than AI guesses. On Pro and Team, an AI coach can explain any framework in plain English and help you with a field you're stuck on.

## Who it's for

Leaders, consultants, and sales, consulting and leadership teams who need to make a decision, write a plan or pitch an idea, and want the structure to be right the first time. You don't need to be a strategy expert: the frameworks are built for first-time users as much as seasoned consultants.

## Your data

Your workspaces are yours. We never use your data to train AI models. Read the [Privacy Policy](/privacy) for the details.

## Who runs it

Principle Pitch is an independent product. It operates under Weekend Launchpad (OPC) Private Limited, a company registered in India. Questions, ideas or feedback: [hello@principlepitch.com](mailto:hello@principlepitch.com).
MD,
        ],
        'contact' => [
            'group' => 'company',
            'title' => 'Contact Principle Pitch',
            'nav'   => 'Contact',
            'desc'  => 'How to reach Principle Pitch: support and account questions, privacy and grievance requests, and sales for Team and Enterprise plans.',
            'body'  => <<<'MD'
**In short:** Email [hello@principlepitch.com](mailto:hello@principlepitch.com) for anything about your account, billing, privacy or the product. For Team and Enterprise plans, email [sales@principlepitch.com](mailto:sales@principlepitch.com).

## Support, account and billing

[hello@principlepitch.com](mailto:hello@principlepitch.com). Send it from the email address on your account, and include a screenshot if something isn't working.

## Privacy and grievances

Requests about your personal data (access, correction, deletion or a complaint) go to [hello@principlepitch.com](mailto:hello@principlepitch.com), handled by the company's director as our grievance contact. See the [Privacy Policy](/privacy) for your rights.

## Sales

Team plans, Enterprise pricing and volume discounts: [sales@principlepitch.com](mailto:sales@principlepitch.com).

## Company details

Principle Pitch operates under Weekend Launchpad (OPC) Private Limited, a one person company registered in Tamil Nadu, India (CIN U72200TN2021OPC145130).
MD,
        ],
        'privacy' => [
            'group' => 'legal',
            'title' => 'Privacy Policy',
            'nav'   => 'Privacy Policy',
            'desc'  => 'How Principle Pitch handles your data: what we collect, why, who processes it and your choices. Your workspaces are never used to train AI models.',
            'body'  => <<<'MD'
**In short:** Your workspaces are yours. We never use your data to train AI models. When you use an AI feature, the text you choose is sent to our AI provider to generate the reply, and it isn't used to train their models either.

## Who we are

Principle Pitch ("we", "us") runs this website, principlepitch.com, and the Principle Pitch app at app.principlepitch.com, and is responsible for your personal data. Principle Pitch is a product of Weekend Launchpad (OPC) Private Limited, the company registered in India (CIN U72200TN2021OPC145130) under which it operates. For any question about this policy or your data, contact Principle Pitch at [hello@principlepitch.com](mailto:hello@principlepitch.com).

## What we collect

- **Account details:** your name and email address, and a user ID. If you sign in with Google, we receive the name, email address and profile picture link on your Google account.
- **Your workspaces:** what you enter into frameworks, with titles and dates, so we can save it and show it back to you.
- **AI usage:** which AI feature you used, when, and how much text it processed, so we can apply your plan's allowance. This record doesn't include the text itself.
- **Plan and payments:** your plan, its status, renewal date and PayPal subscription number. You pay on PayPal's site, so we never see or store your card or bank details.
- **Messages you send us,** for example by email.
- **Technical logs:** such as IP address, browser type and the pages requested, which keep the service secure and working.
- **Website analytics,** only if you accept them (see Cookies below).

## Why we use it, and our legal basis

Where the GDPR or a similar law applies, we need a legal basis for each use:

- **Run your account, save your workspaces and compute your results:** to perform our contract with you.
- **Run the AI features you choose to use on a paid plan:** to perform our contract with you.
- **Take payment and manage your plan:** to perform our contract with you. Keeping invoices and tax records is a legal obligation.
- **Answer your messages and send essential service notices:** to perform our contract with you, or our legitimate interest in replying to you.
- **Keep the service secure and fix problems:** our legitimate interest in a safe, working service.
- **Measure how this website is used:** your consent.
- **Send marketing emails:** your consent.

Under India's Digital Personal Data Protection Act, 2023, we use your data with your consent or for the legitimate uses the Act allows. You can withdraw consent at any time, and it doesn't affect what we did before you withdrew it.

We don't sell your personal data, we don't use your workspaces for advertising, and we don't make decisions about you by automated means that have legal or similarly significant effects.

## Marketing emails

Creating an account doesn't sign you up for marketing. We'll only send marketing emails if you separately choose to get them, and every one will have an unsubscribe link. Service messages, such as a notice about your plan or security, aren't marketing.

## AI features

The AI coach and AI-assist actions are available on Pro and Team plans only. When you use one, we send OpenAI what it needs to reply: the text you type, your recent messages in that coach chat, or the contents of the workspace you ask it to write from. We don't add your name or email address, so please leave out personal or confidential details you don't want to share.

OpenAI uses it to generate the reply, and it isn't used to train their models. OpenAI may keep it for up to 30 days to check for abuse, or longer if the law requires, and then deletes it. We never use your workspaces to train AI models. Treat anything AI-generated as a starting point for you to check and edit.

## Who receives your data

We share data only with the companies we need to run Principle Pitch:

- **Hostinger** hosts this website and the app, and stores your workspaces, plan details and technical logs.
- **Google (Firebase Authentication)** handles sign-in, and stores your name, email address and sign-in details. Your password goes straight to Firebase; we never see it.
- **Google Fonts** supplies the fonts in the app, and receives your IP address when the app loads.
- **OpenAI** receives the text described above when you use an AI feature.
- **PayPal** takes payments for paid plans. PayPal is responsible for the payment data it collects, under [its own privacy statement](https://www.paypal.com/webapps/mpp/ua/privacy-full).
- **Google Analytics and Microsoft Clarity** measure use of this website, only if you accept analytics. Microsoft also uses Clarity data for its own purposes, under the [Microsoft Privacy Statement](https://privacy.microsoft.com/privacystatement).

We may also share data if the law requires it, or with a buyer if Principle Pitch is sold, who would have to respect this policy.

## Where your data goes

We're based in India, and these companies may process data in other countries, including the United States. Where the law requires safeguards for that, we rely on the ones in our providers' data protection terms, such as the European Commission's standard contractual clauses.

## Cookies

This website loads no analytics until you click **Accept** on the cookie banner. If you accept, Google Analytics and Microsoft Clarity measure how the site is used so we can improve it. Your choice is stored in your browser for 6 months. You can change it at any time with **Cookie preferences** at the bottom of every page. The [Cookie Policy](/cookies) lists every cookie by name.

## How long we keep data

- **Account, workspaces and AI usage records:** while your account is open. We delete them when you ask us to delete your account.
- **Invoices and payment records:** as long as Indian tax and company law requires, generally eight financial years.
- **Messages you send us:** until your question is settled, and after that only while we may need them to deal with a dispute.
- **Technical logs:** for the standard period our hosting provider keeps them.
- **Website analytics, if you accept them:** up to 14 months in Google Analytics. Clarity keeps recordings for 30 days, and click and heatmap data for up to 13 months.

## Delete your account or data

Email [hello@principlepitch.com](mailto:hello@principlepitch.com?subject=Delete%20my%20account) from your account's email address and ask us to delete your account, or a particular workspace. We'll confirm it's you, then delete your sign-in, workspaces and usage records within one month. We keep only what the law says we must, such as invoices. Deletion can't be undone. If you have a paid plan, cancel it first so you aren't charged again.

## Your rights

Depending on where you live (for example under India's Digital Personal Data Protection Act, 2023, the GDPR in the EU and UK, or California's CCPA), you can ask us to:

- give you a copy of your personal data, or send it to you in a format you can reuse,
- correct or complete it,
- delete it,
- stop or limit how we use it, or
- withdraw a consent you gave.

Email [hello@principlepitch.com](mailto:hello@principlepitch.com). It's free, and we'll reply within one month. We won't treat you differently for using your rights. You can also complain to your local data protection authority.

**India (Digital Personal Data Protection Act, 2023):** you can also nominate someone to exercise your rights if you die or can't act for yourself. Our grievance contact is the company's director, at [hello@principlepitch.com](mailto:hello@principlepitch.com). If you're not satisfied with our answer, you can complain to the Data Protection Board of India.

## Children

Principle Pitch is for adults. You must be 18 or older to create an account. If you think someone under 18 has given us personal data, email us and we'll delete it.

## Security

- Connections to this website and the app are encrypted (HTTPS).
- Firebase Authentication handles passwords, so we never see or store them.
- The app checks your sign-in on every request for a workspace, and only returns workspaces that belong to your account.

No system is perfectly secure, so please use a strong password you don't use anywhere else. To report a security problem, email [hello@principlepitch.com](mailto:hello@principlepitch.com).

## If there's a data breach

If a breach affects your personal data, we'll tell you and the authorities as the law requires, without delay. We'll explain what happened, what data was involved, what we're doing about it and what you can do to protect yourself.

## Changes to this policy

If we change this policy, we'll update the date at the top. For significant changes, we'll also tell account holders by email or in the app.
MD,
        ],
        'terms' => [
            'group' => 'legal',
            'title' => 'Terms of Service',
            'nav'   => 'Terms of Service',
            'desc'  => 'The terms for using Principle Pitch: your account, plans and billing, AI features on paid plans, your content, acceptable use and liability.',
            'body'  => <<<'MD'
**In short:** You own what you create. Use the service lawfully and fairly. Paid plans renew each billing period until you cancel. AI features come with Pro and Team only, and their output is a starting point, not professional advice.

## Agreement

These terms are between you and Principle Pitch ("we", "us"), which runs principlepitch.com and app.principlepitch.com. Principle Pitch is a product of Weekend Launchpad (OPC) Private Limited, the company registered in India (CIN U72200TN2021OPC145130) under which it operates. By creating an account or using Principle Pitch, you agree to these terms and to our [Privacy Policy](/privacy). If you use Principle Pitch for an organisation, you confirm you may accept these terms on its behalf. You must be 18 or older to create an account.

## Your account

Keep your sign-in details safe and give accurate information. You're responsible for what happens in your account. If you think someone else has access, email [hello@principlepitch.com](mailto:hello@principlepitch.com) straight away.

## Plans and billing

- **Free** costs nothing and doesn't include AI features.
- **Pro** and **Team** are paid subscriptions, billed in advance through PayPal at the prices shown in our [pricing section](/#pricing). They renew automatically each billing period until you cancel.
- AI-assist allowances reset each calendar month. Add-on packs are available on Pro and Team: email us to add one.
- You can cancel at any time on the **Plan & billing** page in the app. Cancelling stops future renewals. Refunds are covered by our [Refund & Cancellation Policy](/refunds).
- We'll tell you before a price change affects your subscription.

## AI features

The AI coach and AI-assist actions are part of the Pro and Team plans only. AI output can be wrong or incomplete: treat it as a starting point and check it before you rely on it. Principle Pitch, its frameworks and its AI output are not legal, financial or other professional advice.

## Your content

You keep all rights to what you put in your workspaces. You let us store, process and display it only to run the service for you, including sending text you choose to our AI provider when you use an AI feature. We never use your content to train AI models.

## Our content and intellectual property

Principle Pitch, including its name, logo, design, software, guides and text, belongs to us or our licensors. These terms let you use it, but don't transfer any of those rights to you. The frameworks themselves belong to their creators, and the open-source parts keep their own licences: see [Credits & Licences](/credits). If you send us an idea or feedback, we may use it without owing you anything.

If you think something on Principle Pitch infringes your copyright or trademark, email [hello@principlepitch.com](mailto:hello@principlepitch.com) with what it is, where it is, and proof that the rights are yours. We'll look into it, and remove it if it infringes.

## Acceptable use

Don't use Principle Pitch to break the law or infringe anyone's rights; upload malware or try to break, overload or get around the service's security; access other people's accounts or data; copy, scrape or resell the service; or create harmful or illegal content with AI features. We may suspend accounts that do.

## Availability and changes

We work to keep Principle Pitch available and accurate, but we can't promise it will always be uninterrupted or error-free. We may improve, change or remove features over time.

## Ending your account

You can stop using Principle Pitch and cancel at any time, and you can ask us to [delete your account](/privacy). We may suspend or close an account that breaks these terms.

## Liability

Principle Pitch is provided "as is". As far as the law allows, we aren't liable for indirect or consequential losses, and our total liability for any claim is limited to what you paid us in the 12 months before it. Nothing in these terms limits liability that the law doesn't allow us to limit.

## Law and disputes

These terms are governed by the laws of India, and the courts of India have jurisdiction, unless the law where you live gives you the right to bring a claim locally.

## Changes to these terms

We may update these terms. We'll change the date at the top, and we'll tell account holders about significant changes before they take effect.

## Contact

Questions about these terms: [hello@principlepitch.com](mailto:hello@principlepitch.com).
MD,
        ],
        'refunds' => [
            'group' => 'legal',
            'title' => 'Refund & Cancellation Policy',
            'nav'   => 'Refunds & cancellation',
            'desc'  => 'How to cancel a Principle Pitch Pro or Team plan, what happens when you do, and when we refund a payment, including billing mistakes.',
            'body'  => <<<'MD'
**In short:** You can cancel a paid plan at any time, and you keep its features until the end of the period you've paid for. If we charge you by mistake, we refund it in full. Other payments for a period that has already started aren't refunded, unless the law requires it.

## The Free plan

The Free plan costs nothing, so there's nothing to cancel or refund.

## Cancelling Pro or Team

- Cancel at any time on the **Plan & billing** page in [the app](https://app.principlepitch.com/billing): choose **Cancel my subscription**. You don't need to contact us, but you can email us instead if you prefer.
- Cancelling stops the next renewal. You keep Pro or Team features, including AI features, until the end of the billing period you've already paid for.
- You can also cancel the automatic payment in your PayPal account.

## When we refund

We refund the full amount if:

- you were charged twice for the same period,
- you were charged after you cancelled, or
- you were charged the wrong amount.

Ask within 30 days of the charge.

**Your legal rights come first.** If you're a consumer, the law where you live may give you more than this policy does. For example, in the EU and UK you may be able to withdraw from an online purchase within 14 days. Nothing here takes those rights away: email us to use them.

## What isn't refunded

Apart from the cases above, subscription payments aren't refunded for a billing period that has started, including if you cancel part-way through or don't use the service. AI-assist add-on packs aren't refunded once any of their actions have been used.

## How to ask for a refund

Email [hello@principlepitch.com](mailto:hello@principlepitch.com) from your account's email address, with the date and amount of the charge. Approved refunds go back through PayPal to the payment method you used. How long they take to show depends on PayPal and your bank or card provider.

## Automatic renewal

Pro and Team renew automatically, and PayPal charges the payment method you chose, until you cancel. If a payment fails, PayPal may try it again. If it still can't be collected, your account moves to the Free plan.

## Price changes

We'll tell you before a price change affects your subscription, so you can cancel first if you prefer.
MD,
        ],
        'shipping' => [
            'group' => 'legal',
            'title' => 'Shipping & Delivery Policy',
            'nav'   => 'Shipping & delivery',
            'desc'  => 'Principle Pitch is an online software service: nothing is shipped. How and when you get access to the Free, Pro and Team plans after you sign up.',
            'body'  => <<<'MD'
**In short:** Principle Pitch is online software. Nothing is shipped to you, and there are no shipping charges. You get access in your browser as soon as you sign up, or as soon as your payment is confirmed for a paid plan.

## How you get Principle Pitch

- **Free plan:** available as soon as you create an account at [app.principlepitch.com](https://app.principlepitch.com/signup).
- **Pro and Team:** paid features, including AI features, unlock on your account once your payment is confirmed by PayPal.
- **AI-assist add-on packs:** email [hello@principlepitch.com](mailto:hello@principlepitch.com) and we'll add the pack to your account.

## Where it's available

Anywhere with an internet connection and a modern web browser. There's nothing to download or install.

## If something doesn't arrive

If you've paid and your plan's features haven't unlocked, email [hello@principlepitch.com](mailto:hello@principlepitch.com) from your account's email address with the date of the payment, and we'll sort it out. See also our [Refund & Cancellation Policy](/refunds).
MD,
        ],
        'cookies' => [
            'group' => 'legal',
            'title' => 'Cookie Policy',
            'nav'   => 'Cookie policy',
            'desc'  => 'Which cookies and similar storage principlepitch.com uses, why, and how to change your choice. No analytics load until you click Accept.',
            'body'  => <<<'MD'
**In short:** This website sets no analytics cookies until you click **Accept** on the cookie banner. You can change your choice at any time with **Cookie preferences** at the bottom of every page.

## What cookies are

Cookies are small files a website stores in your browser. Similar technologies, such as your browser's local storage, work the same way. This policy covers both.

## What we use on this website

**Always on (needed for the site to work):**

- **pp_consent** (local storage): remembers whether you accepted or rejected analytics, so we don't ask again on every page. Kept for 6 months.

**Only if you click Accept (analytics):**

- **Google Analytics** (cookies such as `_ga` and `_ga_…`, kept for up to 2 years): counts visits and shows which pages and buttons people use, so we can improve the site.
- **Microsoft Clarity** (cookies such as `_clck`, kept for up to 1 year, and `_clsk`, kept for 1 day): shows how visitors scroll and click, through heatmaps and session recordings, so we can find what's confusing.

These tools are run by Google and Microsoft. Microsoft also uses Clarity data for its own purposes, under the [Microsoft Privacy Statement](https://privacy.microsoft.com/privacystatement). We use Google's consent mode, so Google Analytics stays switched off until you accept.

**Site administrators only:** people who sign in to manage this website get a session cookie (`ppsid`) and, if they choose "remember this device", a sign-in cookie (`pp_trust`, 30 days). Visitors never get these.

## The Principle Pitch app

The app at app.principlepitch.com has no analytics or advertising cookies. It uses only what it needs to work:

- **Firebase Authentication** (browser storage, such as `firebaseLocalStorageDb`): keeps you signed in until you sign out.
- **Google and PayPal:** if you sign in with Google or pay with PayPal, those sites use their own cookies on their own pages.

See our [Privacy Policy](/privacy) for how we handle your data.

## Changing your choice

Use **Cookie preferences** at the bottom of any page to accept or reject analytics. You can also delete cookies and site data in your browser settings at any time.

## Contact

This website is run by Principle Pitch, a product of Weekend Launchpad (OPC) Private Limited. Questions: [hello@principlepitch.com](mailto:hello@principlepitch.com).
MD,
        ],
        'accessibility' => [
            'group' => 'legal',
            'title' => 'Accessibility Statement',
            'nav'   => 'Accessibility',
            'desc'  => 'How we make principlepitch.com usable for everyone, the standard we aim for (WCAG 2.2 AA), and how to tell us about a barrier you find.',
            'body'  => <<<'MD'
**In short:** We want everyone to be able to use principlepitch.com. We aim to meet the Web Content Accessibility Guidelines (WCAG) 2.2 at level AA. If something gets in your way, email [hello@principlepitch.com](mailto:hello@principlepitch.com) and we'll work on it.

## What we do

- Every page works with a keyboard, has a visible focus outline and a "Skip to content" link.
- Pages use real headings, landmarks and labels, so screen readers can find their way around.
- Text and buttons are designed to meet WCAG contrast levels.
- If your device is set to reduce motion, the site's animations switch off.
- Text can be zoomed to 200% without losing content.
- We check pages with automated accessibility tests before each release.

## Known limitations

Automated tests can't catch everything. If you find a page or feature that's hard to use, please tell us.

## The Principle Pitch app

This statement covers this website. The app at app.principlepitch.com is a separate product; tell us about any barrier you meet there too.

## Feedback

Email [hello@principlepitch.com](mailto:hello@principlepitch.com) with the page address and what went wrong. If you need information from this site in another format, ask and we'll help.
MD,
        ],
        'credits' => [
            'group' => 'legal',
            'title' => 'Credits & Licences',
            'nav'   => 'Credits & licences',
            'desc'  => 'Font licences, trademark notices and credits for the Principle Pitch website, including the frameworks named on it and the tools it uses.',
            'body'  => <<<'MD'
**In short:** The fonts on this site are open-source and self-hosted. The frameworks we name belong to their creators, and the Principle Pitch name, logo and text are ours.

## Typefaces

- **Inter**, by Rasmus Andersson and the Inter Project Authors, and **IBM Plex Mono**, by IBM. Both are licensed under the [SIL Open Font License 1.1](https://openfontlicense.org). We host the font files on this site; the full licence text is in [/assets/fonts/LICENSES-OFL.txt](/assets/fonts/LICENSES-OFL.txt).

## Open-source software

The Principle Pitch app is built with open-source software, including React, React Router, Express, jose, mysql2 and Tailwind CSS (MIT License), and the Firebase JavaScript SDK and Google's Material Symbols icons (Apache License 2.0). Thank you to everyone who maintains them.

## Icons and images

The icons, illustrations and social image on this website were made for Principle Pitch. No stock photos are used.

## Frameworks and trademarks

SWOT, OKR, Porter's Five Forces, the McKinsey 7S model, the Balanced Scorecard, RICE, the Eisenhower Matrix, the Pyramid Principle and the other frameworks named on this site were created by their authors and are widely taught business methods. Some of their names may be trademarks of their owners. Principle Pitch isn't affiliated with or endorsed by any of them. Google Analytics and Microsoft Clarity are trademarks of Google and Microsoft.

## Principle Pitch

The Principle Pitch name, logo, website text and product are © Weekend Launchpad (OPC) Private Limited. All rights reserved. See our [Terms of Service](/terms).
MD,
        ],
    ];
}

/**
 * A simple page: saved row (items, type 'page') over the launch default.
 * @return array{slug:string,group:string,title:string,nav:string,desc:string,body:string,updated:string,published:bool,saved:bool}|null
 */
function site_page(string $slug): ?array {
    $def = page_defaults()[$slug] ?? null;
    if (!$def) return null;
    $p = ['slug' => $slug, 'group' => $def['group'], 'title' => $def['title'], 'nav' => $def['nav'], 'desc' => $def['desc'], 'body' => $def['body'],
          'updated' => PAGE_DEFAULT_DATE, 'published' => true, 'saved' => false];
    $test = $GLOBALS['PP_TEST_PAGES'][$slug] ?? null;   // test hook: acts as a saved DB row
    if ($test !== null) return array_replace($p, array_filter($test, fn($v) => $v !== ''), ['saved' => true, 'published' => true]);
    try {
        $row = q("SELECT title,summary,body,status,updated_at FROM items WHERE type='page' AND slug=?", [$slug])->fetch();
        if ($row) $p = array_replace($p, array_filter(['title' => trim((string)$row['title']), 'desc' => trim((string)$row['summary']), 'body' => trim((string)$row['body'])], 'strlen'),
            ['updated' => substr((string)$row['updated_at'], 0, 10), 'saved' => true]);
    } catch (Throwable $e) {}
    return $p;
}

/**
 * Essential pages: always published, always in the footer and sitemap. The admin can edit their text but not hide them,
 * and blank saved text falls back to the launch copy. Every site Rabbit ships has this set (see README).
 */
function published_pages(): array {
    return array_values(array_filter(array_map('site_page', array_keys(page_defaults())), fn($p) => $p && $p['published']));
}

/** "2026-12-12" -> "12 December 2026" (unchanged if it doesn't parse). */
function human_date(string $ymd): string {
    $t = DateTimeImmutable::createFromFormat('!Y-m-d', $ymd);
    return $t ? $t->format('j F Y') : $ymd;
}
