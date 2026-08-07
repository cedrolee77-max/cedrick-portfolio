<?php
$pageTitle = 'Cedrick Isaac | Junior Web Developer';
$activePage = 'home';
require __DIR__ . '/includes/header.php';
?>

<main>
  <section id="home" class="hero-section position-relative overflow-hidden">
    <div class="hero-grid"></div>
    <div class="hero-glow glow-one"></div>
    <div class="hero-glow glow-two"></div>
    <div class="container position-relative py-5">
      <div class="row align-items-center min-vh-75 g-5 py-5">
        <div class="col-lg-7">
          <p class="eyebrow"><span class="live-dot"></span> Junior web developer · Cagayan de Oro, Philippines</p>
          <h1>Building clean web experiences <span>one project at a time.</span></h1>
          <p class="hero-copy">Hi, I’m Cedrick Isaac. I’m a detail-oriented BSIT graduate who enjoys turning ideas into responsive, user-friendly websites and practical web applications.</p>
          <div class="d-flex flex-wrap gap-3 mt-4">
            <a class="btn btn-primary btn-lg px-4" href="#projects">View my projects <i class="bi bi-arrow-down-right ms-1"></i></a>
            <a class="btn btn-quiet btn-lg px-4" href="#contact">Let’s connect <i class="bi bi-arrow-up-right ms-1"></i></a>
          </div>
          <div class="hero-stack"><span>HTML5</span><span>CSS3</span><span>JavaScript</span><span>PHP</span><span>Laravel</span></div>
        </div>

        <div class="col-lg-5">
          <div class="developer-showcase mx-lg-auto">
            <div class="showcase-top"><span>CEDRICK.ISAAC</span><i class="bi bi-code-square"></i></div>
            <div class="portrait-mark">
              <div class="portrait-ring">
                <img src="assets/images/profile-pic.png" alt="Cedrick Isaac" class="profile-image">
              </div>
              <p>Junior<br>Developer</p>
            </div>
            <div class="code-window">
              <span class="code-dots"><i></i><i></i><i></i></span>
              <code><em>const</em> developer = {<br>&nbsp;&nbsp;curious: <b>true</b>,<br>&nbsp;&nbsp;alwaysLearning: <b>true</b><br>};</code>
            </div>
            <div class="availability-card"><span class="live-dot"></span><small>Currently building</small><strong>Web projects &amp; skills</strong></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="proof-strip">
    <div class="container">
      <div class="row g-3 text-center text-lg-start">
        <div class="col-sm-4">
          <strong>BSIT Graduate</strong>
          <span>Capital University · 2022–2026</span>
        </div>
        <div class="col-sm-4">
          <strong>Frontend + Backend</strong>
          <span>Responsive, full-stack web projects</span>
        </div>
        <div class="col-sm-4">
          <strong>Open to opportunities</strong>
          <span>Ready to learn, contribute, and grow</span>
        </div>
      </div>
    </div>
  </section>

  <section id="about" class="section-pad dark-section">
    <div class="container">
      <div class="row align-items-end g-5">
        <div class="col-lg-5">
          <p class="section-kicker">01 · About me</p>
          <h2>Growing through every <span>line of code.</span></h2>
        </div>
        <div class="col-lg-7">
          <p class="large-copy">I bring hands-on internship experience in front-end development, user interface implementation, and modern web design. I care about responsive layouts, clean details, and creating experiences that feel simple to use.</p>
          <a class="text-link" href="#experience">See my experience <i class="bi bi-arrow-down-right"></i></a>
        </div>
      </div>
    </div>
  </section>

  <section id="skills" class="section-pad features-section">
    <div class="container">
      <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end mb-5">
        <div>
          <p class="section-kicker">02 · My toolkit</p>
          <h2>Skills I’m building with.</h2>
        </div>
        <p class="section-intro mb-0">A practical foundation for creating modern, responsive web applications.</p>
      </div>

      <?php
      // Keep data definition local to the section (not separated into another file)
      $skills = [
        ['icon' => 'bi-layout-text-window-reverse', 'title' => 'Front-end development', 'copy' => 'HTML5, CSS3, JavaScript, Bootstrap, and responsive web design.'],
        ['icon' => 'bi-braces-asterisk', 'title' => 'Back-end foundations', 'copy' => 'PHP, Laravel Framework, and building functional web features.'],
        ['icon' => 'bi-database-check', 'title' => 'Data & workflow', 'copy' => 'MySQL database management, Git/GitHub, UI/UX, and Figma.'],
      ];
      ?>

      <div class="row g-3">
        <?php foreach ($skills as $index => $skill): ?>
          <div class="col-md-4">
            <article class="skill-card h-100">
              <i class="bi <?= htmlspecialchars($skill['icon']) ?> skill-icon"></i>
              <span class="card-number">0<?= $index + 1 ?></span>
              <h3><?= htmlspecialchars($skill['title']) ?></h3>
              <p><?= htmlspecialchars($skill['copy']) ?></p>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section id="projects" class="section-pad projects-section">
    <div class="container">
      <div class="row align-items-end mb-5 g-3">
        <div class="col-lg-7">
          <p class="section-kicker">03 · Selected projects</p>
          <h2>Learning by building things that matter.</h2>
        </div>
        <div class="col-lg-5">
          <p class="section-intro mb-0">Projects from freelance work and academic development, made with a focus on useful, intuitive experiences.</p>
        </div>
      </div>

      <?php
      // Projects defined here to keep file cohesive
      $projects = [
        ['class' => 'project-one', 'title' => 'BHQ.AE Website', 'copy' => 'A responsive business website designed as a one-time freelance project.', 'tags' => 'PHP · HTML · CSS', 'icon' => 'bi-arrow-up-right', 'label' => 'FREELANCE'],
        ['class' => 'project-two', 'title' => 'Hardware Inventory System', 'copy' => 'A capstone web app for tracking inventory, stock, reporting, and sales.', 'tags' => 'Laravel · MySQL · Bootstrap', 'icon' => 'bi-box-seam', 'label' => 'STOCK / SALES'],
        ['class' => 'project-three', 'title' => 'Repoint Solutions Co.', 'copy' => 'Internship work supporting responsive interfaces and reusable React UI components.', 'tags' => 'React · JavaScript · GitHub', 'icon' => 'bi-code-slash', 'label' => 'INTERNSHIP'],
      ];
      ?>

      <div class="row g-4">
        <?php foreach ($projects as $project): ?>
          <div class="col-lg-4">
            <article class="project-card <?= htmlspecialchars($project['class']) ?> h-100">
              <div class="project-art">
                <span class="art-label"><?= htmlspecialchars($project['label']) ?></span>
                <i class="bi <?= htmlspecialchars($project['icon']) ?>"></i>
              </div>
              <div class="project-body">
                <span><?= htmlspecialchars($project['tags']) ?></span>
                <h3><?= htmlspecialchars($project['title']) ?></h3>
                <p><?= htmlspecialchars($project['copy']) ?></p>
                <a href="#contact" aria-label="Ask about <?= htmlspecialchars($project['title']) ?>">Discuss project <i class="bi bi-arrow-up-right"></i></a>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section id="experience" class="section-pad experience-section">
    <div class="container">
      <div class="row g-5">
        <div class="col-lg-4">
          <p class="section-kicker">04 · Experience</p>
          <h2>Early experience, real contribution.</h2>
          <p class="section-intro">I’m eager to contribute to a collaborative team while continuing to sharpen my technical skills.</p>
        </div>
        <div class="col-lg-8">
          <div class="timeline">
            <article class="timeline-item">
              <div>
                <span>2025</span>
                <h3>Front-End Website Intern</h3>
                <p class="company">Repoint Solutions Co.</p>
              </div>
              <p>Developed responsive web applications with React, HTML, CSS, JavaScript, and Bootstrap; converted UI/UX wireframes into reusable components and worked with GitHub for version control.</p>
            </article>

            <article class="timeline-item">
              <div>
                <span>Freelance project</span>
                <h3>Full Stack Developer</h3>
                <p class="company">BHQ.AE Website</p>
              </div>
              <p>Designed and implemented a modern business website, delivering both front-end and back-end work with a responsive, smooth user experience.</p>
            </article>

            <article class="timeline-item">
              <div>
                <span>2022–2026</span>
                <h3>Bachelor of Science in IT</h3>
                <p class="company">Capital University</p>
              </div>
              <p>Focused on web development, database management, and practical project-based learning.</p>
            </article>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="contact" class="contact-section section-pad">
    <div class="container">
      <div class="contact-shell">
        <div class="row g-5 align-items-center">
          <div class="col-lg-5">
            <p class="section-kicker">05 · Get in touch</p>
            <h2>Let’s build something useful.</h2>
            <p class="text-white-50 fs-5">Have an opportunity, project, or idea? I’d be glad to hear from you.</p>
            <a class="contact-email" href="mailto:cedrlee77@gmail.com">cedrlee77@gmail.com</a>
            <p class="contact-location"><i class="bi bi-geo-alt"></i> Cagayan de Oro City, Philippines</p>
          </div>

          <div class="col-lg-7">
            <form class="contact-form" action="contact.php" method="post" novalidate>
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="name">Name</label>
                  <input id="name" name="name" required class="form-control">
                </div>
                <div class="col-md-6">
                  <label for="email">Email</label>
                  <input id="email" name="email" type="email" required class="form-control">
                </div>
                <div class="col-12">
                  <label for="subject">Subject</label>
                  <input id="subject" name="subject" required class="form-control">
                </div>
                <div class="col-12">
                  <label for="message">Message</label>
                  <textarea id="message" name="message" rows="5" required class="form-control"></textarea>
                </div>
                <div class="col-12">
                  <button class="btn btn-primary btn-lg px-4" type="submit">Send message <i class="bi bi-send ms-1"></i></button>
                </div>
              </div>
            </form>
          </div>

        </div>
      </div>
    </div>
  </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
