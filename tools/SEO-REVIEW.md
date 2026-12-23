# Apple Dental Specialities · 23 December 2026

Local implementation based on the supplied 92-page guide. The starting revision was `fb3c94554db5aa41b0322f310b0bf6d84cbf2436`. Changes are in the working tree. No remote release, database migration, listing change or Cloudflare change was made.

[Route results](seo-results.tsv) lists each template, record key, preferred URL, local address and result. The baseline columns come from the guide. The HTTP and rendering results come from local Apache. The reviewed content file for this test is `includes/pages.json` with SHA-256 `aba7e6a5a998c72bdaef084c95f69b29667a47a2450fb52da73f85075f0d87dd`.

## Implementation

| Guide | Files and outcome |
| --- | --- |
| F1 | The host rule below is prepared for the edge operator. Apache only redirects paths for GET and HEAD. |
| F2 | `.htaccess`, `not-found.php`, `tools/sitemap.php`, `sitemap.xml`. All 63 original paths retained. No mass lastmod date. Existing robots directives retained. |
| F3–F5 | `header.php`, `includes/site.php`, `includes/seo-head.php`. One head, page-specific metadata, canonical and graph. One Dentist on home. WebPage, Service for the 14 guide entries marked service, BlogPosting for each article. Head and neck assessment and EHS are informational. |
| F6 | The 16 existing route files load `includes/treatment.php` and `includes/content.php`. The directory and menus use the same data. Retained the illustrations for the 15 treatment topics. The EHS promotion was removed. |
| F7, F16 | `includes/articles.php`, `includes/pages.json`, `fullblog.php`, `js/article.js`. The 37 versioned records supply the revised English and Telugu copy. The five short Telugu versions are labelled. The byline for B22 and publication dates come from the public article and directory. No new review dates or clinical credentials were assumed. |
| F8, ALT | Restored the missing third homepage photo and 30 original covers from the public clinic site. Cover descriptions match filenames. Original videos are used when the CMS refers to an available local file. The seven live videos were absent from this checkout and were not validated. |
| F9 | `includes/site.php`, `header.php`, `footer.php`, `Contact.php`. Confirmed hours are reflected in the interface, structured data and backend. Phone ownership remains open. |
| F10–F11 | `appointment.php`, `Contact.php`, `js/forms.js`, `includes/forms.php`, `includes/slots.php`, `get_slots.php`, `save_appointment.php`, `contactform.php`, `add_holiday.php`. Session tokens, validation, no-store responses, stale response checks, holiday filtering, a database lock and transaction for capacity and repeat checks. The database is the acceptance record. SMTP delivery errors after acceptance must be monitored separately. |
| F12 | `Home.php`, `css/style.css`, local Bootstrap 5.3.3, jQuery 3.7.1, Owl and Swiper 11.2.10. Three responsive slides, six WebP files totalling 190,590 bytes, original PNG fallbacks, labelled controls and no autoplay. These are file sizes. Field performance was not measured. |
| F13–F14 | `includes/navigation.php`, `footer.php`, `Home.php`, `blogs.php`, `includes/articles.php`. Preferred paths for both menu sizes, service cards, articles and known in-body aliases. The four old-domain links inside policy clauses remain for owner review. |
| F15 | The graph uses visible facts and actual publication dates. The article reference links use the guide’s R1–R2 sources. The three conversion events in `js/site.js` require the existing site integration to set `window.analyticsConsent === true`. The test used a local event collector. |
| K1–K3, S and B cards | 10 core pages, 16 treatment and scheme pages, 37 articles, the 121 supplied questions and 12 additional adapted questions. The K3 destination groups cover all 37 articles beyond the directory. |

## How content is loaded

The database export in the repository predates the live slug set. The versioned copy is keyed by preferred path. Article paths are resolved from the CMS slug or numeric ID, never from the B number. The 37 mapped articles use the versioned text in place of the older rich text, including selected retained sections and rewritten questions. Update this file when editing these versions. Unmapped CMS posts continue to use CMS text. No published records, votes or uploads were overwritten.

For a loopback preview without MySQL the versioned articles remain readable. Real availability, reservations and reactions require the application database. The test used a separate MariaDB instance with synthetic records and a loopback SMTP inbox. Production should use its actual published CMS keys, InnoDB appointments and holidays, and the configured mail service. Do not copy the temporary test database or set the test-only `CLINIC_DB_PORT` and `CLINIC_TEST_SMTP_PORT` overrides on production.

