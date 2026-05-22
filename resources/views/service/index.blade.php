@extends('layouts.app')
@section('content')

        <!-- /Header -->
        <!-- Hero Banner -->
        <div class="section-hero v1">
            <div class="hero-image">
            </div>
            <div class="container">
                <div class="content-wrap text-center">
                    <div class="title text-display-2 effectFade fadeRotateX">
                        <span class="title1 fw-semibold text-gradient-1">Build Smarter with</span>
                        <br>
                        <div class="title2 d-flex gap-20 justify-content-center flex-wrap">
                            <span class="fw-semibold text-gradient-1">Full-Stack AI</span>
                            <div class="title-icon">
                                <div class="box"></div>
                                <div class="title-icon-wrap">
                                    <img src="{{ asset('assets/images/item/item-13.svg') }}" alt="" class="img-1 img-transform-3">
                                    <img src="{{ asset('assets/images/item/item-14.svg') }}" alt="" class="img-2 img-transform-3">
                                    <img src="{{ asset('assets/images/item/item-15.svg') }}" alt="" class="img-3 img-transform-3">
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="text effectFade fadeUp">
                        Unlock growth with our full-stack AI services, delivering smart, efficient solutions from <br> strategy to deployment for innovative business success.
                    </p>
                </div>
            </div>
        </div>
        <!-- /Hero Banner -->
        <!-- section-services -->
        <div id="services" class="section-services flat-spacing">
            <div class="container">
                <div class="top">
                    <div class="heading-section center mb-48">
                        <div class="heading-sub fw-semibold effectFade fadeUp">Services</div>
                        <div class="heading-title text-gradient-3 effectFade fadeRotateX">End-to-End AI Services</div>
                    </div>
                    <p class="text text-center effectFade fadeUp">We turn ambiguous AI ideas into production features your users trust—combining strategy, <br> design, engineering, and rigorous evaluation.</p>
                </div>
                <div class="accordion-faq_list gap-32" id="accordion-services">
                    <div class="accordion-faq_item style-1 effectFade fadeRotateX" role="presentation">
                        <div class="accordion-action" data-bs-target="#faq-1" role="button"
                            data-bs-toggle="collapse" aria-controls="faq-1" aria-expanded="true">
                            <div class="accordion-title">
                                AI Strategy & Mapping
                                <i class="icon icon-arrow-top-right"></i>
                            </div>
                        </div>
                        <div id="faq-1" class="collapse show" data-bs-parent="#accordion-services">
                            <div class="accordion-content">
                                <div class="image">
                                    <img src="{{ asset('assets/images/section/service-5.jpg') }}" alt="">
                                </div>
                                <div class="content">
                                    <div class="text-body-3 text-neutral-300 text">Identify high-ROI use cases and define a realistic, measurable AI roadmap. Our AI Strategy & Mapping process aligns technology with business goals through stakeholder discovery, KPI modeling, and data readiness assessment to ensure sustainable growth and measurable transformation outcomes.</div>
                                    <div class="list-tags">
                                        <a href="#" class="tags-item fw-semibold">Stakeholder discovery</a>
                                        <a href="#" class="tags-item fw-semibold">Value model & KPI definition</a>
                                        <a href="#" class="tags-item fw-semibold">Data readiness assessment</a>
                                    </div>
                                    <div class="text-body-1 num">01</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-faq_item style-1 effectFade fadeRotateX" role="presentation">
                        <div class="accordion-action collapsed" data-bs-target="#faq-2" role="button"
                            data-bs-toggle="collapse" aria-controls="faq-2" aria-expanded="false">
                            <div class="accordion-title">
                                AI UX & Product Design
                                <i class="icon icon-arrow-top-right"></i>
                            </div>
                        </div>
                        <div id="faq-2" class="collapse" data-bs-parent="#accordion-services">
                            <div class="accordion-content">
                                <div class="image">
                                    <img src="{{ asset('assets/images/section/service-6.jpg') }}" alt="">
                                </div>
                                <div class="content">
                                    <div class="text-body-3 text-neutral-300 text">Human-centered flows, prompts, and interfaces that build trust and adoption. We design intuitive AI experiences focused on transparency, usability, and engagement—helping users understand, trust, and confidently interact with intelligent systems that seamlessly integrate into their workflows for lasting impact and satisfaction.</div>
                                    <div class="list-tags">
                                        <a href="#" class="tags-item fw-semibold">Prototype flows</a>
                                        <a href="#" class="tags-item fw-semibold">Prompt  UX patterns</a>
                                        <a href="#" class="tags-item fw-semibold">Usability  testing with real users</a>
                                    </div>
                                    <div class="text-body-1 num">02</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-faq_item style-1 effectFade fadeRotateX" role="presentation">
                        <div class="accordion-action collapsed" data-bs-target="#faq-3" role="button"
                            data-bs-toggle="collapse" aria-controls="faq-3" aria-expanded="false">
                            <div class="accordion-title">
                                LLM / Agent Development
                                <i class="icon icon-arrow-top-right"></i>
                            </div>
                        </div>
                        <div id="faq-3" class="collapse" data-bs-parent="#accordion-services">
                            <div class="accordion-content">
                                <div class="image">
                                    <img src="{{ asset('assets/images/section/service-7.jpg') }}" alt="">
                                </div>
                                <div class="content">
                                    <div class="text-body-3 text-neutral-300 text">Domain-specific copilots and agents that plan, execute, and report. These intelligent systems are tailored to your industry, automating complex tasks, enhancing decision-making, and delivering actionable insights—empowering teams to work smarter, faster, and with greater accuracy across every stage of operations.</div>
                                    <div class="list-tags">
                                        <a href="#" class="tags-item fw-semibold">Multi-step planning</a>
                                        <a href="#" class="tags-item fw-semibold">Function calling & toolchains</a>
                                        <a href="#" class="tags-item fw-semibold">Guardrails and audit trails</a>
                                    </div>
                                    <div class="text-body-1 num">03</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-faq_item style-1 effectFade fadeRotateX" role="presentation">
                        <div class="accordion-action collapsed" data-bs-target="#faq-4" role="button"
                            data-bs-toggle="collapse" aria-controls="faq-4" aria-expanded="false">
                            <div class="accordion-title">
                                Data Engineering & Pipelines
                                <i class="icon icon-arrow-top-right"></i>
                            </div>
                        </div>
                        <div id="faq-4" class="collapse" data-bs-parent="#accordion-services">
                            <div class="accordion-content">
                                <div class="image">
                                    <img src="{{ asset('assets/images/section/service-8.jpg') }}" alt="">
                                </div>
                                <div class="content">
                                    <div class="text-body-3 text-neutral-300 text">Reliable data flows from ingestion to features, built for scale and cost control. Our robust data engineering ensures clean, consistent, and efficient pipelines—enabling seamless integration, real-time analytics, and optimized performance that power scalable AI systems and sustainable business growth.</div>
                                    <div class="list-tags">
                                        <a href="#" class="tags-item fw-semibold">Data cleaning & chunking</a>
                                        <a href="#" class="tags-item fw-semibold">Hybrid search</a>
                                        <a href="#" class="tags-item fw-semibold">Freshness, citations, and re-ranking</a>
                                    </div>
                                    <div class="text-body-1 num">04</div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /section-services -->
        <!-- section-partner -->
        <div class="section-partner">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="partner-wrap">
                            <p class="text-secondary text fw-semibold">Trusted by 100+ <br> top-tier brands</p>
                            <div class="infiniteSlide_tech_main d-grid">
                                <div class="infiniteSlide infiniteSlide_partner" data-clone="5">
                                    <img src="{{ asset('assets/images/partner/partner-1.svg') }}" alt="">
                                    <img src="{{ asset('assets/images/partner/partner-2.svg') }}" alt="">
                                    <img src="{{ asset('assets/images/partner/partner-3.svg') }}" alt="">
                                    <img src="{{ asset('assets/images/partner/partner-4.svg') }}" alt="">
                                    <img src="{{ asset('assets/images/partner/partner-5.svg') }}" alt="">
                                    <img src="{{ asset('assets/images/partner/partner-6.svg') }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /section-partner -->
        <div class="box-white">
            <!-- section-process -->
            <div class="section-process flat-spacing">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-5">
                            <div class="process-heading h-100">
                                <div class="heading-section mb-80">
                                    <div class="heading-sub fw-semibold effectFade fadeUp">Process</div>
                                    <div class="heading-title text-gradient-3 effectFade fadeRotateX">From Idea <br> to Production</div>
                                </div>
                                <div class="group-btn-slider">
                                    <div class="nav-prev-swiper">
                                        <i class="icon icon-angle-left-solid"></i>
                                    </div>
                                    <div class="nav-next-swiper">
                                        <i class="icon icon-angle-right-solid"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="process-slide">
                                <div dir="ltr" class="swiper tf-swiper swiper-box-shadow" data-preview="1.78" data-tablet="1.78" data-mobile-sm="1.5" data-mobile="1.2"
                                    data-loop="false" data-center="false" data-space-lg="24" data-space-md="24" data-space="15" >
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <div class="process-card">
                                                <i class="icon icon-search-solid"></i>
                                                <div class="content">
                                                    <h4 class="title fw-semibold">Discover & Scope</h4>
                                                    <p class="text text-secondary">Align on problems, data reality, and success metrics. Opportunity brief, KPI model, phased roadmap, effort/cost ranges.</p>
                                                </div>
                                                <div class="bot">
                                                    <div class="time fw-semibold">3-7 DAYS</div>
                                                    <div class="number">
                                                        <span class="text-neutral-400">01</span>
                                                        <span class="text-neutral-200">/03</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="process-card">
                                                <i class="icon icon-bolt-solid"></i>
                                                <div class="content">
                                                    <h4 class="title fw-semibold">Prototype</h4>
                                                    <p class="text text-secondary">De-risk unknowns and validate value quickly. Clickable UX, tech spike repo, initial eval rubric, demo.</p>
                                                </div>
                                                <div class="bot">
                                                    <div class="time fw-semibold">1-2 WEEKS</div>
                                                    <div class="number">
                                                        <span class="text-neutral-400">02</span>
                                                        <span class="text-neutral-200">/03</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="process-card">
                                                <i class="icon icon-user-check-solid-1"></i>
                                                <div class="content">
                                                    <h4 class="title fw-semibold">Validate & Evals</h4>
                                                    <p class="text text-secondary">Prove accuracy, usability, safety, and cost. Eval dashboard, acceptance thresholds, decision to iterate/ship.</p>
                                                </div>
                                                <div class="bot">
                                                    <div class="time fw-semibold">1 WEEKS</div>
                                                    <div class="number">
                                                        <span class="text-neutral-400">03</span>
                                                        <span class="text-neutral-200">/03</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /section-process -->
            <!-- section-pricing -->
            <div id="pricing" class="section-pricing flat-spacing pt-0">
                <div class="container">
                    <div class="heading-section mb-80">
                        <div class="heading-sub fw-semibold effectFade fadeUp">Pricing Plans</div>
                        <div class="heading-title text-gradient-3 gap-8 d-grid effectFade fadeRotateX">
                            <span>From pilot to enterprise</span> 
                            <span>clear scope, transparent costs</span>
                            <div class="d-flex align-items-center gap-24 flex-wrap">
                                <input type="checkbox" id="pricingSwitch" class="tf-switch-check" checked> 
                                annually.
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 lg-mb-24">
                            <div class="pricing-item h-100 effectFade fadeRotateX">
                                <div class="top d-flex gap-12 align-items-center">
                                    <div class="d-flex gap-8 align-items-center">
                                        <i class="icon icon-user-friends-solid fs-24"></i>
                                        <div class="fw-semibold text">Starter Plan</div>
                                    </div>
                                    <div class="line"></div>
                                    <div class="fw-semibold text-secondary">For startups</div>
                                </div>
                                <div class="heading">
                                    <div class="d-flex gap-14 align-items-end">
                                        <div class="price-number fw-bold" data-month="1000" data-year="9900">$9,900</div>
                                        <h6 class="price-per">/ year</h6>
                                    </div>
                                    <a href="contact.html" class="tf-btn">
                                        Get Started
                                    </a>
                                </div>
                                <div class="line"></div>
                                <div class="content">
                                    <div>
                                        <div class="title fw-semibold mb-4">What’s included</div>
                                        <div class="text fw-semibold">
                                            Prove value in two weeks with a clickable UX, tech spike, and a clear go/no-go roadmap.
                                        </div>
                                    </div>
                                    <ul class="list-text type-check">
                                        <li>
                                            <i class="icon icon-check-solid"></i>
                                            Discovery workshop
                                        </li>
                                        <li>
                                            <i class="icon icon-check-solid"></i>
                                            Opportunity brief
                                        </li>
                                        <li>
                                            <i class="icon icon-check-solid"></i>
                                            Clickable UX
                                        </li>
                                        <li>
                                            <i class="icon icon-check-solid"></i>
                                            1 data source & 1 integration
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="pricing-item h-100 style-black effectFade fadeRotateX" data-delay="0.1">
                                <div class="top d-flex gap-12 align-items-center">
                                    <div class="d-flex gap-8 align-items-center">
                                        <i class="icon icon-building fs-24"></i>
                                        <div class="fw-semibold text">Enterprise Plan</div>
                                    </div>
                                    <div class="line"></div>
                                    <div class="fw-semibold text-neutral-400">For organisations</div>
                                </div>
                                <div class="heading">
                                    <div class="d-flex gap-14 align-items-end">
                                        <div class="price-number fw-bold" data-month="1700" data-year="19900">$19,900</div>
                                        <h6 class="price-per">/ year</h6>
                                    </div>
                                    <a href="contact.html" class="tf-btn">
                                        Get Started
                                    </a>
                                </div>
                                <div class="line"></div>
                                <div class="content">
                                    <div>
                                        <div class="title fw-semibold mb-4">What’s included</div>
                                        <div class="text fw-semibold">
                                            Compliance-ready delivery for complex orgs—multi-env releases, canaries, and change management.
                                        </div>
                                    </div>
                                    <ul class="list-text type-check">
                                        <li>
                                            <i class="icon icon-check-solid"></i>
                                            Everything in Starter
                                        </li>
                                        <li>
                                            <i class="icon icon-check-solid"></i>
                                            CI/CD, tracing, alerts, guardrails
                                        </li>
                                        <li>
                                            <i class="icon icon-check-solid"></i>
                                            Full eval dashboard
                                        </li>
                                        <li>
                                            <i class="icon icon-check-solid"></i>
                                            3 data source & 3 integration
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /section-pricing -->
        </div>
        <!-- section-faqs -->
        <div class="section-faqs flat-spacing">
            <div class="container">
                <div class="heading-section center mb-64">
                    <div class="heading-sub fw-semibold effectFade fadeUp">FAQs</div>
                    <div class="heading-title text-gradient-3 effectFade fadeRotateX">
                        Frequently Asked <br>Questions
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="accordion-asked" id="accordion-asked">
                            <div class="accordion-asked-item effectFade fadeRotateX">
                                <div class="accordion-asked-title" id="asked1">
                                    <button class="accordion-button text-body-1 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                        What’s the typical timeline from idea to v1?
                                        <span class="right-icon"></span>
                                    </button>
                                </div>
                                <div id="collapse1" role="region" class="accordion-collapse collapse show" aria-labelledby="asked1" data-bs-parent="#accordion-asked">
                                    <div class="accordion-body">
                                        A clear problem statement, success metrics, access to sample data, and a stakeholder who can make decisions. We’ll run a kickoff workshop to align scope.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-asked-item effectFade fadeRotateX" data-delay="0.1">
                                <div class="accordion-asked-title" id="asked2">
                                    <button class="accordion-button text-body-1 fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                        What do we need to start?
                                        <span class="right-icon"></span>
                                    </button>
                                </div>
                                <div id="collapse2" role="region" class="accordion-collapse collapse" aria-labelledby="asked2" data-bs-parent="#accordion-asked">
                                    <div class="accordion-body">
                                        A clear problem statement, success metrics, access to sample data, and a stakeholder who can make decisions. We’ll run a kickoff workshop to align scope.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-asked-item effectFade fadeRotateX" data-delay="0.2">
                                <div class="accordion-asked-title" id="asked3">
                                    <button class="accordion-button text-body-1 fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                        Which models/stack do you use?
                                        <span class="right-icon"></span>
                                    </button>
                                </div>
                                <div id="collapse3" role="region" class="accordion-collapse collapse" aria-labelledby="asked3" data-bs-parent="#accordion-asked">
                                    <div class="accordion-body">
                                        A clear problem statement, success metrics, access to sample data, and a stakeholder who can make decisions. We’ll run a kickoff workshop to align scope.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-asked-item effectFade fadeRotateX" data-delay="0.3">
                                <div class="accordion-asked-title" id="asked4">
                                    <button class="accordion-button text-body-1 fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                        Are model/API costs included in pricing?
                                        <span class="right-icon"></span>
                                    </button>
                                </div>
                                <div id="collapse4" role="region" class="accordion-collapse collapse" aria-labelledby="asked4" data-bs-parent="#accordion-asked">
                                    <div class="accordion-body">
                                        A clear problem statement, success metrics, access to sample data, and a stakeholder who can make decisions. We’ll run a kickoff workshop to align scope.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /section-faqs -->
        <!-- section-contact -->
        <div id="contact" class="flat-spacing pt-0">
            <div class="section-contact">
                <div class="contact-image">
                    <img src="{{ asset('assets/images/section/contact-image-bg.jpg') }}" alt="">
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="col-left">
                                <div class="heading-section mb-48">
                                    <div class="heading-sub fw-semibold effectFade fadeUp">Contact</div>
                                    <div class="heading-title text-gradient-3 effectFade fadeRotateX">
                                        Let’s Build <br> Intelligent Things
                                    </div>
                                </div>
                                <div>
                                    <div class="contact-item mb-20 effectFade fadeRotateX">
                                        <i class="icon icon-envelope-solid"></i>
                                        <div class="content">
                                            <div class="title fw-semibold mb-2">E-mail address</div>
                                            <div class="text">hello@youraiagency.com</div>
                                        </div>
                                    </div>
                                    <div class="contact-item effectFade fadeRotateX" data-delay="0.1">
                                        <i class="icon icon-headset-solid"></i>
                                        <div class="content">
                                            <div class="title fw-semibold mb-2">Phone number</div>
                                            <div class="text">+1 (647) 555 0172</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <form class="form-contact effectFade fadeUp">
                                <h4 class="heading fw-semibold">Fill this form below</h4>
                                <fieldset class="mb-21">
                                    <label class="fw-semibold text-body-3 mb-20">Your Name</label>
                                    <input class="" type="text" placeholder="Enter your full name" required>
                                </fieldset>
                                <fieldset class="mb-21">
                                    <label class="fw-semibold text-body-3 mb-20">Your Phone</label>
                                    <input class="" type="text" placeholder="Enter the e-mail" required>
                                </fieldset>
                                <fieldset class="mb-18">
                                    <label class="fw-semibold text-body-3 mb-0">More About The Project</label>
                                    <textarea name="text" class=""></textarea>
                                </fieldset>
                                <div class="attachment d-flex gap-8 align-items-center">
                                    <i class="icon icon-paperclip-solid fs-24"></i>
                                    <div class="fw-semibold text-body-3">Add an Attachment</div>
                                </div>
                                <button type="submit" class="tf-btn w-100">Submit Message</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /section-contact -->
        
@endsection