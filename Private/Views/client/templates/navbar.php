<header id="header" class="full-header" data-mobile-sticky="true">
			<div id="header-wrap">
					<div class="header-row">

						<!-- Logo
						============================================= -->
						<div id="logo">
							<a href="<?=$this->generatepath('client')?>">
								<img class="logo-default" srcset="<?=SCRIPTS?>storage/img/about/ETA.jpg, <?=SCRIPTS?>storage/img/about/ETA.jpg" src="<?=SCRIPTS?>storage/img/about/ETA.jpg" alt="ETA Logo">
								<img class="logo-dark" srcset="<?=SCRIPTS?>storage/img/about/ETA.jpg, <?=SCRIPTS?>storage/img/about/ETA.jpg" src="<?=SCRIPTS?>storage/img/about/ETA.jpg" alt="ETA Logo">
							</a>
						</div><!-- #logo end -->

						<div class="header-misc">

							<!-- Top Search
							============================================= -->
							<div id="top-search" class="header-misc-icon">
								<a href="#" id="top-search-trigger"><i class="uil uil-search"></i><i class="bi-x-lg"></i></a>
							</div><!-- #top-search end -->

							

						</div>

						<div class="primary-menu-trigger">
							<button class="cnvs-hamburger" type="button" title="Open Mobile Menu">
								<span class="cnvs-hamburger-box"><span class="cnvs-hamburger-inner"></span></span>
							</button>
						</div>

						<!-- Primary Navigation
						============================================= -->
						<nav class="primary-menu style-6">

							<ul class="menu-container">
							<li class="menu-item">
									<a class="menu-link" href="<?=$this->generatepath('client')?>"><div>Accueil</div></a>
								</li>
								<li class="menu-item">
									<a class="menu-link" href="<?=$this->generatepath('client-about')?>"><div>A Propos</div></a>
									
								</li>
								
								<li class="menu-item">
									<a class="menu-link" href="<?=$this->generatepath('client-admission')?>"><div>Admissions</div></a>
								</li>

								<li class="menu-item">
									<a class="menu-link" href="<?=$this->generatepath('client-program')?>"><div>Programmes</div></a>
								</li>
								
							
								<li class="menu-item">
									<a class="menu-link" href="<?=$this->generatepath('client-galery')?>"><div>Galerie</div></a>
								</li>
								<li class="menu-item">
									<a class="menu-link" href="<?=$this->generatepath('client-contact')?>"><div>Contact</div></a>
								</li>
							</ul>

						</nav><!-- #primary-menu end -->

						<form class="top-search-form" action="search.html" method="get">
							<input type="text" name="q" class="form-control" value="" placeholder="Type &amp; Hit Enter.." autocomplete="off">
						</form>

					</div>
			</div>
			<div class="header-wrap-clone"></div>
		</header><!-- #header end -->