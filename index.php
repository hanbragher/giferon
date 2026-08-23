<!DOCTYPE html>
<html>
<head>
	<title>GIFERON</title>
	<!-- META TAGS -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

	<!-- STYLES -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="assets/css/ionicons.min.css">
	<link rel="stylesheet" href="assets/css/flexslider.css">
	<link rel="stylesheet" href="assets/css/animsition.min.css">
	<link rel="stylesheet" href="assets/css/animate.css">
	<link rel="stylesheet" href="assets/css/style.css">

    <!-- Yandex.Metrika counter -->
    <script type="text/javascript">
        (function(m,e,t,r,i,k,a){
            m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
            m[i].l=1*new Date();
            for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
            k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
        })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=111808716', 'ym');

        ym(111808716, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/111808716" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    <!-- /Yandex.Metrika counter -->

</head>

<body class="">
<!-- LIGHTBOX -->
<div id="lightbox" class="lightbox">
	<span class="lightbox-close">&times;</span>

	<button class="lightbox-prev">&#10094;</button>

	<img id="lightbox-image" src="" alt="">

	<button class="lightbox-next">&#10095;</button>
</div>
<!-- HEADER  -->
	<header class="main-header">
		<div class="container">
			<div class="menu">
				<!-- desktop navbar -->
				<nav style="margin-top:15px">
                    <a href="#contact">Կապ մեզ հետ</a>
				</nav>

			</div>
		</div>
	</header>
	<!-- HERO SECTION  -->
	<div class="site-hero">
		<ul class="slides">
			<li>
				<div class="big-title uppercase montserrat-text">GIFERON</div>
				<div><span class="small-title uppercase montserrat-text">Կտավների տպագրություն</span></div>
			</li>
		</ul>
	</div>

	<!-- HISTORY OF AGENCY -->
	<div class="container">
		<div class="agency">
			<div class="col-md-5 col-sm-12">
				<div class="row">
					<img src="assets/img/agency.jpg" alt="image">
				</div>
			</div>
			<div class="col-md-offset-1 col-md-6 col-sm-12">
				<div class="row">
					<div class="section-title">
						<span>Մեր մասին</span>
					</div>
					<p>
						Մենք կատարում ենք տպագրություն կտավի վրա։

						Մեր նպատակն է ստեղծել գեղեցիկ և որակյալ աշխատանքներ, որոնք երկար ժամանակ կպահպանեն իրենց տեսքն ու արտահայտչականությունը։
					</p>
				</div>
			</div>
		</div>
	</div>


	<!-- PORTFOLIO -->
	<section class="portfolio">
		<div class="container">
			<div class="row">
				<div class="section-title">
					<span>Մեր աշխատանքներից</span>
				</div>
			</div>
				

			<!-- categories  -->
			<div class="col-md-3">
				<div class="row categories-grid wow fadeInLeft">
					<span class="montserrat-text uppercase">Ընտրել տեսակը</span>



					<nav class="categories">
						<ul class="portfolio_filter">
							<li><a href="" class="active" data-filter="*">Բոլորը</a></li>

                            <?php
                            $categories = array_diff(scandir('portfolio/categories'), array('..', '.'));
                            $get_names =
                                [
                                    'birthday'=>'Ծննդյան',
                                    'decor'=>'Դեկորատիվ',
                                    'family'=>'Ընտանեկան',
                                    'kids' =>'Մանկական',
                                    'knunq' =>'Կնունք',
                                    'personal' =>'Անհատական',
                                    'card' =>'Քարտեր',
                                ];
                            foreach ($categories as $category){
                                echo '<li><a href="" data-filter=".'.$category.'">'.$get_names[$category].'</a></li>';
                            }

                            echo '<li><a href="" data-filter=".card">'.$get_names['card'].'</a></li>';
                            ?>


						</ul>
					</nav>
				</div>
			</div>

			<!-- all works -->
			<div class="col-md-9">
				<div class="row portfolio_container">

                    <?php
                    foreach ($categories as $category_name){
                        $artworks = array_diff(scandir('portfolio/categories/'.$category_name), array('..', '.'));

                        foreach($artworks as $artwork){

                            echo '<div class="col-md-4 '.$category_name.'">
                                <a href="portfolio/categories/'.$category_name.'/'.$artwork.'" class="portfolio_item work-grid portfolio-lightbox">
                                    <img src="portfolio/categories/'.$category_name.'/'.$artwork.'" alt="image">
                                    <div class="portfolio_item_hover">
                                        <div class="item_info">
                                            <span>Giferon</span>
                                            <em>'.$get_names[$category_name].'</em>
                                        </div>
                                    </div>
                                </a>
                            </div>';

                        };
                    };

                    $cards = array_diff(scandir('portfolio/card/'), array('..', '.'));

                    foreach($cards as $card){

                        echo '<div class="col-md-4 card">
                                <a href="portfolio/card/'.$card.'" class="portfolio_item work-grid portfolio-lightbox">
                                    <img src="portfolio/card/'.$card.'" alt="image">
                                    <div class="portfolio_item_hover">
                                        <div class="item_info">
                                            <span>Giferon</span>
                                            <em>'.$get_names['card'].'</em>
                                        </div>
                                    </div>
                                </a>
                            </div>';

                    };
                    ?>

				</div>
				<!-- end row -->
			</div>
			<!-- all works end -->
		</div>
		<!-- end container -->
	</section>
	<!-- portfolio -->

	<!-- newsletter -->
	<section id="contact" class="green-section wow fadeInUp" style="padding:50px 0">
		<div class="row">
			<div class="section-title">
				<span>Կապ մեզ հետ</span>
			</div>
		</div>

		<div class="container">
			<div class="col-md-4 col-sm-12">
				<div class="row">
					<span class="white-text montserrat-text uppercase" style="font-size:15px;display:block;">
						Մենք facebook-ում
					</span>
					<a href="https://www.facebook.com/giferon" class="btn white" style="margin-top:30px"><span><i class="icon ion-social-facebook"></i> facebook</span></a>
				</div>
			</div>
			<div class="col-md-4 col-sm-12">
				<div class="row">
					<span class="white-text montserrat-text uppercase" style="font-size:15px;display:block;">
						Մենք instagram-ում
					</span>
					<a href="https://www.instagram.com/giferon_art/" class="btn white" style="margin-top:30px"><span><i class="icon ion-social-instagram"></i> instagram</span></a>
				</div>
			</div>
			<div class="col-md-4 col-sm-12">
				<div class="row">
					<span class="white-text montserrat-text uppercase" style="font-size:15px;display:block;">
						giferonart@gmail.com
					</span>
					<a href="mailto:giferonart@gmail.com" class="btn white" style="margin-top:30px"><span><i class="icon ion-email"></i> email</span></a>
				</div>
			</div>
		</div>
	</section>


	<!-- FOOTER -->
	<footer class="main-footer wow fadeInUp">
		<div class="container">
			<div class="col-md-12 col-sm-12" style="text-align:right">
				<div class="row">
                    <a href="tel:+37433338277"> +374 33 33 82 77 </a>
				</div>
			</div>
		</div>
	</footer>

	<!-- SCRIPTS -->
	<script type="text/javascript" src="assets/js/jquery-2.1.4.min.js"></script>
	<script type="text/javascript" src="assets/js/isotope.pkgd.min.js"></script>
	<script type="text/javascript" src="assets/js/jquery.flexslider.js"></script>
	<script type="text/javascript" src="assets/js/smoothScroll.js"></script>
	<script type="text/javascript" src="assets/js/jquery.animsition.min.js"></script>
	<script type="text/javascript" src="assets/js/wow.min.js"></script>
	<script type="text/javascript" src="assets/js/main.js"></script>

	<script type="text/javascript" charset="utf-8">
		$(window).load(function() {
			new WOW().init();

			// initialise flexslider
			$('.site-hero').flexslider({
				animation: "fade",
				directionNav: false,
				controlNav: false, 
				keyboardNav: true,
				slideToStart: 0,
				animationLoop: true,
				pauseOnHover: false,
				slideshowSpeed: 4000, 
			});


			// initialize isotope
			var $container = $('.portfolio_container');
			$container.isotope({
				filter: '*',
			});
		 
			$('.portfolio_filter a').click(function(){
				$('.portfolio_filter .active').removeClass('active');
				$(this).addClass('active');
		 
				var selector = $(this).attr('data-filter');
				$container.isotope({
					filter: selector,
					animationOptions: {
						duration: 500,
						animationEngine : "jquery"
					}
				});
				return false;
			}); 
		});
	</script>

<script>
    $(document).ready(function() {

        var images = [];
        var currentIndex = 0;

        $('.portfolio-lightbox').each(function(index) {
            images.push($(this).attr('href'));

            $(this).attr('data-index', index);
        });

        $('.portfolio-lightbox').click(function(e) {
            e.preventDefault();

            currentIndex = parseInt($(this).attr('data-index'));

            $('#lightbox-image').attr('src', images[currentIndex]);
            $('#lightbox').addClass('active');

            $('body').css('overflow', 'hidden');
        });

        $('.lightbox-close').click(function() {
            closeLightbox();
        });

        $('#lightbox').click(function(e) {
            if (e.target === this) {
                closeLightbox();
            }
        });

        $('.lightbox-next').click(function(e) {
            e.stopPropagation();

            currentIndex++;

            if (currentIndex >= images.length) {
                currentIndex = 0;
            }

            $('#lightbox-image').attr('src', images[currentIndex]);
        });

        $('.lightbox-prev').click(function(e) {
            e.stopPropagation();

            currentIndex--;

            if (currentIndex < 0) {
                currentIndex = images.length - 1;
            }

            $('#lightbox-image').attr('src', images[currentIndex]);
        });

        $(document).keydown(function(e) {

            if (!$('#lightbox').hasClass('active')) {
                return;
            }

            if (e.key === "Escape") {
                closeLightbox();
            }

            if (e.key === "ArrowRight") {
                $('.lightbox-next').click();
            }

            if (e.key === "ArrowLeft") {
                $('.lightbox-prev').click();
            }
        });

        function closeLightbox() {
            $('#lightbox').removeClass('active');
            $('body').css('overflow', '');
        }

    });
</script>

</body>
</html>