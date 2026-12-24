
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
					</div>
				</div>
			</header>
			<section class="card">
				<div class="card-block">
					<table id="dt_admin_list" class="display table table-bordered" cellspacing="0" width="100%">
						<thead>
						<tr>
							<th>Name</th>
							<th>User Type</th>
							<th>Email</th>
							<th>Status</th>
							<th>Action</th>
						</tr>
						</thead>
						<tfoot>
						<tr>
							<th>Name</th>
							<th>User Type</th>
							<th>Email</th>
							<th>Status</th>
							<th>Action</th>
						</tr>
						</tfoot>
						<tbody></tbody>
					</table>
				</div>
			</section>
		</div><!--.container-fluid-->
	</div>
	<!--.page-content-->

	<!-- //= template/footer.html -->
	<?php $this->load->view('admin/template/v_footer')?>

	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/datatables-net/datatables.min.js"></script>

	<!-- <script>
		$(function() {
			$('#dt_admin_user').DataTable({
				responsive: true
			});
		});
	</script> -->



<script>

	var dt_table;

    $(document).ready(function () {
        //datatables
        dt_table = $('#dt_admin_list').DataTable({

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

                "url": "admin/admin_list/ajax_get_all_admin_user",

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
        $('#dt_admin_list').DataTable().ajax.reload();
    });

    $('#btn_reset').click(function () {
        $('#frm_filter')[0].reset();
        $('#dt_admin_list').DataTable().ajax.reload();

    });
</script>


<!-- //= template/foot.html -->
<?php $this->load->view('admin/template/v_foot')?>
