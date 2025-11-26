<?php
// SEO Helper Functions and Meta Tags Management
require_once __DIR__ . '/config.php';

/**
 * Generate SEO meta tags
 */
function generate_seo_meta($page_data = []) {
    $defaults = [
        'title' => SITE_NAME . ' - Advanced AI Medical Platform',
        'description' => 'Doccure: AI-powered medical platform with X-Ray analysis, thermal imaging, facial recognition, AI shopping, and automated healthcare services.',
        'keywords' => 'AI medical imaging, X-Ray analysis, thermal imaging, facial recognition login, AI doctor, AI prescription, telemedicine, online pharmacy, health AI',
        'author' => 'Doccure',
        'robots' => 'index, follow',
        'canonical' => APP_URL . $_SERVER['REQUEST_URI'],
        'og_type' => 'website',
        'og_image' => asset('assets/img/og-image.jpg'),
        'twitter_card' => 'summary_large_image'
    ];
    
    $seo = array_merge($defaults, $page_data);
    
    // Output meta tags
    ?>
    <!-- Primary Meta Tags -->
    <title><?= esc($seo['title']) ?></title>
    <meta name="title" content="<?= esc($seo['title']) ?>">
    <meta name="description" content="<?= esc($seo['description']) ?>">
    <meta name="keywords" content="<?= esc($seo['keywords']) ?>">
    <meta name="author" content="<?= esc($seo['author']) ?>">
    <meta name="robots" content="<?= esc($seo['robots']) ?>">
    <link rel="canonical" href="<?= esc($seo['canonical']) ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="<?= esc($seo['og_type']) ?>">
    <meta property="og:url" content="<?= esc($seo['canonical']) ?>">
    <meta property="og:title" content="<?= esc($seo['title']) ?>">
    <meta property="og:description" content="<?= esc($seo['description']) ?>">
    <meta property="og:image" content="<?= esc($seo['og_image']) ?>">
    <meta property="og:site_name" content="<?= SITE_NAME ?>">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="<?= esc($seo['twitter_card']) ?>">
    <meta property="twitter:url" content="<?= esc($seo['canonical']) ?>">
    <meta property="twitter:title" content="<?= esc($seo['title']) ?>">
    <meta property="twitter:description" content="<?= esc($seo['description']) ?>">
    <meta property="twitter:image" content="<?= esc($seo['og_image']) ?>">
    
    <!-- Additional SEO -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="theme-color" content="#667eea">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    
    <!-- Schema.org Markup -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "MedicalOrganization",
        "name": "<?= SITE_NAME ?>",
        "description": "<?= esc($seo['description']) ?>",
        "url": "<?= APP_URL ?>",
        "logo": "<?= asset('assets/img/logo.png') ?>",
        "image": "<?= esc($seo['og_image']) ?>",
        "telephone": "+1-315-369-5943",
        "address": {
            "@type": "PostalAddress",
            "addressCountry": "US"
        },
        "sameAs": [
            "https://facebook.com/doccure",
            "https://twitter.com/doccure",
            "https://linkedin.com/company/doccure"
        ]
    }
    </script>
    <?php
}

/**
 * Generate breadcrumb schema
 */
function generate_breadcrumb_schema($items) {
    ?>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "BreadcrumbList",
        "itemListElement": [
            <?php foreach ($items as $index => $item): ?>
            {
                "@type": "ListItem",
                "position": <?= $index + 1 ?>,
                "name": "<?= esc($item['name']) ?>",
                "item": "<?= esc($item['url']) ?>"
            }<?= $index < count($items) - 1 ? ',' : '' ?>
            <?php endforeach; ?>
        ]
    }
    </script>
    <?php
}

/**
 * Generate sitemap.xml
 */
function generate_sitemap() {
    header('Content-Type: application/xml; charset=utf-8');
    
    echo '<?xml version="1.0" encoding="UTF-8"?>';
    echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    
    // Homepage
    echo '<url>';
    echo '<loc>' . APP_URL . '/</loc>';
    echo '<lastmod>' . date('Y-m-d') . '</lastmod>';
    echo '<changefreq>daily</changefreq>';
    echo '<priority>1.0</priority>';
    echo '</url>';
    
    // Static pages
    $pages = [
        'login' => ['freq' => 'monthly', 'priority' => '0.8'],
        'register' => ['freq' => 'monthly', 'priority' => '0.8'],
        'ai-xray' => ['freq' => 'weekly', 'priority' => '0.9'],
        'ai-thermal' => ['freq' => 'weekly', 'priority' => '0.9'],
        'ai-facial-login' => ['freq' => 'weekly', 'priority' => '0.9'],
        'ai-shopping' => ['freq' => 'weekly', 'priority' => '0.9'],
        'ai-customer-service' => ['freq' => 'weekly', 'priority' => '0.9'],
        'ai-doctor' => ['freq' => 'weekly', 'priority' => '0.9'],
        'pregnancy' => ['freq' => 'weekly', 'priority' => '0.8'],
        'pharmacy' => ['freq' => 'daily', 'priority' => '0.9'],
        'developer/console' => ['freq' => 'monthly', 'priority' => '0.7']
    ];
    
    foreach ($pages as $page => $config) {
        echo '<url>';
        echo '<loc>' . APP_URL . '/' . $page . '</loc>';
        echo '<lastmod>' . date('Y-m-d') . '</lastmod>';
        echo '<changefreq>' . $config['freq'] . '</changefreq>';
        echo '<priority>' . $config['priority'] . '</priority>';
        echo '</url>';
    }
    
    // Dynamic CMS pages
    $sql = "SELECT slug, updated_at FROM cms_pages WHERE is_published = 1";
    $result = db_query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            echo '<url>';
            echo '<loc>' . APP_URL . '/page/' . $row['slug'] . '</loc>';
            echo '<lastmod>' . date('Y-m-d', strtotime($row['updated_at'])) . '</lastmod>';
            echo '<changefreq>weekly</changefreq>';
            echo '<priority>0.7</priority>';
            echo '</url>';
        }
    }
    
    echo '</urlset>';
}

