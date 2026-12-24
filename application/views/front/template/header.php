<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
	<meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?=(isset($title)) ? $title : SITE_TITLE?></title>
    <base href="<?=SITE_URL?>" ?>

    <!-- Favicons-->
    <link rel="shortcut icon" href="<?=ASSETS_PATH ?>assets/front/img/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" type="image/x-icon" href="<?=ASSETS_PATH ?>assets/front/img/apple-touch-icon-57x57-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="72x72" href="<?=ASSETS_PATH ?>assets/front/img/apple-touch-icon-72x72-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="114x114" href="<?=ASSETS_PATH ?>assets/front/img/apple-touch-icon-114x114-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="144x144" href="<?=ASSETS_PATH ?>assets/front/img/apple-touch-icon-144x144-precomposed.png">

    <!-- GOOGLE WEB FONT -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">

    <!-- BASE CSS -->
    <link href="<?=ASSETS_PATH?>assets/front/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?=ASSETS_PATH?>assets/front/css/style.css" rel="stylesheet">
	<link href="<?=ASSETS_PATH?>assets/front/css/vendors.css" rel="stylesheet">

    <!-- YOUR CUSTOM CSS -->
    <link href="<?=ASSETS_PATH?>assets/front/css/custom.css" rel="stylesheet">
	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/jquery/jquery-3.2.1.min.js"></script>
    
</head>
<body>
  <div id="page">
    <!-- /header -->  
	<header class="header menu_fixed">
		<div id="logo">
			<a href="">
				<img src="<?=ASSETS_PATH?>assets/front/img/web_logo_w.png" width="176" height="50" alt="" class="logo_normal">
				<img src="<?=ASSETS_PATH?>assets/front/img/web_logo_b.png" width="176" height="50" alt="" class="logo_sticky">
			</a>
		</div>
		<ul id="top_menu">
			<li><a href="#" class="btn_top company"><?=$location[6]; ?></a></li>
			<li><a href="#" class="btn_top">Post a complaint</a></li>
			<?php if($this->session->userdata('user_master_id')!==""){ ?>
			    <li class="dropdown">
					<a href="#" class="dropdown-toggle btn_top" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span><i class="icon-user"></i><?=$this->session->userdata('user_fname') . ' ' . $this->session->userdata('user_lname'); ?></span></a>
                    <ul class="dropdown-menu dropdown-menu-right" style="background:#122c7d;">
                        <a class="dropdown-item btn_top" href="#sign-in-dialog" id="sign-in"><small><i class="icon-user-1"></i> <strong>Profile</strong></small></a>
                        <a class="dropdown-item btn_top" href="logout"><small><i class="icon-logout"></i><strong>Logout</strong></small></a>
                    </ul>
                </li>
			<?php } else { ?>
              <li><a href="#sign-in-dialog" id="sign-in" class="login" title="Sign In">Sign In</a></li>
			<?php } ?>
		</ul>
		<!-- /top_menu -->
		<a href="#menu" class="btn_mobile">
			<div class="hamburger hamburger--spin" id="hamburger">
				<div class="hamburger-box">
					<div class="hamburger-inner">
					</div>
				</div>
			</div>
		</a>
		<!-- /btn_mobile -->
		<nav id="menu" class="main-menu">
			
		</nav>
	</header>
	<!-- /header -->