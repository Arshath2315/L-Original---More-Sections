<?php 
$dict_alice = include Chemin_Composant::DICTIONNAIRE_CASE_STUDY->obtenir_chemin_complet('dictionnaire-alice.php'); 
?>

<section class="hero-section">
    <div class="hero-content">
        <h1><?= $dict_alice["caseStudy"][$lang] ?></h1>
        <p><?= $dict_alice["personalizedArt"][$lang] ?></p>
    </div>
    <img src="https://artur.art/wp-content/uploads/2024/10/ScaleGrey.png" alt="Case study illustration">
</section>

<section class="content-section bg-light">
    <div class="text-img">
        <div>
            <h2><?= $dict_alice["clientBackgroundTitle"][$lang] ?></h2>
            <p><?= $dict_alice["clientBackground"][$lang] ?></p>
        </div>
        <img src="https://artur.art/wp-content/uploads/2024/12/14.png" alt="Client background image">
    </div>

    <div class="text-img reverse">
        <img class="palette-circle" src="https://artur.art/wp-content/uploads/2024/12/palette-david.jpeg" alt="Palette">
        <div>
            <h2><?= $dict_alice["overviewTitle"][$lang] ?></h2>
            <p><?= $dict_alice["overview"][$lang] ?></p>
        </div>
    </div>
</section>

<section class="objectives-section">
    <div class="objectives">
        <h2><?= $dict_alice["objectiveTitle"][$lang] ?></h2>
        <ul>
            <li><?= $dict_alice["objectiveOne"][$lang] ?></li>
            <li><?= $dict_alice["objectiveTwo"][$lang] ?></li>
            <li><?= $dict_alice["objectiveThree"][$lang] ?></li>
            <li><?= $dict_alice["objectiveFour"][$lang] ?></li>
        </ul>
    </div>
    <img src="https://artur.art/wp-content/uploads/2024/10/EducationalAndCulturalImpact2Grey.png" alt="Objectives illustration">
</section>

<section class="content-section">
    <div class="text-img">
        <img src="https://artur.art/wp-content/uploads/2024/11/AiAsAToolOfExpression_1.png" alt="Challenges image">
        <div>
            <h2><?= $dict_alice["challengesTitle"][$lang] ?></h2>
            <ul>
                <li><?= $dict_alice["challengeOne"][$lang] ?></li>
                <li><?= $dict_alice["challengeTwo"][$lang] ?></li>
                <li><?= $dict_alice["challengeThree"][$lang] ?></li>
                <li><?= $dict_alice["challengeFour"][$lang] ?></li>
            </ul>
        </div>
    </div>
</section>

<section class="solutions-section">
    <h2><?= $dict_alice["solutionTitle"][$lang] ?></h2>
    <div class="solution-grid">
        <div><h6><?= $dict_alice["solutionOneTitle"][$lang] ?></h6><p><?= $dict_alice["solutionOne"][$lang] ?></p></div>
        <div><h6><?= $dict_alice["solutionTwoTitle"][$lang] ?></h6><ul><li><?= $dict_alice["solutionTwoOne"][$lang] ?></li><li><?= $dict_alice["solutionTwoTwo"][$lang] ?></li></ul></div>
        <div><h6><?= $dict_alice["solutionThreeTitle"][$lang] ?></h6><p><?= $dict_alice["solutionThree"][$lang] ?></p></div>
        <div><h6><?= $dict_alice["solutionFourTitle"][$lang] ?></h6><p><?= $dict_alice["solutionFour"][$lang] ?></p></div>
        <div><h6><?= $dict_alice["solutionFiveTitle"][$lang] ?></h6><p><?= $dict_alice["solutionFive"][$lang] ?></p></div>
    </div>
</section>

<section class="simple-section">
    <h2><?= $dict_alice["outcomeTitle"][$lang] ?></h2>
    <p><?= $dict_alice["outcome"][$lang] ?></p>
</section>

<hr>

<section class="content-section">
    <div class="text-img">
        <img src="https://artur.art/wp-content/uploads/2024/12/18-2.png" alt="Testimonial image">
        <div>
            <h2><?= $dict_alice["testimonialTitle"][$lang] ?></h2>
            <p><?= $dict_alice["testimonial"][$lang] ?></p>
        </div>
    </div>
</section>

<section class="simple-section">
    <h2><?= $dict_alice["impactTitle"][$lang] ?></h2>
    <p><?= $dict_alice["impact"][$lang] ?></p>
</section>

<hr>

<section class="content-section">
    <div class="text-img">
        <img src="https://artur.art/wp-content/uploads/2024/10/ArtandPersonality2Grey.png" alt="Key takeaways">
        <div>
            <h2><?= $dict_alice["keytakeawayTitle"][$lang] ?></h2>
            <ul>
                <li><?= $dict_alice["keytakeawayOne"][$lang] ?></li>
                <li><?= $dict_alice["keytakeawayTwo"][$lang] ?></li>
                <li><?= $dict_alice["keytakeawayThree"][$lang] ?></li>
            </ul>
        </div>
    </div>
</section>
