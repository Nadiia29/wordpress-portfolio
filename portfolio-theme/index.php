<?php get_header(); ?>

<section id="hero" class="hero">
    <div class="hero-content">
        <h1>Frontend Developer</h1>
        <p>Створюю сучасні сайти та UI інтерфейси<br>React / Vue / Angular / WordPress</p>
        <div class="hero-buttons">
            <a href="#contact" class="btn-primary">Зв'язатися</a>
            <a href="#projects" class="btn-outline">Переглянути проєкти →</a>
        </div>
    </div>
</section>

<!-- ABOUT секція -->
<section id="about" class="about">
    <div class="container">
        <div class="about-grid">
            <div>
                <h2>About</h2>
                <p class="about-quote">
                    "Страх - перший неминучий ворог, котрого людина мусить перемогти на шляху до знання."
                </p>
                <p>Я - фронтенд-розробниця, яка створює сучасні, адаптивні вебсайти. Але найцікавіше - це мій шлях.</p>
                <p>Працюючи заступником директора відділення в банку, я завжди питала себе: <strong>"Як працюють ці програми зсередини? Чому вони зависають?"</strong></p>
                <p>Одного дня я вирішила знайти відповіді. Склала навчальний план. Опанувала JavaScript, React, Vue, Angular. Виконала <strong>14 практичних проєктів</strong>.</p>
                <p>Мій досвід на керівній посаді дав мені <strong>відповідальність, комунікацію, управління та вміння тримати дедлайни</strong>.</p>
                
                <div class="about-buttons">
                    <a href="#" class="btn-resume">Завантажити резюме</a>
                    <a href="https://github.com/Nadiia29" target="_blank" rel="noopener noreferrer" class="btn-github">GitHub →</a>
                </div>
            </div>

            <div>
                <img src="<?php echo get_template_directory_uri(); ?>/images/Nana_red.png" alt="Моє фото" class="about-photo">
            </div>
        </div>
    </div>
</section>

<!-- EXPERIENCE секція -->
<section id="experience" class="experience">
    <div class="container">
        <h2>Досвід та підхід до роботи</h2>
        <div class="experience-grid">
            
            <div class="experience-card">
                <div class="experience-icon">💻</div>
                <h3>Технічні навички</h3>
                <ul>
                    <li>Створення адаптивних сайтів, SPA та лендингів на HTML, CSS (SCSS), JavaScript</li>
                    <li>Робота з React, Vue 3, Angular 17+</li>
                    <li>Інтеграція REST API та оптимізація продуктивності</li>
                    <li>Кросбраузерна сумісність та mobile-first підхід</li>
                    <li>Методологія BEM для чистого та масштабованого коду</li>
                    <li>Git/GitHub, деплой через Firebase та Vite</li>
                </ul>
            </div>
            
            <div class="experience-card">
                <div class="experience-icon">🤝</div>
                <h3>Soft Skills</h3>
                <ul>
                    <li>Аналітичне мислення та увага до деталей</li>
                    <li>Структурований підхід до вирішення проблем</li>
                    <li>Пряма комунікація з клієнтами та бізнесом</li>
                    <li>Робота в команді та самоорганізація</li>
                    <li>Швидке навчання та адаптація до нових технологій</li>
                    <li>Досвід управління проектами та дедлайнами</li>
                </ul>
            </div>
            
            <div class="experience-card">
                <div class="experience-icon">🚀</div>
                <h3>Підхід до роботи</h3>
                <ul>
                    <li>Перетворюю ідеї в робочі веб-інтерфейси</li>
                    <li>Фокус на чистий, підтримуваний та ефективний код</li>
                    <li>Постійне навчання та розвиток</li>
                    <li>Прагнення створювати значущі продукти</li>
                    <li>Відповідальність за результат та дедлайни</li>
                    <li>Готовність до змін та нових викликів</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- SKILLS секція -->
