<!-- //= template/head.html -->

<?php $this->load->view('admin/template/v_head');?>

<link rel="stylesheet" href="<?=ASSETS_PATH?>assets/admin/css/lib/datatables-net/datatables.min.css">
<link rel="stylesheet" href="<?=ASSETS_PATH?>assets/admin/css/separate/vendor/datatables-net.min.css">

<style>
	.ui-sortable tr {
		cursor: move
	}

</style>

<?php $parent_id = isset($this->data['parent_id']) ? $this->data['parent_id'] : '';?>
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
							<a href="#mdlAddNewModule" data-toggle="modal" class="btn btn-primary btn_add_new">Add New
								Module</a>
						</div>
					</div>
				</div>
			</header>
			<section class="card">
				<div class="card-block">
					<table id="dt_module_setting" class="display table table-bordered" cellspacing="0" width="100%">
						<thead>
							<tr>
								<th>Module Name</th>
								<th>Icon</th>
								<th>Operations</th>
								<th>Routing</th>
								<th>Ordering</th>
								<th>Status</th>
								<th>Action</th>
							</tr>
						</thead>
						<tfoot>
							<tr>
								<th>Module Name</th>
								<th>Icon</th>
								<th>Operations</th>
								<th>Routing</th>
								<th>Ordering</th>
								<th>Status</th>
								<th>Action</th>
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
			dt_table = $('#dt_module_setting').DataTable({

				// "colReorder": true

				// "processing": true,

				//Feature control the processing indicator.

				"serverSide": true,

				//Feature control DataTables' servermside processing mode.

				"order": [
					[4, 'ASC']
				],

				// Initial no order.

				"iDisplayLength": 25,

				// Load data for the table's content from an Ajax source

				"ajax": {

					"url": "admin/module_setting/ajax_get_all_modules",

					"type": "POST",

					"dataType": "json",

					"data": {
						"parent_id": "<?=$parent_id?>"
					},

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

				// stateSave: true,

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

			// Drag & Drop sort ordering
			$('#dt_module_setting tbody').sortable({
				axis: 'y',
				update: function (event, ui) {
					var datastring = $(this).sortable('serialize');
					datastring += "&parent_id=<?=$parent_id?>"
					$.post('admin/module_setting/reorder_module_setting', datastring, function (
						response) {
						$('#dt_module_setting').DataTable().ajax.reload();
					});
				}
			});
		});

		$(document).on('change', '.filter_by', function () {
			$('#dt_module_setting').DataTable().ajax.reload();
		});

		$('#btn_reset').click(function () {
			$('#frm_filter')[0].reset();
			$('#dt_module_setting').DataTable().ajax.reload();
		});

	</script>

	<script>
		$(document).ready(function () {

			$("#frmSaveModuleSettings").validate({
				rules: {
					module_name: {
						required: true,
						moduleName: true,
					},
					icon: {
						required: $('#parent_id').val() ? false : true,
					},
					operations: {
						required: true,
					},
				},
				// messages: {
				// 	module_name: {
				// 		moduleName: "Enter only uppercase, lowercase and Allowed Characters is &"
				// 	},
				// },

				onfocusout: function (element) {
					this.element(element);
				},
				errorElement: "p",
				errorPlacement: function (error, element) {
					error.appendTo(element.parent());
				},
				submitHandler: function (form) {
					console.log(form);
					// some other code
					// maybe disabling submit button
					// then:
					// $(form).submit();
					var datastring = $(form).serialize();
					console.log(datastring);
					$.post('admin/module_setting/ajaxSaveModuleSettings', datastring, function (
						response) {
						console.log(response);
						var response = JSON.parse(response);
						if (response.status) {
							success_sweet_alert(response.response_message);

							$('#frmSaveModuleSettings')[0].reset();
							$('#mdlAddNewModule .close').trigger('click');
							$('#frmSaveModuleSettings #operations').val('');
                $('#frmSaveModuleSettings #operations').trigger('change');
							setTimeout(function () {
								$('#dt_module_setting').DataTable().ajax.reload();
							}, 1000);
						} else {
							error_sweet_alert(response.response_message);
						}
					});

				}
			});

			jQuery.validator.addMethod("moduleName", function (value, element) {
				return this.optional(element) || /^[a-zA-Z& ]*$/.test(value);
			},"Enter valid module name");

			jQuery.validator.addMethod("lettersonlys", function (value, element) {
				return this.optional(element) || /^[a-zA-Z ]*$/.test(value);
			}, "Only letters and white space allowed");

		});

	</script>

	<script>
		function reset_form() {
			$('#frmSaveModuleSettings')[0].reset();
			$('.input_error').remove();
			$("#frmSaveModuleSettings #admin_module_id").val('');
		}

		$(document).on('click', '.btn_add_new', function () {
			reset_form();
		});

		$(document).on('click', '.btn_update', function () {

			reset_form();
			var datastring = 'table=admin_module';
			datastring += '&id=' + $(this).attr('data-id');

			$.post('ajax/get_table_row', datastring, function (response) {

				var response = JSON.parse(response);
				var operations = (response.operations).split('|');
				console.log(operations);

				$('#frmSaveModuleSettings #parent_id').val(response.parent_id);
				$('#frmSaveModuleSettings #admin_module_id').val(response.admin_module_id);
				$('#frmSaveModuleSettings #module_name').val(response.module_name);
				$('#frmSaveModuleSettings #icon').val(response.icon);
				$('#frmSaveModuleSettings #operations').val(operations);
                $('#frmSaveModuleSettings #operations').trigger('change');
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
					$('#dt_module_setting').DataTable().ajax.reload();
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
								$('#dt_module_setting').DataTable().ajax.reload();
								setTimeout(() => {
									location = location;
								}, 3000);
							} else {
								error_sweet_alert(response.response_message);
							}
						});

					}
				});

		});

	</script>

	<!-- //= template/foot.html -->
	<?php $this->load->view('admin/template/v_foot')?>
