<!DOCTYPE html>
<html>

<head lang="en">
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
	<meta http-equiv="x-ua-compatible" content="ie=edge">

	<title><?=(isset($title)) ? $title : SITE_TITLE?></title>
	<base href="<?=SITE_URL?>" ?>

	<link href="<?=ASSETS_PATH?>assets/admin/img/favicon.144x144.png" rel="apple-touch-icon" type="image/png"
		sizes="144x144">
	<link href="<?=ASSETS_PATH?>assets/admin/img/favicon.114x114.png" rel="apple-touch-icon" type="image/png"
		sizes="114x114">
	<link href="<?=ASSETS_PATH?>assets/admin/img/favicon.72x72.png" rel="apple-touch-icon" type="image/png"
		sizes="72x72">
	<link href="<?=ASSETS_PATH?>assets/admin/img/favicon.57x57.png" rel="apple-touch-icon" type="image/png">
	<link href="<?=ASSETS_PATH?>assets/admin/img/favicon.png" rel="icon" type="image/png">
	<link href="<?=ASSETS_PATH?>assets/admin/img/favicon.ico" rel="shortcut icon">

	<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
	<!--[if lt IE 9]>
	<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
	<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	<![endif]-->

	<link rel="stylesheet" href="<?=ASSETS_PATH?>assets/admin/css/lib/font-awesome/font-awesome.min.css">
	<link rel="stylesheet" href="<?=ASSETS_PATH?>assets/admin/css/lib/bootstrap/bootstrap.min.css">
	<link rel="stylesheet" href="<?=ASSETS_PATH?>assets/admin/css/main.css">

    <link rel="stylesheet" href="<?=ASSETS_PATH?>assets/admin/css/separate/pages/login.min.css">

	<link rel="stylesheet" href="<?=ASSETS_PATH?>assets/admin/css/custom.css">
	
    <link rel="stylesheet" href="<?=ASSETS_PATH?>assets/admin/css/lib/bootstrap-sweetalert/sweetalert.css">

</head>


<body>

	<div class="page-center">
		<div class="page-center-in">
			<div class="container-fluid">
				<?php echo form_open('#', array('name' => 'frm_signin', 'id' => 'frm_signin', 'class' => 'sign-box')); ?>
				<!-- <form class="sign-box" action="admin/dashboard"> -->
				<div class="sign-avatar">
					<img src="<?=ASSETS_PATH?>assets/admin/img/avatar-sign.png" alt="">
				</div>
				<header class="sign-title">Sign In</header>
				<div class="form-group">
					<input type="text" name="email" class="form-control" placeholder="E-Mail or Phone" />
				</div>
				<div class="form-group">
					<input type="password" name="password" class="form-control" placeholder="Password" />
				</div>
				<div class="form-group">
					<div class="checkbox float-left">
						<input type="checkbox" id="signed-in" />
						<label for="signed-in">Keep me signed in</label>
					</div>
					<div class="float-right reset">
						<a href="admin-reset-password">Reset Password</a>
					</div>
				</div>
				<button type="submit" class="btn btn-rounded" id="btnSignIn">Sign in</button>
				<!-- <p class="sign-note">New to our website? <a href="sign-up.html">Sign up</a></p> -->
				<!--<button type="button" class="close">
                        <span aria-hidden="true">&times;</span>
                    </button>-->
				<?php form_close();?>
			</div>
		</div>
	</div>
	<!--.page-center-->

	<!-- Scripts -->
	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/jquery/jquery-3.2.1.min.js"></script>
	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/popper/popper.min.js"></script>
	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/tether/tether.min.js"></script>
	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/bootstrap/bootstrap.min.js"></script>
	<script src="<?=ASSETS_PATH?>assets/admin/js/plugins.js"></script>

	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/jquery-validation/jquery.validate.min.js"></script>
	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/jquery-validation/additional-methods.min.js"></script>
	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/bootstrap-sweetalert/sweetalert.min.js"></script>
	<script src="<?=ASSETS_PATH?>assets/admin/js/custom/functions.js"></script>

	<script>
		$(document).ready(function () {

			$("#frm_signin").validate({
				rules: {
					email: {
						required: true,
						email: true
					},
					password: {
						required: true,
					},
				},
				onfocusout: function (element) {
					this.element(element);
				},
				errorElement: "p",
				errorPlacement: function (error, element) {
					error.appendTo(element.parent());
				},
				submitHandler: function (form) {
					// some other code
					// maybe disabling submit button
                    // then:
                    // $(form).submit();
					var datastring=$(form).serialize();

                    $.post('admin/login/ajaxSignIn',datastring,function(response){
						var response=JSON.parse(response);
                        if(response.status){
							success_sweet_alert(response.response_message);
							setTimeout(function () {
								location = response.redirectTo;
							}, 3000);
                        }else{
							error_sweet_alert(response.response_message);
						}
					});

					return false;

				}
			});
		});

	</script>

</body>

</html>
