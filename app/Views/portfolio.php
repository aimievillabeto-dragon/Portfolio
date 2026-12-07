<?php
declare(strict_types=1);

function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function tags(array $items): void { echo '<div class="flex flex-wrap gap-2">'; foreach ($items as $item) echo '<span class="tag">'.e($item).'</span>'; echo '</div>'; }
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e(ucfirst(str_replace('_',' ',$page)))?> — Portfolio</title><meta name="description" content="Developer portfolio, current systems, projects, activities, resume, and reflections."><?php if($page==='home'):?><link rel="preload" as="image" href="/assets/profile-photo.webp" type="image/webp" fetchpriority="high"><?php endif;?><script>try{const saved=localStorage.getItem('portfolio-theme');document.documentElement.dataset.theme=saved||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light')}catch(error){}</script><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="dns-prefetch" href="https://fonts.googleapis.com"><link rel="dns-prefetch" href="https://fonts.gstatic.com"><link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap"><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" media="print" onload="this.media='all'"><noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap"></noscript><style>:root{--theme-bg-canvas:#ead5d1;--theme-bg-page:#f6ede9;--theme-bg-frame:#583c4c;--theme-text-primary:#382331;--theme-text-muted:#725969;--theme-card-peach:#de998b;--theme-card-cream:#fff5f2;--theme-card-mauve:#b55f73;--theme-border:#dfc8cd;--theme-pill-btn:#583c4c}html{color-scheme:light;background:#ead5d1!important;scroll-behavior:smooth}html[data-theme=dark]{--theme-bg-canvas:#1a1217;--theme-bg-page:#231820;--theme-bg-frame:#3d2835;--theme-text-primary:#f5e8eb;--theme-text-muted:#b89fae;--theme-card-peach:#944e43;--theme-card-cream:#2e202a;--theme-card-mauve:#7a3547;--theme-border:#422d3a;--theme-pill-btn:#6e485e;background:#1a1217!important}*,*::before,*::after{box-sizing:border-box}body{margin:0;background:var(--theme-bg-canvas);color:var(--theme-text-primary);font-family:'Plus Jakarta Sans',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;min-height:100vh;-webkit-font-smoothing:antialiased;line-height:1.55;overflow-x:clip}img{max-width:100%;height:auto}a{color:inherit;text-decoration:none}button{font:inherit;cursor:pointer}h1,h2,h3,p{margin-top:0}.site-width{width:calc(100% - 80px);max-width:1400px;margin-inline:auto}.sidebar{position:fixed;top:0;left:0;right:0;z-index:80;display:flex;width:100%;height:74px;flex-direction:row;align-items:center;justify-content:space-between;border-bottom:1px solid var(--theme-border);background:rgba(246,237,233,.94);padding:0 40px;backdrop-filter:blur(14px)}html[data-theme=dark] .sidebar{background:rgba(35,24,32,.94);border-bottom-color:var(--theme-border)}.sidebar-name{display:inline-flex;align-items:center;gap:.5rem;color:var(--theme-bg-frame);font-family:'Playfair Display',Georgia,serif;font-style:italic;font-weight:700;font-size:1.35rem;letter-spacing:-.02em}html[data-theme=dark] .sidebar-name{color:#f5e8eb}.brand-camera-icon{font-style:normal;font-size:1.1rem;color:var(--theme-card-mauve)}.sidebar-menu-button{display:none;border:1px solid var(--theme-border);border-radius:8px;background:var(--theme-bg-page);color:var(--theme-text-primary);padding:.45rem .75rem}.sidebar-nav{position:static;display:flex;flex-direction:row;align-items:center;gap:2rem;margin:0}.sidebar-nav.hidden{display:flex}.sidebar-dropdown summary,.sidebar-nav a{border:0;border-radius:9999px;background:0 0;padding:.45rem 1rem;color:var(--theme-text-muted);font-size:.88rem;font-weight:600}.sidebar-dropdown summary.active,.sidebar-dropdown summary:hover,.sidebar-nav a.active,.sidebar-nav a:hover{background:rgba(88,60,76,.08);color:var(--theme-bg-frame);font-weight:700}.active-viewers,.cursor-dot-field,.language-cloud,.theme-toggle,body::after,body::before{display:none!important}.app-main{min-height:calc(100vh - 74px);padding-top:74px;overflow-x:clip}.hero-texture{background:var(--theme-bg-page);min-height:calc(100vh - 74px);position:relative}.landing-profile{position:relative;display:grid;width:calc(100% - 80px);max-width:1400px;min-height:calc(100vh - 100px);grid-template-columns:minmax(320px,420px) minmax(0,1fr);grid-template-areas:"portrait intro";align-items:center;justify-content:center;gap:5rem;padding:2.5rem 0 2rem}.profile-portrait{grid-area:portrait;align-self:start;width:100%;display:flex;flex-direction:column;align-items:center;padding-top:.5rem}.profile-photo-wrapper{position:relative;width:100%;max-width:390px;margin:0 auto}.photo-backing-card{position:absolute;inset:0;border-radius:28px;pointer-events:none}.photo-backing-mauve{background:var(--theme-card-mauve);transform:rotate(5.5deg) translate(14px,8px) scale(.98);opacity:.85;box-shadow:0 16px 36px rgba(88,60,76,.2);z-index:1}.photo-backing-peach{background:var(--theme-card-peach);transform:rotate(-4.5deg) translate(-10px,12px) scale(.97);opacity:.9;box-shadow:0 14px 32px rgba(222,153,139,.25);z-index:1}.profile-photo{position:relative;z-index:2;width:100%;aspect-ratio:4/4.8;height:auto;max-height:470px;margin-left:auto;border:10px solid #fff;border-radius:26px;background:#fff;box-shadow:0 24px 60px rgba(88,60,76,.22),0 4px 16px rgba(88,60,76,.08);overflow:hidden}.profile-photo img{width:100%;height:100%;object-fit:cover;object-position:center 15%;display:block}.profile-portrait .profile-name-wrap{text-align:center;margin-top:1.4rem;width:100%;max-width:390px;display:flex;flex-direction:column;align-items:center}.profile-portrait .profile-name-wrap h1{width:100%;text-align:center;margin:0}.profile-portrait .profile-name-button{font-size:clamp(1.6rem,4vw,2.4rem);width:100%;text-align:center;display:block;background:0 0;border:none;cursor:pointer;padding:0;font-weight:600;color:var(--theme-text-primary)}.profile-intro{grid-area:intro;align-self:start;max-width:680px;padding:.5rem 0 2rem;margin-left:28px}.editorial-greeting{margin:0;color:var(--theme-text-primary);font-family:'Playfair Display',Georgia,serif;font-size:clamp(4.5rem,9.5vw,8.5rem);font-weight:400;line-height:.9;letter-spacing:-.05em;text-align:left}.profile-meta{display:flex;flex-wrap:wrap;gap:.75rem 1.5rem;margin-top:2rem;padding-top:1.35rem;border-top:1px solid var(--theme-border);color:var(--theme-text-muted);font-size:.95rem}.profile-meta span::before{content:"•";margin-right:.5rem;color:var(--theme-card-mauve)}.panel{background:var(--theme-bg-page);border:1px solid var(--theme-border);border-radius:16px;padding:1.65rem;box-shadow:0 8px 30px rgba(88,60,76,.06)}.label{font:700 .75rem/1.4 'Plus Jakarta Sans',sans-serif;letter-spacing:.11em;text-transform:uppercase;color:var(--theme-card-mauve)}.tag{background:rgba(88,60,76,.08);color:var(--theme-bg-frame);border:1px solid var(--theme-border);border-radius:999px;padding:.35rem .9rem;font-size:.78rem;font-weight:600}.flex{display:flex}.flex-wrap{flex-wrap:wrap}.gap-2{gap:.5rem}.mt-4{margin-top:1rem}.mt-5{margin-top:1.25rem}.mt-8{margin-top:2rem}.py-20{padding-top:5rem;padding-bottom:5rem}.max-w-md{max-width:28rem}.max-w-2xl{max-width:42rem}.text-lg{font-size:1.125rem;line-height:1.65}.text-neutral-600{color:var(--theme-text-muted)}.name-tap-cursor{display:none}@media (max-width:1024px){.landing-profile{grid-template-columns:1fr;grid-template-areas:"portrait" "intro";gap:2.5rem}.profile-portrait{width:min(320px,85vw);margin-inline:auto}.profile-intro{margin-left:0;text-align:left}.editorial-greeting{text-align:left}}@media (max-width:767px){.sidebar{height:66px;padding:0 18px}.sidebar-menu-button{display:block}.sidebar-nav,.sidebar-nav.hidden{position:absolute;top:66px;left:0;right:0;display:none;flex-direction:column;align-items:stretch;gap:.35rem;background:var(--theme-bg-page);border-bottom:1px solid var(--theme-border);padding:1rem 18px 1.25rem;box-shadow:0 18px 40px rgba(88,60,76,.14);max-height:calc(100dvh - 66px);overflow-y:auto}.sidebar-nav:not(.hidden){display:flex}.sidebar-nav a,.sidebar-dropdown summary{display:flex;align-items:center;justify-content:space-between;width:100%;min-height:44px;padding:.6rem .85rem}.sidebar-dropdown{width:100%}.sidebar-submenu{position:static;min-width:0;margin:.25rem 0 .35rem .75rem;padding:0 0 0 .75rem;border:0;border-left:2px solid var(--theme-border);border-radius:0;background:transparent;box-shadow:none}.app-main{padding-top:66px}.site-width{width:calc(100% - 32px)}.editorial-greeting{font-size:clamp(3.25rem,16vw,5.5rem);text-align:left}.landing-profile{width:calc(100% - 32px);min-height:auto;gap:1.75rem;padding:1.5rem 0 2.5rem}.profile-portrait{width:min(260px,76vw);margin-inline:auto}.profile-photo-wrapper{max-width:260px}.profile-intro{margin-left:0;padding:0 0 1rem;text-align:left}.profile-meta{justify-content:flex-start;flex-direction:row;flex-wrap:wrap}}</style><link rel="preload" href="/assets/style.min.css?v=2" as="style"><link rel="stylesheet" href="/assets/style.min.css?v=2" media="print" onload="this.media='all'"><noscript><link rel="stylesheet" href="/assets/style.min.css?v=2"></noscript></head><body class="page-<?=e($page)?> bg-theme text-theme antialiased">
<aside class="sidebar no-print"><a href="/" class="sidebar-name"><span class="brand-camera-icon" aria-hidden="true">✦</span>ePortfolio</a><button id="menu-button" class="sidebar-menu-button" aria-expanded="false" aria-controls="mobile-menu">Menu</button><nav id="mobile-menu" class="sidebar-nav hidden"><a href="/" class="<?=$page==='home'?'active':''?>">Home</a><a href="/?page=about" class="<?=in_array($page,['about','certificates'],true)?'active':''?>">Certificates</a><details class="sidebar-dropdown" <?=in_array($page,['activities','activity','reflections','reflection','resume','application_letter'],true)?'open':''?>><summary class="<?=in_array($page,['activities','activity','reflections','reflection','resume','application_letter'],true)?'active':''?>">Activities <span aria-hidden="true">⌄</span></summary><div class="sidebar-submenu"><a href="/?page=reflections" class="<?=in_array($page,['reflections','reflection'],true)?'active':''?>">Reflections</a><a href="/?page=application_letter" class="<?=$page==='application_letter'?'active':''?>">Application Letter</a><a href="/?page=resume" class="<?=$page==='resume'?'active':''?>">Resume</a></div></details><?php if(owner_logged_in()):?><a href="/?page=admin" class="nav-admin-link">Edit portfolio</a><?php endif;?></nav><div class="active-viewers" aria-live="polite"><span class="active-viewers-dot" aria-hidden="true"></span><svg class="active-viewers-eye" aria-hidden="true" viewBox="0 0 24 24"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.75"/></svg><span><strong id="active-view-count">—</strong> active now</span></div></aside>
<main class="app-main">
<?php if($page==='home'):?>
<?php
$contactLinks=[];
foreach($contact['links']??[] as $link){$contactLinks[strtolower($link['label']??'')]=$link['url']??'';}
$profileSocials=array_filter([
    'facebook'=>$contactLinks['facebook']??'https://www.facebook.com/share/1CovpVL5Yy/',
    'github'=>$contactLinks['github']??'https://github.com/aimievillabeto-dragon',
    'linkedin'=>$contactLinks['linkedin']??'',
    'email'=>!empty($contact['email'])?'mailto:'.$contact['email']:'',
]);
?>
<section class="hero-texture"><div class="site-width landing-profile py-20"><div class="profile-portrait"><div class="profile-photo-wrapper"><div class="photo-backing-card photo-backing-mauve" aria-hidden="true"></div><div class="photo-backing-card photo-backing-peach" aria-hidden="true"></div><div class="profile-photo"><picture><source srcset="/assets/profile-photo.webp" type="image/webp"><img src="/assets/profile-photo.webp" alt="Portrait of Aimie Villabeto D." width="806" height="1024" fetchpriority="high" decoding="async"></picture><div class="photo-shimmer" aria-hidden="true"></div></div></div><div class="profile-name-wrap mt-4"><h1><button id="profile-name-button" class="profile-name-button text-5xl font-semibold tracking-[-.05em]" type="button" aria-expanded="false" aria-controls="profile-full-info"><?=e($profile['name']??'Aimie Villabeto')?></button></h1><span class="name-tap-cursor" aria-hidden="true">☝</span></div><div id="profile-full-info" class="profile-full-info" hidden><p class="label">Full information</p><dl><div><dt>Name</dt><dd><?=e($profile['full_name']??'Aimie Villabeto D.')?></dd></div><div><dt>Address</dt><dd><?=e($profile['address']??'Regla, Guipos, Zamboanga del Sur')?></dd></div><div><dt>Age</dt><dd><?=e($profile['age']??'21')?></dd></div><div><dt>Birthdate</dt><dd><?=e($profile['birthdate']??'March 7, 2005')?></dd></div><div><dt>Sex</dt><dd><?=e($profile['sex']??'Female')?></dd></div><div><dt>School</dt><dd><?=e($profile['school']??'JH Cerilles State College')?></dd></div><div><dt>Course &amp; Year</dt><dd><?=e($profile['course_year']??'Bachelor of Information Technology — 4th Year')?></dd></div><div><dt>Dream Job</dt><dd><?=e($profile['dream_job']??'Developer')?></dd></div></dl></div></div><div class="profile-intro"><p class="editorial-greeting">Hello</p><p class="mt-5 max-w-2xl text-lg text-neutral-600"><?=e($profile['intro'] ?? "I'm Aimie Villabeto. An IT student who enjoys turning ideas into functional digital solutions. Here, you'll find a collection of my projects, skills, experiences, and the things I've learned along the way.")?></p><p class="mt-3 max-w-2xl text-neutral-600"><?=e($profile['biography']??'')?></p><div class="profile-meta"><span><?=e($profile['location']??'Regla, Guipos, Zamboanga del Sur')?></span><span><?=e($profile['availability']??'Open to collaborations')?></span></div><aside class="panel profile-learning-panel mt-8 max-w-md"><p class="label">Currently Learning</p><div class="mt-5"><?php tags(['HTML', 'CSS', 'PHP', 'Cybersecurity', 'Database Management']);?></div></aside></div></div></section>
<?php elseif(in_array($page,['about','certificates'],true)):?>
<section class="site-width py-16 achievements-theme-showcase">
  <div class="theme-album-header">
    <div class="theme-album-intro">
      <p class="label">Featured Achievements</p>
      <h2 class="theme-album-title">Learning &amp; Course<br>Certificates</h2>
      <p class="theme-album-subtitle">Certificates earned through completed online courses and learning programs as part of my continuous learning journey in Information Technology.</p>
      <div class="flex items-center gap-4 mt-6">
        <a href="/?page=resume" class="theme-pill-btn">View Full Resume</a>
      </div>
    </div>

    <!-- 3 Pillars Gallery matching the reference design -->
    <div class="theme-pillars-grid">

      <!-- Column 01 (Terracotta Peach) -->
      <article class="theme-pillar theme-pillar-peach" onclick="openCertModal(0)">
        <div class="pillar-polaroid-wrap">
          <div class="pillar-polaroid pillar-polaroid-tilted-left">
            <iframe src="/assets/achievements/ai-literacy.pdf#toolbar=0&navpanes=0&scrollbar=0&view=Fit" class="pillar-img" style="pointer-events:none; border:none; overflow:hidden;" scrolling="no" loading="lazy"></iframe>
            <div class="pillar-polaroid-label">AI Literacy</div>
          </div>
        </div>
        <div class="pillar-body">
          <span class="pillar-number">01.</span>
          <h3 class="pillar-title">Introduction to AI Literacy and Responsible Use</h3>
          <p class="pillar-meta">September 14, 2026 · Mapúa University</p>
          <p class="pillar-desc">Successfully completed the micro-credentials course on Introduction to AI Literacy and Responsible Use.</p>
          <button type="button" class="pillar-action-pill" onclick="event.stopPropagation();openCertModal(0)">View Certificate ↗</button>
        </div>
      </article>

      <!-- Column 02 (Ivory White / Cream) -->
      <article class="theme-pillar theme-pillar-cream" onclick="openCertModal(1)">
        <div class="pillar-polaroid-wrap">
          <div class="pillar-polaroid pillar-polaroid-tilted-right">
            <iframe src="/assets/achievements/cybersecurity.pdf#toolbar=0&navpanes=0&scrollbar=0&view=Fit" class="pillar-img" style="pointer-events:none; border:none; overflow:hidden;" scrolling="no" loading="lazy"></iframe>
            <div class="pillar-polaroid-label">Cybersecurity</div>
          </div>
        </div>
        <div class="pillar-body">
          <span class="pillar-number">02.</span>
          <h3 class="pillar-title">Introduction to Cybersecurity</h3>
          <p class="pillar-meta">September 12, 2026 · Cisco Networking Academy</p>
          <p class="pillar-desc">Successfully completed the Introduction to Cybersecurity course offered by DICT-ITU DTC Initiative.</p>
          <button type="button" class="pillar-action-pill" onclick="event.stopPropagation();openCertModal(1)">View Certificate ↗</button>
        </div>
      </article>

      <!-- Column 03 (Rich Mauve Rose) -->
      <article class="theme-pillar theme-pillar-mauve" onclick="openCertModal(2)">
        <div class="pillar-polaroid-wrap">
          <div class="pillar-polaroid pillar-polaroid-tilted-left">
            <iframe src="/assets/achievements/ai-power-user.pdf#toolbar=0&navpanes=0&scrollbar=0&view=Fit" class="pillar-img" style="pointer-events:none; border:none; overflow:hidden;" scrolling="no" loading="lazy"></iframe>
            <div class="pillar-polaroid-label">AI Power User</div>
          </div>
        </div>
        <div class="pillar-body">
          <span class="pillar-number">03.</span>
          <h3 class="pillar-title">AI Power User Launchpad</h3>
          <p class="pillar-meta">September 23, 2026 · Cisco Networking Academy &amp; DICT-ITU DTC</p>
          <p class="pillar-desc">Successfully completed the AI Power User Launchpad course offered by DICT-ITU DTC Initiative through the Cisco Networking Academy program (Instructor: Jayson Ryan Cunanan).</p>
          <button type="button" class="pillar-action-pill" onclick="event.stopPropagation();openCertModal(2)">View Certificate ↗</button>
        </div>
      </article>

      <!-- Column 04 (Warm Terracotta Peach) -->
      <article class="theme-pillar theme-pillar-peach" onclick="openCertModal(3)">
        <div class="pillar-polaroid-wrap">
          <div class="pillar-polaroid pillar-polaroid-tilted-right">
            <iframe src="/assets/achievements/soft-skills-seminar.pdf#toolbar=0&navpanes=0&scrollbar=0&view=Fit" class="pillar-img" style="pointer-events:none; border:none; overflow:hidden;" scrolling="no" loading="lazy"></iframe>
            <div class="pillar-polaroid-label">Soft Skills</div>
          </div>
        </div>
        <div class="pillar-body">
          <span class="pillar-number">04.</span>
          <h3 class="pillar-title">Soft Skills Seminar</h3>
          <p class="pillar-meta">September 25, 2026 · J.H. Cerilles State College</p>
          <p class="pillar-desc">Certificate of Participation in the Soft Skills Seminar held at JHCSC Library AVR, Main Campus.</p>
          <button type="button" class="pillar-action-pill" onclick="event.stopPropagation();openCertModal(3)">View Certificate ↗</button>
        </div>
      </article>

      <!-- Column 05 (Ivory White / Cream) -->
      <article class="theme-pillar theme-pillar-cream" onclick="openCertModal(4)">
        <div class="pillar-polaroid-wrap">
          <div class="pillar-polaroid pillar-polaroid-tilted-left">
            <iframe src="/assets/achievements/cloud-computing-microsoft.pdf#toolbar=0&navpanes=0&scrollbar=0&view=Fit" class="pillar-img" style="pointer-events:none; border:none; overflow:hidden;" scrolling="no" loading="lazy"></iframe>
            <div class="pillar-polaroid-label">Cloud Computing</div>
          </div>
        </div>
        <div class="pillar-body">
          <span class="pillar-number">05.</span>
          <h3 class="pillar-title">Building Your IT Career: Opportunities in Cloud Computing and Microsoft Technologies</h3>
          <p class="pillar-meta">October 13, 2026 · J.H. Cerilles State College</p>
          <p class="pillar-desc">Certificate of Participation in the seminar on Building Your IT Career: Opportunity in Cloud Computing Microsoft Technologies and Certificate held at JHCSC EB AVR.</p>
          <button type="button" class="pillar-action-pill" onclick="event.stopPropagation();openCertModal(4)">View Certificate ↗</button>
        </div>
      </article>

      <!-- Column 06 (Rich Mauve Rose) -->
      <article class="theme-pillar theme-pillar-mauve" onclick="openCertModal(5)">
        <div class="pillar-polaroid-wrap">
          <div class="pillar-polaroid pillar-polaroid-tilted-right">
            <iframe src="/assets/achievements/hardware-and-upgrade-support.pdf#toolbar=0&navpanes=0&scrollbar=0&view=Fit" class="pillar-img" style="pointer-events:none; border:none; overflow:hidden;" scrolling="no" loading="lazy"></iframe>
            <div class="pillar-polaroid-label">Hardware Support</div>
          </div>
        </div>
        <div class="pillar-body">
          <span class="pillar-number">06.</span>
          <h3 class="pillar-title">Hardware and Upgrade Support</h3>
          <p class="pillar-meta">October 31, 2026 · Cisco Networking Academy</p>
          <p class="pillar-desc">Successfully completed the Hardware and Upgrade Support course offered by Networking Academy through the Cisco Networking Academy program.</p>
          <button type="button" class="pillar-action-pill" onclick="event.stopPropagation();openCertModal(5)">View Certificate ↗</button>
        </div>
      </article>

      <!-- Column 07 (Warm Terracotta Peach) -->
      <article class="theme-pillar theme-pillar-peach" onclick="openCertModal(6)">
        <div class="pillar-polaroid-wrap">
          <div class="pillar-polaroid pillar-polaroid-tilted-left">
            <iframe src="/assets/achievements/prompt-like-an-engineer.pdf#toolbar=0&navpanes=0&scrollbar=0&view=Fit" class="pillar-img" style="pointer-events:none; border:none; overflow:hidden;" scrolling="no" loading="lazy"></iframe>
            <div class="pillar-polaroid-label">Prompt Engineering</div>
          </div>
        </div>
        <div class="pillar-body">
          <span class="pillar-number">07.</span>
          <h3 class="pillar-title">Prompt Like an Engineer</h3>
          <p class="pillar-meta">October 31, 2026 · Cisco Networking Academy</p>
          <p class="pillar-desc">Successfully completed the Prompt Like an Engineer course offered by Networking Academy through the Cisco Networking Academy program.</p>
          <button type="button" class="pillar-action-pill" onclick="event.stopPropagation();openCertModal(6)">View Certificate ↗</button>
        </div>
      </article>

      <!-- Column 08 (Ivory White / Cream) -->
      <article class="theme-pillar theme-pillar-cream" onclick="openCertModal(7)">
        <div class="pillar-polaroid-wrap">
          <div class="pillar-polaroid pillar-polaroid-tilted-right">
            <iframe src="/assets/achievements/digital-awareness.pdf#toolbar=0&navpanes=0&scrollbar=0&view=Fit" class="pillar-img" style="pointer-events:none; border:none; overflow:hidden;" scrolling="no" loading="lazy"></iframe>
            <div class="pillar-polaroid-label">Digital Awareness</div>
          </div>
        </div>
        <div class="pillar-body">
          <span class="pillar-number">08.</span>
          <h3 class="pillar-title">Digital Awareness</h3>
          <p class="pillar-meta">October 31, 2026 · Cisco Networking Academy</p>
          <p class="pillar-desc">Successfully completed the Digital Awareness course offered by Networking Academy through the Cisco Networking Academy program.</p>
          <button type="button" class="pillar-action-pill" onclick="event.stopPropagation();openCertModal(7)">View Certificate ↗</button>
        </div>
      </article>

      <!-- Column 09 (Rich Mauve Rose) -->
      <article class="theme-pillar theme-pillar-mauve" onclick="openCertModal(8)">
        <div class="pillar-polaroid-wrap">
          <div class="pillar-polaroid pillar-polaroid-tilted-left">
            <iframe src="/assets/achievements/it-customer-support-basics.pdf#toolbar=0&navpanes=0&scrollbar=0&view=Fit" class="pillar-img" style="pointer-events:none; border:none; overflow:hidden;" scrolling="no" loading="lazy"></iframe>
            <div class="pillar-polaroid-label">Customer Support</div>
          </div>
        </div>
        <div class="pillar-body">
          <span class="pillar-number">09.</span>
          <h3 class="pillar-title">IT Customer Support Basics</h3>
          <p class="pillar-meta">October 31, 2026 · Cisco Networking Academy</p>
          <p class="pillar-desc">Successfully completed the IT Customer Support Basics course offered by Networking Academy through the Cisco Networking Academy program.</p>
          <button type="button" class="pillar-action-pill" onclick="event.stopPropagation();openCertModal(8)">View Certificate ↗</button>
        </div>
      </article>

      <!-- Column 10 (Warm Terracotta Peach) -->
      <article class="theme-pillar theme-pillar-peach" onclick="openCertModal(9)">
        <div class="pillar-polaroid-wrap">
          <div class="pillar-polaroid pillar-polaroid-tilted-right">
            <iframe src="/assets/achievements/computer-hardware-basics.pdf#toolbar=0&navpanes=0&scrollbar=0&view=Fit" class="pillar-img" style="pointer-events:none; border:none; overflow:hidden;" scrolling="no" loading="lazy"></iframe>
            <div class="pillar-polaroid-label">Hardware Basics</div>
          </div>
        </div>
        <div class="pillar-body">
          <span class="pillar-number">10.</span>
          <h3 class="pillar-title">Computer Hardware Basics</h3>
          <p class="pillar-meta">October 31, 2026 · Cisco Networking Academy</p>
          <p class="pillar-desc">Successfully completed the Computer Hardware Basics course offered by Networking Academy through the Cisco Networking Academy program.</p>
          <button type="button" class="pillar-action-pill" onclick="event.stopPropagation();openCertModal(9)">View Certificate ↗</button>
        </div>
      </article>

      <!-- Column 11 (Ivory White / Cream) -->
      <article class="theme-pillar theme-pillar-cream" onclick="openCertModal(10)">
        <div class="pillar-polaroid-wrap">
          <div class="pillar-polaroid pillar-polaroid-tilted-left">
            <iframe src="/assets/achievements/python-essentials-1.pdf#toolbar=0&navpanes=0&scrollbar=0&view=Fit" class="pillar-img" style="pointer-events:none; border:none; overflow:hidden;" scrolling="no" loading="lazy"></iframe>
            <div class="pillar-polaroid-label">Python Essentials</div>
          </div>
        </div>
        <div class="pillar-body">
          <span class="pillar-number">11.</span>
          <h3 class="pillar-title">Python Essentials 1</h3>
          <p class="pillar-meta">November 1, 2026 · Cisco Networking Academy</p>
          <p class="pillar-desc">Successfully completed the Python Essentials 1 course offered by Networking Academy through the Cisco Networking Academy program.</p>
          <button type="button" class="pillar-action-pill" onclick="event.stopPropagation();openCertModal(10)">View Certificate ↗</button>
        </div>
      </article>

      <!-- Column 12 (Rich Mauve Rose) -->
      <article class="theme-pillar theme-pillar-mauve" onclick="openCertModal(11)">
        <div class="pillar-polaroid-wrap">
          <div class="pillar-polaroid pillar-polaroid-tilted-right">
            <iframe src="/assets/achievements/html-essentials.pdf#toolbar=0&navpanes=0&scrollbar=0&view=Fit" class="pillar-img" style="pointer-events:none; border:none; overflow:hidden;" scrolling="no" loading="lazy"></iframe>
            <div class="pillar-polaroid-label">HTML Essentials</div>
          </div>
        </div>
        <div class="pillar-body">
          <span class="pillar-number">12.</span>
          <h3 class="pillar-title">HTML Essentials</h3>
          <p class="pillar-meta">November 1, 2026 · Cisco Networking Academy</p>
          <p class="pillar-desc">Successfully completed the HTML Essentials course offered by Networking Academy through the Cisco Networking Academy program.</p>
          <button type="button" class="pillar-action-pill" onclick="event.stopPropagation();openCertModal(11)">View Certificate ↗</button>
        </div>
      </article>

    </div>
  </div>
</section>


<?php elseif($page==='activities'):?>
<?php page_head('Activities','Activities that sharpen the work.','A clear record of the work, the process, and the lessons that followed.');?><section class="site-width grid gap-5 py-16 md:grid-cols-2"><?php foreach($items as $item):$d=$item['data'];?><a class="panel" href="/?page=activity&slug=<?=e($item['slug'])?>"><p class="label"><?=e($d['date']??$d['category']??'')?></p><h2 class="mt-4 text-2xl font-semibold"><?=e($d['title']??$item['title'])?></h2><p class="mt-3 text-neutral-600"><?=e($d['summary']??'')?></p><span class="mt-6 inline-block font-semibold">Read →</span></a><?php endforeach;?></section>
<?php elseif($page==='reflections'):?>
<?php page_head('Reflections','Reflections and Learning Experiences','A collection of my reflections, insights, and learning experiences gained from different academic activities, online courses, and hands-on experiences throughout my learning journey.');?>
<section class="site-width reflections-grid py-16">
<?php if(empty($items)):?>
  <div class="refl-empty"><p>No reflections published yet.</p></div>
<?php else:?>
  <?php foreach($items as $index => $item): $d=$item['data'] ?? []; ?>
    <?php
      $preview = '';
      if (!empty($d['paragraphs']) && is_array($d['paragraphs'])) {
          $preview = $d['paragraphs'][0] ?? '';
      } elseif (!empty($d['content'])) {
          $preview = $d['content'];
      } elseif (!empty($d['summary'])) {
          $preview = $d['summary'];
      }
      if (mb_strlen($preview) > 200) {
          $preview = mb_substr($preview, 0, 200) . '…';
      }
      $num = str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT);
    ?>
    <article class="refl-card">
      <div class="refl-card-accent"></div>
      <div class="refl-card-body">
        <div class="refl-card-top">
          <span class="refl-num"><?=e($num)?></span>
          <div class="refl-meta-group">
            <span class="label">Activity <?=($index+1)?> · Reflection</span>
            <?php if(!empty($d['date'])):?>
              <span class="refl-date"><?=e(date('M d, Y', strtotime($d['date'])))?></span>
            <?php endif;?>
          </div>
        </div>
        <h2 class="refl-title"><?=e($d['title'] ?? $item['title'])?></h2>
        <?php if($preview):?>
          <p class="refl-preview"><?=e($preview)?></p>
        <?php endif;?>
        <div class="refl-card-footer">
          <?php if(!empty($d['course'])):?>
            <span class="refl-course"><?=e($d['course'])?></span>
          <?php else:?>
            <span></span>
          <?php endif;?>
          <a href="/?page=reflection&slug=<?=e($item['slug'])?>" class="refl-btn">
            View Reflection
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </div>
      </div>
    </article>
  <?php endforeach;?>
