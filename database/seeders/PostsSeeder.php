<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostsSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Why we run one database per tenant',
                'slug' => 'one-database-per-tenant',
                'excerpt' => 'Shared tables look simpler on day one. Here is what changes once customer zero asks for their data back.',
                'cover_color' => 'signal',
                'body' => "Shared-schema multi-tenancy is the fastest thing to build and the slowest thing to unwind. Every table needs a tenant_id, every query needs a scope, and one missing WHERE clause away from a very bad support ticket.\n\nDatabase-per-tenant flips the risk profile. Isolation is structural, not a discipline you have to maintain in every query forever. Backups, exports, and \"please delete all our data\" requests become a single operation instead of a surgical extraction. The cost is operational: you now manage N databases instead of one, and connection pooling matters more.\n\nFor most B2B SaaS products, that trade is worth it well before you'd expect. The moment a customer asks about data residency, deletion guarantees, or a private export, isolation stops being an implementation detail and starts being a feature.",
            ],
            [
                'title' => 'Subdomains, custom domains, and the request that has to know',
                'slug' => 'subdomains-custom-domains-request-resolution',
                'excerpt' => 'The hardest part of multi-tenant routing is not the DNS. It is making every layer agree on who the request belongs to.',
                'cover_color' => 'ember',
                'body' => "Wildcard DNS is the easy 20%. The other 80% is making sure the tenant resolved at the edge is the same tenant your ORM thinks it's talking to three layers deeper.\n\nOur approach resolves the tenant once, at the top of the request lifecycle, from the Host header. Everything downstream — the database connection, the cache prefix, the storage path, even the queue — inherits that decision instead of re-deriving it. That single point of resolution is what makes custom domains a config change instead of a rewrite: a customer's own domain and their auto-assigned subdomain resolve through the exact same code path.",
            ],
            [
                'title' => 'Trials that end on time, on purpose',
                'slug' => 'trials-that-end-on-time',
                'excerpt' => 'A trial without an enforced end date is a permanently free plan with extra steps.',
                'cover_color' => 'violet',
                'body' => "It's tempting to let trials run a little long — nobody wants to be the product that locks someone out mid-task. But an unenforced trial boundary quietly becomes your pricing page's biggest liar.\n\nWe treat trial expiry as a first-class state, not an afterthought: a tenant's subscription status is checked on every request to the protected app, and a lapsed trial redirects to billing rather than a 403. The goal isn't to be aggressive about it — it's to make the upgrade moment the obvious next step instead of a surprise.",
            ],
            [
                'title' => 'Logging in with just a company name',
                'slug' => 'logging-in-with-a-company-name',
                'excerpt' => 'Why "acme.jane" plus a password has to end in a redirect, not a session.',
                'cover_color' => 'mint',
                'body' => "Letting someone log in from your main site by typing their company name and username feels like it should be simple: check the password, log them in. The complication is that \"where\" someone is logged in matters — a session cookie set on your marketing domain has no way to reliably follow them to a customer's own custom domain.\n\nThe fix is to treat the main-site login as an identity check, not a session start: verify the credentials against the right tenant, mint a short-lived single-use token, and hand the browser off to the tenant's actual domain to establish the real session there. It adds a redirect. It also means the login works identically whether that tenant is on a subdomain or a domain they bought themselves.",
            ],
        ];

        foreach ($posts as $i => $post) {
            Post::updateOrCreate(
                ['slug' => $post['slug']],
                $post + ['published_at' => now()->subDays(count($posts) - $i)]
            );
        }
    }
}
