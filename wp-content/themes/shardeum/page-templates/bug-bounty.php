<?php 
/*
Template Name: Big Bounty
*/

get_header();
?>

 <style>
      
      body {
        font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI",
          Roboto, sans-serif;
        line-height: 1.6;
        color: #000;
        background: linear-gradient(
          180deg,
          #caffef 0%,
          #ffface 50%,
          #ffdfcd 100%
        );
        min-height: 100vh;
        overflow-x: hidden;
      }

      .main-container {
        display: flex;
        min-height: 100vh;
        max-width: 1400px;
        margin: 0 auto;
        flex-direction: column;
      }

      

      .logo-container {
        display: flex;
        justify-content: flex-start;
        align-items: center;
      }

      .logo-link {
        display: inline-block;
        transition: transform 0.3s ease;
      }

      .logo-link:hover {
        transform: scale(1.05);
      }

      .shardeum-logo {
        height: 40px;
        width: auto;
        filter: brightness(0) invert(1);
      }

      .main-content-wrapper {
        display: flex;
        flex: 1;
      }

      .sidebar {
        width: 280px;
        position: fixed;
        left: 20px;
        top: 100px;
        height: calc(100vh - 120px);
        background: white;
        border-radius: 20px;
        border: 2px solid #000;
        box-shadow: 6px 8px 0px 0px rgba(0, 0, 0, 0.15);
        padding: 30px 20px;
        overflow-y: auto;
        z-index: 10;
      }

      .sidebar h3 {
        font-size: 20px;
        font-weight: 700;
        color: #3042fb;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #000;
      }

      .sidebar-nav {
        list-style: none;
      }

      .sidebar-nav li {
        margin-bottom: 8px;
      }

      .sidebar-nav a {
        display: block;
        padding: 12px 15px;
        color: #000;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        border-radius: 12px;
        transition: all 0.3s ease;
        border: 1px solid transparent;
      }

      .sidebar-nav a:hover {
        background: #caffef;
        border-color: #1efffa;
        color: #3042fb;
        transform: translateX(5px);
      }

      .sidebar-nav a.active {
        background: #3042fb;
        color: white;
        border-color: #000;
      }

      .nav-divider {
        height: 2px;
        background: #3042fb;
        margin: 15px 0;
        border-radius: 2px;
      }

      .nav-link {
        font-weight: 600 !important;
        color: #3042fb !important;
      }

      .content-area {
        flex: 1;
        margin-left: 300px;
        padding: 40px 20px;
      }

    
      h1 {
        font-size: 3.5rem;
        font-weight: 700;
        letter-spacing: -2px;
        color: #3042fb;
        margin-bottom: 20px;
        line-height: 1;
      }

      .tagline {
        font-size: 1.5rem;
        color: #000;
        max-width: 700px;
        margin: 0 auto;
        opacity: 0.8;
        font-weight: 400;
      }

      .reward-highlight {
        display: inline-block;
        background: #a4ff00;
        color: #000;
        padding: 15px 30px;
        border-radius: 20px;
        border: 2px solid #000;
        margin-top: 25px;
        font-size: 1.25rem;
        font-weight: 700;
        box-shadow: 4px 5px 0px 0px rgba(0, 0, 0, 0.15);
      }

      .collapsible-section {
        background: white;
        border-radius: 20px;
        margin-bottom: 30px;
        border: 2px solid #000;
        box-shadow: 6px 8px 0px 0px rgba(0, 0, 0, 0.15);
        overflow: hidden;
      }

      .section-header {
        padding: 30px 40px;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: white;
        transition: background 0.3s ease;
        border-bottom: 2px solid transparent;
      }

      .section-header:hover {
        background: #caffef;
      }

      .section-header.active {
        border-bottom-color: #000;
        background: #caffef;
      }

      .section-header h2 {
        font-size: 2.5rem;
        font-weight: 700;
        letter-spacing: -1px;
        color: #3042fb;
        margin: 0;
      }

      .chevron {
        width: 24px;
        height: 24px;
        border: 2px solid #3042fb;
        border-left: none;
        border-top: none;
        transform: rotate(45deg);
        transition: transform 0.3s ease;
      }

      .section-header.active .chevron {
        transform: rotate(-135deg);
      }

      .section-content {
        padding: 0 40px;
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease, padding 0.3s ease;
      }

      .section-content.expanded {
        padding: 40px;
        max-height: none;
      }

      h3 {
        font-size: 1.5rem;
        font-weight: 600;
        color: #000;
        margin: 35px 0 20px 0;
      }

      

      ul {
        margin-left: 35px;
        margin-bottom: 25px;
        list-style: none;
        position: relative;
      }

      li {
        margin-bottom: 12px;
        line-height: 1.8;
        position: relative;
        font-size: 0.95rem;
      }

      li::before {
        content: "•";
        color: #3042fb;
        font-weight: bold;
        font-size: 1.5rem;
        position: absolute;
        left: -25px;
        top: -2px;
      }

      .severity-table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      }

      .severity-table th,
      .severity-table td {
        padding: 15px;
        text-align: left;
        border: 1px solid #e0e0e0;
      }

      .severity-table th {
        background: #3042fb;
        color: white;
        font-weight: 600;
      }

      .severity-table tr:nth-child(even) {
        background: #f9f9f9;
      }

      .severity-critical {
        color: #ff0098;
        font-weight: 600;
      }

      .severity-high {
        color: #ff4c0f;
        font-weight: 600;
      }

      .severity-medium {
        color: #fff81e;
        font-weight: 600;
      }

      .severity-low {
        color: #00ff1e;
        font-weight: 600;
      }
      .severity-insight {
        color: #00f7ff;
        font-weight: 600;
      }

      .submit-button {
        display: inline-block;
        background: #3042fb;
        color: white;
        padding: 18px 45px;
        border-radius: 20px;
        border: 2px solid #000;
        text-decoration: none;
        font-size: 1.1rem;
        font-weight: 600;
        margin: 25px 0;
        transition: all 0.3s ease;
        box-shadow: 4px 5px 0px 0px rgba(0, 0, 0, 0.15);
      }

      .submit-button:hover {
        transform: translateY(-3px);
        box-shadow: 6px 8px 0px 0px rgba(0, 0, 0, 0.2);
        background: #1efffa;
        color: #000;
      }

      .warning-box {
        background: #ffdfcd;
        border: 2px solid #000;
        border-left: 8px solid #ff4c0f;
        padding: 25px;
        margin: 25px 0;
        border-radius: 15px;
        box-shadow: 3px 4px 0px 0px rgba(0, 0, 0, 0.1);
      }

      .warning-box strong {
        color: #ff4c0f;
        font-weight: 700;
      }

      .info-box {
        background: #caffef;
        border: 2px solid #000;
        border-left: 8px solid #1efffa;
        padding: 25px;
        margin: 25px 0;
        border-radius: 15px;
        box-shadow: 3px 4px 0px 0px rgba(0, 0, 0, 0.1);
      }

      .info-box strong {
        color: #3042fb;
        font-weight: 700;
      }

      .code-block {
        background: #fcfaef;
        border: 2px solid #000;
        border-radius: 15px;
        padding: 20px;
        margin: 20px 0;
        font-family: "Courier New", monospace;
        overflow-x: auto;
        box-shadow: 3px 4px 0px 0px rgba(0, 0, 0, 0.1);
      }

      

      @media (max-width: 1024px) {
        .sidebar {
          display: none;
        }

        .content-area {
          margin-left: 0;
        }

        .footer-content {
          flex-direction: column;
          text-align: center;
        }

        .footer-main {
          text-align: center;
        }

        .social-links {
          flex: none;
          text-align: center;
        }
      }

      @media (max-width: 768px) {
        h1 {
          font-size: 2.5rem;
          line-height: 1.1;
        }

        .section-header h2 {
          font-size: 1.8rem;
        }

        h3 {
          font-size: 1.25rem;
        }

        .tagline {
          font-size: 1.125rem;
        }

        .section-content.expanded {
          padding: 30px 20px;
        }

        .section-header {
          padding: 20px;
        }

        .severity-table {
          font-size: 0.9em;
        }

        .severity-table th,
        .severity-table td {
          padding: 10px;
        }
      }

      /* Scroll behavior */
      html {
        scroll-behavior: smooth;
      }
    </style>