<?php endif;?>
</section>
<?php elseif($page==='activity'): if(!$item):http_response_code(404);echo '<div class="site-width py-20"><h1>Not found</h1></div>';else:$d=$item['data'];?>
<?php page_head(ucfirst($page),$d['title']??$item['title'],$d['summary']??'');?><article class="site-width max-w-3xl py-16"><p class="text-lg text-neutral-700"><?=nl2br(e($d['description']??''))?></p><?php $list=$d['highlights']??$d['outcomes']??[];if($list):?><h2 class="mt-10 text-2xl font-semibold">Highlights</h2><ul class="mt-4 list-disc space-y-2 pl-6"><?php foreach($list as $line):?><li><?=e($line)?></li><?php endforeach;?></ul><?php endif;?></article><?php endif;?>
<?php elseif($page==='resume'): $d=$item['data']??[];?>
<?php if(!empty($d['uploaded_pdf'])):?><div class="site-width resume-uploaded-preview"><div class="imported-pdf-shell"><iframe src="<?=e($d['uploaded_pdf'])?>" title="Imported resume PDF" loading="lazy"></iframe><a class="button-outline no-print" href="<?=e($d['uploaded_pdf'])?>" download="<?=e($d['uploaded_pdf_name']??'resume.pdf')?>">Download PDF</a></div></div><?php endif;?>
<section class="site-width py-10 resume-page"><div class="no-print mb-5"><p class="label">Resume document</p><h1 class="mt-2 text-3xl font-semibold">Resume</h1></div></section>
<?php elseif($page==='application_letter'): if(!$item)$item=['title'=>'Application Letter','data'=>[]];$d=$item['data']??[];?>
<section class="site-width py-10">
  <div class="no-print mb-6 flex items-center justify-between">
    <div>
      <p class="label">Document</p>
      <h1 class="mt-2 text-3xl font-semibold"><?=e($d['title'] ?? 'Application Letter')?></h1>
    </div>
  </div>
  <?php if(!empty($d['uploaded_pdf'])):?>
    <div class="imported-pdf-shell">
      <iframe src="<?=e($d['uploaded_pdf'])?>" title="Imported application letter PDF" loading="lazy"></iframe>
      <a class="button-outline no-print" href="<?=e($d['uploaded_pdf'])?>" download="<?=e($d['uploaded_pdf_name']??'application-letter.pdf')?>">Download PDF</a>
    </div>
  <?php else:?>
    <div class="paper-shell">
      <article class="paper application-letter" style="--doc-size:<?=e($layout['font_size']??12)?>pt;--doc-line:<?=e($layout['line_height']??1.5)?>;--doc-space:<?=e($layout['section_spacing']??16)?>px;font-family:<?=e($layout['font_family']??'Times New Roman')?>,'Times New Roman',Times,serif">
        <div class="letter-sender">
          <p class="letter-sender-name font-bold"><?=e($d['sender_name'] ?? 'AIMIE D. VILLABETO')?></p>
          <p><?=nl2br(e($d['sender_address'] ?? "Purok 1, Regla, Guipos\nZamboanga del Sur"))?></p>
          <p><?=e($d['sender_phone'] ?? '09563559186')?></p>
          <p><?=e($d['sender_email'] ?? 'aimievillabeto@gmail.com')?></p>
        </div>

        <div class="letter-date">
          <p><?=e($d['date'] ?? 'October 1, 2026')?></p>
        </div>

        <div class="letter-recipient">
          <p class="font-bold"><?=e($d['recipient_name'] ?? 'Maria Santos')?></p>
          <p><?=e($d['recipient_title'] ?? 'Human Resources Manager')?></p>
          <p><?=e($d['recipient_company'] ?? 'ABC Technology Solutions, Inc.')?></p>
          <p><?=e($d['recipient_address'] ?? 'J.P. Laurel Avenue, Davao City, Philippines')?></p>
        </div>

        <div class="letter-salutation">
          <p><?=e($d['salutation'] ?? 'Dear Ms. Santos:')?></p>
        </div>

        <div class="letter-body space-y-5 text-justify leading-relaxed">
          <?php if(!empty($d['paragraphs']) && is_array($d['paragraphs'])): ?>
            <?php foreach($d['paragraphs'] as $p): if(trim((string)$p) !== ''): ?>
              <p class="leading-relaxed text-justify mb-5"><?=e(trim((string)$p))?></p>
            <?php endif; endforeach; ?>
          <?php elseif(!empty($d['content'])): ?>
            <?php foreach(preg_split('/\r?\n\s*\r?\n/', trim((string)$d['content'])) as $p): if(trim($p) !== ''): ?>
              <p class="leading-relaxed text-justify mb-5"><?=e(trim($p))?></p>
            <?php endif; endforeach; ?>
          <?php endif; ?>
        </div>

        <div class="letter-closing">
          <p><?=e($d['complimentary_close'] ?? 'Respectfully yours,')?></p>
          <div class="letter-signature-space"></div>
          <p class="letter-signer-name font-bold"><?=e($d['signer_name'] ?? 'AIMIE VILLABETO')?></p>
          <p class="letter-signer-title"><?=e($d['signer_title'] ?? 'Applicant')?></p>
        </div>
      </article>
    </div>
  <?php endif;?>
