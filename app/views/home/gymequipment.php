<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>

/* GLOBAL */
body{
    font-family:'Inter',sans-serif;
    background:linear-gradient(135deg,#f8f9fa,#eef2f7);
}

/* HERO */
.hero{
    background:linear-gradient(135deg,#1e3c72,#2a5298);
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

/* SECTION ANIMATION */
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
    <h1>Gymnasium Legend 86</h1>
    <p>A Legacy of Strength, Discipline & Wellness</p>
</section>

<?php
$equipment = [

    ["Vertical Chest Press / Shoulder Press","Strength","Advanced strength training machine for chest and shoulder workouts.","/public/uploads/imges/image.png"],
    ["Peck Fly / Rear Delt","Strength","Isolation machine targeting chest and rear deltoid muscles.","/public/uploads/imges/image.png"],
    ["Bicep Curl / Triceps","Strength","Dual function machine for arm muscle strengthening.","/public/uploads/imges/image1.png"],
    ["Functional Trainer","Strength","Multi-purpose cable system for full body training.","/public/uploads/imges/image2.png"],
    ["Leg Press / Hack Squat","Strength","Heavy-duty lower body strength training equipment.","/public/uploads/imges/image3.png"],
    ["Power Tower","Strength","For dips, chin-ups and core strengthening.","/public/uploads/imges/image4.png"],
    ["Incline Bench","Strength","Adjustable bench for incline press workouts.","/public/uploads/imges/image5.png"],
    ["Flat Bench","Strength","Standard bench for free weight training.","/public/uploads/imges/image6.png"],
    ["Upright Bike","Cardio","Cardio equipment for endurance and fat burning.","/public/uploads/imges/image7.png"],
    ["Cross Trainer","Cardio","Low-impact cardio machine for full body workout.","/public/uploads/imges/image8.png"],
    ["Treadmill","Cardio","Running and walking cardio training system.","/public/uploads/imges/image9.png"],
    // ["Vibrator for Aerobics","Cardio","Vibration platform for flexibility and toning.","/public/uploads/imges/image10.png"],
    ["Adjustable benches","Cardio","Adjustable benches for various workout positions.","/public/uploads/imges/image10.png"],
    ["T-bar machine","Cardio","T-bar machine equipment.","/public/uploads/imges/image11.png"],
    ["Rubberized Dumbbells","Free Weights","Free weights set for strength and endurance.","/public/uploads/imges/image12.png"],
    ["Olympic Plates","Free Weights","Heavy-duty plates for barbell training.","/public/uploads/imges/image13.png"],
    ["Olympic Rods","Free Weights","Professional barbells for heavy lifting.","/public/uploads/imges/image14.png"],
    ["Vibrator for aerobics","Free Weights","Vibrator for aerobics functional fitness training tool.","/public/uploads/imges/image15.png"],
    ["Weight Machine","Other","General strength training equipment.","/public/uploads/imges/image16.png"],
    ["Punching Bag","Cardio","Boxing and cardio training equipment.","/public/uploads/imges/image17.png"],
    ["Battle Rope","Free Weights","High intensity functional fitness training tool.","/public/uploads/imges/image18.png"],
    ["Audio Amplifier System","Other","Professional sound system for workout sessions.","/public/uploads/imges/image19.png"]

];
?>


<!-- EQUIPMENT SECTION -->
<div class="container py-5 fade-section">
<div class="text-center mb-4">
    <button class="btn btn-outline-primary filter-btn" data-filter="all">All</button>
    <button class="btn btn-outline-primary filter-btn" data-filter="Strength">Strength</button>
    <button class="btn btn-outline-primary filter-btn" data-filter="Cardio">Cardio</button>
    <button class="btn btn-outline-primary filter-btn" data-filter="Free Weights">Free Weights</button>
    <button class="btn btn-outline-primary filter-btn" data-filter="Other">Other</button>
</div>

    <div class="row g-4">

      <?php foreach($equipment as $item): ?>

<div class="col-md-6 col-lg-4 equipment-item"
     data-category="<?= $item[1]; ?>">

    <div class="glass-card">

        <img src="<?= BASE_URL ?><?= $item[3]; ?>" class="glass-img">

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
        $('.equipment-item').show();
    } else {
        $('.equipment-item').hide();
        $('.equipment-item[data-category="'+filter+'"]').show();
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
