<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="css/first_schedule.css">

<section class="page-hero">
    <h1>📍 First Schedule</h1>
    <p>The 47 Counties of Kenya</p>
</section>

<section class="county-list">

    <h2>Kenya’s 47 Counties</h2>
    <p class="intro">These are all the counties created under the 2010 Constitution.</p>

    <div class="counties-grid">
        <?php
        $counties = [
            "Mombasa", "Kwale", "Kilifi", "Tana River", "Lamu", "Taita-Taveta",
            "Garissa", "Wajir", "Mandera",
            "Marsabit", "Isiolo", "Meru", "Tharaka-Nithi", "Embu",
            "Kitui", "Machakos", "Makueni",
            "Nyandarua", "Nyeri", "Kirinyaga", "Murang’a", "Kiambu",
            "Turkana", "West Pokot", "Samburu",
            "Trans-Nzoia", "Uasin Gishu", "Elgeyo-Marakwet", "Nandi", "Baringo", "Laikipia", "Nakuru",
            "Narok", "Kajiado", "Kericho", "Bomet",
            "Kakamega", "Vihiga", "Bungoma", "Busia",
            "Siaya", "Kisumu", "Homa Bay", "Migori",
            "Kisii", "Nyamira", "Nairobi City"
        ];

        foreach ($counties as $county) {
            echo "<div class='county-card'>$county</div>";
        }
        ?>
    </div>

</section>

<?php include 'includes/footer.php'; ?>
