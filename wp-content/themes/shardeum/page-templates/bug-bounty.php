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

      .top-header {
        background: #3042fb;
        padding: 15px 20px;
        border-radius: 20px;
        border: 2px solid #000;
        box-shadow: 6px 8px 0px 0px rgba(0, 0, 0, 0.15);
        margin: 20px;
        margin-bottom: 0;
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

      header {
        background: #fff;
        padding: 40px;
        margin-bottom: 40px;
        border-radius: 20px;
        border: 2px solid #000;
        box-shadow: 6px 8px 0px 0px rgba(0, 0, 0, 0.15);
      }

      .header-content {
        text-align: center;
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

      p {
        font-size: 1rem;
        line-height: 1.6;
        margin-bottom: 15px;
        color: #333;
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

      .footer {
        text-align: center;
        padding: 50px 20px;
        background: #3042fb;
        color: white;
        margin-top: 60px;
        border-radius: 20px;
        border: 2px solid #000;
      }

      .footer-content {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        max-width: 1200px;
        margin: 0 auto;
        gap: 40px;
      }

      .footer-main {
        flex: 1;
        text-align: left;
      }

      .social-links {
        flex: 0 0 300px;
        text-align: left;
      }

      .social-links h4 {
        color: #a4ff00;
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 20px;
      }

      .social-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
      }

      .social-list li {
        margin: 0;
      }

      .social-list li::before {
        display: none;
      }

      .social-list a {
        display: flex;
        align-items: center;
        gap: 8px;
        color: white;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid transparent;
        transition: all 0.3s ease;
      }

      .social-list a:hover {
        background: rgba(164, 255, 0, 0.1);
        border-color: #a4ff00;
        color: #a4ff00;
        transform: translateY(-2px);
      }

      .social-icon {
        font-size: 1.2rem;
        width: 20px;
        text-align: center;
      }

      .social-label {
        font-weight: 500;
      }

      .footer a {
        color: #a4ff00;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
      }

      .footer a:hover {
        color: #1efffa;
        text-decoration: underline;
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

    <div class="main-container">
     
            <div class="header-content">
              <h1>Shardeum Bug Bounty Program</h1>
              <p class="tagline">
                Help us secure the future of scalable blockchain technology
              </p>
              <span class="reward-highlight">Earn up to $20,000 USD</span>
            </div>
          </header>

          <section class="collapsible-section">
            <div class="section-header active" onclick="toggleSection(this)">
              <h2>Program Overview</h2>
              <div class="chevron"></div>
            </div>
            <div class="section-content expanded">
              <p>
                Earn up to 20,000 USD by finding protocol and auxillary bugs
                that affect the security of the Shardeum network. The Shardeum
                Bug Bounty Program is designed to incentivize security
                researchers and developers to identify and report
                vulnerabilities in the Shardeum protocol and supporting systems,
                ensuring the highest level of security for our decentralized
                network.
              </p>

              <div class="info-box">
                <strong>Important:</strong> We consider security research
                conducted in accordance with this policy to be authorized. If
                you make a good faith effort to discover and report
                vulnerabilities by following these guidelines, we will not
                initiate legal action against you nor ask law enforcement to
                investigate you. If any third party initiates legal action
                against you related to research conducted under this policy, we
                will make it known that your actions were authorized by us.
              </div>
            </div>
          </section>

          <section class="collapsible-section">
            <div class="section-header" onclick="toggleSection(this)">
              <h2>Scope</h2>
              <div class="chevron"></div>
            </div>
            <div class="section-content">
              <p>
                The following components are in scope for the bug bounty
                program:
              </p>

              <h3>In Scope</h3>
              <ul>
                <h4>Core Systems</h4>
                Shardeum consensus mechanism, P2P communication, sharding logic,
                rotation, L1 transaction processing, State management, L2
                transaction processing, validator node implementation,
                cryptographic libs, and networking libs. Repos in this scope:
                <ul style="list-style-type: none">
                  <li>
                    <a href="https://github.com/shardeum/core">Shardeum Core</a>
                  </li>
                  <li>
                    <a href="https://github.com/shardeum/shardeum">
                      Shardeum Validator Node
                    </a>
                  </li>
                  <li>
                    <a href="https://github.com/shardeum/lib-crypto-utils">
                      Cryptography Libs
                    </a>
                  </li>
                  <li>
                    <a href="https://github.com/shardeum/lib-net">
                      Networking Libs
                    </a>
                  </li>
                </ul>
                <h4>Ancillary Systems</h4>
                Shardeum RPC server implemenations, the archiver network, the
                validator GUI, the validator CLI, the explorer service, and any
                services that support passing data to the explorer. Repos in
                this scope:
                <ul style="list-style-type: none">
                  <li>
                    <strong>
                      <a href="https://github.com/shardeum/archive-server/"
                        >Shardeum Archiver</a
                      >
                    </strong>
                  </li>
                  <li>
                    <strong>
                      <a href="https://github.com/shardeum/json-rpc-server/"
                        >RPC Server</a
                      >
                    </strong>
                  </li>
                  <li>
                    <strong>
                      <a href="https://github.com/shardeum/validator-gui/"
                        >Validator GUI</a
                      >
                    </strong>
                  </li>
                  <li>
                    <strong>
                      <a href="https://github.com/shardeum/validator-cli/"
                        >Validator CLI</a
                      >
                    </strong>
                  </li>
                </ul>
              </ul>
              <h3>Out of Scope</h3>
              <ul>
                <li>
                  Website vulnerabilities (shardeum.org, docs.shardeum.org)
                </li>
                <li>Social engineering attacks</li>
                <li>Third-party services and integrations</li>
                <li>Previously reported vulnerabilities</li>
                <li>
                  Vulnerabilities in dependencies that don't directly affect
                  Shardeum
                </li>
                <li>Denial of Service attacks requiring excessive resources</li>
                <li>Issues related to browser compatibility</li>
                <li>Known issues and issues with fixes in other branches.</li>
              </ul>
            </div>
          </section>

          <section class="collapsible-section">
            <div class="section-header" onclick="toggleSection(this)">
              <h2>Rewards & Severity</h2>
              <div class="chevron"></div>
            </div>
            <div class="section-content">
              <p>
                Rewards are determined based on the severity and impact of the
                discovered vulnerability:
              </p>

              <table class="severity-table">
                <tr>
                  <th>Severity</th>
                  <th>Impact</th>
                  <th>Reward Range Core/Ancillary (USD)</th>
                  <th>Examples</th>
                </tr>
                <tr>
                  <td class="severity-critical">Critical</td>
                  <td>
                    Complete network compromise, consensus failure, direct loss
                    of funds, freezing of funds.
                  </td>
                  <td><strong>$20,000/$10,000</strong></td>
                  <td>
                    Double spending, consensus manipulation, unauthorized fund
                    access, network state manipulation
                  </td>
                </tr>
                <tr>
                  <td class="severity-high">High</td>
                  <td>
                    Significant impact on network operation or partial fund loss
                  </td>
                  <td><strong>$12,500/$7,500</strong></td>
                  <td>
                    Node crashes, state corruption, transaction censorship
                  </td>
                </tr>
                <tr>
                  <td class="severity-medium">Medium</td>
                  <td>Limited impact on functionality or availability</td>
                  <td><strong>$5,500/3,500</strong></td>
                  <td>Performance degradation, minor state inconsistencies</td>
                </tr>
                <tr>
                  <td class="severity-low">Low</td>
                  <td>Minimal impact with low exploitability</td>
                  <td><strong>Hall of Fame Entry</strong></td>
                  <td>Information disclosure, minor bugs</td>
                </tr>
                <tr>
                  <td class="severity-insight">Low</td>
                  <td>No impact, valid bug but will not fix</td>
                  <td><strong>Our gratitude</strong></td>
                  <td>UX bugs, dead code, certain information disclosure</td>
                </tr>
              </table>

              <div class="info-box">
                <strong>Note:</strong> Final reward amounts are determined based
                on exploit difficulty, quality of report, and inclusion of
                proof-of-concept code or suggested fixes.
              </div>
            </div>
          </section>

          <section class="collapsible-section">
            <div class="section-header" onclick="toggleSection(this)">
              <h2>Submission Process</h2>
              <div class="chevron"></div>
            </div>
            <div class="section-content">
              <h3>Step 1: Submit Your Report</h3>
              <p>Send your vulnerability report to our security team:</p>

              <a
                href="https://forms.gle/w3D4AjrkwQJMr3e87"
                class="submit-button"
                >Submit Vulnerability Report</a
              >

              <h3>Step 3: Response Timeline</h3>
              <ul>
                <li><strong>Initial Response:</strong> Within 3 days</li>
                <li><strong>Severity Assessment:</strong> Within 7 days</li>
                <li>
                  <strong>Resolution Timeline:</strong> Varies based on severity
                </li>
                <li>
                  <strong>Reward Payment:</strong> Within 30 days of fix
                  deployment
                </li>
              </ul>
            </div>
          </section>

          <section class="collapsible-section">
            <div class="section-header" onclick="toggleSection(this)">
              <h2>Program Rules</h2>
              <div class="chevron"></div>
            </div>
            <div class="section-content">
              <div class="warning-box">
                <strong>Critical Rule:</strong> Public disclosure of a
                vulnerability before coordinated disclosure with the Shardeum
                team will result in disqualification from the bug bounty program
                and forfeiture of any rewards.
              </div>

              <h3>Eligibility Requirements</h3>
              <ul>
                <li>You must be the first to report the vulnerability</li>
                <li>
                  You must not be a current or former Shardeum employee or
                  contractor
                </li>
                <li>
                  Depending on the reward, KYC may be required. We will
                  communicate these requirements to you directly if necessary
                </li>
                <li>
                  Testing or exploiting the vulnerability on mainnet will result
                  in both you and the vulnerability being ineligible for reward
                </li>
              </ul>

              <h3>Testing Guidelines</h3>
              <ul>
                <li></li>
              </ul>

              <h3>Responsible Disclosure</h3>
              When conducting security research and reporting vulnerabilities,
              we request that you:
              <ul>
                <li>
                  Make every effort to avoid privacy violations, degradation of
                  user experience, disruption to production systems, and
                  destruction or manipulation of data.
                </li>
                <li>
                  Only interact with accounts or data that you own or have
                  explicit permission to access.
                </li>
                <li>
                  Limit the amount of data you access or download to the minimum
                  necessary to demonstrate the vulnerability.
                </li>
                <li>
                  Do not use a vulnerability to gain persistent access to
                  systems or exfiltrate sensitive information.
                </li>
                <li>
                  Report the vulnerability to us as soon as you discover it.
                </li>
                <li>
                  Allow us a reasonable timeframe to investigate, fix, and
                  announce the vulnerability before making it public.
                </li>
              </ul>
            </div>
          </section>

          <section class="collapsible-section">
            <div class="section-header" onclick="toggleSection(this)">
              <h2>Resources & FAQ</h2>
              <div class="chevron"></div>
            </div>
            <div class="section-content">
              <h3>Additional Resources</h3>
              <ul>
                <li>
                  <a href="https://docs.shardeum.org" target="_blank"
                    >Shardeum Documentation</a
                  >
                </li>
                <li>
                  <a href="https://github.com/shardeum" target="_blank"
                    >Shardeum GitHub Repository</a
                  >
                </li>
                <li>
                  <a href="https://discord.gg/shardeum" target="_blank"
                    >Shardeum Discord</a
                  >
                </li>
              </ul>

              <h3>Frequently Asked Questions</h3>

              <h3>Can I report vulnerabilities anonymously?</h3>
              <p>
                Yes, we accept anonymous submissions. However, monitary rewards
                will require a KYC process.
              </p>

              <h3>What happens after I submit a report?</h3>
              <p>
                Our security team will acknowledge receipt and evaluate the
                vulnerability. If we determine a fix is required, we will work
                on a fix and verify with you that the vulnerability is no longer
                present. Finally, we will coordinate with you on disclosure
                timing and reward payment.
              </p>

              <h3>Can I submit multiple vulnerabilities?</h3>
              <p>
                Yes, each valid vulnerability will be evaluated and rewarded
                independently.
              </p>

              <h3>How are rewards paid?</h3>
              <p>
                Rewards can be paid in USDC, USDT, or SHM, based on your
                preference and legal requirements.
              </p>

              <h3>Contact Information</h3>
              <p><strong>Security Team Email:</strong> security@shardeum.org</p>
              <p><strong>Response Time:</strong> 72 hours</p>
            </div>
          </section>

          <div class="info-box" style="margin-top: 40px">
            <strong>Thank you</strong> for helping us build a more secure and
            decentralized future. Your contributions to the Shardeum Bug Bounty
            Program are invaluable in maintaining the integrity and security of
            our network.
          </div>

     
        </div>
      </div>
    </div>

    <script>
      function toggleSection(header) {
        const content = header.nextElementSibling;
        const allHeaders = document.querySelectorAll(".section-header");
        const allContents = document.querySelectorAll(".section-content");

        // Close all other sections
        allHeaders.forEach((h) => {
          if (h !== header) {
            h.classList.remove("active");
          }
        });
        allContents.forEach((c) => {
          if (c !== content) {
            c.classList.remove("expanded");
          }
        });

        // Toggle current section
        header.classList.toggle("active");
        content.classList.toggle("expanded");
      }

      function scrollToSection(sectionName) {
        const headers = document.querySelectorAll(".section-header h2");
        let targetSection = null;

        headers.forEach((header) => {
          if (header.textContent.trim() === sectionName) {
            targetSection = header.closest(".collapsible-section");
          }
        });

        if (targetSection) {
          // Open the section if it's not already open
          const header = targetSection.querySelector(".section-header");
          const content = targetSection.querySelector(".section-content");
          if (!header.classList.contains("active")) {
            toggleSection(header);
          }

          // Scroll to the section
          targetSection.scrollIntoView({ behavior: "smooth", block: "start" });

          // Update active nav item
          document
            .querySelectorAll(".sidebar-nav a")
            .forEach((a) => a.classList.remove("active"));
          event.target.classList.add("active");
        }
      }

      // Initialize with first section open
      document.addEventListener("DOMContentLoaded", function () {
        const firstSection = document.querySelector(
          ".collapsible-section .section-header"
        );
        if (firstSection && !firstSection.classList.contains("active")) {
          toggleSection(firstSection);
        }
      });
    </script>


<?php

get_footer();
?>

<?php

?>