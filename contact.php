<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Us - MKU Lost and Found</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary: #366388;
            --accent: #23406e;
            --bg: #f4f6f9;
            --white: #fff;
            --border: #e6eaf0;
            --shadow: 0 4px 24px rgba(54,99,136,0.10), 0 1.5px 4px rgba(0,0,0,0.03);
        }
        body {
            font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(120deg, var(--bg) 0%, #f8fafc 100%);
            color: #2c3e50;
        }
        .container {
            max-width: 500px;
            margin: 3rem auto 2rem auto;
            background: var(--white);
            padding: 2.5rem 2rem 2rem 2rem;
            border-radius: 16px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }
        h1 {
            color: var(--primary);
            margin-bottom: 1.2rem;
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-align: center;
        }
        .contact-list {
            list-style: none;
            padding: 0;
            margin-bottom: 1.5rem;
        }
        .contact-list li {
            margin-bottom: 1.1rem;
            font-size: 1.08rem;
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }
        .contact-list i {
            color: var(--primary);
            font-size: 1.2rem;
            min-width: 22px;
            text-align: center;
        }
        strong {
            color: var(--accent);
            font-weight: 600;
        }
        a {
            color: var(--primary);
            text-decoration: underline;
            transition: color 0.2s;
        }
        a:hover {
            color: var(--accent);
        }
        .back-link {
            margin-top: 2.5rem;
            display: inline-block;
            color: var(--primary);
            font-weight: 500;
            font-size: 1rem;
            text-decoration: none;
            transition: color 0.2s;
        }
        .back-link:hover {
            color: var(--accent);
            text-decoration: underline;
        }
        .support-note {
            background: #f4f7fb;
            color: var(--accent);
            padding: 0.7rem 1rem;
            border-left: 4px solid var(--primary);
            border-radius: 6px;
            margin-bottom: 1.5rem;
            font-size: 1rem;
        }
        @media (max-width: 600px) {
            .container {
                padding: 1.2rem 0.5rem;
                margin: 1.2rem 0.2rem;
            }
            h1 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Contact Us</h1>
    <div class="support-note">
        If you have questions about lost items, claims, approvals, or technical issues with the system, please contact us:
    </div>
    <ul class="contact-list">
        <li><i class="fas fa-envelope"></i> <strong>Email:</strong> <a href="mailto:lostandfound@mku.ac.ke">lostandfound@mku.ac.ke</a></li>
        <li><i class="fas fa-building"></i> <strong>Office:</strong> ICT Department, MKU Main Campus</li>
        <li><i class="fas fa-phone"></i> <strong>Phone:</strong> <a href="tel:+254712345678">+254 712 345 678</a></li>
        <li><i class="fas fa-clock"></i> <strong>Support Hours:</strong> Mon–Fri, 8:00 AM – 5:00 PM</li>
    </ul>
    <p style="margin-bottom:2.2rem;">We aim to respond within <strong>24–48 hours</strong>. Thank you for using the MKU Lost and Found system.</p>
    <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Home</a>
</div>

</body>
</html>