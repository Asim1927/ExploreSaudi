# Explore Saudi — Project Plan

**SENG 362 · Web Engineering · CLO 3.1 (V1)**  
**Domain:** Tourism · **Application:** Local Tour Listing and Booking · **Due:** Week 10

## Objective and requirements

Build a responsive English-language website for discovering and booking local tours in Saudi Arabia. The existing homepage introduces AlUla, Riyadh, and Jeddah.

| Role or area | Requirements |
| --- | --- |
| Visitor | Browse tour listings and details, register, and sign in. |
| Customer | Book a tour, view and cancel their own bookings, and sign out. |
| Administrator | Create, read, update, and delete tours. Tours are the main CRUD resource. |
| Quality and security | Support mobile layouts. Use JavaScript for immediate form feedback and PHP for server-side validation. Hash passwords, use prepared SQL statements, and enforce admin access and booking ownership on the server. |

## Three-tier architecture

```text
[Presentation: browser, HTML, CSS, JavaScript]
                      ⇅ HTTP
[Application: PHP, authentication, booking, tour management]
                      ⇅ PDO prepared statements
[Data: MySQL, users, tours, bookings]
```

The browser displays the interface and submits requests. PHP validates inputs, checks permissions, and applies booking rules. MySQL stores records and enforces relationships. Centralizing rules in PHP keeps them consistent across pages and lets the interface evolve independently of database queries. All three tiers can run locally using XAMPP.

## Task allocation and schedule

The student is the provisional owner of all work below. Individual work is subject to instructor approval. Team assignments, meeting records, peer ratings, and pull request reviews will reflect actual participation and the instructor's guidance.

| Target | Work and evidence |
| --- | --- |
| By Week 6 | Finalize the plan and architecture, draft Figma wireframes, and set up Git feature branches. |
| Weeks 7–8 | Refine the responsive frontend, build MySQL and PHP login, then implement listings, bookings, and admin CRUD. |
| Week 9 | Validate HTML, CSS, and JavaScript. Record at least eight test cases with actual results. Run a Lighthouse baseline, implement at least two improvements, and rerun the audit under comparable conditions. |
| Week 10 | Submit the GitHub link, README with setup instructions and database script, and one PDF with the plan, wireframes, test report, and Lighthouse results. Prepare the 10-minute demo, contribution table, and any applicable meeting log and peer-rating form. Document genuine PR reviews where arranged. |
