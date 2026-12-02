# Kishola Developer Hub — PHP + JavaScript ya Kawaida + Bootstrap + MySQL

Mfumo halisi, rahisi, bila framework yoyote ya frontend (hakuna Angular/React,
hakuna `npm install`, hakuna build step). Kila kitu kinafanya kazi kwa
kufungua faili kwenye server ya PHP moja kwa moja.

## Teknolojia
- **Backend:** PHP (procedural, PDO tu — hakuna class za ziada zisizo za lazima)
- **Frontend:** JavaScript ya kawaida (`fetch`, hakuna framework) + Bootstrap 5 (kupitia CDN)
- **Database:** MySQL

## Muundo wa mradi (folders 6 tu)
```
kishola/
├── database/schema.sql      ← agiza hii kwanza
├── api/                     ← PHP API, flat (hakuna sub-folders za controllers/helpers)
│   ├── config.php           ← DB_* + function db() (PDO) + CORS
│   ├── functions.php        ← helpers zote MOJA TU (response, auth token, upload)
│   ├── auth.php, subjects.php, materials.php, projects.php,
│   │   deployments.php, admins.php, settings.php, announcements.php, messages.php, stats.php
│   ├── index.php            ← router mmoja
│   └── seed.php             ← unda Super Admin wa kwanza
├── partials/                ← navbar.php + footer.php (PHP include — HAKUNA duplication)
├── assets/
│   ├── css/style.css        ← nyongeza juu ya Bootstrap
│   └── js/                  ← flat: api.js, auth.js, i18n.js, layout.js, loading.js,
│                                recovery-modal.js, status.js, na page-*.js kwa kila ukurasa
├── uploads/{materials,projects,branding}
├── index.php, login.php, register.php, forgot-password.php,
│   dashboard.php, upload-project.php, deploy.php,
│   admin-materials.php, admin-subjects.php, admin-deployments.php,
│   admin-admins.php, admin-settings.php, admin-announcements.php, admin-recovery.php
└── README.md
```

Kila ukurasa ni faili la `.php` lenye HTML + Bootstrap, ikiwa na
`<?php include 'partials/navbar.php'; ?>` na `<?php include 'partials/footer.php'; ?>`
— navbar na footer haziandikwi mara mbili popote.

## 1) Database
```bash
mysql -u root -p < database/schema.sql
```
Kwa database iliyopo, ongeza safu ya picha ya mradi kwa kuendesha:
```bash
mysql -u root -p kishola_db < database/migrations/20261017_add_project_image.sql
```
Pia weka jedwali la majaribio ya kuingia kwa database iliyopo:
```bash
mysql -u root -p kishola_db < database/migrations/20261028_add_auth_login_attempts.sql
```
Kwa database iliyopo, ongeza pia jedwali la matangazo:
```bash
mysql -u root -p kishola_db < database/migrations/20261109_add_announcements.sql
```
Kwa database iliyopo, ongeza jedwali la one-time admin recovery codes:
```bash
mysql -u root -p kishola_db < database/migrations/20261109_add_admin_password_resets.sql
```

## 2) Backend
1. Weka folder nzima ya `kishola/` kwenye `htdocs` (XAMPP) / `www` (Laragon)
   au `public_html` (cPanel) — inaweza kuwa moja kwa moja au ndani ya
   subfolder (mfano `htdocs/kishola/`), zote mbili zinafanya kazi bila
   kubadilisha chochote (angalia "Kwa nini iliharibika XAMPP" chini).
2. Hariri `api/config.php`: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
3. Hakikisha `uploads/{materials,projects,branding}` zinaandikika (`chmod -R 755`;
   kwenye XAMPP ya Windows kawaida tayari zinaandikika).
4. Unda Super Admin wa kwanza:
   ```bash
   php api/seed.php
   ```
   Chapisha email/username, nenosiri, na **recovery code** — hifadhi hizo.
5. Kwa admin aliyepo au kuweka akaunti ya AwardSpace, tumia SSH kutoka
   kwenye folder kuu la mradi:
   ```bash
   php database/awardspace-set-login.php
   ```
   Script itaomba nenosiri kwa muda wa kuendesha tu, itasasisha/kuunda
   super admin, na itajifuta yenyewe baada ya jaribio (hata likishindwa).
   Hifadhi recovery code inayoonyeshwa. Script hii haifanyi kazi kupitia
   browser; hakikisha database na schema ya sasa vimesanidiwa kabla ya
   kuiendesha.
6. Fungua `http://localhost/kishola/` (au njia halisi ya folder yako)
   kwenye browser — hakuna hatua nyingine yoyote (hakuna `npm install`,
   hakuna build, hakuna usanidi wa Apache unaohitajika).

### Kwa nini iliharibika kwenye XAMPP (na jinsi ilivyosahihishwa)
Toleo la awali lilitumia njia za API za "absolute" (`/api/...`) na
lilitegemea `.htaccess`/`mod_rewrite` kuelekeza maombi — vitu viwili
vinavyovunjika mara kwa mara kwenye XAMPP:
- `/api/...` inakuwa `http://localhost/api/...` badala ya
  `http://localhost/kishola/api/...` mradi ukiwa kwenye subfolder.
- `AllowOverride` mara nyingi haijawashwa kwa default kwenye XAMPP,
  hivyo `.htaccess` haifanyi kazi na routing inashindwa (404).

