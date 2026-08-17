-- Seeder 004: Default CMS Pages
-- Seed the five pages from Section 11 so routes exist from day one

INSERT INTO `cms_pages` (`slug`, `title`, `content`) VALUES
    (
        'about-us',
        'About Us',
        '<h2>Welcome to our Job Portal</h2><p>We connect students, employers, colleges, and institutes on a single platform — powering careers through jobs, hackathons, events, and courses.</p><p>Our mission is to bridge the gap between academic talent and industry opportunity, with department-specific targeting so the right opportunities reach the right people.</p>'
    ),
    (
        'contact-us',
        'Contact Us',
        '<h2>Get in Touch</h2><p>Have a question, suggestion, or partnership inquiry? We would love to hear from you. Fill out the form below and our team will respond within 24–48 hours.</p>'
    ),
    (
        'privacy-policy',
        'Privacy Policy',
        '<h2>Privacy Policy</h2><p>Your privacy is important to us. This policy outlines what data we collect, how we use it, and your rights regarding your personal information.</p><p><strong>Data We Collect:</strong> We collect information you provide during registration (name, email, education, resume), and track your on-platform activity (job views, applications, course enrollments) to improve recommendations and surface relevant opportunities.</p><p><strong>How We Use It:</strong> Your data is used to personalize your experience, match you with relevant jobs and courses, and help our team deliver targeted announcements. We never sell your personal data to third parties.</p>'
    ),
    (
        'terms-and-conditions',
        'Terms & Conditions',
        '<h2>Terms &amp; Conditions</h2><p>By using this platform, you agree to the following terms. Please read them carefully.</p><p><strong>Account Responsibility:</strong> You are responsible for maintaining the confidentiality of your account credentials. You agree to provide accurate information during registration.</p><p><strong>Acceptable Use:</strong> You may not use the platform for any unlawful purpose, post misleading job listings, or submit fraudulent applications.</p>'
    ),
    (
        'refund-policy',
        'Refund Policy',
        '<h2>Refund Policy</h2><p>Refund requests for paid job listing plans are handled on a case-by-case basis. Please contact our support team within 7 days of purchase if you believe a refund is warranted.</p><p><strong>Eligible Scenarios:</strong> Technical issues preventing your listing from going live, duplicate charges, or service not delivered as described.</p><p><strong>Non-Eligible:</strong> Refunds are generally not issued for listings that have already been published and received applicant traffic.</p>'
    );
