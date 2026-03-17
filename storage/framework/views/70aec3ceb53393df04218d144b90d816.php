<?php $__env->startSection('title', 'Firman Dwi Nugraha — Web Developer & Tech Enthusiast'); ?>

<?php $__env->startSection('content'); ?>

<!-- ============================================================
     NAVIGATION
============================================================ -->
<nav class="navbar" id="navbar">
    <div class="nav-container">
        <a href="#home" class="nav-logo">
            <span class="logo-bracket">&lt;</span>Firman<span class="logo-dot">.</span>dev<span class="logo-bracket">/&gt;</span>
        </a>
        <ul class="nav-menu" id="navMenu">
            <li><a href="#home"     class="nav-link active" data-section="home">Home</a></li>
            <li><a href="#about"    class="nav-link" data-section="about">About</a></li>
            <li><a href="#skills"   class="nav-link" data-section="skills">Skills</a></li>
            <li><a href="#projects" class="nav-link" data-section="projects">Projects</a></li>
            <li><a href="#contact"  class="nav-link" data-section="contact">Contact</a></li>
        </ul>
        <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<!-- ============================================================
     HERO SECTION
============================================================ -->
<section class="hero" id="home">
    <canvas id="threeCanvas"></canvas>
    <div class="hero-overlay"></div>

    <!-- Floating Shapes -->
    <div class="floating-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
        <div class="shape shape-5"></div>
    </div>

    <!-- Grid Lines Background -->
    <div class="grid-bg"></div>

    <div class="hero-content">
        <div class="hero-tag">
            <span class="tag-dot"></span>
            Available for work
        </div>

        <h1 class="hero-name">
            <span class="name-line name-line-1">Firman</span>
            <span class="name-line name-line-2">Dwi Nugraha</span>
        </h1>

        <div class="hero-subtitle">
            <span class="static-text">I'm a </span>
            <span class="typing-container">
                <span class="typing-text" id="typingText"></span>
                <span class="typing-cursor">|</span>
            </span>
        </div>

        <p class="hero-desc">
            Crafting elegant digital experiences with modern web technologies.<br>
            Passionate about clean code, performance, and beautiful UI.
        </p>

        <div class="hero-cta">
            <a href="#projects" class="btn btn-primary">
                <span>View Portfolio</span>
                <i class="fas fa-arrow-right"></i>
            </a>
            <a href="#contact" class="btn btn-outline">
                <span>Contact Me</span>
                <i class="fas fa-paper-plane"></i>
            </a>
        </div>

        <div class="hero-social">
            <a href="https://github.com/firman"    class="social-icon" target="_blank" title="GitHub"><i class="fab fa-github"></i></a>
            <a href="https://linkedin.com/in/firman" class="social-icon" target="_blank" title="LinkedIn"><i class="fab fa-linkedin"></i></a>
            <a href="https://instagram.com/firman" class="social-icon" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
        </div>

        <div class="hero-stats">
            <div class="stat-item">
                <span class="stat-number" data-count="<?php echo e($projects->count()); ?>">0</span>
                <span class="stat-label">Projects</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-number" data-count="<?php echo e($skills->flatten()->count()); ?>">0</span>
                <span class="stat-label">Skills</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-item">
                <span class="stat-number" data-count="3">0</span>
                <span class="stat-label">Years Exp.</span>
            </div>
        </div>
    </div>

    <div class="scroll-indicator">
        <div class="scroll-mouse">
            <div class="scroll-wheel"></div>
        </div>
        <span>Scroll Down</span>
    </div>
</section>

<!-- ============================================================
     ABOUT SECTION
