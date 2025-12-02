<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Constitution of Kenya – Learning Hub</title>
    <link rel="stylesheet" href="css/constitution.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>

<body>

<header class="hero">
    <h1>Constitution of Kenya</h1>
    <p>Learn, Understand, Empower Yourself</p>
</header>

<!-- Tabs Navigation -->
<nav class="tabs">
    <?php
    $tabs = [
        "overview" => "Overview",
        "structure" => "18 Chapters",
        "arms" => "Arms of Government",
    ];

    foreach ($tabs as $id => $label) {
        echo "<button class='tab' data-tab='$id'>$label</button>";
    }
    ?>
</nav>

<section id="content">

    <!-- OVERVIEW -->
    <div class="tab-content" id="overview">
        <h2 class="section-title">Overview</h2>
        <p>The Constitution of Kenya, 2010 is the supreme law of the Republic of Kenya. It establishes the structure of the State, 
            defines the powers and responsibilities of government institutions, and outlines the rights and duties of citizens. 
            The Constitution was created to promote democracy, justice, human rights, transparency, and accountable leadership.
        </p>
        <p>It begins by declaring the sovereignty of the people of Kenya, meaning that all State authority is derived from the
             people. It then outlines the fundamental national values—such as human dignity, equality, good governance, and sustainable 
             development—that guide all public institutions. The Constitution defines Kenya as a multi-party democratic state and introduces 
             a devolved system of government that divides power between the national and county governments.
        </p>
        <p>A central part of the Constitution is the Bill of Rights, which guarantees essential freedoms and protections to all 
            people in Kenya. It also provides for the separation of powers among the Executive, Legislature, and Judiciary, ensuring checks 
            and balances. Additionally, the Constitution establishes independent commissions, such as those overseeing human rights, elections, 
            and public service, to strengthen governance and accountability.
        </p>
        <div class="info-box">
            <h3>Purpose of the Constitution</h3>
            <ul>
                <li>To establish the supreme law that binds all persons and State organs.</li>
                <li>To recognise and protect human rights, freedoms, and dignity of individuals and communities.</li>
                <li>To promote justice, equality, democracy, and the rule of law.</li>
                <li>To ensure participation of the people and uphold their sovereignty.</li>
                <li>To define the structure of government at national and county levels and regulate how power is exercised.</li>
                <li>To promote good governance, integrity, transparency, and accountability in public offices.</li>
                <li>To uphold national values, such as unity, patriotism, inclusiveness, and sustainable development.</li>
                <li>To protect the environment for current and future generations.</li>
                <li>To maintain peace, stability, and order within the Republic.</li>
                <li>To guide the nation in achieving social justice and equitable development.</li>
            </ul>
        </div>
    </div>

    <!-- 18 CHAPTERS -->
    <div class="tab-content" id="structure">
        <h2 class="section-title">Structure of the Constitution (18 Chapters)</h2>
        <div class="info-box">
            <p>The Constitution of Kenya, 2010 is the country’s supreme law, built on the sovereignty of the people. It promotes democracy, justice, human rights, 
            and equitable resource distribution. The Constitution establishes both national and county governments, defines the roles of state organs, 
            and creates independent institutions to ensure accountability and good governance. Through the Bill of Rights, it safeguards fundamental freedoms 
            while providing clear guidance on leadership, public finance, land, and national security, offering a unified framework for fair and inclusive governance.</p>

            <?php
            $chapters = [
                "Chapter 1 – Sovereignty of the People and Supremacy of the Constitution" => "All sovereign power belongs to the people of Kenya. The Constitution is the supreme law, and no person or institution may act above it. Any law or action that contradicts the Constitution is invalid. It also states that government power is exercised at national and county levels and must always comply with the Constitution.",
                "Chapter 2 – The Republic" => "Defines Kenya as a sovereign, democratic, multi-party state founded on national values. It outlines national symbols, public holidays, and the languages of the Republic. It also establishes Kenya as a secular state with no state religion.",
                "Chapter 3 – Citizenship" => "Explains how citizenship is acquired (by birth or registration), its rights, benefits, and how it can be lost or regained. It guarantees rights such as a Kenyan passport, equal treatment of all citizens, and allows dual citizenship.",
                "Chapter 4 – The Bill of Rights" => "One of the most important chapters. It guarantees fundamental rights and freedoms, including the right to life, dignity, equality, freedom of expression, privacy, property, fair trial, and economic/social rights like health, education, food, water, and housing. It guides courts on applying and enforcing rights. It also protects specific groups such as children, women, persons with disabilities, minorities, and older persons.",
                "Chapter 5 – Land and Environment" => "Classifies land into public, community, and private. It outlines land policies, management principles, and the role of the National Land Commission. It also guarantees the right to a clean and healthy environment and sets obligations for environmental protection.",
                "Chapter 6 – Leadership and Integrity" => "Sets high ethical standards for leaders and public officers. It requires honesty, accountability, discipline, and respect for the people. It also prohibits misuse of office, corruption, and conflict of interest, and outlines consequences for violating integrity.",
                "Chapter 7 – Representation of the People" => "Covers the electoral system, voter registration, voting procedures, qualifications for candidates, political parties, and the role of the Independent Electoral and Boundaries Commission (IEBC) in managing elections and boundary delimitation.",
                "Chapter 8 – The Legislature" => "Defines the structure and functions of Parliament (National Assembly and Senate). It explains law-making procedures, membership, leadership, privileges, and the relationship between the two Houses. It also outlines the roles of parliamentary committees.",
                "Chapter 9 – The Executive" => "Covers the powers and roles of the President, Deputy President, Cabinet, and Attorney-General. It explains how the President is elected, functions of the national executive, presidential immunity, removal from office, and the responsibilities of Cabinet Secretaries.",
                "Chapter 10 – Judiciary" => "Establishes the judicial system, its independence, and its authority. It outlines the structure of courts—Supreme Court, Court of Appeal, High Court, and subordinate courts. It describes how judges are appointed, removed, and the role of the Judicial Service Commission.",
                "Chapter 11 – Devolved Government" => "Introduces county governments and outlines their functions, powers, and structure. It explains county assemblies, governors, executive committees, and the relationship between national and county governments. It promotes local service delivery and public participation.",
                "Chapter 12 – Public Finance" => "Defines how public money is raised, shared, allocated, and monitored. It sets principles for equitable distribution of revenue, budgeting, taxation, procurement, and the roles of key offices like the Controller of Budget, Auditor-General, and Revenue Allocation Commission.",
                "Chapter 13 – The Public Service" => "Focuses on the values and principles of public service. It outlines the structure and functions of the Public Service Commission, the Teachers Service Commission, and rules on employment, discipline, and protection of public officers.",
                "Chapter 14 – National Security" => "Establishes national security organs—the Kenya Defence Forces, National Intelligence Service, and National Police Service. It outlines their roles, command structure, accountability mechanisms, and obligations to operate professionally and respect human rights.",
                "Chapter 15 – Commissions and Independent Offices" => "Creates independent commissions such as Human Rights and Equality Commission, IEBC, Public Service Commission, Salaries and Remuneration Commission, National Land Commission. These bodies check government power, promote accountability, fairness, and protect public interests.",
                "Chapter 16 – Amendment of the Constitution" => "Provides two ways to amend the Constitution: Parliamentary initiative and Popular initiative (citizens' signatures + referendum). It ensures amendments are transparent and democratic.",
                "Chapter 17 – General Provisions" => "Provides guidelines on interpreting the Constitution, enforcing its provisions, and definitions of key terms. It ensures courts interpret the Constitution consistently with its purposes and values.",
                "Chapter 18 – Transitional and Consequential Provisions" => "Explains how Kenya transitioned from the old (1969) Constitution to the 2010 Constitution. It guides the continuity of laws, terms of office, restructuring of institutions, and establishment of new constitutional bodies."
            ];

            foreach ($chapters as $title => $desc) {
                echo "<details><summary>$title</summary><p>$desc</p></details>";
            }
            ?>
        </div>
    </div>

    <!-- ARMS OF GOVERNMENT -->
    <div class="tab-content" id="arms">
        <h2 class="section-title">Arms of Government</h2>
        <p>The Constitution establishes three distinct but interdependent arms of government to ensure governance, accountability, and democracy:</p>

        <div class="arm">
            <h3>1. The Legislature (Parliament)</h3>
            <p><strong>Role:</strong> Makes laws for the country.<br>
            <strong>Chapters Covered:</strong> Chapter 8</p>
            <p><strong>Composition:</strong><br>
            National Assembly – Represents the people of Kenya, debates and passes laws, oversees national revenue and expenditure.<br>
            Senate – Protects and represents county interests, participates in law-making concerning counties.</p>
            <p><strong>Key Functions:</strong> Debating legislation, oversight over Executive, approval of revenue allocation, vetting appointments, representation of citizens.</p>
        </div>

        <div class="arm">
            <h3>2. The Executive</h3>
            <p><strong>Role:</strong> Implements and enforces laws and policies.<br>
            <strong>Chapters Covered:</strong> Chapter 9</p>
            <p><strong>Composition:</strong> President, Deputy President, Cabinet (Cabinet Secretaries, Attorney-General).</p>
            <p><strong>Key Functions:</strong> Day-to-day governance, policy formulation, national security, foreign relations, budgets, implementing laws, promoting unity. President powers include assenting to bills, appointing cabinet secretaries, commanding defense forces.</p>
        </div>

        <div class="arm">
            <h3>3. The Judiciary</h3>
            <p><strong>Role:</strong> Interprets the law and administers justice.<br>
            <strong>Chapters Covered:</strong> Chapter 10</p>
            <p><strong>Composition:</strong> Supreme Court, Court of Appeal, High Court, Subordinate Courts.</p>
            <p><strong>Key Functions:</strong> Interpreting the Constitution and laws, settling disputes, reviewing Executive/Legislature actions, protecting rights, ensuring independent justice. Independence is guaranteed; no influence from Parliament, Executive, or other authorities. The Judicial Service Commission ensures accountability and professionalism.</p>
        </div>
    </div>

</section>

<script>
    // Tab Switching
    const tabs = document.querySelectorAll('.tab');
    const contents = document.querySelectorAll('.tab-content');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            contents.forEach(c => c.classList.remove('active'));
            tab.classList.add('active');
            document.getElementById(tab.dataset.tab).classList.add('active');
        });
    });

    // Activate first tab by default
    tabs[0].click();
</script>

</body>
</html>
<?php include 'includes/footer.php'; ?>
