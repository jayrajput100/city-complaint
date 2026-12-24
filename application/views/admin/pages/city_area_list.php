<!-- //= template/head.html -->
<?php $this->load->view('admin/template/v_head');?>

<link rel="stylesheet" href="<?=ASSETS_PATH?>assets/admin/css/lib/datatables-net/datatables.min.css">
<link rel="stylesheet" href="<?=ASSETS_PATH?>assets/admin/css/separate/vendor/datatables-net.min.css">

<style>
    .ui-sortable tr {
		cursor: move
	}
</style>

<!-- //= template/head-end.html -->
<?php 
   $this->load->view('admin/template/v_head_end');
?>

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
						<?php 
						$permission=validate_permission('city-area-list');
				        //print_r($permission);
						if(in_array('add',$permission)): ?>
						<div class="pull-right">
							<button type="button" class="btn btn-danger" onclick="history.back(-1);">Back</button>
							<a href="#mdl_city_area" data-toggle="modal" class="btn btn-primary" id="add_btn">Add City Area</a>
						</div>
					    <?php endif; ?>	
					</div>
				</div>
			</header>
			<section class="card">
				<div class="card-block">
				  <div class="table-responsive">
					<table id="dt_city_area" class="display table table-bordered" cellspacing="0" width="100%">
						<thead>
							<tr>
								<th>Area Name</th>
								<th>City Name</th>
								<th>Description</th>
								<th>Status</th>
								<th >Actions</th>
							</tr>
						</thead>
						<tfoot>
							<tr>
								<th>Area Name</th>
								<th>City Name</th>
								<th>Description</th>
								<th>Status</th>
								<th >Actions</th>
							</tr>
						</tfoot>
						<tbody></tbody>
					</table>
				  </div>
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

	<script>
		var dt_table;
		$(document).ready(function () {
			//datatables
			dt_table = $('#dt_city_area').DataTable({
				//Feature control the processing indicator.
				"serverSide": true,
				//Feature control DataTables' servermside processing mode.
				"order": [
					[0, 'desc']
				],
				"iDisplayLength": 25,
				// Load data for the table's content from an Ajax source
				"ajax": {
					"url": "admin/Location/ajax_get_all_city_area",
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
		
		$('#add_btn').click(function () 
		{
			$('#frm_city_area_master')[0].reset();
			$('#city_area_id').val('');
			$('#city_id').select2().select2("val");

			
		});

		$(document).on('change', '.filter_by', function () {
			$('#dt_city_area').DataTable().ajax.reload();
		});
	
		$(document).on('click', '.btn_update', function () {
			var datastring = 'table='+$(this).attr('data-table');
			datastring += '&id=' + $(this).attr('data-id');
			$.post('ajax/get_table_row', datastring, function (response) {
				var response = JSON.parse(response);
				$('#city_area_id').val(response.city_area_master_id);
				$('#id').val(response.city_area_master_id);
				$('#city_area_id_status_id').val(response.status);
				$('#city_id').val(response.city_master_id);
				$('#city_id').select2({
                   data : response.city_master_id,
                }).select2('val',response.city_master_id);

				if(response.status==1)
				{
					$('#city_area_status_value').prop('checked', true); 
				}
				else
				{
					$('#city_area_status_value').prop('checked', false); 
				} 

				$('#area_name').val(response.area_name);
				$('#description').val(response.description);

				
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
					$('#dt_city_area').DataTable().ajax.reload();
				} else {
					error_sweet_alert(response.response_message);
				}
			});
		});

		$(document).on('click', '.btn_delete', function () {
			var datastring = 'table=' + $(this).attr('data-table');
			datastring += '&id=' + $(this).attr('data-id');
			swal(
				{
					title: "Are you sure?",
					text: "want to delete City Area!!",
					type: "warning",
					showCancelButton: true,
					confirmButtonClass: "btn-success",
					confirmButtonText: "Yes",
					cancelButtonText: "No",
					closeOnConfirm: false,
					closeOnCancel: true
				},
				function(isConfirm) 
				{
					if (isConfirm) 
					{
						$.post('ajax/ajax_delete_table_raw', datastring, function (response) {
							var response = JSON.parse(response);
							if (response.status) {
								success_sweet_alert(response.response_message);
								$('#dt_city_area').DataTable().ajax.reload();
							} else {
								error_sweet_alert(response.response_message);
							}
						});
					}
				}
			);
		});
    </script>

 <!-- //= template/foot.html -->
<?php 
    $this->load->view('modals/location_modals');
	$this->load->view('admin/template/v_foot'); 
?>
