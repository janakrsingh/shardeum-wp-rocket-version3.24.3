<?php 
/*
Template Name: Big Bounty
*/
get_header();
?>

<style>
/* your CSS stays the same – I didn’t change it */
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
