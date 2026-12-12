<?php
declare(strict_types=1);
/**
 * Simple pages (Privacy Policy, Terms) edited in Admin → Legal pages and stored in `items` (type 'page').
 * The copy below is the launch default: it renders until the owner saves an edit. It is a plain-language draft
 * for legal review, not legal advice. Keep the privacy wording in line with the "Is my data private?" FAQ.
 */
const PAGE_DEFAULT_DATE = '2026-12-12';   // keep the company details in step with COMPANY_DEFAULTS (core.php)

function page_defaults(): array {
    return [
        'privacy' => [
            'title' => 'Privacy Policy',
            'nav'   => 'Privacy Policy',
            'desc'  => 'How Principle Pitch handles your data: what we collect, why, who processes it and your choices. Your workspaces are never used to train AI models.',
            'body'  => <<<'MD'
**In short:** Your workspaces are yours. We never use your data to train AI models. When you use an AI feature, the text you choose is sent to our AI provider to generate the reply, and it isn't used to train their models either.

## Who we are

Principle Pitch ("we", "us") runs this website, principlepitch.com, and the Principle Pitch app at app.principlepitch.com, and is responsible for your personal data. Principle Pitch is a product of Weekend Launchpad (OPC) Private Limited, the company registered in India (CIN U72200TN2021OPC145130) under which it operates. For any question about this policy or your data, contact Principle Pitch at [hello@principlepitch.com](mailto:hello@principlepitch.com).

## What we collect

- **Account details:** your email address, your name if you give it, and the details needed to sign you in.
- **Your workspaces:** what you enter into frameworks, so we can save it and show it back to you.
- **Billing details for paid plans:** handled by our payment processor. We never see or store your full card number.
- **Messages you send us,** for example by email.
- **Technical logs:** such as IP address, browser type and the pages requested, which keep the service secure and working.
- **Website analytics,** only if you accept them (see Cookies below).

## How we use it

- To run the service: sign you in, save your workspaces, and compute scores and recommendations from what you enter.
- To run the AI features you choose to use on a paid plan.
- To bill paid plans, answer your questions and send essential service messages.
- To keep the service secure and fix problems.
- To understand how this website is used overall, if you allow analytics.

We don't sell your personal data, and we don't use your workspaces for advertising.

## AI features

The AI coach and AI-assist actions are available on Pro and Team plans only. When you use one, the text you choose is sent to our AI provider to generate the reply. It is used only for that, and it isn't used to train their models. We never use your workspaces to train AI models. Anything AI-generated is labelled as a starting point for you to edit.

## Who processes your data for us

We use a small number of service providers to run Principle Pitch: hosting and database services that store your account and workspaces (this website is hosted by Hostinger), our AI provider for AI features on paid plans, a payment processor for paid plans and, only if you accept analytics, Google Analytics and Microsoft Clarity on this website. They may use your data only to provide their service to us.

## Cookies

This website loads no analytics until you click **Accept** on the cookie banner. If you accept, Google Analytics and Microsoft Clarity measure how the site is used so we can improve it. Your choice is stored in your browser for 6 months. You can change it at any time with **Cookie preferences** at the bottom of every page.

## How long we keep data

We keep your account and workspaces while your account is open. If you ask us to delete your account, we delete it and your workspaces, except for records we must keep by law, such as invoices.

## Your rights

Depending on where you live (for example under India's Digital Personal Data Protection Act, 2023, the GDPR in the EU and UK, or California's CCPA), you can ask to access, correct, export or delete your personal data, or object to how we use it. Email [hello@principlepitch.com](mailto:hello@principlepitch.com). You can also complain to your local data protection authority.

## Children

Principle Pitch isn't meant for children under 16, and we don't knowingly collect their data.

## Security

We use encrypted connections (HTTPS) and limit access to your data to what's needed to run the service. No system is perfectly secure, so please use a strong, unique password.

## Changes to this policy

If we change this policy, we'll update the date at the top. For significant changes, we'll also tell account holders by email or in the app.
MD,
        ],
        'terms' => [
            'title' => 'Terms of Service',
            'nav'   => 'Terms of Service',
            'desc'  => 'The terms for using Principle Pitch: your account, plans and billing, AI features on paid plans, your content, acceptable use and liability.',
            'body'  => <<<'MD'
**In short:** You own what you create. Use the service lawfully and fairly. Paid plans renew each billing period until you cancel. AI features come with Pro and Team only, and their output is a starting point, not professional advice.

## Agreement

These terms are between you and Principle Pitch ("we", "us"), which runs principlepitch.com and app.principlepitch.com. Principle Pitch is a product of Weekend Launchpad (OPC) Private Limited, the company registered in India (CIN U72200TN2021OPC145130) under which it operates. By creating an account or using Principle Pitch, you agree to these terms and to our [Privacy Policy](/privacy). If you use Principle Pitch for an organisation, you confirm you may accept these terms on its behalf.

## Your account

Keep your sign-in details safe and give accurate information. You're responsible for what happens in your account. If you think someone else has access, email [hello@principlepitch.com](mailto:hello@principlepitch.com) straight away.

## Plans and billing

- **Free** costs nothing and doesn't include AI features.
- **Pro** and **Team** are paid subscriptions, billed in advance for each billing period at the prices shown in our [pricing section](/#pricing).
- AI-assist allowances reset each billing cycle. Add-on packs are available on Pro and Team.
- You can cancel at any time from your account settings. Cancelling stops future renewals.
- We'll tell you before a price change affects your subscription.

## AI features

The AI coach and AI-assist actions are part of the Pro and Team plans only. AI output can be wrong or incomplete: treat it as a starting point and check it before you rely on it. Principle Pitch, its frameworks and its AI output are not legal, financial or other professional advice.

## Your content

You keep all rights to what you put in your workspaces. You let us store, process and display it only to run the service for you, including sending text you choose to our AI provider when you use an AI feature. We never use your content to train AI models.

## Acceptable use

Don't use Principle Pitch to break the law or infringe anyone's rights; upload malware or try to break, overload or get around the service's security; access other people's accounts or data; copy, scrape or resell the service; or create harmful or illegal content with AI features. We may suspend accounts that do.

## Availability and changes

We work to keep Principle Pitch available and accurate, but we can't promise it will always be uninterrupted or error-free. We may improve, change or remove features over time.

## Ending your account

You can stop using Principle Pitch and cancel at any time. We may suspend or close an account that breaks these terms.

## Liability

Principle Pitch is provided "as is". As far as the law allows, we aren't liable for indirect or consequential losses, and our total liability for any claim is limited to what you paid us in the 12 months before it. Nothing in these terms limits liability that the law doesn't allow us to limit.

## Governing law

These terms are governed by the laws of India.

## Changes to these terms

We may update these terms. We'll change the date at the top, and we'll tell account holders about significant changes before they take effect.

## Contact

Questions about these terms: [hello@principlepitch.com](mailto:hello@principlepitch.com).
MD,
        ],
        'cookies' => [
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

These tools are run by Google and Microsoft, who process the data on our behalf. We use Google's consent mode, so Google Analytics stays switched off until you accept.

**Site administrators only:** people who sign in to manage this website get a session cookie (`ppsid`) and, if they choose "remember this device", a sign-in cookie (`pp_trust`, 30 days). Visitors never get these.

## The Principle Pitch app

The app at app.principlepitch.com uses the cookies and storage it needs to sign you in and keep your session. See our [Privacy Policy](/privacy) for how we handle your data.

## Changing your choice

Use **Cookie preferences** at the bottom of any page to accept or reject analytics. You can also delete cookies and site data in your browser settings at any time.

## Contact

This website is run by Principle Pitch, a product of Weekend Launchpad (OPC) Private Limited. Questions: [hello@principlepitch.com](mailto:hello@principlepitch.com).
MD,
        ],
        'accessibility' => [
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
    ];
}

/**
 * A simple page: saved row (items, type 'page') over the launch default.
 * @return array{slug:string,title:string,nav:string,desc:string,body:string,updated:string,published:bool,saved:bool}|null
 */
function site_page(string $slug): ?array {
    $def = page_defaults()[$slug] ?? null;
    if (!$def) return null;
    $p = ['slug' => $slug, 'title' => $def['title'], 'nav' => $def['nav'], 'desc' => $def['desc'], 'body' => $def['body'],
          'updated' => PAGE_DEFAULT_DATE, 'published' => true, 'saved' => false];
    $test = $GLOBALS['PP_TEST_PAGES'][$slug] ?? null;   // test hook: acts as a saved DB row
    if ($test !== null) return array_replace($p, $test, ['saved' => true]);
    try {
        $row = q("SELECT title,summary,body,status,updated_at FROM items WHERE type='page' AND slug=?", [$slug])->fetch();
        if ($row) $p = array_replace($p, ['title' => $row['title'], 'desc' => (string)$row['summary'], 'body' => (string)$row['body'],
            'updated' => substr((string)$row['updated_at'], 0, 10), 'published' => $row['status'] === 'published', 'saved' => true]);
    } catch (Throwable $e) {}
    return $p;
}

/** Published simple pages, in footer order. */
function published_pages(): array {
    return array_values(array_filter(array_map('site_page', array_keys(page_defaults())), fn($p) => $p && $p['published']));
}

/** "2026-12-12" -> "12 December 2026" (unchanged if it doesn't parse). */
function human_date(string $ymd): string {
    $t = DateTimeImmutable::createFromFormat('!Y-m-d', $ymd);
    return $t ? $t->format('j F Y') : $ymd;
}