<section class="main-bug-bounty">
  <div class="main-container">
    
    <div class="header-content">
      <h1>Shardeum Bug Bounty Program</h1>
      <p class="tagline">
        Help us secure the future of scalable blockchain technology
      </p>
      <span class="reward-highlight">Earn up to $20,000 USD</span>
    </div>

    <!-- Program Overview -->
    <section class="collapsible-section">
      <div class="section-header active" onclick="toggleSection(this)">
        <h2>Program Overview</h2>
        <div class="chevron"></div>
      </div>
      <div class="section-content expanded">
        <p>
          Earn up to 20,000 USD by finding protocol and auxillary bugs
          that affect the security of the Shardeum network...
        </p>
        <div class="info-box">
          <strong>Important:</strong> We consider security research conducted 
          in accordance with this policy to be authorized...
        </div>
      </div>
    </section>

    <!-- Scope -->
    <section class="collapsible-section">
      <div class="section-header" onclick="toggleSection(this)">
        <h2>Scope</h2>
        <div class="chevron"></div>
      </div>
      <div class="section-content">
        <!-- your existing Scope content -->
      </div>
    </section>

    <!-- Rewards & Severity -->
    <section class="collapsible-section">
      <div class="section-header" onclick="toggleSection(this)">
        <h2>Rewards & Severity</h2>
        <div class="chevron"></div>
      </div>
      <div class="section-content">
        <!-- severity table content -->
      </div>
    </section>

    <!-- Submission Process -->
    <section class="collapsible-section">
      <div class="section-header" onclick="toggleSection(this)">
        <h2>Submission Process</h2>
        <div class="chevron"></div>
      </div>
      <div class="section-content">
        <!-- submission process content -->
      </div>
    </section>

    <!-- Program Rules -->
    <section class="collapsible-section">
      <div class="section-header" onclick="toggleSection(this)">
        <h2>Program Rules</h2>
        <div class="chevron"></div>
      </div>
      <div class="section-content">
        <!-- rules content -->
      </div>
    </section>

    <!-- Resources & FAQ -->
    <section class="collapsible-section">
      <div class="section-header" onclick="toggleSection(this)">
        <h2>Resources & FAQ</h2>
        <div class="chevron"></div>
      </div>
      <div class="section-content">
        <!-- resources and faq content -->
      </div>
    </section>

    <div class="info-box" style="margin-top: 40px">
      <strong>Thank you</strong> for helping us build a more secure and
      decentralized future...
    </div>

  </div><!-- .main-container -->
