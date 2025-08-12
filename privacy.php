<?php 
session_start();
 ?>
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Privacy Policy - MKU Lost and Found</title>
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
            background: linear-gradient(120deg, var(--bg) 0%, #f8fafc 100%);
            color: #2c3e50;
            margin: 0;
            padding: 0;
        }
        .policy-container {
            max-width: 800px;
            margin: 3rem auto 2rem auto;
            background: var(--white);
            border-radius: 16px;
            box-shadow: var(--shadow);
            padding: 2.5rem 2rem 2rem 2rem;
            border: 1px solid var(--border);
        }
        h1 {
            color: var(--primary);
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
            letter-spacing: 1px;
        }
        h2 {
            color: var(--accent);
            font-size: 1.25rem;
            margin-top: 2rem;
            margin-bottom: 0.7rem;
            font-weight: 600;
        }
        p, ul, li {
            font-size: 1.05rem;
            line-height: 1.7;
        }
        ul {
            margin-left: 1.5rem;
            margin-bottom: 1rem;
        }
        li {
            margin-bottom: 0.3rem;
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
        .effective-date {
            background: #f4f7fb;
            color: var(--accent);
            padding: 0.5rem 1rem;
            border-left: 4px solid var(--primary);
            border-radius: 6px;
            margin-bottom: 1.5rem;
            display: inline-block;
            font-size: 1rem;
        }
        @media (max-width: 600px) {
            .policy-container {
                padding: 1.2rem 0.5rem;
                margin: 1.2rem 0.2rem;
            }
            h1 {
                font-size: 1.3rem;
            }
            h2 {
                font-size: 1.05rem;
            }
        }
    </style>
</head>
<body>
<div class="policy-container">
    <h1>Privacy Policy</h1>
    <div class="effective-date"><strong>Effective Date:</strong> June 24, 2025</div>

    <p>This Privacy Policy outlines how MKU Lost and Found ("we", "our", or "the System") collects, uses, and protects the personal information of users who interact with our platform. By using this website, you agree to the terms outlined here.</p>

    <h2>1. Information We Collect</h2>
    <ul>
        <li>Full name and username</li>
        <li>Student ID number</li>
        <li>Email address</li>
        <li>Claim-related details (e.g., lost location, messages, proof photos)</li>
        <li>Optional witness information (name, contact, testimony)</li>
        <li>Consent preferences (e.g., sharing of personal details for appeals)</li>
        <li>System usage logs (e.g., login and claim timestamps)</li>
    </ul>

    <h2>2. Legal Basis for Processing</h2>
    <p>We process your personal data based on:</p>
    <ul>
        <li>Your explicit consent (e.g., when submitting a claim)</li>
        <li>Our legitimate interest in verifying ownership of found items</li>
        <li>Compliance with MKU policy and procedures</li>
    </ul>

    <h2>3. How We Use Your Information</h2>
    <ul>
        <li>To verify and evaluate item ownership claims</li>
        <li>To notify you about claim status (approved, rejected, or appealed)</li>
        <li>To enhance system security and accountability</li>
        <li>To allow second claimants to contact you (only with your consent)</li>
        <li>To assist administrators in resolving conflicts</li>
    </ul>

    <h2>4. Sharing of Information</h2>
    <p>We do not share your personal information with third parties for commercial use. However, if you give consent, your name and contact may be shared with another user for resolution in case of conflicting claims.</p>

    <h2>5. Who Has Access</h2>
    <p>Only authorized MKU IT staff and system administrators have access to your data. All access is logged and monitored.</p>

    <h2>6. Data Retention</h2>
    <p>Your data is retained for as long as necessary to manage your claims or as required by MKU policy. Proof photos and personal info are stored securely and deleted when no longer required.</p>

    <h2>7. Your Rights</h2>
    <ul>
        <li>Request to view, correct, or delete your personal information</li>
        <li>Withdraw a claim at any time</li>
        <li>Decline to share your contact for second-claim appeals</li>
    </ul>
    <p>To exercise these rights, please contact the admin team via the <a href="contact.php">Contact</a> page or in person at the MKU IT office.</p>

    <h2>8. Cookies</h2>
    <p>We only use essential session cookies for authentication and system stability. No tracking or advertising cookies are used.</p>

    <h2>9. Data Security</h2>
    <p>We follow industry best practices to protect your data, including encryption and secure access controls. However, no system is 100% secure and we encourage you to use strong passwords and logout when finished.</p>

    <h2>10. Changes to This Policy</h2>
    <p>We may update this Privacy Policy from time to time. Changes will be posted here with the revised effective date.</p>

    <h2>11. Contact Us</h2>
    <p>If you have any questions or concerns regarding your data or this policy, please contact us at <strong>mku-it-support@university.ac.ke</strong> or visit the ICT Office on campus.</p>
    <a href="index.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Home</a>
</div>
</body>
</html>