<section id="skills" class="skills">
    <div class="container">
        <h2>Мої навички</h2>
        <p class="skills-subtitle">Технології та інструменти, які я використовую в роботі</p>
        
        <div class="skill-category">
            <h3>Frontend</h3>
            <div class="skill-grid">
                <div class="skill-card"><div class="skill-icon">📘</div><div>HTML/CSS/JS</div></div>
                <div class="skill-card"><div class="skill-icon">⚛️</div><div>React</div></div>
                <div class="skill-card"><div class="skill-icon">💚</div><div>Vue</div></div>
                <div class="skill-card"><div class="skill-icon">🅰️</div><div>Angular</div></div>
            </div>
        </div>
        
        <div class="skill-category">
            <h3>WordPress</h3>
            <div class="skill-grid">
                <div class="skill-card"><div class="skill-icon">🎨</div><div>Elementor</div></div>
                <div class="skill-card"><div class="skill-icon">🔌</div><div>Теми та плагіни</div></div>
                <div class="skill-card"><div class="skill-icon">🎨</div><div>CSS правки</div></div>
                <div class="skill-card"><div class="skill-icon">📝</div><div>CMS редагування</div></div>
            </div>
        </div>
        
        <div class="skill-category">
            <h3>Інструменти</h3>
            <div class="skill-grid">
                <div class="skill-card"><div class="skill-icon">📁</div><div>Git / GitHub</div></div>
                <div class="skill-card"><div class="skill-icon">💻</div><div>VS Code</div></div>
                <div class="skill-card"><div class="skill-icon">🎨</div><div>Figma</div></div>
                <div class="skill-card"><div class="skill-icon">🔧</div><div>Chrome DevTools</div></div>
            </div>
        </div>
        
        <div class="skill-category">
            <h3>Інше</h3>
            <div class="skill-grid">
                <div class="skill-card"><div class="skill-icon">📱</div><div>Responsive Design</div></div>
                <div class="skill-card"><div class="skill-icon">🎯</div><div>UI / UX Basics</div></div>
                <div class="skill-card"><div class="skill-icon">⚡</div><div>Web Performance</div></div>
                <div class="skill-card"><div class="skill-icon">🔍</div><div>SEO Basics</div></div>
            </div>
        </div>

        <div class="skill-category">
            <h3>Методології</h3>
            <div class="skill-grid">
                <div class="skill-card"><div class="skill-icon">📋</div><div>Agile / Scrum</div></div>
                <div class="skill-card"><div class="skill-icon">🎯</div><div>JIRA</div></div>
                <div class="skill-card"><div class="skill-icon">💬</div><div>Комунікація</div></div>
                <div class="skill-card"><div class="skill-icon">⏱️</div><div>Дедлайни</div></div>
            </div>
        </div>
    </div>
</section>

<!-- PROJECTS секція -->
<section id="projects" class="projects">
    <div class="container">
        <h2>Мої проекти</h2>
        <p class="projects-subtitle">Ось деякі з моїх останніх робіт</p>
        <div class="projects-grid">
            
            <!-- Проєкт 1: Pizza 4 You -->
            <div class="project-card">
                <div class="project-image gradient-1"><span>🍕</span></div>
                <div class="project-content">
                    <h3>Pizza 4 You</h3>
                    <p>Інтернет-магазин піци з кошиком, фільтрацією та адаптивним дизайном.</p>
                    <div class="project-tech">
                        <span>React</span>
                        <span>Redux Toolkit</span>
                        <span>TypeScript</span>
                        <span>SCSS</span>
                        <span>Axios</span>
                    </div>
                    <a href="https://nadiia29.github.io/react-pizza/" target="_blank" class="project-link">Переглянути проєкт →</a>
                    <div class="project-github-link">
                        <a href="https://github.com/Nadiia29/react-pizza" target="_blank">GitHub репозиторій</a>
                    </div>
                </div>
            </div>
            
            <!-- Проєкт 2: Coffee Heart -->
            <div class="project-card">
                <div class="project-image gradient-2"><span>☕</span></div>
                <div class="project-content">
                    <h3>Coffee Heart</h3>
                    <p>Сайт-візитка кав'ярні з адаптивною версткою та сучасним дизайном.</p>
                    <div class="project-tech">
                        <span>HTML</span>
                        <span>CSS</span>
                        <span>JavaScript</span>
                    </div>
                    <a href="https://nadiia29.github.io/coffee_heart/" target="_blank" class="project-link">Переглянути проєкт →</a>
                    <div class="project-github-link">
                        <a href="https://github.com/Nadiia29/coffee_heart" target="_blank">GitHub репозиторій</a>
                    </div>
                </div>
            </div>
            
            <!-- Проєкт 3: UX Detector Ang -->
            <div class="project-card">
                <div class="project-image gradient-3"><span>🔍</span></div>
                <div class="project-content">
                    <h3>UX Detector Angular</h3>
                    <p>Інструмент UX-аналізу з підтримкою двох мов, експортом у PDF та історією.</p>
                    <div class="project-tech">
                        <span>Angular 17+</span>
                        <span>TypeScript</span>
                        <span>CSS</span>
                    </div>
                    <a href="https://nadiia29.github.io/ux-detector-ang/" target="_blank" class="project-link">Переглянути проєкт →</a>
                    <div class="project-github-link">
                        <a href="https://github.com/Nadiia29/ux-detector-ang" target="_blank">GitHub репозиторій</a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- CONTACT секція -->
<section id="contact" class="contact">
    <div class="container">
        <h2>Давайте працювати разом!</h2>
        <p>Готова до співпраці або невеликих задач. Напишіть мені, і я відповім якнайшвидше.</p>
        <div class="contact-buttons">
            <a href="#" class="btn-telegram"><span>📱</span> Telegram</a>
            <a href="#" class="btn-email"><span>📧</span> Email</a>
        </div>
    </div>
</section>

<?php get_footer(); ?>