</section>

<script>
function toggleSection(header) {
  const content = header.nextElementSibling;
  const allHeaders = document.querySelectorAll(".section-header");
  const allContents = document.querySelectorAll(".section-content");

  // Close others
  allHeaders.forEach(h => {
    if (h !== header) h.classList.remove("active");
  });
  allContents.forEach(c => {
    if (c !== content) c.classList.remove("expanded");
  });

  // Toggle current
  header.classList.toggle("active");
  content.classList.toggle("expanded");
}

function scrollToSection(sectionName, event) {
  const headers = document.querySelectorAll(".section-header h2");
  let targetSection = null;

  headers.forEach(header => {
    if (header.textContent.trim() === sectionName) {
      targetSection = header.closest(".collapsible-section");
    }
  });

  if (targetSection) {
    const header = targetSection.querySelector(".section-header");
    const content = targetSection.querySelector(".section-content");
    if (!header.classList.contains("active")) {
      toggleSection(header);
    }
    targetSection.scrollIntoView({ behavior: "smooth", block: "start" });

    if (event) {
      document.querySelectorAll(".sidebar-nav a").forEach(a => a.classList.remove("active"));
      event.target.classList.add("active");
    }
  }
}

// Ensure first section open
document.addEventListener("DOMContentLoaded", function () {
  const firstSection = document.querySelector(".collapsible-section .section-header");
  if (firstSection && !firstSection.classList.contains("active")) {
    toggleSection(firstSection);
  }
});
</script>

<?php get_footer(); ?>