============================================================ -->
<section class="section about-section" id="about">
    <div class="parallax-bg about-parallax"></div>
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">// about me</span>
            <h2 class="section-title">Who <span class="gradient-text">I Am</span></h2>
            <div class="section-line"></div>
        </div>

        <div class="about-grid">
            <div class="about-visual" data-aos="fade-right">
                <div class="profile-card">
                    <div class="profile-img-wrapper">
                        <div class="profile-img-placeholder">
                            <i class="fas fa-user"></i>
                            <span>FDN</span>
                        </div>
                        <div class="profile-glow"></div>
                        <div class="profile-ring ring-1"></div>
                        <div class="profile-ring ring-2"></div>
                    </div>
                    <div class="profile-badge">
                        <span class="badge-dot"></span>
                        Open to Work
                    </div>
                </div>

                <div class="about-code-card">
                    <div class="code-header">
                        <span class="code-dot red"></span>
                        <span class="code-dot yellow"></span>
                        <span class="code-dot green"></span>
                        <span class="code-filename">firman.js</span>
                    </div>
                    <pre class="code-content"><code><span class="c-keyword">const</span> <span class="c-var">developer</span> = {
  <span class="c-key">name</span>: <span class="c-str">"Firman Dwi Nugraha"</span>,
  <span class="c-key">role</span>: <span class="c-str">"Full-Stack Developer"</span>,
  <span class="c-key">location</span>: <span class="c-str">"Indonesia 🇮🇩"</span>,
  <span class="c-key">passion</span>: <span class="c-str">"Building web apps"</span>,
  <span class="c-key">coffee</span>: <span class="c-num">∞</span>
};</code></pre>
                </div>
            </div>

            <div class="about-content" data-aos="fade-left">
                <h3 class="about-greeting">Hello There! <span class="wave">👋</span></h3>
                <p class="about-text">
                    Saya adalah <strong>Web Developer</strong> yang bersemangat dalam membangun solusi digital yang elegan dan fungsional.
                    Dengan pengalaman dalam pengembangan aplikasi web full-stack, saya mengkhususkan diri pada
                    <strong>Laravel</strong>, <strong>JavaScript</strong>, dan desain UI/UX modern.
                </p>
                <p class="about-text">
                    Saya percaya bahwa kode yang baik bukan hanya tentang fungsionalitas — tetapi juga tentang
                    keterbacaan, performa, dan pengalaman pengguna yang luar biasa.
                </p>

                <div class="about-info-grid">
                    <div class="info-item">
                        <span class="info-icon"><i class="fas fa-graduation-cap"></i></span>
                        <div>
                            <span class="info-label">Education</span>
                            <span class="info-value">SMK XI SIJA 2</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <span class="info-icon"><i class="fas fa-map-marker-alt"></i></span>
                        <div>
                            <span class="info-label">Location</span>
                            <span class="info-value">Indonesia</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <span class="info-icon"><i class="fas fa-briefcase"></i></span>
                        <div>
                            <span class="info-label">Status</span>
                            <span class="info-value">Available</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <span class="info-icon"><i class="fas fa-code"></i></span>
                        <div>
                            <span class="info-label">Focus</span>
                            <span class="info-value">Full-Stack Web</span>
                        </div>
                    </div>
                </div>

                <div class="about-cta">
                    <a href="#contact" class="btn btn-primary btn-sm">
                        <i class="fas fa-envelope"></i> Hire Me
                    </a>
                    <a href="#projects" class="btn btn-ghost btn-sm">
                        <i class="fas fa-eye"></i> See Work
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     SKILLS SECTION
============================================================ -->
<section class="section skills-section" id="skills">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">// tech stack</span>
            <h2 class="section-title">My <span class="gradient-text">Skills</span></h2>
            <div class="section-line"></div>
        </div>

        <!-- Skill Category Tabs -->
        <div class="skill-tabs" data-aos="fade-up">
            <button class="skill-tab active" data-tab="all">All</button>
            <button class="skill-tab" data-tab="frontend">Frontend</button>
            <button class="skill-tab" data-tab="backend">Backend</button>
            <button class="skill-tab" data-tab="database">Database</button>
            <button class="skill-tab" data-tab="tools">Tools</button>
        </div>

        <!-- Skills Grid -->
        <div class="skills-grid" id="skillsGrid">
            <?php $__currentLoopData = $skills->flatten(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="skill-card" data-category="<?php echo e($skill->category); ?>" data-aos="zoom-in">
                <div class="skill-icon-wrapper" style="--skill-color: <?php echo e($skill->color); ?>">
                    <i class="<?php echo e($skill->icon ?? 'fas fa-code'); ?>"></i>
                </div>
                <div class="skill-info">
                    <span class="skill-name"><?php echo e($skill->name); ?></span>
                    <div class="skill-bar-wrapper">
                        <div class="skill-bar">
                            <div class="skill-progress" style="--progress: <?php echo e($skill->percentage); ?>%; --color: <?php echo e($skill->color); ?>;" data-percentage="<?php echo e($skill->percentage); ?>"></div>
                        </div>
                        <span class="skill-percentage"><?php echo e($skill->percentage); ?>%</span>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Tech Orbit Animation -->
        <div class="tech-orbit-wrapper" data-aos="fade-up">
            <div class="orbit-center">
                <span>Stack</span>
            </div>
            <div class="orbit orbit-1">
                <div class="orbit-item" style="--orbit-color: #ff2d20"><i class="fab fa-laravel"></i></div>
            </div>
            <div class="orbit orbit-2">
                <div class="orbit-item" style="--orbit-color: #f7df1e"><i class="fab fa-js-square"></i></div>
            </div>
            <div class="orbit orbit-3">
                <div class="orbit-item" style="--orbit-color: #e34f26"><i class="fab fa-html5"></i></div>
            </div>
            <div class="orbit orbit-4">
                <div class="orbit-item" style="--orbit-color: #264de4"><i class="fab fa-css3-alt"></i></div>
            </div>
            <div class="orbit orbit-5">
                <div class="orbit-item" style="--orbit-color: #4479a1"><i class="fas fa-database"></i></div>
            </div>
            <div class="orbit orbit-6">
                <div class="orbit-item" style="--orbit-color: #3572A5"><i class="fab fa-python"></i></div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     PROJECTS SECTION
============================================================ -->
<section class="section projects-section" id="projects">
    <div class="parallax-bg projects-parallax"></div>
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">// portfolio</span>
            <h2 class="section-title">Featured <span class="gradient-text">Projects</span></h2>
            <div class="section-line"></div>
            <p class="section-desc">A selection of my recent work and side projects.</p>
        </div>

        <!-- Filter Buttons -->
        <div class="project-filters" data-aos="fade-up">
            <button class="filter-btn active" data-filter="all">All Projects</button>
            <button class="filter-btn" data-filter="web">Web App</button>
            <button class="filter-btn" data-filter="mobile">Mobile</button>
            <button class="filter-btn" data-filter="other">Other</button>
        </div>

        <!-- Projects Grid -->
        <div class="projects-grid" id="projectsGrid">
            <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="project-card" data-category="<?php echo e($project->category); ?>" data-aos="fade-up">
                <!-- Card Glow Effect -->
                <div class="card-glow"></div>

                <!-- Project Image -->
                <div class="project-img-wrapper">
                    <?php if($project->image): ?>
                        <img src="<?php echo e(asset('storage/' . $project->image)); ?>" alt="<?php echo e($project->title); ?>">
                    <?php else: ?>
                        <div class="project-img-placeholder">
                            <i class="fas fa-code"></i>
                            <div class="placeholder-grid"></div>
                        </div>
                    <?php endif; ?>
                    <?php if($project->is_featured): ?>
                        <span class="project-featured-badge"><i class="fas fa-star"></i> Featured</span>
                    <?php endif; ?>
                    <div class="project-overlay">
                        <button class="project-preview-btn" data-project-id="<?php echo e($project->id); ?>"
                            onclick="openProjectModal({
                                title: '<?php echo e(addslashes($project->title)); ?>',
                                description: '<?php echo e(addslashes($project->long_description ?? $project->description)); ?>',
                                techStack: <?php echo e(json_encode($project->tech_stack ?? [])); ?>,
                                demoUrl: '<?php echo e($project->demo_url); ?>',
                                githubUrl: '<?php echo e($project->github_url); ?>',
                                category: '<?php echo e($project->category); ?>'
                            })">
                            <i class="fas fa-eye"></i> Preview
                        </button>
                    </div>
                </div>

                <!-- Card Content -->
                <div class="project-content">
                    <div class="project-meta">
                        <span class="project-category"><?php echo e(ucfirst($project->category)); ?></span>
                    </div>
                    <h3 class="project-title"><?php echo e($project->title); ?></h3>
                    <p class="project-desc"><?php echo e($project->description); ?></p>

                    <?php if($project->tech_stack): ?>
                    <div class="project-tags">
                        <?php $__currentLoopData = array_slice($project->tech_stack, 0, 4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tech): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="tech-tag"><?php echo e($tech); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php if(count($project->tech_stack) > 4): ?>
                            <span class="tech-tag tech-tag-more">+<?php echo e(count($project->tech_stack) - 4); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <div class="project-links">
                        <?php if($project->demo_url): ?>
                        <a href="<?php echo e($project->demo_url); ?>" class="project-link project-link-demo" target="_blank">
                            <i class="fas fa-external-link-alt"></i> Live Demo
                        </a>
                        <?php endif; ?>
                        <?php if($project->github_url): ?>
                        <a href="<?php echo e($project->github_url); ?>" class="project-link project-link-github" target="_blank">
                            <i class="fab fa-github"></i> GitHub
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<!-- ============================================================
     CONTACT SECTION
