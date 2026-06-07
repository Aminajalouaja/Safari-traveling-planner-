@extends('layouts.app')

@section('title', __('Accueil — Safari Smart Travel Planner'))

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
    /* TYPOGRAPHY & OVERWRITES */
    .safari-landing {
        font-family: 'Outfit', 'Inter', sans-serif;
        color: #0f172a;
        background: #ffffff;
        overflow-x: hidden;
    }
    
    /* HERO SECTION */
    .hero-safari {
        position: relative;
        height: 90vh;
        min-height: 750px;
        background-color: #0b0f19;
        display: flex;
        align-items: center;
        overflow: hidden;
        color: white;
    }
    
    .hero-bg {
        position: absolute;
        inset: 0;
        z-index: 1;
    }
    
    .hero-bg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.45;
        transform: scale(1.05);
        filter: saturate(1.1) brightness(0.9);
        animation: subtleZoom 20s infinite alternate;
    }
    
    @keyframes subtleZoom {
        from { transform: scale(1); }
        to { transform: scale(1.08); }
    }
    
    .hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to bottom, rgba(11, 15, 25, 0.4) 0%, rgba(11, 15, 25, 0.95) 100%);
        z-index: 2;
    }
    
    /* Curved bottom wave for Hero */
    .hero-curve-container {
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 100%;
        z-index: 5;
        line-height: 0;
    }
    
    .hero-curve-container svg {
        position: relative;
        display: block;
        width: 100%;
        height: 80px;
    }
    
    .hero-curve-container .shape-fill {
        fill: #ffffff;
    }

    /* Hero Text & Overlay ADVENTURE */
    .hero-watermark {
        position: absolute;
        top: 40%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: clamp(6rem, 18vw, 15rem);
        font-weight: 900;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.05);
        letter-spacing: 0.1em;
        line-height: 1;
        pointer-events: none;
        z-index: 2;
        user-select: none;
    }
    
    .hero-content {
        position: relative;
        z-index: 3;
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 32px;
        width: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        padding-top: 100px;
        padding-bottom: 120px;
    }
    
    .hero-title-area {
        max-width: 800px;
        margin: 0 auto;
        text-align: center;
    }
    
    .hero-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(141, 251, 59, 0.15);
        border: 1px solid rgba(141, 251, 59, 0.3);
        color: #8dfb3b;
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 24px;
        backdrop-filter: blur(8px);
    }
    
    .hero-title-area h1 {
        font-size: clamp(2.5rem, 6vw, 4.5rem);
        line-height: 1.1;
        font-weight: 900;
        margin-bottom: 24px;
        letter-spacing: -0.02em;
        text-transform: uppercase;
    }
    
    .hero-title-area h1 span {
        background: linear-gradient(135deg, #ffffff 30%, #8dfb3b 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-desc {
        font-size: clamp(1rem, 2.5vw, 1.2rem);
        color: rgba(255, 255, 255, 0.7);
        max-width: 600px;
        margin: 0 auto 36px;
        line-height: 1.6;
    }
    
    /* Stats & floating details in Hero bottom */
    .hero-footer-widgets {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 40px;
        align-items: flex-end;
        width: 100%;
    }
    
    @media(max-width: 768px) {
        .hero-footer-widgets {
            grid-template-columns: 1fr;
            text-align: center;
            align-items: center;
        }
    }
    
    .hero-widget-left {
        display: flex;
        gap: 20px;
        align-items: center;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 20px;
        padding: 20px 24px;
        backdrop-filter: blur(12px);
        max-width: 520px;
    }
    
    @media(max-width: 520px) {
        .hero-widget-left {
            flex-direction: column;
            text-align: center;
        }
    }
    
    .avatar-group {
        display: flex;
        margin-right: 8px;
    }
    
    .avatar-group img {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 3px solid #0b0f19;
        margin-right: -12px;
        object-fit: cover;
    }
    
    .avatar-group img:last-child {
        margin-right: 0;
    }
    
    .widget-text h4 {
        font-size: 1.25rem;
        font-weight: 800;
        color: #8dfb3b;
        margin-bottom: 2px;
    }
    
    .widget-text p {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.6);
        line-height: 1.4;
    }

    .hero-widget-right .btn-explore {
        background: #ffffff;
        color: #0f172a;
        padding: 18px 36px;
        border-radius: 50px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
        text-decoration: none;
    }
    
    .hero-widget-right .btn-explore:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(141, 251, 59, 0.3);
        background: #8dfb3b;
    }

    .hero-actions {
        display: flex;
        gap: 16px;
        justify-content: center;
        flex-wrap: wrap;
        margin-bottom: 40px;
    }

    /* SECTION BASICS */
    .section-padding {
        padding: 120px 0;
    }
    
    .container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 32px;
    }
    
    /* PHILOSOPHY SECTION */
    .philo-grid {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 80px;
        align-items: center;
    }
    
    @media(max-width: 991px) {
        .philo-grid {
            grid-template-columns: 1fr;
            gap: 50px;
        }
    }
    
    .badge-pill-green {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(141, 251, 59, 0.1);
        border: 1.5px solid #8dfb3b;
        color: #55b210;
        font-weight: 700;
        font-size: 0.85rem;
        padding: 8px 18px;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        text-decoration: none;
        transition: all 0.3s ease;
        margin-bottom: 24px;
    }
    
    .badge-pill-green:hover {
        background: #8dfb3b;
        color: #0f172a;
    }
    
    .philo-left h2 {
        font-size: clamp(2rem, 4vw, 3rem);
        line-height: 1.15;
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 28px;
        letter-spacing: -0.02em;
    }
    
    .philo-left p {
        font-size: 1.1rem;
        color: #475569;
        line-height: 1.7;
        margin-bottom: 40px;
    }
    
    .philo-stats {
        display: flex;
        gap: 60px;
        border-top: 1px solid #e2e8f0;
        padding-top: 32px;
    }
    
    .stat-item h3 {
        font-size: 3.5rem;
        font-weight: 900;
        color: #0f172a;
        line-height: 1;
        margin-bottom: 8px;
        background: linear-gradient(135deg, #0f172a 50%, #8dfb3b 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    .stat-item p {
        font-size: 0.9rem;
        font-weight: 600;
        color: #64748b;
        margin: 0;
        line-height: 1.4;
    }

    /* CARD COLLOSEUM PREVIEW */
    .philo-right {
        display: flex;
        justify-content: center;
    }
    
    .showcase-card {
        position: relative;
        width: 100%;
        max-width: 440px;
        height: 520px;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 25px 60px rgba(15, 23, 42, 0.15);
    }
    
    .showcase-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }
    
    .showcase-card:hover .showcase-img {
        transform: scale(1.08);
    }
    
    .showcase-badge {
        position: absolute;
        top: 24px;
        left: 24px;
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        color: #0f172a;
        padding: 6px 14px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 700;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    
    .showcase-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(15, 23, 42, 0.9) 0%, rgba(15, 23, 42, 0.4) 60%, transparent 100%);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 32px;
        color: white;
    }
    
    .showcase-overlay h4 {
        font-size: 1.8rem;
        font-weight: 900;
        margin-bottom: 12px;
    }
    
    .showcase-meta {
        display: flex;
        gap: 16px;
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        padding-bottom: 16px;
    }
    
    .showcase-meta span {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .showcase-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .showcase-price {
        font-size: 1.4rem;
        font-weight: 800;
        color: #8dfb3b;
    }
    
    .showcase-link {
        color: white;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: gap 0.2s ease;
    }
    
    .showcase-link:hover {
        color: #8dfb3b;
        gap: 10px;
    }

    /* TOP PICKS / GETAWAYS ACCORDION */
    .picks-section {
        background-color: #baf45d;
    }
    
    .section-header {
        text-align: center;
        max-width: 700px;
        margin: 0 auto 60px;
    }
    
    .section-header h2 {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 16px;
        letter-spacing: -0.02em;
    }
    
    .section-header p {
        font-size: 1.1rem;
        color: #64748b;
        line-height: 1.6;
    }
    
    /* Custom horizontal accordion */
    .picks-accordion {
        display: flex;
        flex-direction: column;
        background: white;
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(15, 23, 42, 0.04);
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }
    
    .pick-item {
        border-bottom: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .pick-item:last-child {
        border-bottom: none;
    }
    
    .pick-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 30px 40px;
        cursor: pointer;
        background: white;
        transition: all 0.3s ease;
        user-select: none;
    }
    
    .pick-header:hover {
        background: #f8fafc;
    }
    
    .pick-title-box {
        display: flex;
        align-items: center;
        gap: 28px;
    }
    
    .pick-num {
        font-size: 1rem;
        font-weight: 800;
        color: #94a3b8;
    }
    
    .pick-name {
        font-size: 1.4rem;
        font-weight: 800;
        color: #0f172a;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }
    
    .pick-icon-btn {
        width: 48px;
        height: 48px;
        background: #f1f5f9;
        color: #0f172a;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Expanded states via JS */
    .pick-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        background: #ffffff;
    }
    
    .pick-content-inner {
        padding: 0 40px 40px;
        display: grid;
        grid-template-columns: 0.8fr 1.2fr;
        gap: 40px;
        align-items: center;
    }
    
    @media(max-width: 768px) {
        .pick-content-inner {
            grid-template-columns: 1fr;
            gap: 30px;
        }
    }
    
    .pick-desc-area {
        padding-right: 20px;
    }
    
    .pick-satisfaction {
        display: inline-block;
        background: rgba(16, 185, 129, 0.1);
        color: #059669;
        font-weight: 700;
        font-size: 0.8rem;
        padding: 6px 14px;
        border-radius: 8px;
        margin-bottom: 16px;
        text-transform: uppercase;
    }
    
    .pick-desc-area p {
        font-size: 1.05rem;
        color: #475569;
        line-height: 1.6;
        margin-bottom: 28px;
    }
    
    .pick-img-box {
        position: relative;
        height: 250px;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.06);
        order: -1;
    }
    
    .pick-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    /* Active Item Styles */
    .pick-item.active {
        background: #ffffff;
    }
    
    .pick-item.active .pick-header {
        background: #ffffff;
        padding-bottom: 15px;
    }
    
    .pick-item.active .pick-name {
        color: #55b210;
    }
    
    .pick-item.active .pick-icon-btn {
        background: #8dfb3b;
        color: #0f172a;
        transform: rotate(45deg);
    }
    
    .pick-item.active .pick-content {
        max-height: 500px;
    }

    /* DEALS GRID SECTION */
    .deals-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 32px;
        margin-top: 20px;
    }
    
    @media(max-width: 991px) {
        .deals-grid {
            grid-template-columns: 1fr;
        }
    }
    
    .deal-card {
        background: white;
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 40px rgba(15, 23, 42, 0.03);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
    }
    
    .deal-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
    }
    
    .deal-img-wrapper {
        position: relative;
        height: 320px;
        overflow: hidden;
    }
    
    .deal-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .deal-card:hover .deal-img {
        transform: scale(1.06);
    }
    
    .deal-tag {
        position: absolute;
        top: 20px;
        right: 20px;
        background: #8dfb3b;
        color: #0f172a;
        font-weight: 800;
        font-size: 0.8rem;
        padding: 6px 14px;
        border-radius: 50px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        text-transform: uppercase;
    }
    
    .deal-card-body {
        padding: 32px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    
    .deal-card-body h3 {
        font-size: 1.5rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
    }
    
    .deal-card-body p {
        color: #64748b;
        font-size: 0.98rem;
        line-height: 1.6;
        margin-bottom: 24px;
    }
    
    .deal-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #f1f5f9;
        padding-top: 20px;
    }
    
    .deal-rating {
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 700;
        color: #0f172a;
        font-size: 0.9rem;
    }
    
    .deal-rating i {
        fill: #ffb703;
        color: #ffb703;
    }
    
    .deal-action-link {
        color: #55b210;
        text-decoration: none;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.9rem;
        transition: all 0.2s ease;
    }
    
    .deal-action-link:hover {
        color: #0f172a;
        gap: 10px;
    }

    /* TESTIMONIALS SECTION */
    .testimonial-section {
        background-color: #0b0f19;
        color: white;
        position: relative;
        overflow: hidden;
    }
    
    .testimonial-watermark {
        position: absolute;
        bottom: -20px;
        right: 10px;
        font-size: 12rem;
        font-weight: 900;
        color: rgba(255,255,255,0.02);
        line-height: 0.8;
        pointer-events: none;
        user-select: none;
    }
    
    .testimonial-container {
        max-width: 900px;
        margin: 0 auto;
        text-align: center;
        position: relative;
        z-index: 2;
    }
    
    .testimonial-quote-icon {
        color: #8dfb3b;
        margin-bottom: 32px;
    }
    
    .testimonial-text {
        font-size: clamp(1.3rem, 3.5vw, 2.2rem);
        font-weight: 600;
        line-height: 1.4;
        margin-bottom: 40px;
        letter-spacing: -0.01em;
    }
    
    .testimonial-author-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid rgba(141, 251, 59, 0.4);
        margin: 0 auto 16px;
    }
    
    .testimonial-author-name {
        font-size: 1.15rem;
        font-weight: 800;
        color: white;
        margin-bottom: 4px;
    }
    
    .testimonial-author-role {
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.5);
        font-weight: 600;
    }
    
    /* FAQS ACCORDION */
    .faqs-section {
        background-color: #ffffff;
    }
    
    .faqs-grid {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .faq-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        margin-bottom: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .faq-item:hover {
        border-color: #cbd5e1;
    }
    
    .faq-trigger {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 24px 32px;
        background: transparent;
        border: none;
        cursor: pointer;
        text-align: left;
        outline: none;
    }
    
    .faq-question {
        font-size: 1.15rem;
        font-weight: 700;
        color: #0f172a;
    }
    
    .faq-icon {
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
        border-radius: 50%;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        color: #0f172a;
        transition: transform 0.3s ease;
    }
    
    .faq-answer-box {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
    }
    
    .faq-answer {
        padding: 0 32px 24px;
        font-size: 0.98rem;
        color: #475569;
        line-height: 1.6;
    }
    
    /* FAQ Active Styles */
    .faq-item.active {
        background: white;
        border-color: #8dfb3b;
        box-shadow: 0 8px 30px rgba(15, 23, 42, 0.05);
    }
    
    .faq-item.active .faq-icon {
        background: #8dfb3b;
        transform: rotate(180deg);
    }
    
    .faq-item.active .faq-answer-box {
        max-height: 200px;
    }

    /* LET'S TALK / CTA SECTION */
    .cta-section {
        background-color: #ffffff;
        padding-bottom: 120px;
    }
    
    .cta-card {
        background: #8dfb3b;
        border-radius: 40px;
        padding: 80px 60px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 30px 70px rgba(141, 251, 59, 0.3);
    }
    
    @media(max-width: 768px) {
        .cta-card {
            padding: 50px 30px;
            text-align: center;
        }
    }
    
    .cta-card-content {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: center;
    }
    
    @media(max-width: 991px) {
        .cta-card-content {
            grid-template-columns: 1fr;
            gap: 40px;
        }
    }
    
    .cta-left h2 {
        font-size: clamp(2rem, 4.5vw, 3.2rem);
        font-weight: 900;
        color: #0f172a;
        line-height: 1.1;
        margin-bottom: 20px;
        text-transform: uppercase;
        letter-spacing: -0.01em;
    }
    
    .cta-left p {
        font-size: 1.1rem;
        color: rgba(15, 23, 42, 0.7);
        line-height: 1.6;
        margin: 0;
    }
    
    .cta-right {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .cta-form {
        display: flex;
        background: white;
        padding: 8px;
        border-radius: 50px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    @media(max-width: 520px) {
        .cta-form {
            flex-direction: column;
            border-radius: 20px;
            padding: 12px;
            gap: 12px;
            background: white;
        }
    }
    
    .cta-form input {
        flex-grow: 1;
        border: none;
        background: transparent;
        padding: 12px 24px;
        font-family: inherit;
        font-size: 0.98rem;
        outline: none;
        color: #0f172a;
    }
    
    .cta-form input::placeholder {
        color: #94a3b8;
    }
    
    .cta-form button {
        background: #0f172a;
        color: white;
        border: none;
        padding: 16px 32px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.92rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .cta-form button:hover {
        background: #1e293b;
        transform: scale(1.02);
    }
    
    .cta-contact-links {
        display: flex;
        gap: 32px;
        align-items: center;
        padding-left: 20px;
    }
    
    @media(max-width: 768px) {
        .cta-contact-links {
            justify-content: center;
            padding-left: 0;
        }
    }
    
    .cta-link-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
        font-weight: 700;
        color: #0f172a;
        text-decoration: none;
    }
    
    .cta-link-item:hover {
        text-decoration: underline;
    }
    
    .cta-deco-circle {
        position: absolute;
        top: -60px;
        right: -60px;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.15);
        pointer-events: none;
    }
</style>
@endpush

@section('content')
<div class="safari-landing">

    <!-- HERO SECTION -->
    <section class="hero-safari animate-in">
        <div class="hero-bg">
            <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?q=80&w=2000&auto=format" alt="Adventure Traveler Landscape">
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-watermark">ADVENTURE</div>
        
        <div class="hero-content">
            <div class="hero-title-area">
                <div class="hero-tag">
                    <i data-lucide="compass" style="width:16px;height:16px;"></i>
                    {{ __('PLANIFICATEUR DE VOYAGES SUPRÊME') }}
                </div>
                <h1>{{ __('L\'Aventure vous attend') }}<br><span>{{ __('Explorez sans limites') }}</span></h1>
                <p class="hero-desc">
                    {{ __('Safari redéfinit la planification des voyages. Des itinéraires sur-mesure pilotés par l\'IA, un suivi de budget intelligent, et des destinations d\'exception à portée de clic.') }}
                </p>
                
                <div class="hero-actions">
                    @auth
                        <a href="{{ route('voyage.create') }}" class="btn btn-primary btn-xl" style="background:#8dfb3b; color:#0b0f19;">
                            <i data-lucide="plus-circle" style="width:20px;height:20px;"></i> {{ __('Créer un itinéraire') }}
                        </a>
                        <a href="{{ route('user.dashboard') }}" class="btn btn-outline btn-xl" style="color:white; border-color:rgba(255,255,255,0.3); background:rgba(255,255,255,0.05); backdrop-filter:blur(8px);">
                            <i data-lucide="layout-dashboard" style="width:20px;height:20px;"></i> {{ __('Accéder au Dashboard') }}
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary btn-xl" style="background:#8dfb3b; color:#0b0f19;">
                            <i data-lucide="user-plus" style="width:20px;height:20px;"></i> {{ __('Essayer Gratuitement') }}
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline btn-xl" style="color:white; border-color:rgba(255,255,255,0.3); background:rgba(255,255,255,0.05); backdrop-filter:blur(8px);">
                            {{ __('Se Connecter') }}
                        </a>
                    @endauth
                </div>
            </div>
            
            <div class="hero-footer-widgets">
                <div class="hero-widget-left animate-delay-2">
                    <div class="avatar-group">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=150" alt="Traveler 1">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=150" alt="Traveler 2">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=150" alt="Traveler 3">
                    </div>
                    <div class="widget-text">
                        <h4>100K+</h4>
                        <p>{{ __('Voyageurs satisfaits à travers le monde. Safari conçoit des aventures inoubliables pour tous.') }}</p>
                    </div>
                </div>
                
                <div class="hero-widget-right animate-delay-3">
                    <a href="#picks" class="btn-explore">
                        <span>{{ __('Découvrir les circuits') }}</span>
                        <i data-lucide="arrow-down" style="width:18px;height:18px;"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="hero-curve-container">
            <svg viewBox="0 0 1200 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,0 C300,90 900,90 1200,0 L1200,120 L0,120 Z" class="shape-fill"></path>
            </svg>
        </div>
    </section>

    <!-- PHILOSOPHY / ABOUT SECTION -->
    <section class="section-padding" style="background:#ffffff;">
        <div class="container">
            <div class="philo-grid">
                <div class="philo-left">
                    <a href="{{ route('voyage.create') }}" class="badge-pill-green">
                        {{ __('Planifiez votre aventure') }} <i data-lucide="arrow-right" style="width:14px;height:14px;"></i>
                    </a>
                    <h2>{{ __('Depuis plus de 10 ans, nous guidons les passionnés vers l\'inconnu.') }}</h2>
                    <p>
                        {{ __('Des ascensions vertigineuses aux retraites secrètes hors des sentiers battus, nous excellons dans la création d\'itinéraires intelligents qui allient excitation, sécurité, et découverte authentique. Laissez notre IA et notre communauté structurer les vacances de vos rêves.') }}
                    </p>
                    
                    <div class="philo-stats">
                        <div class="stat-item">
                            <h3>10+</h3>
                            <p>{{ __('Années à Guider des Aventuriers') }}</p>
                        </div>
                        <div class="stat-item">
                            <h3>95%</h3>
                            <p>{{ __('Taux de Satisfaction Client') }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="philo-right">
                    <div class="showcase-card">
                        <img class="showcase-img" src="https://images.unsplash.com/photo-1552832230-c0197dd311b5?q=80&w=800&auto=format" alt="Colosseum Rome Italy">
                        <div class="showcase-badge">{{ __('Rome, Italie') }}</div>
                        <div class="showcase-overlay">
                            <h4>{{ __('L\'Ancienne Splendeur de Rome') }}</h4>
                            <div class="showcase-meta">
                                <span><i data-lucide="clock" style="width:14px;height:14px;"></i> {{ __('5 Jours') }}</span>
                                <span><i data-lucide="calendar" style="width:14px;height:14px;"></i> {{ __('10-14 Juillet 2026') }}</span>
                            </div>
                            <div class="showcase-footer">
                                <div class="showcase-price">{{ __('À partir de 1 050 €') }}</div>
                                <a href="{{ route('voyage.create') }}" class="showcase-link">
                                    {{ __('En savoir plus') }} <i data-lucide="chevron-right" style="width:16px;height:16px;"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ACCORDION TOP PICKS SECTION -->
    <section class="section-padding picks-section" id="picks">
        <div class="container">
            <div class="section-header">
                <span style="font-weight: 800; color: #55b210; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.85rem; display: block; margin-bottom: 12px;">{{ __('SÉLECTION D\'ÉLITE') }}</span>
                <h2>{{ __('Nos incontournables pour votre prochaine escapade') }}</h2>
                <p>{{ __('Découvrez nos circuits les plus plébiscités, façonnés par nos experts et perfectionnés par les retours de notre communauté globale.') }}</p>
            </div>
            
            <div class="picks-accordion">
                <!-- PICK 1: ALPINE EXPLORER -->
                <div class="pick-item">
                    <div class="pick-header" onclick="toggleAccordion(this)">
                        <div class="pick-title-box">
                            <span class="pick-num">01</span>
                            <span class="pick-name">{{ __('Alpine Explorer') }}</span>
                        </div>
                        <div class="pick-icon-btn">
                            <i data-lucide="plus" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                    <div class="pick-content">
                        <div class="pick-content-inner">
                            <div class="pick-desc-area">
                                <span class="pick-satisfaction">{{ __('+91% Satisfaction client') }}</span>
                                <p>{{ __('Grimpez sur les sommets enneigés et logez dans des chalets d\'altitude haut de gamme. Ce séjour combine randonnées encadrées par des guides professionnels et des moments uniques de relaxation en spa thermal.') }}</p>
                                <a href="{{ route('voyage.create') }}" class="btn btn-primary" style="background:#0f172a; color:white; border-radius:50px; padding:12px 28px;">
                                    {{ __('Planifier ce voyage') }} <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                                </a>
                            </div>
                            <div class="pick-img-box">
                                <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=600&auto=format" alt="Alpine Mountain">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- PICK 2: TROPICAL ESCAPE -->
                <div class="pick-item active">
                    <div class="pick-header" onclick="toggleAccordion(this)">
                        <div class="pick-title-box">
                            <span class="pick-num">02</span>
                            <span class="pick-name">{{ __('Tropical Escape') }}</span>
                        </div>
                        <div class="pick-icon-btn">
                            <i data-lucide="plus" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                    <div class="pick-content">
                        <div class="pick-content-inner">
                            <div class="pick-desc-area">
                                <span class="pick-satisfaction">{{ __('+85% Satisfaction client') }}</span>
                                <p>{{ __('Ce séjour insulaire premium propose des villas sur pilotis en bord de mer, des excursions quotidiennes de snorkeling guidées par des biologistes marins, et une restauration gastronomique raffinée et personnalisée.') }}</p>
                                <a href="{{ route('voyage.create') }}" class="btn btn-primary" style="background:#0f172a; color:white; border-radius:50px; padding:12px 28px;">
                                    {{ __('Planifier ce voyage') }} <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                                </a>
                            </div>
                            <div class="pick-img-box">
                                <img src="https://images.unsplash.com/photo-1540206395-68808572332f?q=80&w=600&auto=format" alt="Tropical Beach Island">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- PICK 3: SAHARA ODYSSEY -->
                <div class="pick-item">
                    <div class="pick-header" onclick="toggleAccordion(this)">
                        <div class="pick-title-box">
                            <span class="pick-num">03</span>
                            <span class="pick-name">{{ __('Sahara Odyssey') }}</span>
                        </div>
                        <div class="pick-icon-btn">
                            <i data-lucide="plus" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                    <div class="pick-content">
                        <div class="pick-content-inner">
                            <div class="pick-desc-area">
                                <span class="pick-satisfaction">{{ __('+94% Satisfaction client') }}</span>
                                <p>{{ __('Traversez les dunes à dos de dromadaire ou en 4x4 et passez des nuits féeriques sous les étoiles dans un camp de tentes bédouines grand luxe. Une immersion saharienne hors du temps, alliant poésie et grand frisson.') }}</p>
                                <a href="{{ route('voyage.create') }}" class="btn btn-primary" style="background:#0f172a; color:white; border-radius:50px; padding:12px 28px;">
                                    {{ __('Planifier ce voyage') }} <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                                </a>
                            </div>
                            <div class="pick-img-box">
                                <img src="https://images.unsplash.com/photo-1509316975850-ff9c5deb0cd9?q=80&w=600&auto=format" alt="Sahara Desert Dunes">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- PICK 4: RAINFOREST RETREAT -->
                <div class="pick-item">
                    <div class="pick-header" onclick="toggleAccordion(this)">
                        <div class="pick-title-box">
                            <span class="pick-num">04</span>
                            <span class="pick-name">{{ __('Rainforest Retreat') }}</span>
                        </div>
                        <div class="pick-icon-btn">
                            <i data-lucide="plus" style="width:20px;height:20px;"></i>
                        </div>
                    </div>
                    <div class="pick-content">
                        <div class="pick-content-inner">
                            <div class="pick-desc-area">
                                <span class="pick-satisfaction">{{ __('+88% Satisfaction client') }}</span>
                                <p>{{ __('Découvrez la biodiversité foisonnante au sein d\'éco-lodges suspendus dans la canopée amazonienne. Randonnées d\'observation de la faune, ponts de singe suspendus et reconnexion totale avec la nature.') }}</p>
                                <a href="{{ route('voyage.create') }}" class="btn btn-primary" style="background:#0f172a; color:white; border-radius:50px; padding:12px 28px;">
                                    {{ __('Planifier ce voyage') }} <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                                </a>
                            </div>
                            <div class="pick-img-box">
                                <img src="https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?q=80&w=600&auto=format" alt="Green Rainforest Canopée">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SPECIAL DEALS SECTION -->
    <section class="section-padding" style="background:#ffffff;">
        <div class="container">
            <div class="section-header">
                <span style="font-weight: 800; color: #55b210; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.85rem; display: block; margin-bottom: 12px;">{{ __('OFFRES LIMITÉES') }}</span>
                <h2>{{ __('Incontournables et offres exclusives') }}</h2>
                <p>{{ __('Réservez dès maintenant pour profiter de tarifs réduits sur nos plus belles destinations. Places limitées par circuit.') }}</p>
            </div>
            
            <div class="deals-grid">
                <!-- Deal 1 -->
                <div class="deal-card">
                    <div class="deal-img-wrapper">
                        <img class="deal-img" src="https://images.unsplash.com/photo-1508873696983-2df519f0397e?q=80&w=800&auto=format" alt="Machu Picchu Peru">
                        <span class="deal-tag">{{ __('31 Deals Dispos') }}</span>
                    </div>
                    <div class="deal-card-body">
                        <div>
                            <h3>{{ __('Perfection de l\'Empire Inca à Machu Picchu') }}</h3>
                            <p>{{ __('Découvrez les mystères des Incas avec notre guide historique premium. Randonnée par le mythique Chemin de l\'Inca et séjour confortable en hôtel d\'éco-charme à Aguas Calientes.') }}</p>
                        </div>
                        <div class="deal-footer">
                            <span class="deal-rating">
                                <i data-lucide="star" style="width:16px;height:16px;"></i> {{ __('4.9 (182 avis)') }}
                            </span>
                            <a href="{{ route('voyage.create') }}" class="deal-action-link">
                                {{ __('Débloquer l\'offre') }} <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Deal 2 -->
                <div class="deal-card">
                    <div class="deal-img-wrapper">
                        <img class="deal-img" src="https://images.unsplash.com/photo-1517760444937-f6397edcbbcd?q=80&w=800&auto=format" alt="Patagonia Lakes Argentina">
                        <span class="deal-tag" style="background:#0f172a; color:#8dfb3b;">{{ __('Premium Deal') }}</span>
                    </div>
                    <div class="deal-card-body">
                        <div>
                            <h3>{{ __('Grands Espaces et Glaciers de Patagonie') }}</h3>
                            <p>{{ __('Une aventure extraordinaire entre pics granitiques et lacs turquoise. Navigation au plus près des glaciers géants et randonnées mémorables dans le parc national Torres del Paine.') }}</p>
                        </div>
                        <div class="deal-footer">
                            <span class="deal-rating">
                                <i data-lucide="star" style="width:16px;height:16px;"></i> {{ __('5.0 (94 avis)') }}
                            </span>
                            <a href="{{ route('voyage.create') }}" class="deal-action-link">
                                {{ __('Débloquer l\'offre') }} <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS SECTION -->
    <section class="section-padding testimonial-section">
        <div class="testimonial-watermark">SAFARI</div>
        <div class="container">
            <div class="testimonial-container">
                <div class="testimonial-quote-icon">
                    <i data-lucide="quote" style="width:56px;height:56px;"></i>
                </div>
                <blockquote class="testimonial-text">
                    "{{ __('Le voyage en Patagonie planifié via Safari a littéralement changé ma vie. Le générateur d\'itinéraire intelligent a programmé des pauses parfaites, les guides suggérés étaient d\'un professionnalisme hors pair, et chaque détail logistique était géré au cordeau. Je ne voyagerai plus jamais sans eux !') }}"
                </blockquote>
                <img class="testimonial-author-avatar" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=150" alt="Hassan Mahmoud">
                <div class="testimonial-author-name">Hassan Mahmoud</div>
                <div class="testimonial-author-role">{{ __('Aventurier chevronné & Photographe') }}</div>
            </div>
        </div>
    </section>

    
    <!-- LET'S TALK / NEWSLETTER CTA SECTION -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-card">
                <div class="cta-deco-circle"></div>
                <div class="cta-card-content">
                    <div class="cta-left">
                        <h2>{{ __('Commençons à parler') }}</h2>
                        <p>{{ __('Inscrivez-vous à notre newsletter exclusive pour recevoir des recommandations d\'aventures uniques, des codes promotionnels limités et des conseils de voyage ciblés par nos experts.') }}</p>
                    </div>
                    <div class="cta-right">
                        <form class="cta-form" onsubmit="event.preventDefault(); alert('Merci pour votre inscription à la newsletter Safari !');">
                            <input type="email" placeholder="{{ __('Saisissez votre e-mail...') }}" required>
                            <button type="submit">{{ __('S\'abonner') }}</button>
                        </form>
                        <div class="cta-contact-links">
                            <a href="mailto:hello@safari-travel.com" class="cta-link-item">
                                <i data-lucide="mail" style="width:16px;height:16px;"></i> hello@safari-travel.com
                            </a>
                            <a href="{{ route('contact') }}" class="cta-link-item">
                                <i data-lucide="phone" style="width:16px;height:16px;"></i> {{ __('Contactez l\'équipe') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
    // Toggle accordion for picks
    function toggleAccordion(header) {
        const item = header.parentElement;
        const allItems = document.querySelectorAll('.pick-item');
        
        allItems.forEach(i => {
            if (i !== item) {
                i.classList.remove('active');
            }
        });
        
        item.classList.toggle('active');
    }
    
    // Toggle FAQ items
    function toggleFaq(button) {
        const item = button.parentElement;
        const allFaqItems = document.querySelectorAll('.faq-item');
        
        allFaqItems.forEach(i => {
            if (i !== item) {
                i.classList.remove('active');
            }
        });
        
        item.classList.toggle('active');
    }
</script>
@endpush