<?php include 'header.php'; ?>



<style>
     .contact-info-two--home3 .contact-info-two__inner {
  margin: 0px;
  padding: 0px;
  border-radius: 0px;
  background-color: transparent!important;
}
/* QMS block hover corner effect */
.qms-block {
  position: relative;
  background: #f8f9fc;
  padding: 30px 25px;
  border-radius: 12px;
  margin-bottom: 25px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.08);
  transition: all 0.4s ease;
  overflow: hidden;
}

/* Top-right corner color accent */
.qms-block::before {
  content: "";
  position: absolute;
  top: 0;
  right: 0;
  width: 0;
  height: 0;
  background:#1391ac!important;
  border-bottom-left-radius: 60px;
  transition: all 0.4s ease;
  z-index: 1;
}

/* On hover — show colored corner */
.qms-block:hover::before {
  width: 120px;
  height: 120px;
}

/* Keep text readable above the corner */
.qms-block h3, .qms-block p, .qms-block span {
  position: relative;
  z-index: 2;
}

/* Slight zoom + shadow on hover */
.qms-block:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}
.qms-steps h3{
    font-size:1.40rem;
}
</style>



<section class="page-header">
        <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/indian-medic-reviewing-diagnostics-through-test-results-with-nurse_482257-113009.jpg);"></div>
        <div class="container">
            <div class="page-header__content">
                <h2 class="page-header__title">QMS Support</h2>
              
            </div>
        </div>
    
    </section>


<section class="qms-support container mt-5">
  <div class="section-title">
    <h2>QMS Support — Practical. Compliant. Sustainable.</h2><br>
    <p>End-to-end Quality Management System (QMS) support for pharmaceutical organizations: from assessment and system design to implementation, validation, and continuous improvement.</p>
  </div>
<br>
  <!-- Step-by-step process -->
  <div class="qms-block">
    <h3>1. SOP Writing & Documentation Support</h3>
    <p>We develop and streamline Standard Operating Procedures (SOPs) that are clear, compliant, and easy to execute. Our approach ensures your documentation aligns with current GMP, ISO, and regulatory expectations.</p>
    <ul>
      <li>Creation and review of SOPs, policies, and work instructions</li>
      <li>Standardized templates and controlled documentation systems</li>
      <li>Cross-functional document harmonization and version management</li>
    </ul>
  </div>

  <div class="qms-block">
    <h3>2. Validation Master Plan (VMP) Development</h3>
    <p>We prepare comprehensive Validation Master Plans that define the validation strategy for facilities, utilities, and computerized systems — fully aligned with regulatory guidance.</p>
    <ul>
      <li>Facility, utility, and process validation planning</li>
      <li>Computerized System Validation (CSV) framework</li>
      <li>Periodic review and lifecycle management support</li>
    </ul>
  </div>

  <!--<div class="qms-block">-->
  <!--  <h3>3. Quality Management in Technology Transfer Projects</h3>-->
  <!--  <p>Ensure seamless and compliant transfer of products, processes, and analytical methods between sites. We establish quality controls, documentation, and validation strategies for risk-free transitions.</p>-->
  <!--  <ul>-->
  <!--    <li>Quality risk assessment for technology transfer</li>-->
  <!--    <li>Documentation alignment and data integrity assurance</li>-->
  <!--    <li>Validation and comparability study coordination</li>-->
  <!--  </ul>-->
  <!--</div>-->

  <div class="qms-block">
    <h3>4. Specialized Training & Competency Development</h3>
    <p>We deliver customized GMP and QMS training modules for management and shop-floor personnel, ensuring consistent understanding and application of quality principles.</p>
    <ul>
      <li>GMP, GDP, Data Integrity, and Quality Culture programs</li>
      <li>Role-based training for QA, QC, and Production teams</li>
      <li>Effectiveness evaluation and retraining plans</li>
    </ul>
  </div>

  <div class="qms-block">
    <h3>5. Outsourcing of Quality & Compliance Roles</h3>
    <p>We provide qualified professionals and embedded consultants to support your operational and regulatory needs — short-term or long-term.</p>
    <ul>
      <li>Qualification validation experts and Computer System Validation experts (CSV) support</li>
      <li>QA and QC specialists (onsite or remote)</li>
      <li>Audit and inspection readiness consultants</li>
    </ul>
  </div>

  <div class="qms-block">
    <h3>6. Support in Regulatory Inspections</h3>
    <p>From pre-inspection preparation to on-site support and post-inspection CAPA closure, we help clients successfully face authorities such as FDA, EMA,MHRA, ANVISA, and COFEPRIS.</p>
    <ul>
      <li>Mock inspections and documentation review</li>
      <li>Effectively implementation of the observation during the gap audit</li>
      <li>support during a regulatory inspection</li>
      <li>Training for inspection handling and communication</li>
      <li>post-inspection remediation and CAPA management  </li>
    </ul>
  </div>
 
</section>

<br>



     





 <?php include 'footer.php'; ?>