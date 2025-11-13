@extends('layouts.app')

@section('title', 'Privacy Policy — MediCare Hospital')

@section('content')
<div class="wrap content-page">
  <article class="card prose">
    <h1>Privacy Policy</h1>
    <p class="lead">Your privacy is critically important to us at MediCare Hospital.</p>
    
    <section>
      <h2>Information We Collect</h2>
      <p>We collect information you provide directly to us when you:</p>
      <ul>
        <li>Register for our patient portal</li>
        <li>Schedule an appointment</li>
        <li>Receive medical services at our facility</li>
        <li>Contact us for support or inquiries</li>
      </ul>
      <p>This information may include your name, date of birth, contact information, medical history, insurance details, and other health-related information necessary for providing quality care.</p>
    </section>

    <section>
      <h2>How We Use Your Information</h2>
      <p>We use the information we collect to:</p>
      <ul>
        <li>Provide, maintain, and improve our medical services</li>
        <li>Process appointments and maintain medical records</li>
        <li>Communicate with you about your care and appointments</li>
        <li>Comply with legal obligations and healthcare regulations</li>
        <li>Ensure the security and integrity of our systems</li>
      </ul>
    </section>

    <section>
      <h2>HIPAA Compliance</h2>
      <p>MediCare Hospital is fully compliant with the Health Insurance Portability and Accountability Act (HIPAA). We maintain strict safeguards to protect your Protected Health Information (PHI) and will not disclose your medical information without your authorization, except as permitted or required by law.</p>
    </section>

    <section>
      <h2>Data Security</h2>
      <p>We implement industry-standard security measures to protect your personal and medical information, including:</p>
      <ul>
        <li>Encrypted data transmission and storage</li>
        <li>Secure access controls and authentication</li>
        <li>Regular security audits and updates</li>
        <li>Staff training on privacy and security protocols</li>
      </ul>
    </section>

    <section>
      <h2>Your Rights</h2>
      <p>You have the right to:</p>
      <ul>
        <li>Access and review your medical records</li>
        <li>Request corrections to your information</li>
        <li>Request restrictions on certain uses of your information</li>
        <li>Receive an accounting of disclosures</li>
        <li>File a complaint if you believe your privacy rights have been violated</li>
      </ul>
    </section>

    <section>
      <h2>Third-Party Services</h2>
      <p>We may share your information with third-party service providers who assist us in operating our facility, conducting our business, or serving our patients. These parties are obligated to keep your information confidential and secure.</p>
    </section>

    <section>
      <h2>Updates to This Policy</h2>
      <p>We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on this page and updating the "Last Updated" date.</p>
      <p><strong>Last Updated:</strong> {{ date('F d, Y') }}</p>
    </section>

    <section>
      <h2>Contact Us</h2>
      <p>If you have questions about this Privacy Policy or our privacy practices, please contact our Privacy Officer:</p>
      <p>
        <strong>MediCare Hospital Privacy Officer</strong><br>
        Email: privacy@medicare-hospital.com<br>
        Phone: (123) 456-7890<br>
        Address: 123 Medical Center Drive, Your City, ST 12345
      </p>
    </section>
  </article>
</div>
@endsection
