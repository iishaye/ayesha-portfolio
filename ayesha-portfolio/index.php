<?php
require_once __DIR__ . '/config/bootstrap.php';
$repo = new PortfolioRepository();
$data = $repo->getPublicData();
$profile = $data['profile'] ?? ['name' => 'Ayesha Artates', 'title' => 'Aspiring Frontend Developer', 'bio' => 'Hello!'];
$projects = $data['projects'] ?? [];
$ownerEmail = $data['owner_email'] ?? 'admin@ayesha.com';
$skills = $data['skills'] ?? [];
$education = $data['education'] ?? [];
$experience = $data['experience'] ?? [];
$pageTitle = ($profile['name'] ?? 'Ayesha') . ' | Portfolio';
$brandName = explode(' ', trim((string)($profile['name'] ?? 'Ayesha')))[0] ?: 'Ayesha';
$footerBrand = $brandName;
$footerText = $profile['title'] ?? 'Frontend Developer';
include __DIR__ . '/includes/public_header.php';
?>

<section id="hero" class="hero">
    <div class="container hero-container">
        <div class="hero-content">
            <div class="hero-greeting">hello!</div>
            <h1 class="hero-title">
                I am <span class="hero-name"><?= e($profile['name'] ?? 'Ayesha') ?></span>.
            </h1>
            <p class="hero-description">
                <?= e($profile['bio'] ?? 'A creative frontend developer passionate about building modern, responsive, and visually engaging web experiences.') ?>
            </p>
            <div class="hero-actions">
                <a href="#projects" class="cta-btn">View My Work</a>
                <a href="#contacts" class="ghost-btn">Contact Me</a>
            </div>
        </div>
        <div class="hero-visual">
            <?php $heroImage = 'assets/img/hero/hero-bg.jpg'; ?>
            <img src="<?= e($heroImage) ?>" alt="Developer workspace illustration">
        </div>
    </div>
</section>

