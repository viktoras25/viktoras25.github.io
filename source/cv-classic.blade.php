---
title: Viktoras Bezaras · Résumé
---
@extends('_layouts.resume')

@section('title', $page->title)
@section('robots', 'noindex')

@section('head_styles')
@parent
<link rel="stylesheet" href="/vendor/fontawesome/css/all.min.css">
@endsection

@section('contents')
<div class="container-lg">
    <div class="row">
        <div id="cv-sidebar" class="col-sm-3">
            <div id="cv-photo-container">
                <picture>
                    <source srcSet="/img/viktoras_3.avif" type="image/avif" />
                    <img src="/img/viktoras_3.jpg" decoding="async" loading="lazy" id="cv-photo" alt="☺"/>
                </picture>
            </div>

            <h3>
                <span class="fw-600">VIKTORAS</span><br>
                <span class="fw-300">BEZARAS</span>
            </h3>

            <hr>

            <section>
                <div class="sidebar-section-header">REACH OUT</div>

                <div class="cv-section-list-item">
                    <div><i class="fas fa-envelope"></i>mail@viktoras.de</div>
                    <div><i class="fas fa-map-marker-alt"></i>Leipzig, Germany</div>
                    <div><i class="fas fa-globe"></i><a href="https://viktoras.de">viktoras.de</a></div>
                    <div><i class="fab fa-github"></i><a href="https://github.com/viktoras25">github.com/viktoras25</a></div>
                    <div><i class="fab fa-linkedin"></i><a href="https://www.linkedin.com/in/vkts/">linkedin.com/in/vkts</a></div>
                </div>
            </section>

            <hr>

            <section>
                <div class="sidebar-section-header">LANGUAGES</div>

                <div class="cv-section-list-item">
                    <div><i class="fas fa-flag"></i>English - fluent</div>
                    <div><i class="far fa-flag"></i>German - fluent</div>
                    <div><i class="fas fa-flag op-50"></i>Russian - native</div>
                    <div><i class="far fa-flag op-50"></i>Spanish - basic</div>
                </div>
            </section>

            <hr>

            <section>
                <div class="sidebar-section-header">HOBBIES</div>

                <div class="cv-section-list-item">
                    <div><i class="fas fa-dumbbell"></i>Running</div>
                    <div><i class="fas fa-chess-king"></i>Chess</div>
                    <div><i class="fas fa-book"></i>Reading</div>
                    <div><i class="fas fa-drum"></i>Drums</div>
                </div>
            </section>
        </div>

        <div id="cv-main" class="col-sm-9">
            <p id="cv-professional-profile" style="margin-top: 1em">
                I believe AI is changing not just how code gets written, but how engineering teams should be organized and led. Over <strong>18</strong> years in software, the last <strong>7</strong> leading teams, I've moved from shipping code to redesigning how developers and AI work together.
            </p>

            <hr>
            <section id="experience">
                <div class="position">
                    <h5>Engineering Manager @ LeasingMarkt.de / AutoScout24, Düsseldorf<span class="float-right float-end cv-date" style="line-height: 2em">03/2022 - now</span></h5>

                    <p>
                        LeasingMarkt GmbH is a car leasing marketplace with 2M+ monthly visitors, acquired by AutoScout24 Group.
                        I led developer teams as an engineering manager and a tech lead.
                    </p>

                    <ul>
                        <li>Managed 15 developers across 4 engineering teams following LeasingMarkt's acquisition by AutoScout24 Group</li>
                        <li>Built an agentic development suite (Claude, Codex) with custom agents, skills, and AI-first workflows adopted across the team</li>
                        <li>Migrated on-premises infrastructure to AWS, then cut resulting AWS spend by 80% through optimization</li>
                        <li>Migrated engineering org to GitHub and re-architected CI/CD pipelines</li>
                        <li>Doubled team velocity (story points/sprint) by redesigning agile workflows and introducing AI-assisted development tooling</li>
                        <li>Owned full performance management cycle — 1:1s, reviews, PIPs, exits</li>
                    </ul>

                    <span class="badge badge-secondary bg-secondary">People Management</span>
                    <span class="badge badge-secondary bg-secondary">Hiring</span>
                    <span class="badge badge-secondary bg-secondary">Performance Management</span>
                    <span class="badge badge-secondary bg-secondary">Team Leadership</span>
                    <span class="badge badge-secondary bg-secondary">Stakeholder Management</span>
                    <br>
                    <span class="badge badge-secondary bg-secondary">PHP</span>
                    <span class="badge badge-secondary bg-secondary">Laravel</span>
                    <span class="badge badge-secondary bg-secondary">AWS</span>
                    <span class="badge badge-secondary bg-secondary">CDK</span>
                    <span class="badge badge-secondary bg-secondary">Claude Code</span>
                    <span class="badge badge-secondary bg-secondary">MariaDB</span>
                    <span class="badge badge-secondary bg-secondary">Agile</span>
                    <span class="badge badge-secondary bg-secondary">GitHub Actions</span>
                    <span class="badge badge-secondary bg-secondary">GitHub</span>
                    <span class="badge badge-secondary bg-secondary">Codex</span>
                </div>

                <div class="position">
                    <h5>CTO @ SportSpar, Leipzig   <span class="float-right float-end cv-date">07/2019 - 03/2022</span></h5>

                    <p>
                        SportSpar is an online outlet for discounted sportswear and equipment, processing thousands of orders per day across multiple European markets.
                    </p>

                    <ul>
                        <li>Hired, organised and managed a team of 7 developers</li>
                        <li>Fully rebuilt PMS architecture, infrastructure, test coverage, message queue</li>
                        <li>Established team-oriented agile development processes</li>
                        <li>Introduced quality standards and automated them via CI/CD processes</li>
                        <li>Dramatically improved order processing speed</li>
                    </ul>

                    <span class="badge badge-secondary bg-secondary">People Management</span>
                    <span class="badge badge-secondary bg-secondary">Hiring</span>
                    <span class="badge badge-secondary bg-secondary">Team Leadership</span>
                    <br>
                    <span class="badge badge-secondary bg-secondary">PHP</span>
                    <span class="badge badge-secondary bg-secondary">MariaDB</span>
                    <span class="badge badge-secondary bg-secondary">Laravel</span>
                    <span class="badge badge-secondary bg-secondary">RabbitMQ</span>
                    <span class="badge badge-secondary bg-secondary">PHPUnit</span>
                    <span class="badge badge-secondary bg-secondary">Agile</span>
                    <span class="badge badge-secondary bg-secondary">Redis</span>
                    <span class="badge badge-secondary bg-secondary">Gitlab CI/CD</span>
                    <span class="badge badge-secondary bg-secondary">Youtrack</span>
                    <span class="badge badge-secondary bg-secondary">Ansible</span>
                </div>


                <div class="position">
                    <h5>Integrations Lead / Developer @ TraSo, Leipzig   <span class="float-right float-end cv-date">05/2014 - 06/2019</span></h5>
                    <p>
                        TraSo GmbH builds a backend software for tour operators to place billions of travel offers on the market every day.
                    </p>

                    <ul>
                        <li>Inherited the most problematic module; turned it into the most stable part of the system</li>
                        <li>Drastically reduced the amount of errors with thousands of unit tests</li>
                        <li>Tripled the number of connected third-party services/APIs</li>
                        <li>Took over further domains: booking and transfer interfaces, OTDS export</li>
                        <li>Organised, took over and mentored the integrations team</li>
                    </ul>

                    <span class="badge badge-secondary bg-secondary">PHP</span>
                    <span class="badge badge-secondary bg-secondary">MySQL</span>
                    <span class="badge badge-secondary bg-secondary">Zend Framework</span>
                    <span class="badge badge-secondary bg-secondary">PHPUnit</span>
                    <span class="badge badge-secondary bg-secondary">Git</span>
                    <span class="badge badge-secondary bg-secondary">Jira</span>
                    <span class="badge badge-secondary bg-secondary">Stash</span>
                    <span class="badge badge-secondary bg-secondary">Bamboo</span>
                    <span class="badge badge-secondary bg-secondary">GitLab</span>
                </div>

                <div class="position page-break-before">
                    <h5>Senior Developer @ meets-ecommerce, Niesky   <span class="float-right float-end cv-date">06/2013 – 05/2014</span></h5>
                    <p>
                        Designed and developed a microservice-based e-commerce management system with integrations to Magento and other sales platforms.
                    </p>

                    <span class="badge badge-secondary bg-secondary">PHP</span>
                    <span class="badge badge-secondary bg-secondary">Phalcon Framework</span>
                    <span class="badge badge-secondary bg-secondary">RabbitMQ</span>
                    <span class="badge badge-secondary bg-secondary">PostgreSQL</span>
                    <span class="badge badge-secondary bg-secondary">Git</span>
                    <span class="badge badge-secondary bg-secondary">Robot Framework</span>
                    <span class="badge badge-secondary bg-secondary">Scrum</span>
                </div>

                <div class="position">
                    <h5>PHP Developer @ netforge, Berlin    <span class="float-right float-end cv-date">01/2011 – 04/2013</span></h5>
                    <p>
                        Online dating platform. Sole developer responsible for building a full accounting management system from scratch (Symfony/Doctrine), plus advertising modules and multi-tenancy features. Worked 100% remotely and independently.
                    </p>

                    <span class="badge badge-secondary bg-secondary">PHP</span>
                    <span class="badge badge-secondary bg-secondary">MySQL</span>
                    <span class="badge badge-secondary bg-secondary">SQLite</span>
                    <span class="badge badge-secondary bg-secondary">Symfony Framework</span>
                    <span class="badge badge-secondary bg-secondary">Doctrine</span>
                    <span class="badge badge-secondary bg-secondary">Lime (Test Framework)</span>
                    <span class="badge badge-secondary bg-secondary">SVN</span>
                    <span class="badge badge-secondary bg-secondary">Bootstrap</span>
                </div>

                <div class="position">
                    <h5>PHP Developer @ WEB-SHOP-HOSTING, Berlin   <span class="float-right float-end cv-date">03/2010 – 12/2010</span></h5>
                    <p>
                        WEB-SHOP-HOSTING specializes in e-commerce hosting. I developed Symfony-based CMS and Drupal website for Teamdrive GmbH
                    </p>

                    <span class="badge badge-secondary bg-secondary">PHP</span>
                    <span class="badge badge-secondary bg-secondary">Symfony</span>
                    <span class="badge badge-secondary bg-secondary">Nginx</span>
                    <span class="badge badge-secondary bg-secondary">Bootstrap</span>
                    <span class="badge badge-secondary bg-secondary">MySQL</span>
                    <span class="badge badge-secondary bg-secondary">SQLite</span>
                    <span class="badge badge-secondary bg-secondary">Drupal 7</span>
                    <span class="badge badge-secondary bg-secondary">Mercurial</span>
                </div>

                <div class="position">
                    <h5>PHP Developer @ RedFortress, Saint Petersburg   <span class="float-right float-end cv-date">07/2008 – 03/2010</span></h5>
                    <p>
                        RedFortress is a SEO and web development company. I developed and maintained food delivery websites and internal tools for SEO.
                    </p>

                    <span class="badge badge-secondary bg-secondary">PHP</span>
                    <span class="badge badge-secondary bg-secondary">Symfony</span>
                    <span class="badge badge-secondary bg-secondary">Apache</span>
                    <span class="badge badge-secondary bg-secondary">CSS</span>
                    <span class="badge badge-secondary bg-secondary">MySQL</span>
                    <span class="badge badge-secondary bg-secondary">Javascript</span>
                </div>
            </section>

            <section id="education">
                <div class="section-header">Education</div>

                <div>
                    <h5>Postgraduate in computer science<span class="float-right float-end cv-date">10/2008 – 09/2009</span></h5>
                    <p>
                        Herzen State Pedagogical University
                    </p>
                </div>

                <div>
                    <h5>Degree in information systems and technologies<span class="float-right float-end cv-date">09/2003 – 07/2008</span></h5>
                    <p>
                        State University for Waterways Communications, Saint Petersburg<br />
                        State Exam: <i>Excellent</i><br />
                    </p>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
