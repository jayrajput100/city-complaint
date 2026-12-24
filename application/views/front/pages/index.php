<?php $this->load->view('front/template/header'); ?>
<style>
.hero_single.version_1 {
  height: 620px;
  background: url(<?=$city_data[0]['banner']; ?>) top center no-repeat fixed;
  -webkit-background-size: cover;
  -moz-background-size: cover;
  -o-background-size: cover;
  background-size: cover;
}
@media (max-width: 767px) {
  .hero_single.version_1 {
    background: url(<?=$city_data[0]['banner']; ?>) -300px top no-repeat fixed;
    -webkit-background-size: cover;
    -moz-background-size: cover;
    -o-background-size: cover;
    background-size: cover;
  }
}
</style>
<main>
    <section class="hero_single version_1">
        <div class="wrapper">
            <div class="container">
                <h3><?=$city_data[0]['title'];?></h3>
                <p><?=$city_data[0]['sub_title'];?></p>
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                    <form method="post" action="">
                        <div class="row no-gutters custom-search-input-2">
                            <div class="col-lg-10">
                                <select name="city_area_master_id" id="city_area_master_id" class="wide">
                                    <option value="">Select Area</option>
                                    <?php  foreach($city_area_master as $city_area): ?>
                                        <option value="<?=$city_area['city_area_master_id']; ?>"><?=$city_area['area_name']; ?></option>
                                    <?php endforeach; ?>	
                                </select>
                            </div>
                            <div class="col-lg-2">
                                <input type="submit" value="Search">
                            </div>
                        </div>
                        <!-- /row -->
                    </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
	<!-- /hero_single -->
		
    <div class="container margin_60_35">
        <div class="main_title_3">
                <h2>Top Issues</h2>
                <p>Cum doctus civibus efficiantur in imperdiet deterruisset.</p>
                <a href="#">View all</a>
            </div>
        <div class="row justify-content-center">
            <div class="col-lg-4 col-sm-6">
                <a href="#" class="grid_item">
                    <figure>
                        <img src="<?=ASSETS_PATH?>assets/front/img/box_cat_home_1.jpg" alt="">
                        <div class="info">
                            <small>122 Results</small>
                            <em><i class="icon-comment"></i> 356 Reviews</em>
                            <h3>Road</h3>
                        </div>
                    </figure>
                </a>
            </div>
            <!-- /grid_item -->
            <div class="col-lg-4 col-sm-6">
                <a href="#" class="grid_item">
                    <figure>
                        <img src="<?=ASSETS_PATH?>assets/front/img/box_cat_home_2.jpg" alt="">
                        <div class="info">
                            <small>245 Results</small>
                            <em><i class="icon-comment"></i> 123 Reviews</em>
                            <h3>Police</h3>
                        </div>
                    </figure>
                </a>
            </div>
            <!-- /grid_item -->
            <div class="col-lg-4 col-sm-6">
                <a href="#" class="grid_item">
                    <figure>
                        <img src="<?=ASSETS_PATH?>assets/front/img/box_cat_home_3.jpg" alt="">
                        <div class="info">
                            <small>95 Results</small>
                            <em><i class="icon-comment"></i> 245 Reviews</em>
                            <h3>Garden</h3>
                        </div>
                    </figure>
                </a>
            </div>
            <!-- /grid_item -->
            <div class="col-lg-4 col-sm-6">
                <a href="#" class="grid_item">
                    <figure>
                        <img src="<?=ASSETS_PATH?>assets/front/img/box_cat_home_4.jpg" alt="">
                        <div class="info">
                            <small>123 Results</small>
                            <em><i class="icon-comment"></i> 187 Reviews</em>
                            <h3>Dustbin</h3>
                        </div>
                    </figure>
                </a>
            </div>
            <!-- /grid_item -->
            <div class="col-lg-4 col-sm-6">
                <a href="#" class="grid_item">
                    <figure>
                        <img src="<?=ASSETS_PATH?>assets/front/img/box_cat_home_5.jpg" alt="">
                        <div class="info">
                            <small>92 Results</small>
                            <em><i class="icon-comment"></i> 221 Reviews</em>
                            <h3>Street Lights</h3>
                        </div>
                    </figure>
                </a>
            </div>
            <!-- /grid_item -->
            <div class="col-lg-4 col-sm-6">
                <a href="#" class="grid_item">
                    <figure>
                        <img src="<?=ASSETS_PATH?>assets/front/img/box_cat_home_6.jpg" alt="">
                        <div class="info">
                            <small>92 Results</small>
                            <em><i class="icon-comment"></i> 323 Reviews</em>
                            <h3>Animals</h3>
                        </div>
                    </figure>
                </a>
            </div>
            <!-- /grid_item -->
        </div>
        <!-- /row -->
    </div>
    <!-- /container -->
    
    <div class="bg_color_1">
        <div class="container margin_60">
            <div class="main_title_3">
                <h2>Happy Voices</h2>
                <p>Cum doctus civibus efficiantur in imperdiet deterruisset.</p>
                <a href="#">View all</a>
            </div>
            
            <div id="reccomended" class="owl-carousel owl-theme">
                <div class="item">
                    <div class="review_listing">
                        <div class="clearfix">
                            <figure><img src="<?=ASSETS_PATH?>assets/front/img/avatar1.jpg" alt=""></figure>
                            <span class="rating"><i class="icon_star"></i><i class="icon_star"></i><i class="icon_star"></i><i class="icon_star"></i><i class="icon_star"></i><em>4.50/5.00</em></span>
                            <small>Shops</small>
                        </div>
                        <h3><strong>Jhon Doe</strong> reviewed <a href="#">Fnac</a></h3>
                        <h4>"Avesome Experience"</h4>
                        <p>Et nec tantas accusamus salutatus, sit commodo veritus te</p>
                        <ul class="clearfix">
                            <li><small>Published: 26.08.2018</small></li>
                            <li><a href="#" class="btn_1 small">Read review</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="item">
                    <div class="review_listing">
                        <div class="clearfix">
                            <figure><img src="<?=ASSETS_PATH?>assets/front/img/avatar2.jpg" alt=""></figure>
                            <span class="rating"><i class="icon_star"></i><i class="icon_star"></i><i class="icon_star"></i><i class="icon_star empty"></i><i class="icon_star empty"></i><em>4.50/5.00</em></span>
                            <small>Shops</small>
                        </div>
                        <h3><strong>Marika</strong> reviewed <a href="#">Fnac</a></h3>
                        <h4>"Great products"</h4>
                        <p>Et nec tantas accusamus salutatus, sit commodo veritus te</p>
                        <ul class="clearfix">
                            <li><small>Published: 26.08.2018</small></li>
                            <li><a href="#" class="btn_1 small">Read review</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="item">
                    <div class="review_listing">
                        <div class="clearfix">
                            <figure><img src="<?=ASSETS_PATH?>assets/front/img/avatar3.jpg" alt=""></figure>
                            <span class="rating"><i class="icon_star"></i><i class="icon_star"></i><i class="icon_star"></i><i class="icon_star"></i><i class="icon_star empty"></i><em>4.50/5.00</em></span>
                            <small>Shops</small>
                        </div>
                        <h3><strong>Lukas Lee</strong> reviewed <a href="#">Fnac</a></h3>
                        <h4>"Excellent Support"</h4>
                        <p>Et nec tantas accusamus salutatus, sit commodo veritus te</p>
                        <ul class="clearfix">
                            <li><small>Published: 26.08.2018</small></li>
                            <li><a href="#" class="btn_1 small">Read review</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="item">
                    <div class="review_listing">
                        <div class="clearfix">
                            <figure><img src="<?=ASSETS_PATH?>assets/front/img/avatar4.jpg" alt=""></figure>
                            <span class="rating"><i class="icon_star"></i><i class="icon_star"></i><i class="icon_star"></i><i class="icon_star"></i><i class="icon_star"></i><em>4.50/5.00</em></span>
                            <small>Shops</small>
                        </div>
                        <h3><strong>Margaret</strong> reviewed <a href="#">Fnac</a></h3>
                        <h4>"Perfect"</h4>
                        <p>Et nec tantas accusamus salutatus, sit commodo veritus te</p>
                        <ul class="clearfix">
                            <li><small>Published: 26.08.2018</small></li>
                            <li><a href="#" class="btn_1 small">Read review</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="item">
                    <div class="review_listing">
                        <div class="clearfix">
                            <figure><img src="<?=ASSETS_PATH?>assets/front/img/avatar5.jpg" alt=""></figure>
                            <span class="rating"><i class="icon_star"></i><i class="icon_star"></i><i class="icon_star"></i><i class="icon_star"></i><i class="icon_star empty"></i><em>4.50/5.00</em></span>
                            <small>Shops</small>
                        </div>
                        <h3><strong>Mark Twain</strong> reviewed <a href="#">Fnac</a></h3>
                        <h4>"Shipping Very Fast"</h4>
                        <p>Et nec tantas accusamus salutatus, sit commodo veritus te</p>
                        <ul class="clearfix">
                            <li><small>Published: 26.08.2018</small></li>
                            <li><a href="#0" class="btn_1 small">Read review</a></li>
                        </ul>
                    </div>
                </div>

            </div>
            <!-- /carousel -->
        </div>
    <!-- /container -->
    </div>
    <!-- /bg_color_1 -->
    
        
    <div class="call_section">
        <div class="container margin_80_55">
            <div class="row justify-content-center">
                <div class="col-xl-5 col-lg-6">
                    <img alt="" class="img-fluid" src="<?=ASSETS_PATH?>assets/front/img/graphic_home_1.svg">
                </div>
                <div class="col-xl-5 col-lg-6 pt-lg-5">
                    <h3>Let's Help You</h3>
                    <p>Vanno is a review platform open to everyone. Share your experiences to help others make better choices, and help companies up their game. Our mission is to bring people and companies together to create experiences for everyone.</p>
                    <p><a class="btn_1 add_top_10 wow bounceIn" href="#" data-wow-delay="0.5s">Join Vanno Now!</a></p>
                </div>
            </div>
        </div>
        <!-- /container -->
    </div>
    <!-- /call_section -->
    
</main>
<!-- /main -->
<?php
    $this->load->view('modals/front_user_modals');
    $this->load->view('front/template/footer');
?>

