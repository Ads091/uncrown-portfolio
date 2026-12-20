# 👑 Uncrown Portfolio

> No titles. Only the work.

A custom WordPress theme and team portfolio for **Team Uncrown**, built for our **Cloud Computing** course in the **BSIT** program. It presents who we are, how we work and the systems and projects we have made, and it runs live on Hostinger.

🔗 **Live site:** [earthy-tan-giraffe-34.hostingersite.com](https://earthy-tan-giraffe-34.hostingersite.com/)
📁 **Repository:** [github.com/Ads091/uncrown-portfolio](https://github.com/Ads091/uncrown-portfolio)

---

## 📖 Contents

1. [About the Project](#about-the-project)
2. [What's on the Site](#whats-on-the-site)
3. [Our Systems](#our-systems)
4. [Built With](#built-with)
5. [Folder Structure](#folder-structure)
6. [Run It Locally](#run-it-locally)
7. [Editing the Site](#editing-the-site)
8. [Deployment Pipeline](#deployment-pipeline)
9. [Progress](#progress)
10. [The Team](#the-team)

---

## About the Project

Most student portfolios are a list of names and a few screenshots. We wanted ours to feel like a product launch. The site opens with a short intro film and a spotlight hero, then introduces each member, our process and the systems we built. The Work section is a 3D fly-through past a glass card for each project, and every project has its own page with live demo videos.

The theme, **Uncrown Portfolio**, was written from scratch for this project. Its black, gold and silver look comes straight from our logo: the crown, the ring around the "U" and the gold lettering appear throughout the design.

**Goals**

- Build a responsive, accessible portfolio that works on phones and desktops.
- Show each member's role, profile and skill levels.
- Present our systems the way real products are presented: with demos, features and the tools used.
- Let visitors contact the whole team or one member without exposing anyone's email.
- Keep the code in GitHub and deploy it to live hosting automatically.

---

## What's on the Site

| Section | What visitors see |
|---|---|
| **Intro film** | Five short scenes (Start, Discover, Define, Build, Test) in one of three looks: dark with gold line drawings, colour wipes with big type, or a mix. It plays once per visit, has **Pause** and **Skip intro** buttons, and ends with a crown reveal: the logo appears in a gold ring, then flies into its place on the homepage. A **Play intro** button replays it. |
| **Homepage hero** | Our crown logo in the middle with labels around it, the headline "Earn every crown.", live team numbers, the latest project and an "Open for OJT, freelance and collaborations" pill. |
| **Team** | Large cards with photo, role, short bio, career goal and availability, then an **Expertise** spotlight and a **Team skills** chart. |
| **About us** | Who we are, our mission, vision and values, then our four steps (Discover, Define, Build, Test & refine) on a timeline that draws itself as you scroll. |
| **Work** | A 3D fly-through: scrolling flies the camera through gold particles, past a frosted glass card for each project with its demo video, phone app and a big outlined number. Clicking a card opens a details panel. It ends with "Your project could be next." The previous one-by-one layout is still available as a setting. |
| **Project pages** | A landing page per system: the name sliding across as a giant title, browser, tablet and phone mockups with live demos, a section that switches between each app, then key features and tech stack. |
| **Member pages** | An ID-card layout with photo, career goal, availability badges, skill rings, expertise cards and a button to message that person. |
| **Contact** | One form that reaches the whole team or a chosen member, with topics like OJT / Internship, Freelance project and Collaboration. Messages are routed on the server, so no email address appears on the site. |
| **Light and dark mode** | A switch in the menu. Dark is black and gold; light is warm cream with yellow and orange. |

Everything respects the visitor's **reduce motion** setting: they get a calm, still version with no autoplay.

---

## Our Systems

### ⚡ 5C Electrical Business Management System
**Web dashboard · POS tablet app · Delivery phone app**
One system for 5C Electrical. Owners track sales goals, trends, profit and stock on the web dashboard; cashiers ring up sales on the POS tablet; drivers follow routes and capture proof of delivery on their phones. All three share the same sales and stock data.

### 🗳️ eVote Campus Election System
**Admin web console · Voter mobile app**
The election committee manages candidates, watches turnout and live results, and finalizes the election from the console. Students sign in on their phones, vote once per position and receive a locked ballot receipt.

### 🏘️ Barangay Bagocboc Management System (BBMS)
**Web system · Mobile app**
A structured, three-tier digital platform designed to modernize, unify, and secure local governance, administrative workflows, and community health services within the barangay. The mobile app provides portability and smoothened accessibility for conducting household surveys, verifying resident profiles, and submitting certificate requests.

### 🌊 LUMOS: Coastal Salinity and Larval Habitat Monitor
**ESP32 sensor node · Web dashboard**
An ESP32 device reads salinity (TDS/EC), water temperature (DS18B20) and pH along the coast and sends the readings to a web dashboard.

### 🎬 Wonders of Opol
**Infomercial film**
A short film about Opol, Misamis Oriental: its beaches, Seven Seas Waterpark & Resort, Kassandra's Hills Nature Park, the Old Ruined Church and more, with the history behind each place and where to find it.

---

## Built With

**Site:** WordPress · PHP · HTML5 · CSS3 · JavaScript · Canvas API · HTML5 video
**Fonts:** Instrument Sans and Outfit (Google Fonts)
**Workflow:** Git · GitHub · GitHub Actions · LocalWP
**Hosting:** Hostinger

The animations are written in plain JavaScript with no external animation libraries, so nothing extra loads from other sites.

---

## Folder Structure

```
uncrown-portfolio/
├── .github/
│   └── workflows/
│       └── deploy-hostinger.yml     # Checks PHP, then uploads the theme to Hostinger
├── .gitignore                       # Tracks only our theme and original media
├── README.md
└── app/
    └── public/
        └── wp-content/
            ├── themes/
            │   └── uncrown-portfolio/
            │       ├── style.css                 # All styling and the theme's details
            │       ├── functions.php             # Content types, settings, contact form, skills, projects
            │       ├── header.php / footer.php   # Navigation, social buttons, logo
            │       ├── front-page.php            # The homepage, section by section
            │       ├── single-ctp_member.php     # A member's profile page
            │       ├── single-ctp_project.php    # A system's landing page
            │       ├── archive-ctp_project.php   # All systems, with filters
            │       ├── page-contact.php          # The contact form page
            │       ├── page.php / index.php / 404.php
            │       ├── readme.txt                # Install notes for WordPress
            │       ├── teamprofile/              # One file per member: role, bio, description, skills
            │       ├── template-parts/           # Intro film, hero, work fly-through, skills chart, expertise, project chapters, device frames
            │       └── assets/
            │           ├── js/                   # main.js (motion, intro player), flythrough.js (Work section), scenes.js, admin-media.js
            │           ├── css/                  # Dashboard styling
            │           └── images/               # Logo, emblem, intro still
            └── uploads/
                └── 2026/11/                      # Member photos, demo videos, posters, screenshots
```

The `app/public` path mirrors a LocalWP site, so the repository can be cloned straight into one.

Members and projects live in the **WordPress database**. A copy of each member's details (role, bio, description, skills and skill levels, without emails) is kept in `teamprofile/`; download or reload it from **Team Members → Team Profiles**. Photos and videos are in `uploads/`.

---

## Run It Locally

1. Install [LocalWP](https://localwp.com/) and create a new WordPress site.
2. Clone this repository into the site's folder, or copy `app/public/wp-content/themes/uncrown-portfolio` into the site's `themes` folder:
   ```bash
   git clone https://github.com/Ads091/uncrown-portfolio.git
   ```
3. In WP Admin, go to **Appearance → Themes** and activate **Uncrown Portfolio**.
4. Go to **Settings → Permalinks** and click **Save Changes** once so project pages open.
5. Add members, projects and settings (see below).

---

## Editing the Site

No code is needed for day-to-day changes. Everything is in the WordPress dashboard:

- **Appearance → Customize → Uncrown Homepage:** team name, headlines, hero labels, intro style and timing, Work section style, About us text, mission, vision, values, team email
- **Appearance → Customize → Uncrown Social Links:** Facebook, Instagram, X, GitHub
- **Team Members:** photo, role, bio, expertise cards, skill levels (`Java: 80`, one per line), career goal ("Aiming for"), availability ("Open to"), private email
- **Team Members → Team Profiles:** download members as files for GitHub, or load the files back into the site
- **Projects:** short name, description, demo videos (web, tablet, phone, film), key features, tech stack
- **Media:** images and videos

---

## Deployment Pipeline

```
Push to main  →  GitHub Actions checks the PHP  →  uploads the theme to Hostinger over FTP  →  live site updated
```

The workflow runs whenever theme files change on `main`, or by hand from the **Actions** tab. It reads the FTP login from repository secrets, so no password is stored in the code:

`FTP_SERVER` · `FTP_USERNAME` · `FTP_PASSWORD` · `FTP_THEME_DIR` (`public_html/wp-content/themes/uncrown-portfolio/`)

---

## Progress

**Done**
- [x] Logo and visual identity
- [x] Custom theme with the scroll intro, team, process, work and contact sections
- [x] Member profiles and the Team skills chart
- [x] Project landing pages with demo videos for 5C, eVote and BBMS
- [x] Spotlight hero, intro film in three styles with pause and crown reveal
- [x] 3D fly-through Work section
- [x] Light mode
- [x] Career goals and availability for each member
- [x] Private contact form with member routing
- [x] Responsive layout tested on desktop and mobile
- [x] Member photos, bios, skill levels and the three projects published
- [x] GitHub repository and Hostinger deployment workflow
- [x] Social media links (Facebook, Instagram, X, GitHub)

**Still to do**
- [ ] Final deployment to the hosting platform
- [ ] Final testing across browsers
- [ ] Team inbox and each member's contact email

---

## The Team

| | Name | Role |
|---|---|---|
| 👑 | **Christopher Rhey Namoc** | Project Manager |
| 🧭 | **Laurence Dumaog** | System Analyst |
| 💻 | **Goven Gil Sumaria** | Programmer |
| ✍️ | **Jonalyn Ihong** | Technical Writer |

---

<p align="center"><b>Team Uncrown</b> · BSIT · Cloud Computing · 2026</p>
