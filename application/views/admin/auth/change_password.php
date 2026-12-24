<!-- //= template/head.html -->
<?php $this->load->view('admin/template/v_head');?>

<!-- //= template/head-end.html -->
<?php $this->load->view('admin/template/v_head_end');?>

<body class="with-side-menu">

	<!-- //= template/header.html -->
	<?php $this->load->view('admin/template/v_header');?>

	<!-- //= template/side-menu.html -->
	<?php $this->load->view('admin/template/v_sidemenu');?>

	<?php $data = $this->data;?>

	<div class="page-content">
		<div class="container-fluid">
			<header class="section-header">
				<div class="tbl">
					<div class="tbl-row">
						<div class="tbl-cell">
							<h2><?=$data['title']?></h2>
						</div>
					</div>
				</div>
			</header>

			<div class="row">
				<div class="col-lg-6 ks-panels-column-section">
					<div class="card">
						<div class="card-block">
							<?php echo form_open('#', array('name' => 'frm_change_password', 'id' => 'frm_change_password', 'class' => 'sign-box')); ?>

							<div class="form-group">
								<div class="fl-flex-label">
									<input type="password" name="old_password" class="form-control" id="default-input"
										placeholder="Old password" required>
								</div>
							</div>
							<div class="form-group">
								<div class="fl-flex-label">
									<input type="password" name="password" class="form-control" id="password"
										placeholder="New password" required>
								</div>
							</div>
							<div class="form-group">
								<div class="fl-flex-label">
									<input type="password" name="confirm_password" class="form-control"
										id="confirm_password" placeholder="Confirm new password" required>
								</div>
							</div>

							<button type="submit" class="btn btn-rounded" id="btnSubmit">Sign in</button>

                            <?php form_close();?>

						</div>
					</div>
				</div>

			</div>
		</div>
	</div>
	<!--.page-content-->

	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/jquery-validation/jquery.validate.min.js"></script>
	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/jquery-validation/additional-methods.min.js"></script>
	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/bootstrap-sweetalert/sweetalert.min.js"></script>

	<script>
		$(document).ready(function () {

			$("#frm_change_password").validate({
				rules: {
					old_password: {
						required: true,
					},
					password: {
						required: true,
						pwcheck: true,
						minlength: 6
					},
					confirm_password: {
						required: true,
						pwcheck: true,
						minlength: 6,
						equalTo: '#password'
					},
				},
				messages: {
					password: {
						pwcheck: "Password must have at least 1 uppercase, 1 lowercase, 1 digit, Allowed Characters A-z a-z 0-9 @#*_-.!"
					},
					confirm_password: {
						pwcheck: "Password must have at least 1 uppercase, 1 lowercase, 1 digit, Allowed Characters A-z a-z 0-9 @#*_-.!"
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
					var datastring = $(form).serialize();
					$.post('ajax_admin/ajaxChangePassword', datastring, function (response) {
						var response = JSON.parse(response);
						if (response.status) {
							$(form)[0].reset();
							success_sweet_alert(response.response_message);
						} else {
							error_sweet_alert(response.response_message);
						}
					});
					return false;
				}
			});

			$.validator.addMethod("pwcheck", function (value) {
				// consists of only these = A-Za-z0-9\d=!\-@#._*
				// has a lowercase letter
				// has a digit
				return /^[A-Za-z0-9\d=!\-@#._*]*$/.test(value) &&
					/[A-Z]/.test(value) &&
					/[a-z]/.test(value) &&
					/\d/.test(value)
			});
		});

	</script>


	<!-- //= template/footer.html -->
	<?php $this->load->view('admin/template/v_footer');?>

	<!-- //= template/foot.html -->
	<?php $this->load->view('admin/template/v_foot');?>