<section id="about" class="about">
    <div class="container">
        <div class="about-container">

            <!-- ROW 1 -->
            <div class="about-col profile-col">
                <div class="about-card profile-card">
                    <div class="profile-pic" <?= !empty($profile['image']) ? 'style="background-image:url(' . e($profile['image']) . '); background-size:cover; background-position:center;"' : '' ?>></div>
                    <h3 class="profile-name"><?= e($profile['name']) ?></h3>
                    <p class="profile-title"><?= e($profile['title'] ?: 'Aspiring Frontend Developer') ?></p>

                    <div class="profile-socials">
                        <a href="#" aria-label="GitHub"><i class="fab fa-github"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#contacts" aria-label="Email"><i class="fas fa-envelope"></i></a>
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    </div>
                </div>
            </div>

            <div class="about-col work-col">
                <div class="about-card">
                    <h4 class="card-title">Work Experience</h4>
                    <?php if ($experience): ?>
                        <?php foreach ($experience as $item): ?>
                            <div class="experience-item">
                                <h5><?= e($item['title']) ?></h5>
                                <span><?= e($item['date_range']) ?></span>
                                <p><?= e($item['description']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="empty-state">No work experience added yet.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="about-col education-col">
                <div class="about-card">
                    <h4 class="card-title">Education</h4>
                    <?php if ($education): ?>
                        <?php foreach ($education as $item): ?>
                            <div class="education-item">
                                <h5><?= e($item['program']) ?></h5>
                                <span><?= e($item['year']) ?></span>
                                <p><?= e($item['school']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="empty-state">No education details added yet.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ROW 2 -->
            <div class="skills-card-row">
                <div class="about-card skills-card">
                    <div class="skills-card-header">
                        <h4 class="card-title">Technologies I Work With</h4>
                    </div>

                    <div class="skills-grid">
                        <?php if ($skills): ?>
                            <?php foreach ($skills as $skill): ?>
                                <article class="skill-chip-card">
                                    <div class="skill-chip-top">
                                        <div class="skill-logo-wrap">
                                            <?php if (!empty($skill['logo_path'])): ?>
                                                <img src="<?= e($skill['logo_path']) ?>" alt="<?= e($skill['skill_name']) ?> logo" class="skill-logo-image">
                                            <?php else: ?>
                                                <span class="skill-logo-fallback"><?= e(strtoupper(substr($skill['skill_name'], 0, 1))) ?></span>
                                            <?php endif; ?>
                                        </div>

                                        <div class="skill-chip-meta">
                                            <strong><?= e($skill['skill_name']) ?></strong>
                                            <span><?= e($skill['description'] ?: 'Skill added from admin dashboard') ?></span>
                                        </div>
                                    </div>

                                    <div class="skill-progress-row">
                                        <span>Proficiency</span>
                                        <strong><?= e((string) ($skill['level'] ?? 0)) ?>%</strong>
                                    </div>

                                    <div class="skill-progress-bar">
                                        <span style="width: <?= (int) ($skill['level'] ?? 0) ?>%"></span>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-state">No technologies added yet. Add them from the admin dashboard.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section id="projects" class="projects">
  <div class="container">
    <h2 class="projects-title">My Projects</h2>
    <p class="projects-subtitle">Selected works showcasing my frontend skills and creativity</p>

    <div class="projects-pager">
      <div class="projects-pager-box" id="projectsPagerNumbers"></div>
      <button type="button" class="projects-pager-next" id="projectsPagerNext">Next</button>
    </div>

    <?php if ($projects): ?>
      <div class="projects-stage">
        <?php foreach ($projects as $index => $project): ?>
          <?php
            $projectTech = [];
            if (!empty($project['technologies_used'])) {
                $projectTech = array_values(array_filter(array_map('trim', explode(',', (string) $project['technologies_used']))));
            }
          ?>
          <article class="project-feature <?= $index === 0 ? 'is-active' : '' ?>">
            <div class="project-feature-media">
              <img src="<?= e($project['thumbnail'] ?: 'assets/img/projects/1.png') ?>" alt="<?= e($project['title']) ?>">
            </div>

            <div class="project-feature-content">
              <h3 class="project-feature-title"><?= e($project['title']) ?></h3>
              <p class="project-feature-description"><?= e($project['description']) ?></p>

              <?php if ($projectTech): ?>
                <div class="project-tech-block">
                  <span class="project-tech-label">Technologies Used</span>
                  <div class="project-tech-list">
                    <?php foreach ($projectTech as $tech): ?>
                      <span class="project-tech-chip"><?= e($tech) ?></span>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php endif; ?>

              <div class="project-feature-actions">
                <?php if (!empty($project['github_link'])): ?>
                  <a href="<?= e($project['github_link']) ?>" target="_blank" rel="noopener" class="cta-btn">GitHub</a>
                <?php endif; ?>

                <?php if (!empty($project['live_demo'])): ?>
                  <a href="<?= e($project['live_demo']) ?>" target="_blank" rel="noopener" class="ghost-btn">Live Demo</a>
                <?php endif; ?>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state-card">No projects available yet. Add your first project from the admin dashboard.</div>
    <?php endif; ?>
  </div>
</section>


<section id="services" class="services">
    <div class="container services-grid">
        <div class="services-title">
            <div class="section-title">
                <span>My services</span>
                <h2>What can I offer?</h2>
            </div>
            <p>I design and develop digital solutions that combine creativity and functionality. From websites to smart systems, I help turn ideas into real, working projects.</p>
        </div>

        <div class="services-list">
            <article class="services-item">
                <div class="services-item-icon">
                    <i class="fa-solid fa-laptop-code"></i>
                </div>
                <h4>Website Design & Development</h4>
                <p>I create responsive, modern websites that are fast, user-friendly, and tailored to your needs.</p>
            </article>

            <article class="services-item">
                <div class="services-item-icon">
                    <i class="fa-solid fa-gears"></i>
                </div>
                <h4>Custom System Development</h4>
                <p>I build efficient systems for managing data, automating tasks, and improving workflows.</p>
            </article>

            <article class="services-item">
                <div class="services-item-icon">
                    <i class="fa-solid fa-diagram-project"></i>
                </div>
                <h4>Capstone & Academic Projects</h4>
                <p>I assist in designing and developing capstone and academic projects that are functional and presentation-ready.</p>
            </article>

            <article class="services-item">
                <div class="services-item-icon">
                    <i class="fa-solid fa-microchip"></i>
                </div>
                <h4>Arduino & IoT Projects</h4>
                <p>I develop smart solutions using Arduino and IoT technologies, including sensors, automation systems, and monitoring applications.</p>
            </article>
        </div>
    </div>
</section>


<section id="contacts" class="contact">
    <div class="container contact-grid">
        <div class="contact-info">
            <span class="contact-label">Contact</span>
            <h2>Let’s Work Together</h2>
            <p>Have a project in mind or just want to say hello? I’m always open to discussing new ideas, collaborations, and opportunities.</p>

            <ul class="contact-details">
                <li><strong>Email:</strong> <a href="mailto:ayeshaartates5@gmail.com">ayeshaartates5@gmail.com</a></li>
                <li><strong>Location:</strong> Philippines</li>
            </ul>
            </div>

            <div class="contact-form-wrap">
            <form class="contact-form" action="handlers/app.php?action=contact" method="POST">
                <div class="form-group">
                <input type="text" name="name" placeholder="Your name" required>
                </div>

                <div class="form-group">
                <input type="email" name="email" placeholder="Your email" required>
                </div>

                <div class="form-group">
                <textarea name="message" rows="6" placeholder="Your message" required></textarea>
                </div>

                <button type="submit" class="cta-btn">Send Message</button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