/**
 * Generate robots.txt
 */
function generate_robots_txt() {
    header('Content-Type: text/plain; charset=utf-8');
    
    echo "User-agent: *\n";
    echo "Allow: /\n";
    echo "Disallow: /admin/\n";
    echo "Disallow: /api/\n";
    echo "Disallow: /cron/\n";
    echo "Disallow: /vendor/\n";
    echo "Disallow: /config/\n";
    echo "\n";
    echo "Sitemap: " . APP_URL . "/sitemap.xml\n";
}

/**
 * SEO-friendly URL generator
 */
function seo_url($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    $string = trim($string, '-');
    return $string;
}

/**
 * Get page-specific SEO data
 */
function get_page_seo($page_name) {
    $seo_data = [
        'home' => [
            'title' => 'Doccure - AI-Powered Medical Platform | Advanced Healthcare Technology',
            'description' => 'Experience the future of healthcare with Doccure. AI X-Ray analysis, thermal imaging, facial recognition, AI shopping, automated prescriptions, and 24/7 AI customer service.',
            'keywords' => 'AI medical platform, healthcare AI, medical imaging AI, telemedicine, online doctor, AI prescription, facial recognition login'
        ],
        'ai-xray' => [
            'title' => 'AI X-Ray Analysis | Medical Imaging AI | Doccure',
            'description' => 'Advanced AI-powered X-Ray analysis with 92% accuracy. Instant chest, bone, and lung analysis. Upload your X-Ray for immediate AI diagnosis.',
            'keywords' => 'AI X-Ray analysis, medical imaging AI, chest X-Ray AI, bone fracture detection, lung analysis'
        ],
        'ai-thermal' => [
            'title' => 'AI Thermal Imaging | Infrared Fever Detection | Doccure',
            'description' => 'AI-powered thermal imaging for fever detection and inflammation analysis. Non-contact temperature screening with 91% accuracy.',
            'keywords' => 'thermal imaging AI, fever detection, infrared imaging, inflammation detection, temperature screening'
        ],
        'ai-facial-login' => [
            'title' => 'Facial Recognition Login | Secure Biometric Authentication | Doccure',
            'description' => 'Secure, passwordless login with AI facial recognition. Fast, convenient, and highly secure biometric authentication.',
            'keywords' => 'facial recognition login, biometric authentication, face ID, passwordless login, secure login'
        ],
        'ai-shopping' => [
            'title' => 'AI Shopping Assistant | Smart Pharmacy | Doccure',
            'description' => 'AI-powered shopping assistant for personalized medicine recommendations. Smart product search, price comparison, and health advice.',
            'keywords' => 'AI shopping assistant, smart pharmacy, medicine recommendation, AI product search, health shopping'
        ],
        'ai-customer-service' => [
            'title' => 'AI Customer Service | 24/7 Healthcare Support | Doccure',
            'description' => '24/7 AI-powered customer service. Instant answers to health questions, appointment scheduling, and personalized support.',
            'keywords' => 'AI customer service, healthcare chatbot, 24/7 support, medical AI assistant, health questions'
        ],
        'ai-doctor' => [
            'title' => 'AI Doctor | Automated Prescriptions | Virtual Healthcare | Doccure',
            'description' => 'AI-powered virtual doctor for symptom analysis, diagnosis suggestions, and automated prescription generation. Available 24/7.',
            'keywords' => 'AI doctor, virtual doctor, automated prescription, symptom checker, AI diagnosis, telemedicine'
        ],
        'pregnancy' => [
            'title' => 'AI Pregnancy Care | Week-by-Week Guidance | Doccure',
            'description' => 'Comprehensive AI-powered pregnancy care with week-by-week guidance, symptom tracking, and personalized health tips.',
            'keywords' => 'pregnancy care AI, pregnancy tracker, prenatal care, pregnancy tips, maternity health'
        ],
        'pharmacy' => [
            'title' => 'Online Pharmacy | AI-Powered Medicine Shopping | Doccure',
            'description' => 'Buy medicines online with AI recommendations. Fast delivery, verified products, prescription management, and expert advice.',
            'keywords' => 'online pharmacy, buy medicine online, prescription delivery, medicine shopping, pharmacy AI'
        ]
    ];
    
    return $seo_data[$page_name] ?? [];
}
