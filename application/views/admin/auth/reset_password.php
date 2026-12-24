<!DOCTYPE html>
<html>
<head lang="en">
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <title><?=(isset($title)) ? $title : SITE_TITLE?></title>
	<base href="<?=SITE_URL?>" ?>

	<link href="<?=ASSETS_PATH?>assets/admin/img/favicon.144x144.png" rel="apple-touch-icon" type="image/png" sizes="144x144">
	<link href="<?=ASSETS_PATH?>assets/admin/img/favicon.114x114.png" rel="apple-touch-icon" type="image/png" sizes="114x114">
	<link href="<?=ASSETS_PATH?>assets/admin/img/favicon.72x72.png" rel="apple-touch-icon" type="image/png" sizes="72x72">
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

    <!-- Scripts -->
    <script src="<?=ASSETS_PATH?>assets/admin/js/lib/jquery/jquery-3.2.1.min.js"></script>
    <script src="<?=ASSETS_PATH?>assets/admin/js/lib/popper/popper.min.js"></script>
    <script src="<?=ASSETS_PATH?>assets/admin/js/lib/tether/tether.min.js"></script>
    <script src="<?=ASSETS_PATH?>assets/admin/js/lib/bootstrap/bootstrap.min.js"></script>
    <script src="<?=ASSETS_PATH?>assets/admin/js/plugins.js"></script>

    <style>
        .error{
            color:red !important;
        }
    </style>
</head>

<body>
    <div class="page-center">
        <div class="page-center-in">
            <div class="container-fluid">
				<?php echo form_open('#', array('name' => 'frm_forgot_password', 'id' => 'frm_forgot_password', 'class' => 'sign-box')); ?>
                    <!--<div class="sign-avatar">
                        <img src="img/avatar-sign.png" alt="">
                    </div>-->
                    <header class="sign-title">Reset Password</header>
                    <div class="form-group">
                        <input type="text" name="email" class="form-control" placeholder="E-Mail or Phone"/>
                    </div>
                    <button type="submit" class="btn btn-rounded" id="btnSubmit">Reset</button>
                    or <a href="admin/login">Sign in</a>
                </form>
            </div>
        </div>
    </div>
    <!--.page-center-->


	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/jquery-validation/jquery.validate.min.js"></script>
	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/jquery-validation/additional-methods.min.js"></script>
	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/bootstrap-sweetalert/sweetalert.min.js"></script>

	<script>
		$(document).ready(function () {

			$("#frm_forgot_password").validate({
				rules: {
					email: {
						required: true,
						email: true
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

                    var btnText=$('#btnSubmit').html();
                    $('#btnSubmit').html('wait...');
                    $('#btnSubmit').attr('disabled',true);

                    $.post('ajax_admin/ajaxRestPassowrd',datastring,function(response){
						var response=JSON.parse(response);
                        if(response.status){

                            $('#btnSubmit').attr('disabled',false);
                            $('#btnSubmit').html(btnText);

							success_sweet_alert(response.response_message);

							setTimeout(function () {
								location = 'admin/login';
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