## Test evidence

- All 63 routes passed at both `http://127.0.0.1:18763` and `http://localhost/appledetnalspecialities_oldcode`. The isolated test server is stopped after testing.
- Each returned a direct 200, one title, description, charset, viewport, canonical and H1. Local JSON-LD parsing, node type, ID, provider, URL and date checks passed. Five missing or invalid URL cases returned 404. Fourteen aliases passed both with and without tracking parameters. No missing alt attributes, duplicated element IDs or noncanonical local navigation were found.
- Headless Chrome verified 296 language and viewport combinations across 37 posts at 320, 390, 768 and 1440 px. Tested both menus, carousel controls, homepage tabs, language buttons, voting, search and topic filtering. External browser requests were blocked, including Google Maps and analytics.
- Verified a slow older date response, clearing a date, closed days, full capacity and server errors. Tuesday gave five hourly intervals, other days eleven. The morning closure left six slots and afternoon closure five. Invalid dates, times, stale tokens and duplicates were rejected.
- One synthetic appointment created one row, one clinic notification and one patient receipt. Seven simultaneous submissions competed for two remaining places. Two were accepted and five returned 409. The synthetic contact enquiry arrived once. The browser also verified both form results and all three event names without personal fields. No external email was sent.
- PHP syntax checks passed on 69 files across the root, includes, database connection and tool directories. Node syntax and Git whitespace checks passed.
- [Mobile homepage](qa/home390.png), [Telugu summary](qa/B25te390.png), [article on a small screen](qa/B46te320.png), [desktop treatment](qa/rootcanal1440.png).

Run `php tools/check-pages.php http://localhost/appledetnalspecialities_oldcode` from the project root to repeat the read-only checks. Run `php tools/sitemap.php` after an approved inventory change. The optional browser test is `node tools/check-ui.cjs http://localhost/appledetnalspecialities_oldcode` with playwright-core available and Chrome installed. Set `CHROME_PATH` if needed.

## Decisions before release

1. Confirm the telephone and WhatsApp owner separately. The header and footer keep 9494193344. Contact retains 9293056083. The existing WhatsApp destination uses 919494193344. Set `CLINIC_PHONE` to the verified primary number including +91 and `CLINIC_WHATSAPP` to international digits only. Phone is absent from the graph until confirmed. Reconcile the two existing public email addresses, the entrance pin and the registered clinician spellings and roles.
2. Have authorised clinicians review the English and Telugu copy, injury guidance, treatment scope, article media, any retained quotations and author attribution. Record the reviewer, exact version and actual approval date. Confirm EHS requirements with the administrator. Prior testimonials, unverified counters, guarantees and promotional scheme claims have been left out of the new homepage.
3. Confirm consent and de-identification for all pictured people and cases. Gallery files are retained. Outside loopback preview only indices in `APPROVED_GALLERY_IMAGES` are displayed, as a comma-separated list. The legal navigation summaries are previewed separately from existing clauses. Set `POLICY_NAV_APPROVED=1` only after owner review. Verify the other domain references, actual cookies and data handling.
4. Check the production CMS status fields and media associations on a staging snapshot before switching. Review the forms with the actual mail configuration and verify both delivery and failure handling. Exclude forms and availability from any shared cache.
5. The profile owner should compare the Google Business Profile and Practo entries, website, appointment link, location pin, contact routes, hours and special closures. Check Search Console sitemap discovery, internal and referring links, consent configuration, structured-data validators and mobile field metrics after approval. Live delivery, indexing, rankings and external validator results remain unverified.

## Edge handoff and rollback

Use one host rule at the TLS terminator after confirming both DNS entries, proxy status, TLS certificates and any existing matching rule. Export the existing configuration. On Cloudflare, use the filter below with query preservation enabled and the dynamic target shown. Test with 302 on staging. Use 301 only after verifying the destination and query. Do not add a second host rule in Apache.

```text
(http.host in {"appledentalspecialities.in" "www.appledentalspecialities.in"}
 and (not ssl or http.host eq "www.appledentalspecialities.in")
 and http.request.method in {"GET" "HEAD"})

concat("https://appledentalspecialities.in", http.request.uri.path)
```

Keep a backup of deployed templates, routing and CMS records before release. If paths, clinic facts or booking fail, restore the previous application release and sitemap as a unit. Restore the prior edge rule separately if changed. Preserve new patient requests. No CMS rollback is needed for this local change set.
