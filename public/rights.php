<?php include('includes/header.php'); ?>

<link rel="stylesheet" href="css/rights.css">

<main class="rights-page">

    <!-- HERO SECTION -->
    <section class="hero-rights">
        <h1 class="hero-title">Rights of Kenyan Citizens</h1>
        <p class="hero-subtitle">Understanding Your Freedoms Under the Constitution of Kenya (2010)</p>
    </section>

    <!-- INTRO -->
    <section class="rights-intro">
        <h2 class="section-title">Know Your Rights</h2>
        <p>
            The Constitution of Kenya, 2010 guarantees every citizen a wide range of rights and freedoms 
            through the Bill of Rights. These rights protect dignity, equality, and basic freedoms like 
            expression and movement, while also ensuring access to healthcare, education, and housing. 
            They empower citizens to seek justice when violated and are designed to promote fairness, accountability, and a just society.
        </p>
    </section>

    <!-- ACCORDION RIGHTS LIST -->
    <section class="rights-accordion">

        <!-- Each accordion item -->
        <?php 
        $rights = [
            "Right to Life" => "Every person has the right to life and cannot be deprived of life except under the law.",

            "Equality and Freedom from Discrimination" => 
            "All citizens are equal before the law and must not be discriminated against based on race, sex, ethnicity, religion, age, disability, etc.",

            "Human Dignity" => 
            "Everyone has the right to have their dignity respected and protected.",

            "Freedom and Security of the Person" => 
            "<ul>
                <li>Security of their person</li>
                <li>Freedom from violence</li>
                <li>Freedom from torture</li>
                <li>Freedom from cruel, inhuman, or degrading treatment</li>
                <li>Freedom from detention without trial</li>
            </ul>",

            "Freedom from Slavery and Forced Labour" =>
            "No citizen shall be held in slavery, servitude, or forced labour.",

            "Right to Privacy" =>
            "<ul>
                <li>Privacy of home</li>
                <li>Privacy of property</li>
                <li>Personal information</li>
                <li>Private communications</li>
            </ul>",

            "Freedom of Conscience, Religion, Thought, Belief, and Opinion" =>
            "Right to practice, change, and express religious or personal beliefs.",

            "Freedom of Expression" =>
            "Right to share ideas and information, except hate speech, incitement, or war propaganda.",

            "Freedom of the Media" =>
            "Media has freedom from government interference, censorship, or punishment for opinions.",

            "Access to Information" =>
            "<ul>
                <li>Information held by the State</li>
                <li>Information needed to exercise or protect a right</li>
            </ul>",

            "Freedom of Association" =>
            "Right to form, join, or participate in any association.",

            "Freedom of Assembly, Demonstration, Picketing, and Petition" =>
            "<ul>
                <li>Assemble peacefully</li>
                <li>Demonstrate</li>
                <li>Picket</li>
                <li>Petition authorities</li>
            </ul>",

            "Political Rights" =>
            "<ul>
                <li>Join or form a political party</li>
                <li>Participate in elections</li>
                <li>Vote or be voted for</li>
                <li>Campaign freely</li>
            </ul>",

            "Freedom of Movement and Residence" =>
            "<ul>
                <li>Move freely</li>
                <li>Reside anywhere in Kenya</li>
                <li>Enter and remain in Kenya</li>
            </ul>",

            "Right to Property" =>
            "Right to own property without arbitrary deprivation.",

            "Labour Rights" =>
            "<ul>
                <li>Fair pay</li>
                <li>Reasonable working conditions</li>
                <li>Join trade unions</li>
                <li>Strike</li>
            </ul>",

            "Environmental Rights" =>
            "Every person has the right to a clean and healthy environment.",

            "Economic and Social Rights" =>
            "<ul>
                <li>Healthcare</li>
                <li>Adequate housing</li>
                <li>Freedom from hunger</li>
                <li>Clean water</li>
                <li>Social security</li>
                <li>Education</li>
            </ul>",

            "Language and Culture" =>
            "Right to practice one’s language and culture without forced participation.",

            "Family Rights" =>
            "Adults may marry persons of the opposite sex and enjoy equal rights in marriage.",

            "Consumer Rights" =>
            "<ul>
                <li>Quality goods and services</li>
                <li>Information</li>
                <li>Protection from harmful goods</li>
                <li>Compensation</li>
            </ul>",

            "Fair Administrative Action" =>
            "Citizens must receive lawful, reasonable, and timely administrative decisions.",

            "Access to Justice" =>
            "The State must ensure access to justice without unreasonable fees.",

            "Rights of Arrested Persons" =>
            "<ul>
                <li>Be informed of charges</li>
                <li>Remain silent</li>
                <li>Legal representation</li>
                <li>Bail</li>
                <li>Appear in court within 24 hours</li>
            </ul>",

            "Right to a Fair Trial" =>
            "<ul>
                <li>Presumption of innocence</li>
                <li>Know the charges</li>
                <li>Legal representation</li>
                <li>Appeal</li>
                <li>Public and timely hearing</li>
            </ul>",

            "Rights of Persons Detained" =>
            "Detained persons retain all rights except those incompatible with detention.",

            "Rights of Specific Groups" =>
            "<ul>
                <li>Children</li>
                <li>Persons with disabilities</li>
                <li>Youth</li>
                <li>Minorities and marginalised groups</li>
                <li>Older persons</li>
            </ul>"
        ];

        foreach ($rights as $title => $content): ?>
            <div class="accordion-item">
                <button class="accordion-btn"><?php echo $title; ?></button>
                <div class="accordion-content">
                    <p><?php echo $content; ?></p>
                </div>
            </div>
        <?php endforeach; ?>

    </section>

</main>

<script src="js/rights.js"></script>

<?php include('includes/footer.php'); ?>
