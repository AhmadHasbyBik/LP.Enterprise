# Admin guide: Rangka website

For marketing, content editors and sales. No technical knowledge needed.
This guide describes the English edition (`SITE_EDITION=intl`). The Indonesian edition is covered in `PANDUAN-ADMIN.md`.

**Admin address:** `https://your-domain.com/admin`

## 1. Signing in

1. Open the admin address and enter your email and password.
2. **In your first week:** click your initials (top right) → **Profile** → turn on **two-factor authentication**. Scan the QR code with an authenticator app and keep the **recovery codes** somewhere safe.
3. Lost your password or phone? Ask a Super admin. They can reset passwords, reset MFA and deactivate accounts under **Settings → Users**.

| Role | Access |
|---|---|
| **Super admin** | Everything, including users, roles, site settings, activity log and system tools |
| **Editor** | All content, media, careers and site settings. **Cannot** see leads |
| **Sales** | Dashboard and **CRM** only |

## 2. Dashboard

- **Figures:** leads this week, waiting for first contact, pipeline value, published articles, open positions, new applicants.
- **Charts:** leads per week (received vs. won), lead sources and leads by service.
- **Latest leads** and a **site content** overview.

## 3. Leads (CRM)

Every submission of the **Contact** form becomes a lead with the status **New**. A notification goes to the address in **Settings → Site settings → Contact & offices → Lead notification email**.

### Lead board
**CRM → Lead board** has five columns: **New → Contacted → Negotiation → Won → Lost**.

- Drag a card to another column to change its status. On a phone, use the **Move** menu on the card.
- Filter by service, or click **Only mine**.
- Each column shows the number of leads and their total estimated value.

### Lead details
Click a name to see contact details, needs, budget, source, landing page and campaign (UTM).

- **Change status**, **Assign** and **Email** are at the top of the page.
- **Notes & activity → Add note:** log every call, email or meeting.
- **Change history** records who changed the status, owner or value, and when.

### Export
**CRM → Leads → Export**, or tick rows and choose **Export selected**. The download link appears under the bell icon after about a minute.

> Contact new leads within one business day, as the site promises. Move dead leads to **Lost** with a note instead of deleting them.

## 4. Content

Content has two language tabs. **English comes first and is required. Indonesian is optional**: if it is empty, the `/id` pages show the English text.

### Publishing
- **Draft:** saved, not visible on the site.
- **Published** with an empty or past date: visible now.
- **Published** with a future date: goes live automatically at that time.

Times use the site's business time zone. **Preview on site** opens the page, drafts included, through a private link that works for 30 minutes.

### URL slugs
Slugs are created from the title. Do not change the slug of a page that has been live for a while: old links and search rankings may be lost.

### Order
In lists such as **Services**, **Case studies**, **Team** and **FAQs**, click the reorder icon above the table, drag the rows, then finish.

### Content menus

| Menu | What it holds |
|---|---|
| **Pages** | Text of the fixed pages. The **Content blocks** tab holds every section: hero, figures, steps and so on |
| **Services** | Service pages: problem, approach, steps, deliverables, industries, FAQs |
| **Case studies** | Client stories with measured results. Get the client's permission first |
| **Articles**, **Article categories** | The Insights section. The table of contents is built from your subheadings |
| **Team members** | Profiles. Portrait photos in 4:5 look best |
| **Clients & partners** | Logos, certifications and awards. Without a logo the name is shown as text |
| **Testimonials** | Client quotes with name, job title and company |
| **FAQs** | General questions, or questions for one service |

### Images
- JPG, PNG, WebP or AVIF, up to 6 MB. Smaller WebP versions are created for you.
- **Alt text is required** in English. Describe what the image shows, e.g. *"Rangka site manager checking steel columns on a warehouse project in Katy"*.
- **Media → Media library** lists every file and where it is used.

### SEO
Each item has an SEO title (up to 60 characters), a description (up to 160) and a sharing image, with a live Google and social preview. Leave them blank to use the item's own title and summary.

## 5. Careers

- **Careers → Job openings:** create and publish positions, with an optional closing date.
- **Careers → Applications:** read applications, download CVs, change the status, add notes and ratings. CVs are never public.

## 6. Site settings

**Settings → Site settings.** Changes go live as soon as you save.

| Tab | What it holds |
|---|---|
| **General** | Company name, brand name, tagline, short description |
| **Contact & offices** | Phone, email, business hours, offices, and an optional WhatsApp number |
| **Social media** | Profile links. Blank ones are hidden |
| **SEO & analytics** | Default sharing image, Search Console, GA4, Meta Pixel, cookie banner |
| **Appearance** | Preloader, cursor, smooth scrolling, hero video |

**WhatsApp is off by default.** While the number is blank, no WhatsApp button or link appears on the site or in the CRM, and the contact form is the main way to reach you. To turn it on, enter the number with its country code and digits only, e.g. `14045550126`.

## 7. System (Super admin)

- **Activity log:** who changed what and when, with values before and after.
- **System tools:** rebuild the sitemap, clear the cache, back up and download the database. The sitemap and backup also run every night. A red dot means something needs attention.

## 8. Common questions

**My change does not show up.** Check that the status is **Published** and the date is not in the future, then reload with Ctrl/Cmd + Shift + R. If it still does not show, ask a Super admin to click **Clear cache**.

**An image looks blurry or old.** Its WebP versions are still being created. Wait a minute or two.

**Lead emails do not arrive.** The lead is still saved in the CRM. Check your spam folder, then tell your IT team.

**I deleted something by mistake.** Tell a Super admin right away. Data can be restored from the daily backup.
