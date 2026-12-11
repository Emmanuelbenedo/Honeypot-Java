<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Red Team in Cybersecurity</title>
  <link rel="stylesheet" href="style1.css">
</head>
<body>

  <header>
    <h1>Red Team</h1>
  </header>

  <main>
    <section>
      <h2>What is a Red Team?</h2>
      <p>
        A <strong>Red Team</strong> is a group of cybersecurity specialists who simulate
        the attacks of a real adversary against an organization: technical, physical and human.
        The goal is not to find every flaw, but to test whether the
        <strong>Blue Team</strong> (the defenders) detects and responds correctly.
      </p>
      <p>
        Difference from a pentest: a pentest looks for a list of vulnerabilities,
        while a Red Team tests the <em>ability to detect and respond</em>.
      </p>
    </section>

    <section>
      <h2>Phases of an operation</h2>
      <ol>
        <li><strong>Reconnaissance</strong>: information gathering (OSINT, scanning).</li>
        <li><strong>Initial access</strong>: phishing, exploitation of an exposed service.</li>
        <li><strong>Persistence and privilege escalation</strong>.</li>
        <li><strong>Lateral movement</strong>: moving through the network.</li>
        <li><strong>Final objective</strong>: exfiltration or access to critical data.</li>
        <li><strong>Report</strong>: recommendations for the Blue Team.</li>
      </ol>
    </section>

    <section>
      <h2>Most used tools</h2>
      <div class="grid">

        <div class="card">
          <h3>Nmap</h3>
          <p>Port scanning and service discovery on a network.</p>
        </div>

        <div class="card">
          <h3>Kali Linux</h3>
          <p>Linux distribution bundling hundreds of offensive tools.</p>
        </div>

        <div class="card">
          <h3>Burp Suite</h3>
          <p>Interception and security testing of web applications.</p>
        </div>

        <div class="card">
          <h3>Metasploit</h3>
          <p>Framework for exploiting known vulnerabilities.</p>
        </div>

        <div class="card">
          <h3>Cobalt Strike</h3>
          <p>Command and control (C2) framework, a Red Team reference.</p>
        </div>

        <div class="card">
          <h3>Sliver / Havoc</h3>
          <p>Open source alternatives to Cobalt Strike for C2.</p>
        </div>

        <div class="card">
          <h3>BloodHound</h3>
          <p>Maps attack paths in Active Directory.</p>
        </div>

        <div class="card">
          <h3>Mimikatz</h3>
          <p>Extracts Windows credentials and tickets from memory.</p>
        </div>

        <div class="card">
          <h3>Impacket</h3>
          <p>Python scripts for attacking Windows network protocols.</p>
        </div>

        <div class="card">
          <h3>Responder</h3>
          <p>Captures hashes through LLMNR/NBT-NS poisoning.</p>
        </div>

        <div class="card">
          <h3>Hashcat</h3>
          <p>GPU-based password cracking, very fast.</p>
        </div>

        <div class="card">
          <h3>Gophish</h3>
          <p>Platform for simulating phishing campaigns.</p>
        </div>
        <p class="center">Continue to visit <strong><a href="index1.php">Blue Team</a></strong></p>

      </div>
    </section>
  </main>
</body>
</html>