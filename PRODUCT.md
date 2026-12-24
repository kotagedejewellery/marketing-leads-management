# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Stack

Laravel 13 with Inertia, Vue, TypeScript, Tailwind CSS, PostgreSQL 16, and Docker Compose.

## Users

- Customer-service (CS) staff who update their branch's leads during daily follow-up.
- Administrators who monitor every lead and reassign work when needed.
- Directors (BOD) who read branch performance as aggregates, without access to customer data.

## Product Purpose

Give CS one fast working screen to maintain lead progress, while giving admins an accurate view of follow-up, conversion, and ownership.

## Positioning

Each lead has one record and an append-only activity history instead of being split across daily spreadsheet tabs and WhatsApp-account columns.

## Operating Context

The initial data source is the existing KGJ monitoring spreadsheet. The working interface is used throughout the day on desktop and mobile; CS update a checklist, notes, and important lead details.

## Capabilities and Constraints

- CS can see and update active leads from their own source branch; admins see all branches.
- BOD accounts open only the BOD dashboard, limited to all or selected branches. Its counts share their definitions with Statistik, and neither the page nor its CSV holds lead details.
- Admins manage archives and permanent deletion. New leads are created through synchronization from connected daily Google Sheets tabs. Existing manually created and file-imported leads remain available.
- The first surface provides lead filtering, lead detail/update, milestone history, and monitoring summaries.
- Import-ready fields preserve the spreadsheet's No, Nama/Nomor, Respond Time, Nama CS, Keterangan, Kebutuhan, Greeting, Waktu Chat, source, campaign, and initial lead definition alongside CS-maintained fields.
- CS-maintained qualification is separate from imported source text: Intent Buying (Tunangan, Lamaran, Nikahan, Anniversary, or Lainnya), usage date, budget, keterangan, and grouped Cold/Warm/Hot milestones.
- Google Sheets synchronization is one-way; source identity matching and review rules protect existing leads.
- Lead milestones are: Cold (Klik saja), Warm (Tanya-Tanya, Sampai Pricelist), and Hot (Datang Offline, Diskusi Online, Closing / Repeat Order).

## Evidence on Hand

- Existing Google Sheet: `Salinan dari 10. KGJ PUSAT - MONITORING ORDER & LEADS HARIAN OKTOBER 2026`.
- Supplied sketches of the desired lead table and detail fields.

## Product Principles

- One lead, one current record, one visible history.
- CS should update a lead in seconds, without navigating a spreadsheet grid.
- Status must communicate the next action, not merely record an outcome.
- Admin monitoring should be readable without asking CS for a manual recap.