</section>
<?php elseif($page==='reflection'): if(!$item):http_response_code(404);echo 'Not found';else:$d=$item['data']?>
<section class="site-width py-10">
<div class="no-print mb-6">
  <a href="/?page=reflections" class="button-outline text-sm mb-4 inline-flex items-center gap-2">← Back to Reflections</a>
  <div class="flex items-center justify-between">
    <div><h1 class="text-3xl font-semibold"><?=e($d['title'] ?? $item['title'] ?? 'Reflection')?></h1></div>
  </div>
</div>
<?php if(!empty($d['uploaded_pdf'])):?><div class="imported-pdf-shell"><iframe src="<?=e($d['uploaded_pdf'])?>" title="Imported reflection PDF" loading="lazy"></iframe><a class="button-outline no-print" href="<?=e($d['uploaded_pdf'])?>" download="<?=e($d['uploaded_pdf_name']??'reflection.pdf')?>">Download PDF</a></div><?php else:?><div class="paper-shell"><article class="paper reflection <?=e($layout['reflection_template']??'academic')?>" style="--doc-size:<?=e($layout['font_size']??12)?>pt;--doc-line:<?=e($layout['line_height']??1.5)?>;--doc-space:<?=e($layout['section_spacing']??16)?>px;font-family:<?=e($layout['font_family']??'Times New Roman')?>,'Times New Roman',Times,serif"><header class="reflection-document-header text-center"><h1 class="text-3xl font-bold text-center" style="font-family:'Times New Roman',Times,serif;line-height:1.5"><?=e($d['title']??'Becoming a Professional IT Practitioner')?></h1></header><div class="reflection-body mt-6 space-y-5 text-justify leading-relaxed"><?php if(!empty($d['paragraphs'])&&is_array($d['paragraphs'])):foreach($d['paragraphs'] as $p):if(trim((string)$p)!=='')echo '<p class="leading-relaxed text-justify mb-5">'.e(trim((string)$p)).'</p>';endforeach;elseif(!empty($d['content'])):$paragraphs=preg_split('/\r?\n\s*\r?\n/',trim((string)$d['content']));foreach($paragraphs as $p):if(trim($p)!=='')echo '<p class="leading-relaxed text-justify mb-5">'.e(trim($p)).'</p>';endforeach;else:if(!empty($d['activity']))doc_section('Activity','<p>'.e($d['activity']).'</p>');foreach(['Experience'=>'experience','Observations'=>'observations','Learning'=>'learning','Next Steps'=>'next_steps','Conclusion'=>'conclusion'] as $label=>$key)if(!empty($d[$key]))doc_section($label,'<p>'.e($d[$key]).'</p>');endif;?></div></article></div><?php endif;?><?php if(!empty($d['uploaded_word'])):?><p class="no-print mt-5"><a class="button-outline" href="<?=e($d['uploaded_word'])?>" download="<?=e($d['uploaded_word_name']??'reflection.docx')?>">Download uploaded Word file</a></p><?php endif;?></section><?php endif;?>
<?php elseif($page==='login'):?><section class="site-width flex min-h-[70vh] items-center justify-center py-16"><form method="post" class="panel w-full max-w-md"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="login"><p class="label">Owner access</p><h1 class="mt-4 text-3xl font-semibold">Sign in</h1><?php if($error):?><p class="mt-4 border border-neutral-400 bg-neutral-100 p-3"><?=e($error)?></p><?php endif;?><label class="mt-6 block text-sm font-semibold">Email<input class="field" name="email" type="email" required></label><label class="mt-4 block text-sm font-semibold">Password<input class="field" name="password" type="password" required></label><button class="button mt-6 w-full">Sign in</button></form></section>
<?php elseif($page==='admin'):require_owner();?><?php page_head('Admin','Portfolio content','Edit drafts and publish only when the content is ready.');?><section class="site-width admin-dashboard py-12"><?php if($error):?><p class="admin-alert"><?=e($error)?></p><?php endif;?><div class="admin-toolbar"><div class="admin-toolbar-actions"><a class="button-outline" href="/?page=layouts">Paper templates</a><?php foreach(['activity','reflection'] as $newType):?><form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="create"><input type="hidden" name="type" value="<?=$newType?>"><button class="button-outline">New <?=e($newType)?></button></form><?php endforeach;?><?php if(!array_filter($items,fn($entry)=>$entry['type']==='reflection')):?><form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="restore_reflection"><button class="button">Restore reflection</button></form><?php endif;?></div><form method="post"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="logout"><button class="admin-signout">Sign out</button></form></div><div class="admin-summary"><div><strong><?=count($items)?></strong><span>Total entries</span></div><div><strong><?=count(array_filter($items,fn($entry)=>!empty($entry['is_published'])))?></strong><span>Published</span></div><div><strong><?=count(array_filter($items,fn($entry)=>empty($entry['is_published'])))?></strong><span>Drafts</span></div></div><div class="admin-content-grid"><?php foreach($items as $item):?><article class="admin-content-card"><div class="admin-card-top"><span class="admin-type"><?=e(str_replace('_',' ',$item['type']))?></span><span class="admin-status <?=$item['is_published']?'is-published':'is-draft'?>"><?=$item['is_published']?'Published':'Draft'?></span></div><h2><?=e($item['title'])?></h2><?php if(in_array($item['type'],['resume','reflection'],true)):?><form class="pdf-import-form" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="upload_pdf"><input type="hidden" name="id" value="<?=e($item['id'])?>"><label><span>Import PDF</span><input name="pdf" type="file" accept="application/pdf,.pdf" required></label><button>Upload</button></form><?php endif;?><div class="admin-card-footer"><span>Content entry</span><a href="/?page=edit&id=<?=e($item['id'])?>">Edit <span aria-hidden="true">→</span></a></div></article><?php endforeach;?></div></section>
<?php elseif($page==='edit'):require_owner();if(!$item):echo 'Not found';else:$d=$item['data'];?>
<section class="site-width document-edit-page py-12"><a href="/?page=admin">← Admin</a><h1 class="mt-5 text-3xl font-semibold">Edit <?=e($item['title'])?></h1><?php if($error):?><p class="mt-4 bg-neutral-100 p-3"><?=e($error)?></p><?php endif;?><form method="post" class="mt-8 space-y-5"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="id" value="<?=e($item['id'])?>"><?php if($item['type']==='profile'):?><input type="hidden" name="profile_form" value="1"><input type="hidden" name="title" value="<?=e($item['title'])?>"><input type="hidden" name="slug" value="<?=e($item['slug'])?>"><input type="hidden" name="sort_order" value="<?=e($item['sort_order'])?>"><div class="profile-editor-heading"><img src="/assets/profile-photo.webp" alt="Current profile photo" width="80" height="100" loading="lazy" decoding="async"><div><p class="label">Current profile</p><h2 class="mt-2 text-2xl font-semibold"><?=e($d['name']??'Aimie Villabeto')?></h2></div></div><div class="grid gap-5 md:grid-cols-2"><?php editor_input('name','Display name',$d['name']??'');editor_input('role','Role',$d['role']??'');editor_input('location','Location',$d['location']??'');editor_input('availability','Availability',$d['availability']??'');?></div><div class="profile-editor-section"><p class="label">Expandable full information</p><div class="grid gap-5 md:grid-cols-2"><?php editor_input('full_name','Full name',$d['full_name']??'Aimie Villabeto D.');editor_input('age','Age',$d['age']??'21','number');editor_input('birthdate','Birthdate',$d['birthdate']??'March 7, 2005');editor_input('address','Address',$d['address']??'Regla, Guipos, Zamboanga del Sur');editor_input('sex','Sex',$d['sex']??'Female');editor_input('school','School',$d['school']??'JH Cerilles State College');editor_input('course_year','Course & Year',$d['course_year']??'Bachelor of Information Technology — 4th Year');editor_input('dream_job','Dream Job',$d['dream_job']??'Developer');?></div></div><?php editor_textarea('intro','Introduction',$d['intro']??'');editor_textarea('biography','Biography',$d['biography']??'');editor_input('skills','Skills',implode(', ',$d['skills']??[]));?>
<?php elseif($item['type']==='resume'):?><input type="hidden" name="resume_form" value="1"><input type="hidden" name="title" value="<?=e($item['title'])?>"><input type="hidden" name="slug" value="<?=e($item['slug'])?>"><input type="hidden" name="sort_order" value="<?=e($item['sort_order'])?>"><div class="document-editor-shell"><div class="document-editor-paper resume-editor"><header class="document-editor-header"><?php editor_input('name','Full name',$d['name']??'');editor_input('headline','Headline',$d['headline']??'');?><div class="document-editor-contact"><?php editor_input('location','Location',$d['location']??'');editor_input('phone','Phone',$d['phone']??'');editor_input('email','Email',$d['email']??'','email');editor_input('github','GitHub',$d['github']??'');editor_input('linkedin','LinkedIn',$d['linkedin']??'');editor_input('website','Portfolio',$d['website']??'');?></div></header><section class="document-editor-section"><h2>Professional Summary</h2><?php editor_textarea('summary','Summary',$d['summary']??'');?></section><section class="document-editor-section"><h2>Technical Skills</h2><?php foreach($d['skills']??[] as $skill):?><div class="document-editor-skill"><?php editor_input('skill_group[]','Group',$skill['group']??'');editor_input('skill_items[]','Skills — separated by commas',implode(', ',$skill['items']??[]));?></div><?php endforeach;?></section><section class="document-editor-section"><h2>Selected Projects</h2><?php foreach($d['projects']??[] as $project):?><div class="document-editor-entry"><div class="document-editor-row"><?php editor_input('project_name[]','Project name',$project['name']??'');editor_input('project_technologies[]','Technology stack',$project['technologies']??'');?></div><?php editor_textarea('project_description[]','Description',$project['description']??'');?></div><?php endforeach;?></section><section class="document-editor-section"><h2>Education</h2><div class="document-editor-row"><?php editor_input('education_degree','Degree',$d['education_degree']??'');editor_input('education_period','Period',$d['education_period']??'');?></div><?php editor_input('education_school','School',$d['education_school']??'');?></section><section class="document-editor-section"><h2>Experience / Activities</h2><div class="document-editor-row"><?php editor_input('activity_role','Role / activity',$d['activity_role']??'');editor_input('activity_organization','Organization',$d['activity_organization']??'');editor_input('activity_year','Year',$d['activity_year']??'');?></div><?php editor_textarea('activity_details','Details',$d['activity_details']??'');?></section><section class="document-editor-section"><h2>Certifications &amp; Achievements</h2><?php editor_textarea('certifications','Certifications',$d['certifications']??'');?></section></div></div>
<?php elseif($item['type']==='reflection'):?><input type="hidden" name="reflection_form" value="1"><input type="hidden" name="slug" value="<?=e($item['slug'])?>"><input type="hidden" name="sort_order" value="<?=e($item['sort_order'])?>"><div class="document-editor-shell"><div class="document-editor-paper"><header class="document-editor-header"><?php editor_input('title','Reflection title',$d['title']??$item['title']);?><div class="document-editor-contact"><?php editor_input('course','Course',$d['course']??'');editor_input('instructor','Instructor',$d['instructor']??'');editor_input('date','Date',$d['date']??'','date');?></div></header><section class="document-editor-section"><h2>Reflection Paper Paragraphs</h2><?php $pList=$d['paragraphs']??[];if(empty($pList)&&!empty($d['content']))$pList=preg_split('/\r?\n\s*\r?\n/',trim($d['content']));if(empty($pList))$pList=array_values(array_filter([$d['experience']??'',$d['observations']??'',$d['learning']??'',$d['conclusion']??'']));for($i=0;$i<max(4,count($pList));$i++):$label='Paragraph '.($i+1).($i===3&&($item['slug']??'')==='becoming-a-professional-it-practitioner'?' (Must start with "As a future IT professional, I commit myself to...")':'');editor_textarea('paragraphs[]',$label,$pList[$i]??'');endfor;?></section></div></div>
<?php else:?><label class="block font-semibold">Title<input class="field" name="title" value="<?=e($item['title'])?>" required></label><label class="block font-semibold">URL slug<input class="field" name="slug" value="<?=e($item['slug'])?>" pattern="[a-z0-9-]+" required></label><label class="block font-semibold">Display order<input class="field" name="sort_order" type="number" value="<?=e($item['sort_order'])?>"></label><label class="block font-semibold">Content data<textarea class="field min-h-96 font-mono text-sm" name="data" required><?=e(json_encode($d,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE))?></textarea></label><?php endif;?><div class="editor-actions"><button class="button-outline" name="action" value="save">Save draft</button><button class="button" name="action" value="publish">Save & publish</button><?php if($item['is_published']):?><button class="button-outline" name="action" value="unpublish">Unpublish</button><?php endif;?><?php if(in_array($item['type'],['project','activity'],true)):?><button class="button-outline" onclick="return confirm('Delete this item?')" name="action" value="delete">Delete</button><?php endif;?></div></form></section><?php endif;?>
<?php elseif($page==='layouts'):require_owner()?><section class="site-width max-w-3xl py-12"><p class="label">Paper templates only</p><h1 class="mt-4 text-4xl font-semibold">Resume and reflection layout</h1><p class="mt-3 text-neutral-600">A4 size and one-inch margins are fixed and apply only to printed documents.</p><form method="post" class="panel mt-8 grid gap-5 md:grid-cols-2"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="layout"><?php select_field('resume_template','Resume template',['classic'=>'Classic','modern'=>'Modern'],$layout);select_field('reflection_template','Reflection template',['academic'=>'Academic','journal'=>'Journal'],$layout);select_field('font_family','Font',['Times New Roman'=>'Times New Roman','Arial'=>'Arial','Georgia'=>'Georgia','Inter'=>'Inter'],$layout);number_field('font_size','Font size',8,14,.5,$layout);number_field('line_height','Line height',1.1,2,.05,$layout);number_field('section_spacing','Section spacing',8,32,1,$layout);?><button class="button md:col-span-2">Save layout</button></form></section>
<?php else:http_response_code(404);?><section class="site-width py-24"><h1 class="text-5xl font-semibold">Page not found</h1></section><?php endif;?>
</main><footer class="app-footer no-print border-t border-neutral-200"><div class="site-width flex justify-between py-7 text-sm text-neutral-500"><span>© <?=date('Y')?> <?=e($profile['name']??'Portfolio')?></span><a href="/?page=login">Owner</a></div></footer>
<!-- Fullscreen Certificate Lightbox -->
<div id="cert-lightbox" class="cert-lightbox" aria-hidden="true" onclick="if(event.target===this)closeCertLightbox()">
  <a class="cert-lightbox-back" href="/?page=about" onclick="closeCertLightbox();return false;" aria-label="Back to Certificates">← Back to Certificates</a>
  <div class="cert-lightbox-card">
    <div class="cert-lightbox-header">
      <h3 id="cert-lightbox-title" class="cert-lightbox-title">Introduction to AI Literacy and Responsible Use</h3>
      <div class="cert-lightbox-actions">
        <a id="cert-lightbox-open" class="cert-lightbox-open" href="" target="_blank" rel="noopener">Open ↗</a>
        <button class="cert-lightbox-close" onclick="closeCertLightbox()" aria-label="Close">&times;</button>
      </div>
    </div>
    <div class="cert-lightbox-inner">
      <iframe id="cert-lightbox-img" src="" title="Certificate" frameborder="0" loading="lazy"></iframe>
    </div>
  </div>
  <div class="cert-lightbox-nav">
    <button class="cert-lightbox-nav-btn" id="cert-lightbox-prev" onclick="event.stopPropagation();navigateCert(-1)" aria-label="Previous certificate">&#8249;</button>
    <span class="cert-lightbox-nav-divider" aria-hidden="true"></span>
    <button class="cert-lightbox-nav-btn" id="cert-lightbox-next" onclick="event.stopPropagation();navigateCert(1)" aria-label="Next certificate">&#8250;</button>
  </div>