============================================================ -->
<section class="section contact-section" id="contact">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">// contact</span>
            <h2 class="section-title">Get In <span class="gradient-text">Touch</span></h2>
            <div class="section-line"></div>
            <p class="section-desc">Have a project in mind? Let's work together!</p>
        </div>

        <div class="contact-grid">
            <!-- Contact Info -->
            <div class="contact-info" data-aos="fade-right">
                <h3 class="contact-heading">Let's Talk!</h3>
                <p class="contact-text">
                    I'm currently available for freelance work and full-time positions.
                    If you have a project that you want to get started or think you need my help with something,
                    then get in touch.
                </p>

                <div class="contact-channels">
                    <a href="mailto:firman.dev@gmail.com" class="contact-channel">
                        <div class="channel-icon" style="--c: #00d4ff"><i class="fas fa-envelope"></i></div>
                        <div class="channel-info">
                            <span class="channel-label">Email</span>
                            <span class="channel-value">firman.dev@gmail.com</span>
                        </div>
                        <i class="fas fa-arrow-right channel-arrow"></i>
                    </a>
                    <a href="https://github.com/firman" target="_blank" class="contact-channel">
                        <div class="channel-icon" style="--c: #ffffff"><i class="fab fa-github"></i></div>
                        <div class="channel-info">
                            <span class="channel-label">GitHub</span>
                            <span class="channel-value">github.com/firman</span>
                        </div>
                        <i class="fas fa-arrow-right channel-arrow"></i>
                    </a>
                    <a href="https://linkedin.com/in/firman" target="_blank" class="contact-channel">
                        <div class="channel-icon" style="--c: #0077b5"><i class="fab fa-linkedin"></i></div>
                        <div class="channel-info">
                            <span class="channel-label">LinkedIn</span>
                            <span class="channel-value">linkedin.com/in/firman</span>
                        </div>
                        <i class="fas fa-arrow-right channel-arrow"></i>
                    </a>
                    <a href="https://instagram.com/firman" target="_blank" class="contact-channel">
                        <div class="channel-icon" style="--c: #e4405f"><i class="fab fa-instagram"></i></div>
                        <div class="channel-info">
                            <span class="channel-label">Instagram</span>
                            <span class="channel-value">@firman</span>
                        </div>
                        <i class="fas fa-arrow-right channel-arrow"></i>
                    </a>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form-wrapper" data-aos="fade-left">
                <form id="contactForm" class="contact-form">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <div class="input-wrapper">
                            <input type="text" id="name" name="name" placeholder=" " required>
                            <label for="name">Your Name</label>
                            <span class="input-icon"><i class="fas fa-user"></i></span>
                            <div class="input-border"></div>
                        </div>
                        <div class="field-error" id="name-error"></div>
                    </div>

                    <div class="form-group">
                        <div class="input-wrapper">
                            <input type="email" id="email" name="email" placeholder=" " required>
                            <label for="email">Email Address</label>
                            <span class="input-icon"><i class="fas fa-envelope"></i></span>
                            <div class="input-border"></div>
                        </div>
                        <div class="field-error" id="email-error"></div>
                    </div>

                    <div class="form-group">
                        <div class="input-wrapper">
                            <input type="text" id="subject" name="subject" placeholder=" ">
                            <label for="subject">Subject <span class="optional">(optional)</span></label>
                            <span class="input-icon"><i class="fas fa-tag"></i></span>
                            <div class="input-border"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-wrapper textarea-wrapper">
                            <textarea id="message" name="message" placeholder=" " required rows="5"></textarea>
                            <label for="message">Your Message</label>
                            <span class="input-icon textarea-icon"><i class="fas fa-comment-dots"></i></span>
                            <div class="input-border"></div>
                        </div>
                        <div class="field-error" id="message-error"></div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-submit" id="submitBtn">
                        <span class="btn-text"><i class="fas fa-paper-plane"></i> Send Message</span>
                        <span class="btn-loading" style="display:none"><i class="fas fa-spinner fa-spin"></i> Sending...</span>
                    </button>
                </form>

                <!-- Success Notification -->
                <div id="successNotif" class="success-notif" style="display:none">
                    <div class="notif-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="notif-content">
                        <strong>Message Sent!</strong>
                        <p>Thanks for reaching out. I'll get back to you soon!</p>
                    </div>
                    <button class="notif-close" onclick="document.getElementById('successNotif').style.display='none'">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     FOOTER
