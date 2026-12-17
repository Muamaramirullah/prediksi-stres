<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tambahkan CSRF Token untuk request AJAX jika dibutuhkan nantinya -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MindStat - AI Prediksi Tingkat Stres Mahasiswa</title>
    
    <style>
    /* ===== VARIABEL WARNA & DASAR ===== */
    :root {
        --primary: #0f5c6e;
        --primary-hover: #0a404d;
        --secondary: #8fded3;
        --accent: #f2b83d;
        --muted: #6b7280;
        --text: #1f2937;
        --border: #e3e8e7;
        --bg-light: #f4f8f7;
        --white: #ffffff;
    }

    html { scroll-behavior: smooth; overflow-x: hidden; }

    body {
        margin: 0;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        color: var(--text);
        background-color: var(--white);
        overflow-x: hidden;
    }

    a { text-decoration: none; color: inherit; }
    
    .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

    /* ===== ANIMASI SCROLL REVEAL ===== */
    .animate { opacity: 0; transition: all 0.9s cubic-bezier(0.17, 0.85, 0.43, 1.14); }
    .animate.show { opacity: 1; transform: translate(0, 0) scale(1); }
    
    .fade-up { transform: translateY(50px); }
    .slide-left { transform: translateX(-60px); }
    .slide-right { transform: translateX(60px); }
    .zoom-in { transform: scale(0.85); }
    
    .delay-1 { transition-delay: 0.1s; }
    .delay-2 { transition-delay: 0.2s; }
    .delay-3 { transition-delay: 0.3s; }
    .delay-4 { transition-delay: 0.4s; }

    /* ===== ANIMASI KONTINU (LOOPING) ===== */
    @keyframes floatImage { 0% { transform: translateY(0px) rotate(2deg); } 50% { transform: translateY(-15px) rotate(1deg); } 100% { transform: translateY(0px) rotate(2deg); } }
    @keyframes floatCard { 0% { transform: translateY(0px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); } 50% { transform: translateY(-20px); box-shadow: 0 25px 45px rgba(0,0,0,0.15); } 100% { transform: translateY(0px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); } }

    /* ===== TYPOGRAPHY ===== */
    .section-title { margin: 0 0 16px; font-size: 38px; font-weight: 800; letter-spacing: -1px; line-height: 1.2; color: var(--primary); }
    .section-desc { margin: 0 auto; max-width: 640px; color: var(--muted); font-size: 17px; line-height: 1.7; }
    .text-center { text-align: center; }

    /* ===== TOMBOL ===== */
    .btn { display: inline-flex; align-items: center; justify-content: center; padding: 14px 28px; border-radius: 999px; font-size: 16px; font-weight: 600; transition: all 0.3s ease; cursor: pointer; gap: 8px; border: none; font-family: inherit;}
    .btn-primary { background-color: var(--primary); color: var(--white); box-shadow: 0 4px 15px rgba(15, 92, 110, .2); }
    .btn-primary:hover { background-color: var(--primary-hover); transform: translateY(-4px); box-shadow: 0 10px 25px rgba(15, 92, 110, .3); }
    .btn-outline { background-color: transparent; border: 2px solid var(--primary); color: var(--primary); }
    .btn-outline:hover { background-color: var(--primary); color: var(--white); transform: translateY(-4px); }
    .btn-white { background: var(--white); color: var(--primary); }
    .btn-white:hover { transform: translateY(-4px); box-shadow: 0 10px 25px rgba(0, 0, 0, .2); }

    /* ===== NAVBAR ===== */
    .navbar { position: fixed; width: 100%; top: 0; z-index: 1000; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(227, 232, 231, 0.5); padding: 15px 0; transition: all 0.3s ease; }
    .navbar-container { display: flex; justify-content: space-between; align-items: center; }
    .logo { font-size: 22px; font-weight: 800; color: var(--primary); display: flex; align-items: center; gap: 8px; }
    .nav-links { display: flex; gap: 32px; align-items: center; }
    .nav-links a { color: var(--text); font-size: 15px; font-weight: 600; transition: color 0.2s; cursor: pointer;}
    .nav-links a:hover { color: var(--primary); }

    /* ===== HERO ===== */
    .hero { padding: 140px 0 80px; background: linear-gradient(135deg, #f4f8f7 0%, #e1eeee 100%); position: relative; overflow: hidden; }
    .hero::before { content: ''; position: absolute; top: -100px; right: -100px; width: 400px; height: 400px; background: radial-gradient(circle, rgba(143,222,211,0.4) 0%, rgba(255,255,255,0) 70%); border-radius: 50%; z-index: 0; }
    .hero-grid { display: grid; grid-template-columns: 1.1fr .9fr; align-items: center; gap: 64px; position: relative; z-index: 1; }
    .hero-badge { display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 999px; background: rgba(255,255,255,0.7); color: var(--primary); font-size: 14px; font-weight: 700; backdrop-filter: blur(5px); border: 1px solid rgba(255,255,255,0.5); margin-bottom: 20px;}
    
    .hero h1 { margin: 0 0 24px; font-size: 54px; font-weight: 800; line-height: 1.1; letter-spacing: -1.5px; }
    .hero h1 span { color: var(--primary); background: linear-gradient(90deg, var(--primary), #299cb4); -webkit-background-clip: text; -webkit-text-fill-color: transparent;}
    .hero p { max-width: 520px; margin: 0 0 32px; color: #4b5560; font-size: 18px; line-height: 1.7; }

    /* Hero Image / Card Wrap */
    .hero-image-wrap { position: relative; }
    .hero-img { width: 100%; border-radius: 30px; box-shadow: 0 30px 60px rgba(15, 92, 110, .15); object-fit: cover; height: 450px; animation: floatImage 6s ease-in-out infinite; }
    .result-card { position: absolute; bottom: -30px; left: -30px; padding: 24px; border: 1px solid var(--border); border-radius: 20px; background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); width: 300px; animation: floatCard 5s ease-in-out infinite reverse; }
    .result-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 15px;}
    .result-label { font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--muted); }
    .result-badge { padding: 4px 12px; border-radius: 999px; background: #fbecc4; color: #6b4a00; font-size: 12px; font-weight: 800; }
    .factor-row { margin-bottom: 12px; }
    .factor-meta { display: flex; justify-content: space-between; margin-bottom: 5px; color: #4b5560; font-size: 12px; font-weight: 600;}
    .factor-track { height: 6px; border-radius: 999px; background: #e6ecec; overflow: hidden; }
    .factor-track b { display: block; height: 100%; border-radius: 999px; background: var(--primary); transition: width 1.5s ease-out;}

    /* ===== SEKSI BENEFIT ===== */
    .benefits { padding: 80px 0; background: var(--white); border-bottom: 1px solid var(--border); }
    .benefit-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px; }
    .ben-item { display: flex; gap: 20px; align-items: flex-start; }
    .ben-icon { width: 60px; height: 60px; border-radius: 16px; background: #dcecef; color: var(--primary); display: grid; place-items: center; flex-shrink: 0; transition: 0.3s;}
    .ben-item:hover .ben-icon { transform: translateY(-5px); background: var(--primary); color: white;}
    .ben-item h4 { margin: 0 0 10px; font-size: 20px; font-weight: 800; color: var(--primary);}
    .ben-item p { margin: 0; font-size: 15px; color: var(--muted); line-height: 1.6;}

    /* ===== FITUR 12 FAKTOR ===== */
    .factors { padding: 100px 0; background: var(--bg-light); }
    .factor-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-top: 50px; }
    
    .factor-card { padding: 28px 20px; border: 1px solid var(--border); border-radius: 20px; background: var(--white); transition: all 0.4s ease; position: relative; overflow: hidden; cursor: pointer; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
    .factor-card:hover { transform: translateY(-10px); box-shadow: 0 25px 50px rgba(15, 92, 110, 0.08); border-color: rgba(15, 92, 110, 0.3); }
    .factor-card::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: var(--primary); transform: scaleX(0); transform-origin: left; transition: transform 0.4s ease; }
    .factor-card:hover::before { transform: scaleX(1); }

    .icon-box { display: grid; place-items: center; width: 50px; height: 50px; border-radius: 14px; background: #dcecef; color: var(--primary); margin-bottom: 20px; transition: all 0.4s;}
    .factor-card:hover .icon-box { background: var(--primary); color: var(--white); transform: scale(1.1) rotate(5deg); }
    .factor-card h3 { margin: 0 0 10px; font-size: 18px; font-weight: 700; color: var(--primary); }
    .factor-card p { margin: 0 0 15px; color: var(--muted); font-size: 14px; line-height: 1.6; }
    
    .btn-detail { background: transparent; border: none; color: var(--primary); font-weight: 700; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 5px; padding: 0;}
    .factor-card:hover .btn-detail svg { transform: translateX(8px); }

    /* ===== CARA KERJA ===== */
    .steps { padding: 100px 0; background: var(--white); border-bottom: 1px solid var(--border);}
    .step-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 50px; }
    .step-card { padding: 40px 30px; border: 1px solid var(--border); border-radius: 24px; background: var(--bg-light); text-align: center; position: relative; z-index: 1; transition: 0.4s;}
    .step-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(15,92,110,0.08); border-color: var(--secondary); background: var(--white);}
    .step-num { display: grid; place-items: center; width: 60px; height: 60px; border-radius: 50%; background: var(--primary); color: white; font-size: 24px; font-weight: 800; margin: 0 auto 20px; box-shadow: 0 10px 20px rgba(15, 92, 110, 0.2); transition: 0.4s;}
    .step-card:hover .step-num { transform: scale(1.1) rotate(10deg); background: var(--secondary); color: var(--primary);}
    .step-card h3 { margin: 0 0 15px; font-size: 22px; font-weight: 800; color: var(--primary);}
    .step-card p { margin: 0; color: var(--muted); font-size: 15px; line-height: 1.6; }

    /* ===== FOTO / IMAGE SECTION ===== */
    .image-section { padding: 80px 0; background: var(--bg-light); border-top: 1px solid var(--border); }
    .image-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
    .image-content h2 { font-size: 34px; font-weight: 800; color: var(--primary); margin-bottom: 20px; line-height: 1.2;}
    .image-content p { color: var(--muted); font-size: 17px; line-height: 1.8; margin-bottom: 24px; }
    .image-wrapper img { width: 100%; border-radius: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); transition: transform 0.5s;}
    .image-wrapper:hover img { transform: scale(1.03); }
    .check-list { list-style: none; padding: 0; margin: 0; }
    .check-list li { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; font-size: 16px; font-weight: 600; color: var(--text); }
    .check-list li svg { width: 22px; color: var(--primary); background: #dcecef; border-radius: 50%; padding: 4px;}

    /* ===== STATISTIK DATASET ===== */
    .dataset-stats { padding: 80px 0; background: var(--primary); color: white; text-align: center; }
    .dataset-stats h2 { color: white; margin-bottom: 10px; font-size: 32px;}
    .dataset-stats .section-desc { color: #cfe5ea; }
    .dataset-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 50px; }
    .stat-item h3 { font-size: 56px; color: var(--secondary); margin: 0 0 5px; font-weight: 800; display: flex; justify-content: center; align-items: center;}
    .stat-item p { color: #cfe5ea; margin: 0; font-size: 16px; font-weight: 500; }

    /* ===== ARTIKEL / BLOG SECTION ===== */
    .blog-section { padding: 100px 0; background: var(--white); border-bottom: 1px solid var(--border);}
    .blog-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px;}
    .blog-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
    .blog-card { background: var(--bg-light); border-radius: 24px; overflow: hidden; border: 1px solid var(--border); transition: 0.3s; cursor: pointer;}
    .blog-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.06); border-color: var(--secondary);}
    .blog-img { width: 100%; height: 220px; object-fit: cover; transition: 0.5s; }
    .blog-card:hover .blog-img { transform: scale(1.05); }
    .blog-content { padding: 25px; position: relative; z-index: 1; background: var(--bg-light); }
    .blog-date { display: inline-block; padding: 6px 12px; background: #e1eeee; color: var(--primary); font-size: 12px; font-weight: 700; border-radius: 999px; margin-bottom: 15px;}
    .blog-content h4 { margin: 0 0 10px; font-size: 18px; font-weight: 800; color: var(--text); line-height: 1.4; transition: 0.2s;}
    .blog-card:hover .blog-content h4 { color: var(--primary); }
    .blog-content p { margin: 0 0 20px; font-size: 14px; color: var(--muted); line-height: 1.6;}
    .blog-link { font-weight: 700; color: var(--primary); font-size: 14px; display: flex; align-items: center; gap: 5px; }

    /* ===== TESTIMONI ===== */
    .testimonial { padding: 100px 0; background: var(--bg-light); }
    .testi-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 50px; }
    .testi-card { background: var(--white); padding: 35px 30px; border-radius: 24px; position: relative; border: 1px solid var(--border); transition: 0.3s; }
    .testi-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
    .testi-card::before { content: '""'; position: absolute; top: 20px; right: 20px; font-size: 60px; color: rgba(15, 92, 110, 0.05); font-family: serif; line-height: 1; }
    .testi-text { font-size: 15px; line-height: 1.7; font-style: italic; margin-bottom: 25px; color: var(--text); position: relative; z-index: 1;}
    .testi-user { display: flex; align-items: center; gap: 15px; }
    .testi-avatar { width: 50px; height: 50px; border-radius: 50%; background: var(--primary); display: grid; place-items: center; color: white; font-weight: 800; font-size: 18px; }
    .testi-info h4 { margin: 0 0 4px; font-size: 15px; font-weight: 800; color: var(--primary); }
    .testi-info p { margin: 0; font-size: 13px; color: var(--muted); }

    /* ===== FAQ AKORDION ===== */
    .faq { padding: 100px 0; background: var(--white); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);}
    .faq-container { max-width: 800px; margin: 0 auto; }
    details { background: var(--bg-light); border: 1px solid var(--border); border-radius: 16px; margin-bottom: 15px; overflow: hidden; transition: 0.3s; }
    details[open] { border-color: var(--secondary); box-shadow: 0 10px 20px rgba(143,222,211,0.1); background: var(--white);}
    summary { padding: 20px 25px; font-size: 16px; font-weight: 700; cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center; color: var(--primary); outline: none;}
    summary::-webkit-details-marker { display: none; }
    summary::after { content: '+'; font-size: 24px; transition: 0.3s; color: var(--secondary);}
    details[open] summary::after { content: '−'; transform: rotate(180deg); }
    .faq-content { padding: 0 25px 20px; color: var(--muted); line-height: 1.7; font-size: 15px; animation: slideDown 0.3s ease-out; }
    @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

    /* ===== CTA ===== */
    .cta { padding: 80px 0 120px; background: var(--bg-light); }
    .cta-box { display: flex; align-items: center; justify-content: space-between; gap: 24px; padding: 60px 70px; border-radius: 30px; background: linear-gradient(135deg, var(--primary) 0%, #083440 100%); color: var(--white); box-shadow: 0 20px 40px rgba(15, 92, 110, 0.2); position: relative; overflow: hidden;}
    .cta-box::after { content: ''; position: absolute; right: -50px; bottom: -50px; width: 250px; height: 250px; background: rgba(143,222,211,0.1); border-radius: 50%;}
    .cta-box h2 { margin: 0 0 12px; font-size: 40px; font-weight: 800; letter-spacing: -.7px; position: relative; z-index: 1;}
    .cta-box p { margin: 0; color: #cfe5ea; font-size: 18px; position: relative; z-index: 1;}

    /* ===== FOOTER ===== */
    footer { background: #061e25; color: #b7cbd0; padding: 70px 0 30px; font-size: 14px; }
    .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 50px; margin-bottom: 40px; padding-bottom: 40px; border-bottom: 1px solid rgba(255,255,255,0.1); }
    .footer-brand { font-size: 26px; font-weight: 800; color: white; margin-bottom: 15px; display: flex; align-items: center; gap: 8px;}
    .footer-links h4 { color: white; font-size: 16px; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 1px;}
    .footer-links ul { list-style: none; padding: 0; margin: 0; }
    .footer-links ul li { margin-bottom: 12px; }
    .footer-links ul li a { transition: 0.3s; }
    .footer-links ul li a:hover { color: var(--secondary); padding-left: 5px; }
    .copyright { text-align: center; }

    /* ===== MODAL GLOBAL STYLING ===== */
    .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); backdrop-filter: blur(5px); z-index: 2000; display: flex; justify-content: center; align-items: center; opacity: 0; visibility: hidden; transition: all 0.4s ease; }
    .modal-overlay.active { opacity: 1; visibility: visible; }
    .modal-content { background: var(--white); width: 90%; max-width: 500px; border-radius: 24px; padding: 40px; position: relative; transform: translateY(40px) scale(0.95); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); box-shadow: 0 25px 50px rgba(0,0,0,0.25); max-height: 90vh; overflow-y: auto;}
    .modal-overlay.active .modal-content { transform: translateY(0) scale(1); }
    .modal-close { position: absolute; top: 20px; right: 20px; background: #f3f6f5; border: none; width: 36px; height: 36px; border-radius: 50%; cursor: pointer; font-size: 18px; color: var(--text); display: grid; place-items: center; transition: 0.3s;}
    .modal-close:hover { background: #ff4757; color: white; transform: rotate(90deg);}

    /* Modal Info Content */
    #modalIcon { display: grid; place-items: center; width: 60px; height: 60px; border-radius: 16px; background: #dcecef; color: var(--primary); margin-bottom: 20px; }
    #modalTitle { margin: 0 0 10px; font-size: 26px; color: var(--primary); font-weight: 800; }
    #modalDesc { color: var(--muted); font-size: 15px; margin-bottom: 20px; font-weight: 500; border-bottom: 1px solid var(--border); padding-bottom: 15px;}
    #modalDetail { font-size: 15px; line-height: 1.7; color: var(--text); }
    #modalDetail p { margin: 0 0 14px; }
    #modalDetail ul { padding-left: 20px; margin: 0; }
    #modalDetail li { margin-bottom: 10px; }

    /* Modal Auth Content */
    .auth-tabs { display: flex; border-bottom: 2px solid var(--border); margin-bottom: 25px; }
    .auth-tab { flex: 1; text-align: center; padding: 15px 0; background: none; border: none; font-size: 18px; font-weight: 700; color: var(--muted); cursor: pointer; position: relative; transition: 0.3s; }
    .auth-tab.active { color: var(--primary); }
    .auth-tab::after { content: ''; position: absolute; bottom: -2px; left: 0; width: 100%; height: 3px; background: var(--primary); transform: scaleX(0); transition: 0.3s; }
    .auth-tab.active::after { transform: scaleX(1); }
    .auth-form { display: none; animation: fadeIn 0.4s ease; }
    .auth-form.active { display: block; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .input-group { margin-bottom: 16px; }
    .input-group label { display: block; margin-bottom: 8px; font-size: 14px; font-weight: 600; color: var(--text); }
    .input-group input { width: 100%; padding: 14px 16px; border-radius: 12px; border: 1px solid var(--border); font-size: 15px; font-family: inherit; box-sizing: border-box; background: #f9fbfb; transition: 0.3s;}
    .input-group input:focus { outline: none; border-color: var(--secondary); background: var(--white); box-shadow: 0 0 0 4px rgba(143,222,211,0.2); }
    .auth-alert { display: none; background: #fbecc4; color: #6b4a00; padding: 12px 16px; border-radius: 12px; margin-bottom: 20px; font-size: 14px; font-weight: 600; text-align: center; border-left: 4px solid #f2b83d; animation: fadeIn 0.3s ease;}
    
    /* Error styling (Laravel Validation) */
    .text-danger { color: #dc2626; font-size: 12px; margin-top: 4px; display: block; }

    /* ===== RESPONSIVE TWEAKS ===== */
    @media (max-width: 1024px) { .factor-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 960px) {
        .hero-grid, .image-grid, .footer-grid { grid-template-columns: 1fr; }
        .hero-image-wrap { margin-top: 40px; padding: 0 30px;}
        .result-card { bottom: -20px; left: 10px; width: 250px;}
        .benefit-grid, .factor-grid, .step-grid, .dataset-grid, .blog-grid, .testi-grid { grid-template-columns: repeat(2, 1fr); }
        .hero h1 { font-size: 42px; }
        .nav-links { display: none; }
        .blog-header { flex-direction: column; align-items: flex-start; gap: 15px;}
    }
    @media (max-width: 600px) {
        .hero { padding: 100px 0 60px; }
        .hero h1 { font-size: 34px; }
        .benefit-grid, .factor-grid, .step-grid, .dataset-grid, .blog-grid, .testi-grid { grid-template-columns: 1fr; }
        .cta-box { flex-direction: column; text-align: center; padding: 40px 30px; }
        .image-wrapper img { height: 300px; }
        .modal-content { padding: 30px 20px; }
        .cta-box h2 { font-size: 30px; }
    }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="container navbar-container">
            <div class="logo">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                MindStat
            </div>
            <div class="nav-links">
                <a href="#faktor">Faktor AI</a>
                <a href="#cara-kerja">Cara Kerja</a>
                <a href="#artikel">Artikel</a>
                
                <!-- Kondisi Laravel: Mengecek apakah user sudah login -->
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary" style="padding: 10px 24px;">Dashboard</a>
                @else
                    <button onclick="openAuthModal('login', false)" class="btn btn-primary" style="padding: 10px 24px;">Log In</button>
                @endauth
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="container hero-grid">
            <div class="animate slide-left">
                <span class="hero-badge">✨ Deteksi Cerdas Berbasis Dataset Nasional</span>
                <h1>Kenali tingkat stresmu lebih awal, sebelum <span>berdampak</span> pada kuliah.</h1>
                <p>
                    Sistem Machine Learning kami menganalisis kebiasaanmu dan membandingkannya dengan pola puluhan ribu mahasiswa se-Indonesia untuk memberikan prediksi akurat.
                </p>
                <div class="hero-actions">
                    <!-- Kondisi Laravel: Jika sudah login, langsung ke halaman Quiz -->
                    @auth
                        <a href="{{ url('/quiz') }}" class="btn btn-primary">
                            Mulai Quiz Sekarang
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-left:8px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    @else
                        <!-- Jika belum login, tampilkan modal login beserta notifikasi peringatan -->
                        <button onclick="openAuthModal('login', true)" class="btn btn-primary">
                            Mulai Quiz Gratis
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-left:8px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </button>
                    @endauth
                    
                    <a href="#cara-kerja" class="btn btn-outline">Pelajari Alurnya</a>
                </div>
            </div>

            <div class="hero-image-wrap animate slide-right delay-2">
                <img src="{{ asset('images/hero-student.jpg') }}" onerror="this.src='https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'" alt="Mahasiswa Belajar" class="hero-img">
                <div class="result-card">
                    <div class="result-head">
                        <span class="result-label">Simulasi Prediksi AI</span>
                        <span class="result-badge">Akurasi 92%</span>
                    </div>
                    <div class="factor-row">
                        <div class="factor-meta"><span>Beban Akademik</span><span>Tinggi</span></div>
                        <div class="factor-track"><b class="animate-bar" data-width="85" style="width: 0%"></b></div>
                    </div>
                    <div class="factor-row">
                        <div class="factor-meta"><span>Manajemen Waktu</span><span>Rendah</span></div>
                        <div class="factor-track"><b class="animate-bar" data-width="35" style="width: 0%; background: #f2b83d;"></b></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SEKSI BENEFIT / MENGAPA KAMI -->
    <section class="benefits">
        <div class="container benefit-grid">
            <div class="ben-item animate fade-up delay-1">
                <div class="ben-icon"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
                <div>
                    <h4>Analisis Komprehensif</h4>
                    <p>Membaca pola dari 12 variabel berbeda, bukan sekadar tes psikologi standar.</p>
                </div>
            </div>
            <div class="ben-item animate fade-up delay-2">
                <div class="ben-icon"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></div>
                <div>
                    <h4>100% Anonim & Aman</h4>
                    <p>Data hasil kuesioner Anda dienkripsi mutakhir dan tidak disebar ke publik.</p>
                </div>
            </div>
            <div class="ben-item animate fade-up delay-3">
                <div class="ben-icon"><svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
                <div>
                    <h4>Saran Berbasis AI</h4>
                    <p>Dapatkan insight *actionable* yang disesuaikan dengan kondisi mental Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAKTOR SECTION -->
    <section id="faktor" class="factors">
        <div class="container text-center">
            <h2 class="section-title animate fade-up">12 Indikator Analisis AI</h2>
            <p class="section-desc animate fade-up delay-1">Algoritma kami melacak pola dari dua belas variabel yang secara diam-diam dapat menghancurkan fokus belajar dan stabilitas emosional mahasiswa.</p>

            <div class="factor-grid text-left">
                <!-- CARD 1 -->
                <div class="factor-card animate fade-up delay-1" onclick="openInfoModal('Kualitas Tidur', 'Pola dan durasi istirahat malam Anda.', '<p>Tidur adalah waktu otak memulihkan diri, merapikan ingatan, dan menyeimbangkan emosi. Saat tidur terganggu, tubuh lebih mudah bereaksi berlebihan terhadap tekanan sekecil apa pun.</p><ul><li><b>Pemicu Umum:</b> Begadang mengerjakan tugas atau skripsi, jadwal kuliah pagi yang berganti-ganti, bermain HP sampai larut malam, kos yang berisik, dan konsumsi kopi di malam hari.</li><li><b>Dampak:</b> Tidur kurang dari 6 jam meningkatkan hormon kortisol, membuat sulit konsentrasi, sering ngeblank saat kuis, mudah marah, daya ingat menurun, dan daya tahan tubuh melemah.</li><li><b>Saran AI:</b> Tetapkan jam tidur dan jam bangun yang konsisten, termasuk di akhir pekan. Lakukan digital detox 1 jam sebelum tidur dan jauhkan HP dari kasur.</li><li><b>Tips Praktis:</b> Redupkan lampu kamar di malam hari, hindari kafein setelah pukul 15.00, dan jika terpaksa begadang, ganti dengan tidur siang singkat 15-20 menit.</li></ul>', '<path d=\'M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z\'/>')">
                    <div class="icon-box"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg></div>
                    <h3>Kualitas Tidur</h3>
                    <p>Dampak durasi dan fase siklus tidur terhadap performa otak.</p>
                    <button class="btn-detail">Lihat Selengkapnya <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px; margin-left:5px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button>
                </div>
                <!-- CARD 2 -->
                <div class="factor-card animate fade-up delay-2" onclick="openInfoModal('Beban Akademik', 'Tugas kuliah dan ekspektasi nilai.', '<p>Beban akademik adalah sumber stres yang paling sering dirasakan mahasiswa. Tekanan ini wajar, tetapi menjadi berbahaya ketika berlangsung terus-menerus tanpa jeda pemulihan.</p><ul><li><b>Pemicu Umum:</b> Tugas dan deadline yang menumpuk, ujian yang berdekatan, target IPK yang tinggi, skripsi yang tersendat, serta rasa takut mengulang mata kuliah.</li><li><b>Dampak:</b> Rasa cemas yang terus ada, sulit menikmati waktu luang, prokrastinasi karena kewalahan, mudah lelah, dan perasaan tidak pernah cukup baik.</li><li><b>Saran AI:</b> Pecah tugas besar menjadi langkah kecil dan kerjakan dengan metode Pomodoro (25 menit fokus, 5 menit istirahat). Urutkan tugas berdasarkan deadline dan tingkat kepentingan.</li><li><b>Tips Praktis:</b> Jangan ragu berkonsultasi dengan dosen wali atau dosen pembimbing jika beban terasa terlalu berat, dan sisihkan waktu istirahat yang sungguh-sungguh setelah menyelesaikan tugas besar.</li></ul>', '<path d=\'M7.9 20A9 9 0 1 0 4 16.1L2 22Z\'/>')">
                    <div class="icon-box"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg></div>
                    <h3>Beban Akademik</h3>
                    <p>Tekanan dari deadline dan ekspektasi IPK tinggi.</p>
                    <button class="btn-detail">Lihat Selengkapnya <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px; margin-left:5px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button>
                </div>
                <!-- CARD 3 -->
                <div class="factor-card animate fade-up delay-3" onclick="openInfoModal('Karier & Finansial', 'Kecemasan biaya kuliah dan prospek.', '<p>Memikirkan masa depan itu penting, tetapi kekhawatiran berlebihan soal pekerjaan setelah lulus bisa membuat mahasiswa cemas sejak jauh hari, bahkan ketika masih di semester awal.</p><ul><li><b>Pemicu Umum:</b> Takut menganggur setelah lulus, persaingan lowongan kerja yang ketat, bingung memilih jalur karier, dan melihat teman seangkatan sudah lebih dulu mendapat pekerjaan atau magang.</li><li><b>Dampak:</b> Quarter life crisis, kehilangan motivasi kuliah, merasa salah jurusan, sulit mengambil keputusan, dan terus membandingkan diri dengan orang lain.</li><li><b>Saran AI:</b> Kumpulkan portofolio sedikit demi sedikit lewat kegiatan UKM, proyek kecil, kepanitiaan, atau magang. Tentukan satu atau dua target karier yang realistis, lalu pelajari keterampilan yang dibutuhkan.</li><li><b>Tips Praktis:</b> Ikuti seminar dan job fair kampus, bangun profil LinkedIn sejak dini, dan bicara dengan alumni untuk mendapat gambaran nyata dunia kerja.</li></ul>', '<rect width=\'20\' height=\'14\' x=\'2\' y=\'7\' rx=\'2\'/><path d=\'M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16\'/>')">
                    <div class="icon-box"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="7" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></div>
                    <h3>Karier & Finansial</h3>
                    <p>Kecemasan bayar UKT dan prospek kerja masa depan.</p>
                    <button class="btn-detail">Lihat Selengkapnya <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px; margin-left:5px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button>
                </div>
                <!-- CARD 4 -->
                <div class="factor-card animate fade-up delay-4" onclick="openInfoModal('Kesehatan Fisik', 'Gejala psikosomatis.', '<p>Pikiran dan tubuh saling terhubung. Stres yang tidak tersalurkan sering muncul sebagai keluhan fisik, yang dikenal sebagai gejala psikosomatis.</p><ul><li><b>Pemicu Umum:</b> Kurang bergerak karena terlalu lama duduk belajar, jarang berolahraga, tegang saat ujian atau presentasi, serta kelelahan akibat jadwal padat.</li><li><b>Dampak:</b> Sakit kepala, maag atau asam lambung naik, nyeri leher dan punggung, jantung berdebar, tubuh terasa lemas, dan lebih mudah jatuh sakit.</li><li><b>Saran AI:</b> Lakukan olahraga ringan minimal 15 menit per hari seperti jalan kaki, peregangan, atau jogging santai. Gerakan tubuh membantu menurunkan ketegangan dan memperbaiki suasana hati.</li><li><b>Tips Praktis:</b> Berdiri dan peregangan setiap satu jam saat belajar, latih napas dalam 4 detik tarik dan 6 detik buang saat tegang, dan periksakan diri ke layanan kesehatan kampus bila keluhan berlangsung lama.</li></ul>', '<path d=\'M22 12h-4l-3 9L9 3l-3 9H2\'/>')">
                    <div class="icon-box"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg></div>
                    <h3>Kesehatan Fisik</h3>
                    <p>Kelelahan ekstrem, pusing, hingga gejala asam lambung.</p>
                    <button class="btn-detail">Lihat Selengkapnya <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px; margin-left:5px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button>
                </div>
                <!-- CARD 5 -->
                <div class="factor-card animate fade-up delay-1" onclick="openInfoModal('Lingkungan Kos', 'Rasa aman dan polusi suara.', '<p>Tempat tinggal seharusnya menjadi tempat beristirahat. Jika lingkungan kos atau rumah terasa tidak nyaman, tubuh sulit benar-benar rileks setelah seharian beraktivitas.</p><ul><li><b>Pemicu Umum:</b> Suasana kos yang bising, konflik dengan teman sekamar atau tetangga, kamar sempit dan pengap, fasilitas kurang memadai, serta rasa tidak aman di lingkungan sekitar.</li><li><b>Dampak:</b> Sulit tidur dan berkonsentrasi, rasa tidak betah, mahasiswa rantau lebih rentan homesickness, dan semakin malas belajar di rumah.</li><li><b>Saran AI:</b> Ciptakan satu sudut belajar yang privat dan rapi di kamar. Atur aturan bersama dengan teman sekamar soal jam tenang, kebersihan, dan penggunaan barang bersama.</li><li><b>Tips Praktis:</b> Gunakan earplug atau headphone peredam bising, buat ruangan lebih nyaman dengan lampu hangat dan tanaman kecil, serta jadwalkan video call rutin dengan keluarga untuk mengobati rindu.</li></ul>', '<path d=\'M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z\'/>')">
                    <div class="icon-box"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg></div>
                    <h3>Lingkungan Tinggal</h3>
                    <p>Suasana bising kos, konflik teman sekamar, dan rasa aman.</p>
                    <button class="btn-detail">Lihat Selengkapnya <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px; margin-left:5px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button>
                </div>
                <!-- CARD 6 -->
                <div class="factor-card animate fade-up delay-2" onclick="openInfoModal('Dukungan Sosial', 'Hubungan pertemanan & toxic circle.', '<p>Hubungan dengan orang di sekitar bisa menjadi penguat terbesar, atau justru sumber stres yang diam-diam menguras energi. Kualitas pertemanan jauh lebih penting daripada jumlahnya.</p><ul><li><b>Pemicu Umum:</b> Peer pressure soal gaya hidup, lingkaran pertemanan yang toxic, merasa kesepian atau tidak diterima, konflik dengan pacar, sahabat, atau keluarga, dan tidak punya tempat bercerita.</li><li><b>Dampak:</b> Merasa kesepian meski dikelilingi banyak orang, sulit percaya pada orang lain, mudah tersinggung, terpaksa mengikuti hal yang tidak diinginkan, dan menarik diri dari lingkungan.</li><li><b>Saran AI:</b> Pertahankan 2-3 orang yang benar-benar membuat Anda nyaman bercerita, dan jangan takut membatasi diri dari lingkaran yang sering merendahkan atau memanfaatkan Anda.</li><li><b>Tips Praktis:</b> Bergabunglah dengan UKM atau komunitas sesuai minat untuk bertemu orang baru, belajar mengatakan tidak dengan sopan, dan manfaatkan layanan konseling kampus bila hubungan terasa terlalu berat.</li></ul>', '<path d=\'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2\'/><circle cx=\'9\' cy=\'7\' r=\'4\'/><path d=\'M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75\'/>')">
                    <div class="icon-box"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                    <h3>Dukungan Sosial</h3>
                    <p>Pengaruh *toxic relationship*, pertemanan, dan keluarga.</p>
                    <button class="btn-detail">Lihat Selengkapnya <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px; margin-left:5px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button>
                </div>
                <!-- CARD 7 -->
                <div class="factor-card animate fade-up delay-3" onclick="openInfoModal('Manajemen Waktu', 'Kesulitan membagi fokus.', '<p>Banyak stres mahasiswa sebenarnya bukan karena tugasnya terlalu sulit, melainkan karena waktu yang tidak terkelola dengan baik sehingga semua terasa mendesak sekaligus.</p><ul><li><b>Pemicu Umum:</b> Kebiasaan menunda pekerjaan sampai H-1, jadwal kuliah bentrok dengan organisasi atau kerja paruh waktu, tidak punya prioritas jelas, dan terlalu sering mengiyakan semua ajakan.</li><li><b>Dampak:</b> Panik menjelang deadline, kualitas tugas menurun, begadang berulang, rasa bersalah karena belum mengerjakan sesuatu, dan waktu istirahat habis.</li><li><b>Saran AI:</b> Catat semua jadwal dengan teknik time blocking di kalender, dan tentukan 3 prioritas utama setiap hari. Kerjakan yang paling penting di jam saat Anda paling fokus.</li><li><b>Tips Praktis:</b> Pasang target selesai 1-2 hari sebelum deadline sebagai cadangan, pakai aplikasi pengingat tugas, dan sisihkan waktu kosong di jadwal agar tidak terlalu padat.</li></ul>', '<circle cx=\'12\' cy=\'12\' r=\'10\'/><polyline points=\'12 6 12 12 16 14\'/>')">
                    <div class="icon-box"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                    <h3>Manajemen Waktu</h3>
                    <p>Kesulitan membagi waktu antara jadwal kuliah, organisasi, & istirahat.</p>
                    <button class="btn-detail">Lihat Selengkapnya <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px; margin-left:5px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button>
                </div>
                <!-- CARD 8 -->
                <div class="factor-card animate fade-up delay-4" onclick="openInfoModal('Beban Digital', 'Kecanduan layar dan FOMO.', '<p>Gawai membantu belajar dan bersosialisasi, tetapi penggunaan berlebihan membuat otak terus terstimulasi dan sulit benar-benar beristirahat.</p><ul><li><b>Pemicu Umum:</b> Doomscrolling media sosial berjam-jam, FOMO karena melihat kehidupan orang lain, notifikasi tanpa henti, bermain game atau menonton video hingga larut, dan membandingkan diri dengan unggahan orang lain.</li><li><b>Dampak:</b> Fokus belajar mudah buyar, tidur terganggu, merasa hidup sendiri tertinggal, mata lelah, dan suasana hati naik turun akibat dorongan dopamin dari layar.</li><li><b>Saran AI:</b> Gunakan fitur pembatas waktu aplikasi (App Timer) di HP dan tentukan jam bebas layar, misalnya saat belajar dan 1 jam sebelum tidur.</li><li><b>Tips Praktis:</b> Matikan notifikasi yang tidak penting, ubah tampilan layar menjadi hitam putih di malam hari, unfollow akun yang membuat Anda merasa minder, dan ganti waktu scrolling dengan aktivitas nyata seperti olahraga atau bertemu teman.</li></ul>', '<rect x=\'5\' y=\'2\' width=\'14\' height=\'20\' rx=\'2\' ry=\'2\'/><line x1=\'12\' y1=\'18\' x2=\'12.01\' y2=\'18\'/>')">
                    <div class="icon-box"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg></div>
                    <h3>Dampak Digital</h3>
                    <p>Tekanan ekspektasi media sosial (FOMO) & tingginya *screen-time*.</p>
                    <button class="btn-detail">Lihat Selengkapnya <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px; margin-left:5px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button>
                </div>

                <!-- ===== CARD BARU 9: BEBAN KEUANGAN ===== -->
                <div class="factor-card animate fade-up delay-1" onclick="openInfoModal('Beban Keuangan', 'Kondisi uang saku, biaya hidup, dan cicilan harian.', '<p>Uang yang selalu pas-pasan membuat otak terus berada dalam mode waspada. Mahasiswa yang cemas soal uang cenderung sulit fokus di kelas dan mudah lelah secara mental.</p><ul><li><b>Pemicu Umum:</b> Uang saku habis sebelum akhir bulan, biaya kos dan makan yang naik, tagihan UKT, serta pinjaman online atau paylater.</li><li><b>Dampak:</b> Sulit tidur, mudah cemas, pola makan berantakan, dan menarik diri dari pergaulan karena malu soal kondisi keuangan.</li><li><b>Saran AI:</b> Catat pemasukan dan pengeluaran setiap hari, pisahkan dana kebutuhan dan keinginan, serta cari tahu peluang beasiswa atau keringanan UKT di kampus.</li><li><b>Tips Praktis:</b> Hindari paylater untuk gaya hidup, dan pertimbangkan kerja paruh waktu atau freelance yang tidak mengganggu jadwal kuliah.</li></ul>', '<path d=\'M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1\'/><path d=\'M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4\'/>')">
                    <div class="icon-box"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></svg></div>
                    <h3>Beban Keuangan</h3>
                    <p>Uang saku pas-pasan, biaya hidup naik, dan jeratan paylater.</p>
                    <button class="btn-detail">Lihat Selengkapnya <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px; margin-left:5px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button>
                </div>

                <!-- ===== CARD BARU 10: EKSPEKTASI KELUARGA ===== -->
                <div class="factor-card animate fade-up delay-2" onclick="openInfoModal('Ekspektasi Keluarga', 'Harapan orang tua terhadap nilai, jurusan, dan masa depan.', '<p>Dukungan keluarga adalah kekuatan, tetapi harapan yang terlalu besar bisa berubah menjadi beban yang terasa sepanjang kuliah.</p><ul><li><b>Pemicu Umum:</b> Tuntutan harus lulus cepat dengan IPK tinggi, jurusan yang dipilih orang tua, dan perasaan harus membalas pengorbanan keluarga.</li><li><b>Dampak:</b> Takut mengecewakan, rasa bersalah berlebihan, sulit jujur soal kesulitan kuliah, dan kecemasan setiap kali menerima kabar dari rumah.</li><li><b>Saran AI:</b> Ajak orang tua berbicara dengan tenang tentang kondisi dan target realistis Anda, dan sampaikan progres kecil agar mereka paham prosesnya.</li><li><b>Tips Praktis:</b> Libatkan dosen wali atau konselor kampus jika sulit menjelaskan sendiri kepada keluarga.</li></ul>', '<path d=\'M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z\'/><polyline points=\'9 22 9 12 15 12 15 22\'/>')">
                    <div class="icon-box"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div>
                    <h3>Ekspektasi Keluarga</h3>
                    <p>Tuntutan orang tua soal nilai, jurusan, dan cepat lulus.</p>
                    <button class="btn-detail">Lihat Selengkapnya <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px; margin-left:5px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button>
                </div>

                <!-- ===== CARD BARU 11: POLA MAKAN & GAYA HIDUP ===== -->
                <div class="factor-card animate fade-up delay-3" onclick="openInfoModal('Pola Makan & Gaya Hidup', 'Kebiasaan makan, kafein, dan rutinitas harian.', '<p>Apa yang masuk ke tubuh memengaruhi suasana hati dan kemampuan berpikir. Pola makan yang tidak teratur membuat tubuh lebih rentan terhadap stres.</p><ul><li><b>Pemicu Umum:</b> Sering melewatkan sarapan, bergantung pada mi instan, terlalu banyak kopi atau minuman berenergi, dan jam makan yang acak saat begadang.</li><li><b>Dampak:</b> Energi naik turun, sulit konsentrasi, mudah marah, serta gangguan lambung yang memperburuk kecemasan.</li><li><b>Saran AI:</b> Usahakan sarapan sederhana, perbanyak air putih, batasi kafein setelah sore hari, dan siapkan camilan sehat seperti buah atau kacang.</li><li><b>Tips Praktis:</b> Masak sederhana atau patungan bersama teman kos agar makan lebih hemat dan bergizi.</li></ul>', '<path d=\'M10 2v2M14 2v2M6 2v2\'/><path d=\'M16 8h1a4 4 0 1 1 0 8h-1\'/><path d=\'M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z\'/>')">
                    <div class="icon-box"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 2v2M14 2v2M6 2v2"/><path d="M16 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"/></svg></div>
                    <h3>Pola Makan & Gaya Hidup</h3>
                    <p>Sarapan terlewat, kafein berlebih, dan jam makan tidak teratur.</p>
                    <button class="btn-detail">Lihat Selengkapnya <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px; margin-left:5px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button>
                </div>

                <!-- ===== CARD BARU 12: KEPERCAYAAN DIRI ===== -->
                <div class="factor-card animate fade-up delay-4" onclick="openInfoModal('Kepercayaan Diri', 'Cara Anda menilai diri sendiri dan pikiran negatif.', '<p>Pikiran yang terus menyalahkan diri sendiri adalah sumber stres yang tidak terlihat. Semakin sering muncul, semakin berat rasanya menjalani kuliah.</p><ul><li><b>Pemicu Umum:</b> Membandingkan diri dengan teman yang tampak lebih sukses, merasa tidak pantas berada di kampus (imposter syndrome), dan takut gagal atau dinilai.</li><li><b>Dampak:</b> Ragu bertanya atau tampil di kelas, perfeksionisme yang melelahkan, menunda tugas karena takut hasilnya jelek, dan mudah merasa tidak berharga.</li><li><b>Saran AI:</b> Tuliskan tiga hal kecil yang berhasil Anda lakukan setiap hari, dan ganti kalimat \'saya bodoh\' menjadi \'saya sedang belajar\'.</li><li><b>Tips Praktis:</b> Kurangi membandingkan diri di media sosial, dan ceritakan perasaan Anda kepada orang yang dipercaya atau konselor kampus.</li></ul>', '<circle cx=\'12\' cy=\'12\' r=\'10\'/><path d=\'M8 15s1.5 2 4 2 4-2 4-2\'/><line x1=\'9\' y1=\'9\' x2=\'9.01\' y2=\'9\'/><line x1=\'15\' y1=\'9\' x2=\'15.01\' y2=\'9\'/>')">
                    <div class="icon-box"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M8 15s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg></div>
                    <h3>Kepercayaan Diri</h3>
                    <p>Pikiran negatif, perfeksionisme, dan imposter syndrome.</p>
                    <button class="btn-detail">Lihat Selengkapnya <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px; margin-left:5px;"><path d="M5 12h14M12 5l7 7-7 7"/></svg></button>
                </div>
            </div>
        </div>
    </section>

    <!-- CARA KERJA -->
    <section id="cara-kerja" class="steps">
        <div class="container text-center">
            <h2 class="section-title animate fade-up">3 Langkah Mudah Menganalisis</h2>
            <p class="section-desc animate fade-up delay-1">Hanya butuh 3 menit. Cepat, tepat, dan privasi Anda terjamin penuh.</p>

            <div class="step-grid text-left">
                <div class="step-card animate fade-up delay-1">
                    <div class="step-num">1</div>
                    <h3>Isi Kuesioner</h3>
                    <p>Luangkan waktu menjawab 10-15 pertanyaan pilihan ganda terkait aktivitas dan perasaan Anda minggu ini.</p>
                </div>
                <div class="step-card animate fade-up delay-2">
                    <div class="step-num">2</div>
                    <h3>AI Memproses Data</h3>
                    <p>Model Machine Learning akan mengekstraksi jawaban Anda dan memetakan pola pemicu stres utamanya.</p>
                </div>
                <div class="step-card animate fade-up delay-3">
                    <div class="step-num">3</div>
                    <h3>Dapatkan Insight</h3>
                    <p>Terima hasil prediksinya dan terapkan rekomendasi gaya hidup yang disarankan oleh sistem kami.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOTO / IMAGE SECTION -->
    <section class="image-section">
        <div class="container image-grid">
            <div class="image-wrapper animate slide-left">
                <img src="{{ asset('images/stress-student.jpg') }}" onerror="this.src='https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'" alt="Mahasiswa Pusing Belajar">
            </div>
            <div class="image-content animate slide-right delay-2">
                <h2>Jangan Tunggu Sampai "Burnout" Memaksa Anda Berhenti.</h2>
                <p>Banyak mahasiswa mengabaikan gejala stres kecil hingga akhirnya berdampak buruk pada IPK, kesehatan fisik, bahkan memicu depresi parah. Mengambil langkah preventif sekarang adalah kunci kesejahteraan mental.</p>
                
                <ul class="check-list">
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg> Cegah penundaan penyusunan skripsi</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg> Amankan fokus belajar di dalam kelas</li>
                    <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg> Jaga kestabilan sistem imun tubuh Anda</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- STATISTIK DATASET -->
    <section id="dataset" class="dataset-stats">
        <div class="container">
            <h2 class="animate fade-up">Didukung Dataset Skala Nasional</h2>
            <p class="section-desc animate fade-up delay-1" style="color:#cfe5ea;">Mesin kami terus dilatih dari pengalaman ribuan mahasiswa dari berbagai jurusan di Indonesia.</p>
            <div class="dataset-grid">
                <div class="stat-item animate zoom-in delay-1">
                    <h3><span class="counter" data-target="34">0</span>+</h3>
                    <p>Provinsi Terwakili</p>
                </div>
                <div class="stat-item animate zoom-in delay-2">
                    <h3><span class="counter" data-target="15230">0</span></h3>
                    <p>Data Kuesioner Latih</p>
                </div>
                <div class="stat-item animate zoom-in delay-3">
                    <h3><span class="counter" data-target="92">0</span>%</h3>
                    <p>Tingkat Akurasi AI</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ARTIKEL / BLOG -->
    <section id="artikel" class="blog-section">
        <div class="container">
            <div class="blog-header animate fade-up">
                <div>
                    <h2 class="section-title">Insight Kesehatan Mental</h2>
                    <p class="section-desc" style="margin: 0;">Baca tips terbaru seputar dunia perkuliahan dan *mental health*.</p>
                </div>
                <button class="btn btn-outline">Lihat Semua Artikel</button>
            </div>

            <div class="blog-grid">
                <div class="blog-card animate fade-up delay-1">
                    <img src="{{ asset('images/blog1.jpg') }}" onerror="this.src='https://images.unsplash.com/photo-1434030216411-0b793f4b4173?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'" alt="Belajar" class="blog-img">
                    <div class="blog-content">
                        <span class="blog-date">12 Okt 2026</span>
                        <h4>Menaklukkan Skripsi Tanpa Mengorbankan Jam Tidur Anda</h4>
                        <p>Tips menyusun jadwal bimbingan dan riset agar terhindar dari siklus begadang yang merusak fisik...</p>
                        <span class="blog-link">Baca Selengkapnya &rarr;</span>
                    </div>
                </div>
                <div class="blog-card animate fade-up delay-2">
                    <img src="{{ asset('images/blog2.jpg') }}" onerror="this.src='https://images.unsplash.com/photo-1517842645767-c639042777db?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'" alt="Catatan" class="blog-img">
                    <div class="blog-content">
                        <span class="blog-date">05 Okt 2026</span>
                        <h4>Pentingnya Time Blocking Bagi Mahasiswa Aktif Organisasi</h4>
                        <p>Bagaimana cara membagi fokus antara rapat BEM dan tugas kuliah tanpa terkena *Burnout* dini...</p>
                        <span class="blog-link">Baca Selengkapnya &rarr;</span>
                    </div>
                </div>
                <div class="blog-card animate fade-up delay-3">
                    <img src="{{ asset('images/blog3.jpg') }}" onerror="this.src='https://images.unsplash.com/photo-1521737604893-d14cc237f11d?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'" alt="Diskusi" class="blog-img">
                    <div class="blog-content">
                        <span class="blog-date">28 Sep 2026</span>
                        <h4>Toxic Circle: Kapan Harus Berkata Tidak Pada Teman Kampus?</h4>
                        <p>Mengenali ciri-ciri lingkungan pertemanan yang dapat menyedot energi mental Anda secara diam-diam...</p>
                        <span class="blog-link">Baca Selengkapnya &rarr;</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONI -->
    <section id="testimoni" class="testimonial">
        <div class="container">
            <div class="text-center animate fade-up">
                <h2 class="section-title">Apa Kata Mereka?</h2>
                <p class="section-desc">Mahasiswa yang telah mendeteksi pola stres mereka lebih awal.</p>
            </div>
            
            <div class="testi-grid">
                <div class="testi-card animate fade-up delay-1">
                    <p class="testi-text">"Gara-gara sistem ini, aku baru sadar kurang tidur itu pemicu utama aku sering ngeblank pas kuis. Sekarang jadwal tidurku lebih tertata."</p>
                    <div class="testi-user">
                        <div class="testi-avatar">R</div>
                        <div class="testi-info">
                            <h4>Rizky Maulana</h4>
                            <p>Mahasiswa Teknik Informatika</p>
                        </div>
                    </div>
                </div>
                <div class="testi-card animate fade-up delay-2">
                    <p class="testi-text">"Dulu skeptis, tapi AI-nya akurat banget nebak bebanku pas lagi nyusun skripsi. Validasi perasaanku banget!"</p>
                    <div class="testi-user">
                        <div class="testi-avatar" style="background: var(--accent);">N</div>
                        <div class="testi-info">
                            <h4>Nanda S.</h4>
                            <p>Mahasiswa Ilmu Komunikasi</p>
                        </div>
                    </div>
                </div>
                <div class="testi-card animate fade-up delay-3">
                    <p class="testi-text">"Suka banget sama UI/UX nya! Laporannya bikin aku bisa ngobrol lebih enak pas ke layanan konseling kampus."</p>
                    <div class="testi-user">
                        <div class="testi-avatar" style="background: #299cb4;">D</div>
                        <div class="testi-info">
                            <h4>Dinda Putri</h4>
                            <p>Mahasiswa Sistem Informasi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta">
        <div class="container animate zoom-in">
            <div class="cta-box">
                <div>
                    <h2>Mulai peduli pada kewarasanmu hari ini.</h2>
                    <p>Buat akun gratismu sekarang dan pantau historis kesehatan mentalmu secara rutin.</p>
                </div>
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-white" style="font-size: 18px; padding: 16px 36px; white-space: nowrap;">Ke Dashboard Saya</a>
                @else
                    <button onclick="openAuthModal('register', false)" class="btn btn-white" style="font-size: 18px; padding: 16px 36px; white-space: nowrap;">
                        Daftar Akun Sekarang
                    </button>
                @endauth
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="footer-brand">
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                        MindStat AI
                    </div>
                    <p style="max-width: 300px; line-height: 1.6; color: #859ba2;">Platform prediksi dini tingkat stres mahasiswa menggunakan teknologi Machine Learning mutakhir untuk menciptakan lingkungan akademik yang lebih sehat.</p>
                </div>
                <div class="footer-links">
                    <h4>Pintasan Halaman</h4>
                    <ul>
                        <li><a href="#faktor">Dua Belas Faktor AI</a></li>
                        <li><a href="#cara-kerja">Panduan Pengguna</a></li>
                        <li><a href="#artikel">Insight Blog</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>Kebijakan & Legal</h4>
                    <ul>
                        <li><a href="#">Keamanan Privasi</a></li>
                        <li><a href="#">Syarat Penggunaan</a></li>
                        <li><a href="#">Kontak Tim IT</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                &copy; {{ date('Y') }} MindStat - Artificial Intelligence for Student Welfare. All Rights Reserved.
            </div>
        </div>
    </footer>

    <!-- ============================================== -->
    <!-- MODAL INFO FAKTOR -->
    <!-- ============================================== -->
    <div class="modal-overlay" id="infoModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeInfoModal()">&times;</button>
            <div id="modalIcon"></div>
            <h3 id="modalTitle">Judul</h3>
            <p id="modalDesc">Deskripsi singkat...</p>
            <div id="modalDetail">Detail...</div>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- MODAL LOGIN & DAFTAR (TERINTEGRASI LARAVEL) -->
    <!-- ============================================== -->
    <div class="modal-overlay" id="authModal">
        <div class="modal-content" style="max-width: 450px;">
            <button class="modal-close" onclick="closeAuthModal()">&times;</button>
            
            <div id="authAlert" class="auth-alert">
                ⚠️ Silakan masuk/daftar terlebih dahulu untuk memulai tes prediksi.
            </div>

            <div class="auth-tabs">
                <button class="auth-tab active" id="tab-login" onclick="switchAuthTab('login')">Masuk</button>
                <button class="auth-tab" id="tab-register" onclick="switchAuthTab('register')">Daftar Akun</button>
            </div>
            
            <!-- FORM LOGIN (Gunakan route default laravel 'login') -->
            <form id="form-login" class="auth-form active" action="{{ route('login') }}" method="POST">
                @csrf <!-- Token Wajib Laravel -->
                
                <div class="input-group">
                    <label>Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email aktif" required autofocus>
                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="input-group">
                    <label>Kata Sandi</label>
                    <input type="password" name="password" placeholder="Masukkan password Anda" required>
                    @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <div style="text-align: right; margin-bottom: 20px;">
                    <!-- Contoh Route Reset Password bawaan Breeze/Jetstream -->
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" style="font-size: 13px; color: var(--primary); font-weight: 600;">Lupa Sandi?</a>
                    @endif
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk ke Dashboard</button>
            </form>

            <!-- FORM REGISTER (Gunakan route default laravel 'register') -->
            <form id="form-register" class="auth-form" action="{{ route('register') }}" method="POST">
                @csrf <!-- Token Wajib Laravel -->
                
                <div class="input-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Sesuai Identitas Mahasiswa" required>
                    @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="input-group">
                    <label>Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Gunakan email aktif" required>
                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="input-group">
                    <label>Buat Kata Sandi</label>
                    <input type="password" name="password" placeholder="Minimal 8 karakter" required>
                    @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <!-- Laravel Wajibkan Input "password_confirmation" untuk Daftar -->
                <div class="input-group">
                    <label>Ulangi Kata Sandi</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi password di atas" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Daftar Sekarang</button>
            </form>

        </div>
    </div>


    <!-- ============================================== -->
    <!-- SCRIPT (ANIMASI, MODAL & COUNTER) -->
    <!-- ============================================== -->
    <script>
        /* 1. KONTROL MODAL INFO (FAKTOR) */
        function openInfoModal(title, desc, detail, svgPath) {
            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalDesc').innerText = desc;
            document.getElementById('modalDetail').innerHTML = detail;
            document.getElementById('modalIcon').innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">${svgPath}</svg>`;
            document.getElementById('infoModal').classList.add('active');
            document.body.style.overflow = 'hidden'; 
        }

        function closeInfoModal() {
            document.getElementById('infoModal').classList.remove('active');
            document.body.style.overflow = 'auto'; 
        }

        /* 2. KONTROL MODAL OTENTIKASI */
        function openAuthModal(type, showAlert) {
            document.getElementById('authAlert').style.display = showAlert ? 'block' : 'none';
            switchAuthTab(type);
            document.getElementById('authModal').classList.add('active');
            document.body.style.overflow = 'hidden'; 
        }

        function closeAuthModal() {
            document.getElementById('authModal').classList.remove('active');
            document.body.style.overflow = 'auto';
            setTimeout(() => { document.getElementById('authAlert').style.display = 'none'; }, 300);
        }

        function switchAuthTab(type) {
            document.getElementById('tab-login').classList.remove('active');
            document.getElementById('tab-register').classList.remove('active');
            document.getElementById('form-login').classList.remove('active');
            document.getElementById('form-register').classList.remove('active');

            document.getElementById('tab-' + type).classList.add('active');
            document.getElementById('form-' + type).classList.add('active');
        }

        window.onclick = function(event) {
            if (event.target == document.getElementById('infoModal')) closeInfoModal();
            if (event.target == document.getElementById('authModal')) closeAuthModal();
        }

        /* 3. JIKA ADA ERROR VALIDASI LARAVEL, BUKA OTOMATIS MODALNYA */
        @if($errors->any())
            document.addEventListener('DOMContentLoaded', function() {
                openAuthModal('login', false);
            });
        @endif

        /* 4. ANIMASI SCROLL REVEAL & BAR PERSENTASE */
        document.addEventListener("DOMContentLoaded", function() {
            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('show');
                        
                        const bars = entry.target.querySelectorAll('.animate-bar');
                        bars.forEach(bar => {
                            bar.style.width = bar.getAttribute('data-width') + '%';
                        });

                        if(entry.target.classList.contains('dataset-stats') && !entry.target.classList.contains('counted')) {
                            runCounters();
                            entry.target.classList.add('counted');
                        }

                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.15 });

            document.querySelectorAll('.animate').forEach((el) => observer.observe(el));
            document.querySelectorAll('.dataset-stats').forEach((el) => observer.observe(el));
        });

        /* 5. FUNGSI HITUNGAN ANGKA OTOMATIS */
        function runCounters() {
            const counters = document.querySelectorAll('.counter');
            const speed = 50; 

            counters.forEach(counter => {
                const updateCount = () => {
                    const target = +counter.getAttribute('data-target');
                    const count = +counter.innerText;
                    const inc = target / speed;

                    if (count < target) {
                        counter.innerText = Math.ceil(count + inc);
                        setTimeout(updateCount, 30);
                    } else {
                        if(target > 1000) {
                            counter.innerText = "15.000+"; 
                        } else {
                            counter.innerText = target;
                        }
                    }
                };
                updateCount();
            });
        }
    </script>
</body>
</html>