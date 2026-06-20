<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/projects.php';

// Visitor counter
$counter_file = __DIR__ . '/data/counter.txt';
$fp = fopen($counter_file, 'c+');
if ($fp && flock($fp, LOCK_EX)) {
    $count = (int) fread($fp, 20);
    $count++;
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, (string) $count);
    flock($fp, LOCK_UN);
    fclose($fp);
}

$flash = flash_message();

$page_title = SITE_TITLE;
$page_description = 'Portfolio of Akmal Mahesa Herdaka. UI/UX Designer and Front-End Developer, Teknologi Informasi, Telkom University Jakarta.';
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ═══════ HERO ═══════ -->
<section class="hero" id="hero">
  <!-- ── Fish Mascot ── -->
  <div class="fish-wrap">
    <div class="fish" id="fish">
      <div class="fish-speech">blub blub</div>
      <svg viewBox="0 0 120 72" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <linearGradient id="fgBody" x1="0.1" y1="0" x2="0.8" y2="1">
            <stop offset="0%" stop-color="#8BB8FF"/>
            <stop offset="40%" stop-color="#6AA1FF"/>
            <stop offset="100%" stop-color="#4D8AEE"/>
          </linearGradient>
          <linearGradient id="fgBelly" x1="0" y1="0.2" x2="0" y2="1">
            <stop offset="0%" stop-color="rgba(255,255,255,0)"/>
            <stop offset="60%" stop-color="rgba(255,255,255,0.35)"/>
            <stop offset="100%" stop-color="rgba(220,235,255,0.5)"/>
          </linearGradient>
          <linearGradient id="fgSheen" x1="0.3" y1="0" x2="0.5" y2="0.6">
            <stop offset="0%" stop-color="rgba(255,255,255,0.28)"/>
            <stop offset="100%" stop-color="rgba(255,255,255,0)"/>
          </linearGradient>
          <linearGradient id="fgFin" x1="0" y1="0" x2="0.4" y2="1">
            <stop offset="0%" stop-color="#7FADFF" stop-opacity="0.8"/>
            <stop offset="100%" stop-color="#A8CBFF" stop-opacity="0.45"/>
          </linearGradient>
          <linearGradient id="fgTail" x1="0.8" y1="0.2" x2="0" y2="0.8">
            <stop offset="0%" stop-color="#6A9EFF" stop-opacity="0.9"/>
            <stop offset="100%" stop-color="#9DC2FF" stop-opacity="0.55"/>
          </linearGradient>
          <radialGradient id="fgEyeIris" cx="0.55" cy="0.45" r="0.5">
            <stop offset="0%" stop-color="#2B4A7A"/>
            <stop offset="100%" stop-color="#0E1F3D"/>
          </radialGradient>
        </defs>

        <!-- === TAIL (two-lobed) === -->
        <g class="fish-tail">
          <path d="M14 36 C8 28, 2 18, -2 8 C2 14, 6 22, 10 28 C6 22, 4 14, -1 6
                   Q4 16, 10 26" fill="url(#fgTail)"/>
          <path d="M14 36 C8 44, 2 54, -2 64 C2 58, 6 50, 10 44 C6 50, 4 58, -1 66
                   Q4 56, 10 46" fill="url(#fgTail)"/>
          <path d="M10 28 Q12 36, 10 44" fill="none" stroke="rgba(255,255,255,0.15)" stroke-width="0.8"/>
        </g>

        <!-- === BODY === -->
        <g class="fish-body">
          <path d="
            M16 36
            C16 20, 28 8, 52 6
            C68 4, 84 8, 94 18
            C100 24, 102 30, 100 36
            C100 38, 101 40, 100 42
            C96 52, 84 62, 68 64
            C48 68, 28 60, 18 48
            C16 44, 16 40, 16 36 Z
          " fill="url(#fgBody)"/>

          <!-- Belly -->
          <path d="
            M26 42 C30 56, 50 64, 72 60
            C84 56, 96 48, 98 40
            C94 52, 80 60, 66 62
            C46 64, 30 56, 26 42 Z
          " fill="url(#fgBelly)"/>

          <!-- Top sheen -->
          <path d="
            M32 14 C44 6, 68 6, 86 16
            C78 8, 58 8, 40 12 Z
          " fill="url(#fgSheen)"/>

          <!-- Scale texture (subtle arcs) -->
          <g opacity="0.06" fill="none" stroke="#1E3A6E" stroke-width="0.6">
            <path d="M36 22 Q40 18, 44 22"/>
            <path d="M46 20 Q50 16, 54 20"/>
            <path d="M56 18 Q60 14, 64 18"/>
            <path d="M66 20 Q70 16, 74 20"/>
            <path d="M32 30 Q36 26, 40 30"/>
            <path d="M42 28 Q46 24, 50 28"/>
            <path d="M52 26 Q56 22, 60 26"/>
            <path d="M62 28 Q66 24, 70 28"/>
            <path d="M72 26 Q76 22, 80 26"/>
            <path d="M38 38 Q42 34, 46 38"/>
            <path d="M48 36 Q52 32, 56 36"/>
            <path d="M58 34 Q62 30, 66 34"/>
            <path d="M68 36 Q72 32, 76 36"/>
            <path d="M34 46 Q38 42, 42 46"/>
            <path d="M44 44 Q48 40, 52 44"/>
            <path d="M54 42 Q58 38, 62 42"/>
            <path d="M64 44 Q68 40, 72 44"/>
          </g>

          <!-- Body rim highlight -->
          <path d="
            M24 22 C32 10, 56 4, 78 10
            C88 14, 96 22, 98 32
          " fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="1.2" stroke-linecap="round"/>
        </g>

        <!-- === DORSAL (top) FIN === -->
        <g class="fish-top-fin">
          <path d="
            M48 7 C50 -4, 58 -6, 68 0
            C72 3, 72 6, 68 8
            C62 10, 54 10, 48 7 Z
          " fill="url(#fgFin)"/>
          <path d="M52 4 Q58 0, 66 3" fill="none" stroke="rgba(255,255,255,0.2)" stroke-width="0.6"/>
          <path d="M54 6 Q60 3, 64 5" fill="none" stroke="rgba(255,255,255,0.12)" stroke-width="0.5"/>
        </g>

        <!-- === VENTRAL (bottom) FIN === -->
        <g class="fish-bottom-fin">
          <path d="
            M52 63 C54 72, 60 74, 66 68
            C64 66, 60 65, 56 64
            L52 63 Z
          " fill="url(#fgFin)"/>
          <path d="M55 66 Q58 70, 62 68" fill="none" stroke="rgba(255,255,255,0.15)" stroke-width="0.5"/>
        </g>

        <!-- === PECTORAL (side) FIN === -->
        <g class="fish-side-fin">
          <path d="
            M46 42 C40 50, 32 54, 26 50
            C28 48, 32 44, 36 40
            C38 38, 42 38, 46 42 Z
          " fill="url(#fgFin)"/>
          <path d="M42 44 Q36 50, 30 48" fill="none" stroke="rgba(255,255,255,0.18)" stroke-width="0.5"/>
          <path d="M40 46 Q36 50, 32 49" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.4"/>
        </g>

        <!-- === ANAL FIN (small, behind pectoral) === -->
        <path class="fish-anal-fin" d="
          M36 56 C38 62, 44 62, 46 58
          C44 58, 40 58, 38 56 Z
        " fill="url(#fgFin)" opacity="0.6"/>

        <!-- === GILL === -->
        <g class="fish-gill">
          <path d="M72 20 C70 28, 70 38, 72 48" fill="none" stroke="#4878CC" stroke-width="1" stroke-linecap="round" opacity="0.25"/>
          <path d="M70 22 C68 30, 68 38, 70 46" fill="none" stroke="#4878CC" stroke-width="0.6" stroke-linecap="round" opacity="0.12"/>
        </g>

        <!-- === EYE === -->
        <g class="fish-eye">
          <!-- Eye socket shadow -->
          <ellipse cx="84" cy="28" rx="8.5" ry="9" fill="rgba(30,60,120,0.08)"/>
          <!-- Eye white -->
          <ellipse cx="84" cy="27" rx="7.5" ry="8" fill="white"/>
          <!-- Iris -->
          <circle cx="86" cy="27" r="5" fill="url(#fgEyeIris)"/>
          <!-- Pupil -->
          <circle cx="87" cy="26.5" r="2.8" fill="#060E1A"/>
          <!-- Primary shine -->
          <ellipse cx="89" cy="24" rx="1.8" ry="2" fill="white" opacity="0.92"/>
          <!-- Secondary shine -->
          <circle cx="84" cy="30" r="0.9" fill="white" opacity="0.4"/>
          <!-- Eyelid hint (top) -->
          <path d="M77 23 Q84 19, 91 23" fill="none" stroke="#5580BB" stroke-width="0.7" opacity="0.2"/>
        </g>

        <!-- === MOUTH === -->
        <g class="fish-mouth">
          <path d="M98 38 Q102 40, 100 43" fill="none" stroke="#4A72C4" stroke-width="1.3" stroke-linecap="round" opacity="0.4"/>
          <!-- Tiny smile line -->
          <path d="M97 42 Q99 43, 100 43" fill="none" stroke="#4A72C4" stroke-width="0.7" stroke-linecap="round" opacity="0.25"/>
        </g>

        <!-- === CHEEK BLUSH === -->
        <ellipse cx="80" cy="38" rx="5" ry="3" fill="#FF9EC2" opacity="0.1"/>

        <!-- === NOSE HIGHLIGHT === -->
        <ellipse cx="96" cy="32" rx="3" ry="4" fill="white" opacity="0.08"/>
      </svg>
    </div>
  </div>

  <div class="container">
    <div class="hero__inner">
      <div class="hero__orb-wrap" aria-hidden="true">
        <div class="hero__orb-glow"></div>
        <div class="hero__orb-sphere"></div>
        <div class="hero__orb-ring"></div>
        <div class="hero__orb-ring hero__orb-ring--2"></div>
        <div class="hero__orb-particle"></div>
        <div class="hero__orb-particle"></div>
        <div class="hero__orb-particle"></div>
        <div class="hero__orb-particle"></div>
      </div>
      <div class="hero__content">
        <div class="hero__badge">Available for projects</div>
        <h1 class="hero__title">Designing <em>calm,</em><br>usable products.</h1>
        <p class="hero__subtitle">I'm Akmal Mahesa Herdaka, a UI/UX designer and front-end developer studying Teknologi Informasi at Telkom University Jakarta. I craft thoughtful digital experiences that put people first.</p>
        <div class="hero__actions">
          <a href="#work" class="btn btn--primary">
            View Work
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
          <a href="#contact" class="btn btn--ghost">Get in touch</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════ ABOUT ═══════ -->
<section class="section" id="about">
  <div class="container">
    <div class="about__grid">
      <div class="about__photo-frame glass reveal">
        <img src="<?= asset('img/photo.png') ?>" alt="Akmal Mahesa Herdaka">
      </div>
      <div class="about__text reveal reveal-delay-1">
        <div class="section__label">About Me</div>
        <h2 class="section__title">Building bridges between<br>people and pixels.</h2>
        <p>I believe the best digital products feel invisible. They help people accomplish what they need without getting in the way. As a designer and developer, I bring a dual perspective: understanding the craft of visual design while being grounded in what's technically feasible.</p>
        <p>Currently pursuing Teknologi Informasi at Telkom University Jakarta, I spend my time exploring the intersection of usability, aesthetics, and engineering. When I'm not pushing pixels or writing code, I'm probably researching how people actually use the things we build.</p>

        <div class="about__meta">
          <div class="about__meta-item glass">
            <div class="about__meta-label">Education</div>
            <div class="about__meta-value">Telkom University Jakarta</div>
          </div>
          <div class="about__meta-item glass">
            <div class="about__meta-label">Program</div>
            <div class="about__meta-value">Teknologi Informasi</div>
          </div>
          <div class="about__meta-item glass">
            <div class="about__meta-label">Focus</div>
            <div class="about__meta-value">UI/UX Design</div>
          </div>
          <div class="about__meta-item glass">
            <div class="about__meta-label">Also</div>
            <div class="about__meta-value">Front-End Development</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════ SKILLS ═══════ -->
<section class="section" id="skills">
  <div class="container" style="text-align:center;">
    <div class="section__label reveal">Capabilities</div>
    <h2 class="section__title reveal reveal-delay-1">What I bring to the table.</h2>

    <div class="skills__grid">
      <div class="skill-card glass reveal reveal-delay-1">
        <div class="skill-card__inner">
          <div class="skill-card__icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
          </div>
          <div class="skill-card__title">Research &amp; Strategy</div>
          <div class="skill-card__list">
            <span class="skill-card__tag">User Research</span>
            <span class="skill-card__tag">Empathy Mapping</span>
            <span class="skill-card__tag">Information Architecture</span>
            <span class="skill-card__tag">Usability Testing</span>
          </div>
        </div>
      </div>

      <div class="skill-card glass reveal reveal-delay-2">
        <div class="skill-card__inner">
          <div class="skill-card__icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
          </div>
          <div class="skill-card__title">Design &amp; Craft</div>
          <div class="skill-card__list">
            <span class="skill-card__tag">Visual Design</span>
            <span class="skill-card__tag">Typography</span>
            <span class="skill-card__tag">Wireframing</span>
            <span class="skill-card__tag">Prototyping</span>
            <span class="skill-card__tag">Interaction Design</span>
          </div>
        </div>
      </div>

      <div class="skill-card glass reveal reveal-delay-3">
        <div class="skill-card__inner">
          <div class="skill-card__icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
          </div>
          <div class="skill-card__title">Engineering</div>
          <div class="skill-card__list">
            <span class="skill-card__tag">Responsive Design</span>
            <span class="skill-card__tag">Adaptive Layouts</span>
            <span class="skill-card__tag">Front-End Code</span>
            <span class="skill-card__tag">Design Systems</span>
            <span class="skill-card__tag">Communication</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════ TOOLS ═══════ -->
<section class="section" id="tools">
  <div class="container" style="text-align:center;">
    <div class="section__label reveal">Toolkit</div>
    <h2 class="section__title reveal reveal-delay-1">Tools I work with daily.</h2>

    <div class="tools__strip reveal reveal-delay-2">
      <?php
      $tools = [
          ['name' => 'Figma',    'img' => 'figma.svg'],
          ['name' => 'Framer',   'img' => 'framer.svg'],
          ['name' => 'Mockflow', 'img' => 'mockflow.svg'],
          ['name' => 'Adobe XD', 'img' => 'adobe-xd.svg'],
          ['name' => 'VS Code',  'img' => 'vscode.svg'],
          ['name' => 'Laravel',  'img' => 'laravel.svg'],
          ['name' => 'Next.js',  'img' => 'nextjs.svg'],
          ['name' => 'Tailwind', 'img' => 'tailwindcss.svg'],
      ];
      foreach ($tools as $tool): ?>
        <div class="tool-badge glass">
          <div class="tool-badge__icon">
            <img src="<?= asset('img/tools/' . e($tool['img'])) ?>"
                 alt="<?= e($tool['name']) ?> logo"
                 loading="lazy">
          </div>
          <?= e($tool['name']) ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════ SELECTED WORK ═══════ -->
<section class="section" id="work">
  <div class="container container--wide">
    <div class="section__label reveal">Selected Work</div>
    <h2 class="section__title reveal reveal-delay-1">Things I've been working on.</h2>

    <div class="work__grid">
      <?php foreach ($projects as $i => $proj): ?>
        <a href="/project.php?slug=<?= urlencode($proj['slug']) ?>"
           class="work-card work-card--<?= e($proj['size']) ?> glass reveal reveal-delay-<?= ($i % 4) + 1 ?>">
          <div class="work-card__thumb">
            <img src="<?= asset('img/' . e($proj['slug']) . '/cover.png') ?>"
                 alt="<?= e($proj['title']) ?> preview"
                 loading="lazy">
          </div>
          <div class="work-card__body">
            <div class="work-card__category"><?= e($proj['category']) ?></div>
            <div class="work-card__title"><?= e($proj['title']) ?></div>
            <div class="work-card__tagline"><?= e($proj['tagline']) ?></div>
            <div class="work-card__arrow">
              View project
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════ DARK CONTRAST BAND ═══════ -->
<section class="section dark-band">
  <div class="container">
    <div class="dark-band__inner">
      <div class="reveal">
        <div class="dark-band__label">My Approach</div>
        <h2 class="dark-band__title">Design with empathy.<br>Build with precision.</h2>
        <p class="dark-band__text">Every project starts with understanding people, their goals, their frustrations, their context. From there, I move through research, wireframing, and iteration until the design feels effortless. Then I bring it to life with clean, maintainable code.</p>
      </div>
      <div class="dark-band__stats reveal reveal-delay-2">
        <div class="dark-band__stat glass glass--dark">
          <div class="dark-band__stat-number">8+</div>
          <div class="dark-band__stat-label">Projects Completed</div>
        </div>
        <div class="dark-band__stat glass glass--dark">
          <div class="dark-band__stat-number">3+</div>
          <div class="dark-band__stat-label">Years of Design</div>
        </div>
        <div class="dark-band__stat glass glass--dark">
          <div class="dark-band__stat-number">5</div>
          <div class="dark-band__stat-label">Design Tools Mastered</div>
        </div>
        <div class="dark-band__stat glass glass--dark">
          <div class="dark-band__stat-number">∞</div>
          <div class="dark-band__stat-label">Curiosity &amp; Drive</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════ GUESTBOOK ═══════ -->
<section class="section" id="guestbook">
  <div class="container">
    <div class="section__label reveal">Guestbook</div>
    <h2 class="section__title reveal reveal-delay-1">Leave a note.</h2>

    <div class="guestbook__grid">
      <div class="guestbook__form-card glass reveal reveal-delay-2">
        <?php if ($flash && (strpos($_SERVER['REQUEST_URI'], '#guestbook') !== false || isset($_GET['status']))): ?>
          <div class="flash flash--<?= e($flash['type']) ?>"><?= e($flash['text']) ?></div>
        <?php endif; ?>

        <form action="/handlers/guestbook.php" method="POST">
          <div class="form-honeypot" aria-hidden="true">
            <label for="favorite_color">Leave this empty</label>
            <input type="text" name="favorite_color" id="favorite_color" tabindex="-1" autocomplete="off">
          </div>

          <div class="form-group">
            <label for="guest_name">Your Name</label>
            <input type="text" name="guest_name" id="guest_name" class="form-input"
                   required maxlength="80" placeholder="What should we call you?">
          </div>

          <div class="form-group">
            <label for="guest_message">Message</label>
            <textarea name="guest_message" id="guest_message" class="form-textarea"
                      required maxlength="500" placeholder="Say hello, leave feedback, or just wave..."></textarea>
          </div>

          <button type="submit" class="btn btn--primary" style="width:100%;justify-content:center;">
            Sign Guestbook
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
          </button>
        </form>
      </div>

      <div class="guestbook__entries reveal reveal-delay-3">
        <?php
        $gb_file = __DIR__ . '/data/guestbook.json';
        $entries = [];
        if (is_file($gb_file)) {
            $raw = file_get_contents($gb_file);
            if ($raw !== false) {
                $entries = json_decode($raw, true) ?: [];
            }
        }

        if (empty($entries)): ?>
          <div class="guestbook__empty glass">
            No entries yet. Be the first to sign!
          </div>
        <?php else:
          foreach (array_slice($entries, 0, 20) as $entry): ?>
            <div class="guestbook__entry">
              <div class="guestbook__entry-header">
                <span class="guestbook__entry-name"><?= e($entry['name'] ?? '') ?></span>
                <span class="guestbook__entry-date"><?= e($entry['date'] ?? '') ?></span>
              </div>
              <p class="guestbook__entry-message"><?= e($entry['message'] ?? '') ?></p>
            </div>
          <?php endforeach;
        endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- ═══════ CONTACT ═══════ -->
<section class="section" id="contact">
  <div class="container">
    <div class="contact__grid">
      <div class="reveal">
        <div class="section__label">Get in Touch</div>
        <h2 class="contact__info-title">Let's make something<br>great together.</h2>
        <p class="contact__info-text">Have a project in mind, a question, or just want to say hello? I'd love to hear from you. Drop me a message and I'll get back to you as soon as I can.</p>

        <div class="contact__socials">
          <a href="https://www.instagram.com/amnahesa" target="_blank" rel="noopener noreferrer" class="contact__social-link">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
            @amnahesa
          </a>
          <a href="https://github.com/akmalmahesa" target="_blank" rel="noopener noreferrer" class="contact__social-link">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg>
            akmalmahesa
          </a>
          <a href="https://www.linkedin.com/in/akmal-mahesa-herdaka-39ab64290/" target="_blank" rel="noopener noreferrer" class="contact__social-link">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
            Akmal Mahesa Herdaka
          </a>
        </div>
      </div>

      <div class="contact__form-card glass reveal reveal-delay-2">
        <?php if ($flash): ?>
          <div class="flash flash--<?= e($flash['type']) ?>"><?= e($flash['text']) ?></div>
        <?php endif; ?>

        <form action="/handlers/contact.php" method="POST">
          <div class="form-honeypot" aria-hidden="true">
            <label for="website">Leave this empty</label>
            <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
          </div>

          <div class="form-group">
            <label for="contact_name">Your Name</label>
            <input type="text" name="name" id="contact_name" class="form-input"
                   required maxlength="100" placeholder="Jane Doe">
          </div>

          <div class="form-group">
            <label for="contact_email">Email Address</label>
            <input type="email" name="email" id="contact_email" class="form-input"
                   required maxlength="200" placeholder="jane@example.com">
          </div>

          <div class="form-group">
            <label for="contact_message">Message</label>
            <textarea name="message" id="contact_message" class="form-textarea"
                      required maxlength="2000" placeholder="Tell me about your project or just say hello..."></textarea>
          </div>

          <button type="submit" class="btn btn--primary" style="width:100%;justify-content:center;">
            Send Message
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
