<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

/**
 * Starting text for the four footer pages. They are saved as drafts: fill in the
 * [bracketed] parts in the admin panel, check the text, then publish.
 * Existing pages are never overwritten.
 */
class PageSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->pages() as $slug => [$title, $body]) {
            Article::firstOrCreate(
                ['slug' => $slug],
                ['type' => Article::PAGE, 'title' => ['en' => $title], 'body' => ['en' => $body]],
            );
        }
    }

    private function pages(): array
    {
        return [
            'about' => ['About Us', <<<'MD'
TechBizGuide publishes practical news, tutorials and guides about technology, business and finance, and runs a marketplace for digital resources such as templates, eBooks and source code.

## Who runs this site

TechBizGuide is run by [organisation or owner name], based in [city, country].

## What you will find here

- News on technology and business
- Step-by-step tutorials and longer guides
- Digital products from approved sellers

## Contact

See our [contact page](/en/contact).
MD],
            'contact' => ['Contact', <<<'MD'
We are glad to hear from readers, buyers and sellers.

- **Email:** [your contact email]
- **Phone:** [your phone number]
- **Address:** [your address]

To report a mistake in an article, send us the page address and what is wrong. To report a problem with a product, include the product page address.
MD],
            'privacy-policy' => ['Privacy Policy', <<<'MD'
Last updated: [date]

This policy explains what information [organisation or owner name] collects on this site and why.

## Information you give us

- **Account:** your name, email address and password. Passwords are stored only in hashed form.
- **Sellers:** shop name, description, phone number and payout account details. Payout details are used to pay you.
- **Messages:** anything you send us.

## Information collected automatically

Our servers record technical data such as your IP address, browser type and the pages requested, to keep the site secure and working.

## Cookies

We use a cookie to keep you signed in and another to remember your language.

## Advertising

This section applies when ads are shown on the site.

- Third party vendors, including Google, use cookies to serve ads based on your earlier visits to this website or other websites.
- Third parties may place and read cookies on your browser, or use web beacons or IP addresses to collect information, as a result of ads served here.
- You can turn off personalised advertising in [Google Ads Settings](https://adssettings.google.com), or opt out of some other vendors at [aboutads.info](https://www.aboutads.info).
- [How Google uses information from sites that use its services](https://policies.google.com/technologies/partner-sites).

## Sharing

We do not sell your personal information. We share it only with services needed to run the site, such as hosting and payment providers, or when the law requires it.

## Your choices

You can ask us to see, correct or delete your personal information by writing to [your contact email].

## Changes

We update the date above when this policy changes.
MD],
            'editorial-policy' => ['Editorial Policy', <<<'MD'
## What we publish

News, tutorials and guides about technology, business and finance.

## Accuracy

Writers check facts against reliable sources and link to them. An editor reviews each article before it is published.

## Corrections

When we find a mistake we fix it and, if it changes the meaning, say so in the article. Report mistakes through our [contact page](/en/contact).

## Independence

Sponsored or paid content is clearly labelled. Advertisers do not decide what we write.

## AI tools

[Say whether and how you use AI tools when preparing articles.]

## Advice

Finance and business articles are general information, not professional advice for your own situation.
MD],
        ];
    }
}