============================================================ -->
<footer class="footer">
    <div class="footer-grid">
        <div class="footer-brand">
            <span class="footer-logo">&lt;Firman.dev /&gt;</span>
            <p>Crafting digital experiences with passion and precision.</p>
        </div>
        <div class="footer-links">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
            <a href="#projects">Projects</a>
            <a href="#contact">Contact</a>
        </div>
        <div class="footer-social">
            <a href="https://github.com/firman"    target="_blank"><i class="fab fa-github"></i></a>
            <a href="https://linkedin.com/in/firman" target="_blank"><i class="fab fa-linkedin"></i></a>
            <a href="https://instagram.com/firman" target="_blank"><i class="fab fa-instagram"></i></a>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© <?php echo e(date('Y')); ?> Firman Dwi Nugraha. Built with <i class="fas fa-heart" style="color:#ff2d20"></i> using Laravel & Three.js</p>
        <a href="<?php echo e(route('admin.login')); ?>" class="admin-link"><i class="fas fa-lock"></i></a>
    </div>
</footer>

<!-- ============================================================
     PROJECT MODAL
============================================================ -->
<div class="modal-overlay" id="projectModal">
    <div class="modal-container">
        <button class="modal-close" onclick="closeProjectModal()">
            <i class="fas fa-times"></i>
        </button>
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-category" id="modalCategory"></span>
                <h2 class="modal-title" id="modalTitle"></h2>
            </div>
            <div class="modal-body">
                <p class="modal-description" id="modalDescription"></p>
                <div class="modal-tech" id="modalTech"></div>
            </div>
            <div class="modal-footer">
                <a href="#" id="modalDemo" class="btn btn-primary btn-sm" target="_blank" style="display:none">
                    <i class="fas fa-external-link-alt"></i> Live Demo
                </a>
                <a href="#" id="modalGithub" class="btn btn-outline btn-sm" target="_blank" style="display:none">
                    <i class="fab fa-github"></i> GitHub
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Loading Screen -->
<div class="loading-screen" id="loadingScreen">
    <div class="loading-content">
        <div class="loading-logo">&lt;FDN/&gt;</div>
        <div class="loading-bar"><div class="loading-progress" id="loadingProgress"></div></div>
        <span class="loading-text">Initializing...</span>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\XI SIJA 2\pm 2\portfolio\resources\views/home.blade.php ENDPATH**/ ?>