**Sasa zote mbili zimeondolewa:** `assets/js/api.js` inatumia njia za
RELATIVE (`api/index.php?r=...`) zinazofanya kazi kutoka folder yoyote,
na routing ya `api/index.php` inasoma `?r=` moja kwa moja kutoka query
string — SIO `.htaccess` wala `mod_rewrite` wala `PATH_INFO`. Faili la
`.htaccess` lililobaki ni la hiari tu (usalama wa ziada); mfumo
unafanya kazi kikamilifu hata bila lenyewe.

### Njia za API (mfano: `api/index.php?r=materials`)
| Method | `?r=` | Ulinzi |
|---|---|---|
| POST | `auth/register`, `auth/login`, `auth/reset-password` | Public |
| GET | `materials`, `materials/{id}/view`, `subjects`, `projects/showcase`, `settings`, `stats`, `announcements` | **Public** |
| POST | `materials`, `subjects` | admin / super_admin |
| POST | `projects`, `deployments`, `messages` | **Lazima umeingia** |
| GET/PUT | `projects/mine`, `deployments/mine` | Lazima umeingia (mwenyewe) |
| PUT | `projects/{id}/status`, `deployments/{id}` | admin / super_admin |
| GET/POST/PUT/DELETE | `admins/*`, `announcements/*`, `PUT settings`, `POST settings/branding` | Admin/super_admin (`admins/*` and settings: super_admin pekee) |
| GET/POST | `account-recovery/users`, `account-recovery/{userId}` | Admin/super_admin; admins wa kawaida: wanafunzi pekee |

## Vipengele muhimu
- **Public bila login:** kutafuta/kutazama past papers (+ majibu), notes,
  materials kwa course code (mf. `CP224`), miradi ya showcase, mawasiliano.
- **Lazima umeingia:** kupakia mradi, kuomba deployment, kutuma ujumbe.
- **Admin miradi:** admin anaweza kuona maelezo yote na kupakua ZIP, SQL na picha zilizowasilishwa pamoja na mradi.
- **Super Admin:** kuongeza/kuzuia/kuondoa admins, kubadilisha **logo na
  background image** ya mfumo, kusimamia simu/WhatsApp/Facebook/Instagram/YouTube.
- **Recovery code badala ya email token:** usajili unatoa `KSH-XXXX-XXXX`
  mara moja (imesimbwa kwa bcrypt kwenye DB, sio maandishi wazi). Kurejesha
  nenosiri kunahitaji code hiyo; baada ya mafanikio, code mpya inatolewa.
- **Admin account recovery:** admin anaweza kutoa one-time reset code inayodumu dakika 30; hash pekee ndiyo huhifadhiwa. Code inaonekana mara moja, historia inaonyesha aliyeitoa na hali yake, na code haiwezi kurejeshwa au kufufua akaunti iliyosimamishwa.
- **Session ya kivinjari:** tokeni ya kuingia huhifadhiwa kwa tab ya kivinjari
  pekee (`sessionStorage`) na cookie ya PHP ni ya muda wa session. Kufunga tab/
  kivinjari kunafuta login; ukirudi baadaye, mtumiaji na admin wanahitaji kuingia tena.
- **Lugha SW/EN:** kitufe "SW/EN" kwenye navbar — `assets/js/i18n.js`,
  `localStorage`-based, hakuna reload ya ukurasa.
- **Loading splash:** `assets/js/loading.js` — background ya rangi
  zinazobadilika + "Welcome to Kishola Developer Hub" + code ikiandikwa
  moja kwa moja (typewriter effect).

## Usalama (NFR-02/03)
- Nywila na recovery codes: `password_hash()` / `password_verify()` (bcrypt).
- Kuingia hufungwa kwa dakika 15 baada ya taarifa zisizo sahihi mara 3 kwa jina/barua pepe na anwani ya IP.
- Session hufungwa ukifunga tab/kivinjari na baada ya dakika 30 bila matumizi; API inalazimisha tokeni ilingane na session ya PHP. Kurasa za akaunti na admin huthibitishwa server-side na URL ya moja kwa moja huelekezwa Nyumbani.
- Query zote: PDO prepared statements pekee.
- Uploads: whitelist ya extensions + ukubwa wa juu + jina la kipekee la
  faili; `.htaccess` inazuia `.php` kuendeshwa ndani ya `uploads/`.
- Materials hutolewa kwa inline view; direct access ya faili ndani ya
  `uploads/materials/` imezuiwa na `.htaccess`.
- RBAC: kila route ya nyeti inapita `require_role([...])`.

## Troubleshooting (XAMPP)
- **"Route haipo" au JSON error kwenye console:** hakikisha unafungua
  mradi kwa `http://localhost/<folder-yako>/index.php`, sio kwa kufungua
  faili moja kwa moja kwa `file://` — PHP lazima ipitie Apache.
- **Hitilafu ya database:** hakikisha `api/config.php` ina `DB_NAME`
  inayolingana na uliyoiunda kwa `schema.sql`, na Apache+MySQL vote
  vinaendesha kwenye XAMPP Control Panel.
- **Ukiona maandishi ya "Warning"/"Notice" kabla ya JSON:** hilo ni
  onyo la PHP linalovunja muundo wa JSON — hakikisha unatumia toleo hili
  jipya la faili (yamerekebishwa yote); ukibadilisha code yako mwenyewe,
  epuka kuchapisha (`echo`/`var_dump`) kabla ya majibu ya API.
- **Uploads hazihifadhiki:** kwenye Windows/XAMPP hakikisha folder
  `uploads/materials`, `uploads/projects`, `uploads/branding` zipo na
  hazijazuiwa na antivirus/permissions.
