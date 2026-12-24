<!-- //= template/head.html -->

<?php $this->load->view('admin/template/v_head');?>

<link rel="stylesheet" href="<?=ASSETS_PATH?>assets/admin/css/lib/datatables-net/datatables.min.css">
<link rel="stylesheet" href="<?=ASSETS_PATH?>assets/admin/css/separate/vendor/datatables-net.min.css">

<!-- //= template/head-end.html -->
<?php $this->load->view('admin/template/v_head_end');?>

<body class="with-side-menu">

	<!-- //= template/header.html -->
	<?php $this->load->view('admin/template/v_header')?>

	<!-- //= template/side-menu.html -->
	<?php $this->load->view('admin/template/v_sidemenu')?>

	<div class="page-content">
		<div class="container-fluid">
			<header class="section-header">
				<div class="tbl">
					<div class="tbl-row">
						<div class="tbl-cell">
							<h2><?=$this->data['title']?></h2>
						</div>
						<div class="pull-right">
						<button type="button" class="btn btn-danger" onclick="history.back(-1);">Back</button>
						<!-- <a href="#mdlSetting" data-toggle="modal" class="btn btn-primary btn_add_new">Add New Admin</a> -->
						</div>
					</div>
				</div>
			</header>
			<section class="card">
				<div class="card-block">
					<table id="dt_table" class="display table table-bordered" cellspacing="0" width="100%">
						<thead>
							<tr>
								<th>Setting Key</th>
								<th>Setting Value</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tfoot>
							<tr>
                            <th>Setting Key</th>
								<th>Setting Value</th>
								<th>Actions</th>
							</tr>
						</tfoot>
						<tbody></tbody>
					</table>
				</div>
			</section>
		</div>
		<!--.container-fluid-->
	</div>
	<!--.page-content-->

	<!-- //= template/footer.html -->
	<?php $this->load->view('admin/template/v_footer')?>

	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/datatables-net/datatables.min.js"></script>
	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/jqueryui/jquery-ui.min.js"></script>
	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/jquery-validation/jquery.validate.min.js"></script>
	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/jquery-validation/additional-methods.min.js"></script>
	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/bootstrap-sweetalert/sweetalert.min.js"></script>

	<script>
		var dt_table;

		$(document).ready(function () {
			//datatables
			dt_table = $('#dt_table').DataTable({
				// "colReorder": true
				// "processing": true,
				//Feature control the processing indicator.
				"serverSide": true,
				//Feature control DataTables' servermside processing mode.
				"order": [
					[0, 'desc']
				],
				// Initial no order.
				"iDisplayLength": 25,
				// Load data for the table's content from an Ajax source
				"ajax": {
					"url": "admin/Settings/ajax_get_all_smtp_settings",
					"type": "POST",
					"dataType": "json",
					"cache": false,
					"dataSrc": function (jsonData) {
						return jsonData.data;
					},
					error: function (res) {
						console.log(res);
					}
				},

				//            scrollY: "300px",

				//            scrollX: true,

				//            scrollCollapse: true,

				//            scroller: {

				//                loadingIndicator: true

				//            },

				stateSave: true,
				//Set column definition initialisation properties.
				"columnDefs": [
					{
						"targets": [0],
						//first column / numbering column
						"orderable": true,
						//set not orderable
					},

				],

			});

		});

		$(document).on('change', '.filter_by', function () {
			$('#dt_table').DataTable().ajax.reload();
		});

		$('#btn_reset').click(function () {
			$('#frm_filter')[0].reset();
			$('#dt_table').DataTable().ajax.reload();
		});

	</script>

	<script>
		$(document).ready(function () {

			$("#frm_setting").validate({
				rules: {
					setting_key: {
                        required: true,
                        lettersonlys:true
					},
					setting_value: {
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
					var datastring = $(form).serialize();
					console.log(datastring);
					$.post('admin/settings/update', datastring, function (
						response) {
						var response = JSON.parse(response);
						if (response.status) {
							success_sweet_alert(response.response_message);

							$('#frm_setting')[0].reset();
							$('#mdlSetting .close').trigger('click');
							setTimeout(function () {
								$('#dt_table').DataTable().ajax.reload();
							}, 1000);
						} else {
							error_sweet_alert(response.response_message);
						}
					});

				}
			});

			jQuery.validator.addMethod("lettersonlys", function (value, element) {
				return this.optional(element) || /^[a-zA-Z_ ]*$/.test(value);
			}, "Only letters and white space allowed");
		});

	</script>


	<script>
		function reset_form() {
			$('#frm_setting')[0].reset();
			$('.input_error').remove();
			$("#frm_setting #setting_id").val('');
		}

		$(document).on('click', '.btn_add_new', function () {
			reset_form();
		});

		$(document).on('click', '.btn_update', function () {
			reset_form();
			var datastring = 'table='+$(this).attr('data-table');
			datastring += '&id=' + $(this).attr('data-id');
			$.post('ajax/get_table_row', datastring, function (response) {
				var response = JSON.parse(response);
				$('#frm_setting #setting_id').val(response.setting_id);
				$('#frm_setting #setting_key').val(response.setting_key);
				// $('#frm_setting #setting_key').val(response.setting_key.replace(/_/gi, ' '));
				$('#frm_setting #setting_value').val(response.setting_value);
				$("#frm_setting #setting_key").attr('readonly',true);
			});
		});

		$(document).on('click', '.btn_update_status', function () {
			var datastring = 'table=' + $(this).attr('data-table');
			datastring += '&id=' + $(this).attr('data-id');
			datastring += '&status=' + $(this).attr('data-status');
			$.post('ajax/ajax_update_status', datastring, function (response) {
				var response = JSON.parse(response);
				if (response.status) {
					success_sweet_alert(response.response_message);
					$('#dt_table').DataTable().ajax.reload();
				} else {
					error_sweet_alert(response.response_message);
				}
			});
		});


		$(document).on('click', '.btn_delete', function () {

			var datastring = 'table=' + $(this).attr('data-table');
			datastring += '&id=' + $(this).attr('data-id');

			swal({
					title: "Are you sure?",
					text: "Are you sure want to delete record?",
					icon: "warning",
					buttons: true,
					dangerMode: true,
				})
				.then((willDelete) => {
					if (willDelete) {
						$.post('ajax/ajax_delete_table_raw', datastring, function (response) {
							var response = JSON.parse(response);
							if (response.status) {
								success_sweet_alert(response.response_message);
								$('#dt_table').DataTable().ajax.reload();
								setTimeout(() => {
									location=location;
								}, 3000);
							} else {
								error_sweet_alert(response.response_message);
							}
						});

					}
				});

		});

	</script>

<script>

function getAdminUserTypes(){
	$.getJSON('get_options/getAdminUserTypes',function(response){
		$('#mdlSetting #setting_id').append(response.data);
	});
}


getAdminUserTypes();

</script>

 <!-- //= template/foot.html --> -->
<?php $this->load->view('admin/template/v_foot')?>
