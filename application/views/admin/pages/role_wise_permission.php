<!-- //= template/head.html -->
<?php $this->load->view('admin/template/v_head');?>

<!-- //= template/head-end.html -->
<?php $this->load->view('admin/template/v_head_end');?>

<style>
	.parent_row {
		margin-bottom: 10;
		border-bottom: 1px solid #ddd;
		padding-top: 10px;
		padding-bottom: 10px;
	}

	.chk_permission {
		margin-right: 20px;
		margin-top: 20px;
	}

	.dv_module_name {
		border-right: 1px solid #ddd;
	}

	.dv_access {
		padding-left: 40px;
	}

</style>

<?php $data = $this->data;?>

<body class="with-side-menu">

	<!-- //= template/header.html -->
	<?php $this->load->view('admin/template/v_header');?>

	<!-- //= template/side-menu.html -->
	<?php $this->load->view('admin/template/v_sidemenu');?>

	<div class="page-content">
		<div class="container-fluid">
			<header class="section-header">
				<div class="tbl">
					<div class="tbl-row">
						<div class="tbl-cell">
							<h3><?=$data['title'] . ' - ' . $data['admin_usertype']['user_type']?></h3>
						</div>

						<div class="pull-right">
							<button type="button" class="btn btn-danger" onclick="history.back(-1);">Back</button>
						</div>
					</div>
				</div>
			</header>

			<section class="card box-typical-full-height">
				<div class="card-block">

					<?php if (isset($data['admin_module'])): ?>

					<?php foreach ($data['admin_module'] as $row): ?>

					<div class="row parent_row">

						<div class="col-md-3 col-sm-3 dv_module_name">
							<label class=""><?=$row['module_name']?></label>
						</div>

						<div class="col-md-7 col-sm-7 dv_access">

							<input type="hidden" name="<?=$row['admin_module_id']?>" />

							<?php $operations = explode("|", $row['operations'])?>

							<?php if ($operations): ?>

							<div class="row">
								<?php foreach ($operations as $operation): ?>
								<div class="col-xs-3 chk_permission">
									<div class="checkbox-toggle -large ">
										<input type="checkbox" id="check-toggle-<?=$row['admin_module_id'] . '-' . $operation?>"
											name="<?=$data['admin_usertype']['admin_usertype_id'] . '-' . $row['admin_module_id'] . '-' . $operation?>" value="1" />
										<label for="check-toggle-<?=$row['admin_module_id'] . '-' . $operation?>"><?=ucfirst($operation)?></label>
									</div>
								</div>
								<?php endforeach;?>
							</div>

							<?php endif;?>

						</div>
					</div>


					<?php endforeach;?>

					<?php endif;?>

					<!--.row-->
				</div>
				<!--.row-->
		</div>
		</section>
	</div>
	<!--.container-fluid-->
	</div>
	<!--.page-content-->

	<!-- //= template/footer.html -->
	<?php $this->load->view('admin/template/v_footer');?>

	<script src="<?=ASSETS_PATH?>assets/admin/js/lib/bootstrap-sweetalert/sweetalert.min.js"></script>

	<script>
		$('.dv_access input:checkbox').change(function () {
            var name=$(this).prop('name');
			var name_split = name.split("-");
			
			var view_name=$("#check-toggle-"+name_split[1]+"-view").prop('name');
			var add_name=$("#check-toggle-"+name_split[1]+"-add").prop('name');
			var edit_name=$("#check-toggle-"+name_split[1]+"-edit").prop('name');
			var delete_name=$("#check-toggle-"+name_split[1]+"-delete").prop('name');
            
			var view_id="#check-toggle-"+name_split[1]+"-view";
			var add_id="#check-toggle-"+name_split[1]+"-add";
			var edit_id="#check-toggle-"+name_split[1]+"-edit";
			var delete_id="#check-toggle-"+name_split[1]+"-delete";
            
			var add_name_length = $("#check-toggle-"+name_split[1]+"-add:checkbox:checked").length;
            var edit_name_length = $("#check-toggle-"+name_split[1]+"-edit:checkbox:checked").length;
            var delete_name_length = $("#check-toggle-"+name_split[1]+"-delete:checkbox:checked").length;
			
			if (this.checked == true) 
			{
				var status = 1;
				if(add_name_length>0 || edit_name_length>0 || delete_name_length>0)
				{
					$(view_id).prop("checked", true);
					
					var datastring = 'status=' + status;
					datastring += '&name=' + view_name;
					$.post('ajax_admin/update_role_permission', datastring, function (response) {}); 
				}
				var datastring = 'status=' + status;
			    datastring += '&name=' + name;
			    $.post('ajax_admin/update_role_permission', datastring, function (response) {});
			
			}
			else
			{
				var status = 0;
				if(name_split[2]=="view")
				{
                    $(add_id).prop("checked", false);
					$(edit_id).prop("checked", false);
					$(delete_id).prop("checked", false);
                    
					var datastring = 'status=' + status;
					datastring += '&name=' + add_name;
					$.post('ajax_admin/update_role_permission', datastring, function (response) {}); 
	                
					var datastring = 'status=' + status;
					datastring += '&name=' + edit_name;
					$.post('ajax_admin/update_role_permission', datastring, function (response) {}); 
	                
					var datastring = 'status=' + status;
					datastring += '&name=' + delete_name;
					$.post('ajax_admin/update_role_permission', datastring, function (response) {}); 
	
				}
				var datastring = 'status=' + status;
			    datastring += '&name=' + name;
			    $.post('ajax_admin/update_role_permission', datastring, function (response) {});
			}
            
		});

		$(document).ready(function(){
		    $('.chk_all').toggle(function () {
					console.log($(this).val());
		            $(this).parent('.parent_row').find('.dv_access checkbox').attr('Checked','Checked');
		        },function () {
					console.log($(this).val());
		            $(this).parent('.parent_row').find('.dv_access checkbox').removeAttr('Checked');
		        }
		    );
		});


		$(document).ready(function(){
			var url="ajax_admin/get_role_wise_permission/<?=$data['admin_usertype']['admin_usertype_id']?>";
			$.getJSON(url,function(response){
				if(response.status){
					var data=response.data;
					for(var i in data){
						var ele=data[i].admin_usertype_id+'-'+data[i].admin_module_id+'-'+data[i].operation;
						$('input[name="'+ele+'"]').attr('checked','checked');
					}
				}
           });
		});

	</script>

	<!-- //= template/foot.html -->
	<?php $this->load->view('admin/template/v_foot');?>