</div>
<script src="/assets/app.js?v=5" defer></script></body></html>
<?php
function page_head(string $label,string $title,string $description):void{echo '<header class="border-b border-neutral-200"><div class="site-width py-16"><p class="label">'.e($label).'</p><h1 class="mt-4 text-5xl font-semibold tracking-[-.04em]">'.e($title).'</h1><p class="mt-5 max-w-3xl text-lg text-neutral-600">'.e($description).'</p></div></header>';}
function doc_section(string $title,string $html):void{echo '<section class="doc-section"><h2>'.e($title).'</h2>'.$html.'</section>';}
function doc_entries(string $title,array $entries,string $primary,string $secondary):void{ob_start();foreach($entries as $entry){echo '<article class="mb-3 break-inside-avoid"><div class="flex justify-between gap-4"><strong>'.e($entry[$primary]??'').' · '.e($entry[$secondary]??'').'</strong><span>'.e($entry['period']??'').'</span></div>';if(isset($entry['details'])&&is_array($entry['details'])){echo '<ul class="list-disc pl-5">';foreach($entry['details'] as $x)echo '<li>'.e($x).'</li>';echo '</ul>';}elseif(isset($entry['details']))echo '<p>'.e($entry['details']).'</p>';echo '</article>';}doc_section($title,ob_get_clean());}
function select_field(string $name,string $label,array $choices,array $data):void{echo '<label class="font-semibold">'.e($label).'<select class="field" name="'.e($name).'">';foreach($choices as $value=>$text)echo '<option value="'.e($value).'" '.(($data[$name]??'')===$value?'selected':'').'>'.e($text).'</option>';echo '</select></label>';}
function number_field(string $name,string $label,float $min,float $max,float $step,array $data):void{echo '<label class="font-semibold">'.e($label).'<input class="field" type="number" name="'.e($name).'" min="'.$min.'" max="'.$max.'" step="'.$step.'" value="'.e($data[$name]??'').'"></label>';}
function editor_input(string $name,string $label,mixed $value,string $type='text'):void{echo '<label class="document-editor-field"><span>'.e($label).'</span><input name="'.e($name).'" type="'.e($type).'" value="'.e($value).'" required></label>';}
function editor_textarea(string $name,string $label,mixed $value):void{echo '<label class="document-editor-field"><span>'.e($label).'</span><textarea name="'.e($name).'" rows="3" required>'.e($value).'</textarea></label>';}
