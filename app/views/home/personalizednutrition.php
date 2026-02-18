<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>

/* GLOBAL */
body{
    font-family:'Inter',sans-serif;
    background:linear-gradient(135deg,#f8f9fa,#eef2f7);
}

/* HERO */
.hero{
    background:linear-gradient(135deg,#11998e,#38ef7d);
    color:#fff;
    padding:100px 20px;
    text-align:center;
}

.hero h1{
    font-family:'Montserrat',sans-serif;
    font-weight:800;
    font-size:42px;
}

/* GLASS CARD */
.glass-card{
    background:rgba(255,255,255,0.7);
    backdrop-filter:blur(12px);
    border-radius:20px;
    border:1px solid rgba(255,255,255,0.4);
    transition:0.4s;
    overflow:hidden;
    height:100%;
}

.glass-card:hover{
    transform:translateY(-8px);
    box-shadow:0 20px 40px rgba(0,0,0,0.1);
}

.glass-img{
    height:200px;
    width:100%;
    object-fit:cover;
}

.glass-body{
    padding:20px;
}

.glass-title{
    font-weight:600;
    font-size:18px;
    color:#212529;
}

.glass-desc{
    font-size:14px;
    color:#6c757d;
}

.fade-section{
    opacity:0;
    transform:translateY(40px);
    transition:0.8s ease;
}

.fade-section.show{
    opacity:1;
    transform:translateY(0);
}

</style>

<!-- HERO -->
<section class="hero">
    <h1>Personalized Nutrition</h1>
    <p>Fuel Your Body. Optimize Performance. Live Healthier.</p>
</section>

<?php
$nutrition = [

    ["Weight Loss Diet","Weight Management","Customized calorie-controlled meal plans for safe fat loss.","https://source.unsplash.com/400x300/?healthy-food"],
    ["Muscle Gain Diet","Performance","High-protein nutrition plans designed for muscle growth.","https://source.unsplash.com/400x300/?protein-food"],
    ["Athletic Performance Plan","Performance","Optimized nutrition for endurance and strength athletes.","https://source.unsplash.com/400x300/?athlete-meal"],
    ["Diabetic Diet Plan","Medical","Balanced nutrition to manage blood sugar levels.","https://source.unsplash.com/400x300/?diabetic-food"],
    ["Heart Healthy Diet","Medical","Low sodium and heart-friendly meal planning.","https://source.unsplash.com/400x300/?heart-healthy-food"],
    ["Vegetarian Plan","Lifestyle","Complete plant-based nutrition solutions.","https://source.unsplash.com/400x300/?vegetarian-meal"],
    ["Keto Diet Plan","Weight Management","Low-carb high-fat meal structure for metabolic health.","https://source.unsplash.com/400x300/?keto-food"],
    ["Custom Meal Consultation","Consultation","One-on-one personalized diet analysis and planning.","https://source.unsplash.com/400x300/?nutrition-consultation"]

];
?>

<!-- NUTRITION SECTION -->
<div class="container py-5 fade-section">

    <!-- FILTER BUTTONS -->
    <div class="text-center mb-4">
        <button class="btn btn-outline-success filter-btn" data-filter="all">All</button>
        <button class="btn btn-outline-success filter-btn" data-filter="Weight Management">Weight Management</button>
        <button class="btn btn-outline-success filter-btn" data-filter="Performance">Performance</button>
        <button class="btn btn-outline-success filter-btn" data-filter="Medical">Medical</button>
        <button class="btn btn-outline-success filter-btn" data-filter="Lifestyle">Lifestyle</button>
        <button class="btn btn-outline-success filter-btn" data-filter="Consultation">Consultation</button>
    </div>

    <div class="row g-4">

        <?php foreach($nutrition as $item): ?>

        <div class="col-md-6 col-lg-4 nutrition-item"
             data-category="<?= $item[1]; ?>">

            <div class="glass-card">

                <img src="<?= $item[3]; ?>" class="glass-img">

                <div class="glass-body">

                    <h5 class="glass-title"><?= $item[0]; ?></h5>

                    <p class="glass-desc mt-2">
                        <?= $item[2]; ?>
                    </p>

                    <small class="text-muted">Category: <?= $item[1]; ?></small>

                </div>

            </div>

        </div>

        <?php endforeach; ?>

    </div>

</div>

<script>

/* CATEGORY FILTER */
$('.filter-btn').click(function(){

    let filter = $(this).data('filter');

    if(filter === 'all'){
        $('.nutrition-item').show();
    } else {
        $('.nutrition-item').hide();
        $('.nutrition-item[data-category="'+filter+'"]').show();
    }

});

/* FADE ANIMATION ON SCROLL */
$(window).on('scroll', function(){
    $('.fade-section').each(function(){
        let position = $(this).offset().top;
        let scroll = $(window).scrollTop();
        let windowHeight = $(window).height();

        if(scroll + windowHeight - 100 > position){
            $(this).addClass('show');
        }
    });
});

</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
