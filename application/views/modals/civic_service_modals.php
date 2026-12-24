<!-- Civic Service MODAL -->
<div class="modal fade" id="mdl_civic_service">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header"> 
                <h4 class="modal-title"><?=$this->data['modal_title']; ?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
			<div class="modal-body">
			  <form id="frm_civic_service" method="post" enctype="multipart/form-data">        
					<input type="hidden" name="civic_id" id="civic_id" value="">
                    <input type="hidden" class="form-control" name="id" id="id" value="">
                    <input type="hidden" name="status_id" id="status_id" value="1">
					<div class="form-group required">
						<label class="form-label">Civic Service Name</label>    
						<input type="text" name="civic_service_name" id="civic_service_name" placeholder="Civic Service Name" value="" class="form-control">
					</div>
					<div class="form-group row">
						<div class="col-md-6">
                                <label class="form-label">Thumbnail Path:</label>

                                <div class="preview-img-panel" id='preview-thumbnail-pic' style="display:none;">
                                    <img name="thumbnail_photo" id="thumbnail_photo" class="img-panel"/>
                                    <button type="button" class="btn btn-danger btn-sm img-panel-btn" id="thumbnail-remove">Remove</button>
                                </div>
                                <input type="file" name="thumbnail-pic" id="thumbnail-pic"  class='form-control'/>
                                <input type="hidden" name="thumbnail_photo_hidden" id="thumbnail_photo_hidden" placeholder="" value="" class="form-control">

                        </div>

						<div class="col-md-6">
							    <label class="form-label">Full Path:</label>

                                <div class="preview-img-panel" id="preview-full-path-pic" style="display:none;">
                                    <img name="full_photo" id="full_photo" class="img-panel"/>
                                    <button type="button" class="btn btn-danger btn-sm img-panel-btn" id="full-path-remove">Remove</button>
                                </div>
                                <input type="file" name="full-path-pic" id="full-path-pic"  class='form-control'/>
                                <input type="hidden" name="full_photo_hidden" id="full_photo_hidden" placeholder="" value="" class="form-control">
                        </div>
					</div>
					<div class="form-group">
						<div class="checkbox-toggle -large">
							<input type="checkbox" id="status_value" checked>					
							<label for="status_value">Status</label>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						<button type="submit" class="btn btn-primary" id="submit">Save</button>
					</div>
			  </form>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
    $("#status_value").on("click", function () 
    { 
        if($(this).prop("checked") == true)
        {
            $("#status_id").val(1);
        }
        else
        {
            $("#status_id").val(0);
        }
    });
    //Thumbnail path
    $('#thumbnail-pic').change( function(event) {
        var tmppath = URL.createObjectURL(event.target.files[0]);
        var ext = $('#thumbnail-pic').val().split('.').pop().toLowerCase();
        var size=event.target.files[0].size;
        if($.inArray(ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp']) == -1) 
        {
            error_sweet_alert("Invalid file format..");
            $("#thumbnail-pic").val('');
            $("#preview-thumbnail-pic").hide();
        }
        else
        {
            if(size<=(1024*2048))
            {
              $("#thumbnail_photo").show().attr('src',tmppath);
              $("#thumbnail_photo_hidden").val(tmppath);
              $("#preview-thumbnail-pic").show();
            }
            else
            {
               error_sweet_alert("Image file size max 2 MB");
               $("#thumbnail-pic").val('');
               $("#preview-thumbnail-pic").hide();
            }
        }
       
    });
    
    $('#thumbnail-remove').click( function() {
        $("#thumbnail_photo_hidden").val(null);
        $("#thumbnail-pic").val('');
        $("#preview-thumbnail-pic").hide();
    });
   //End Thumbnail path

   //Full path
   $('#full-path-pic').change( function(event) {
        var tmppath = URL.createObjectURL(event.target.files[0]);
        var ext = $('#full-path-pic').val().split('.').pop().toLowerCase();
        var size=event.target.files[0].size;
        if($.inArray(ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp']) == -1) 
        {
            error_sweet_alert("Invalid file format..");
            $("#full-path-pic").val('');
            $("#preview-full-path-pic").hide();
        }
        else
        {
            if(size<=(1024*2048))
            {
              $("#full_photo").show().attr('src',tmppath);
              $("#full_photo_hidden").val(tmppath);
              $("#preview-full-path-pic").show();
            }
            else
            {
               error_sweet_alert("Image file size max 2 MB");
               $("#full-path-pic").val('');
               $("#preview-full-path-pic").hide();
            }
        }
       
    });
    
    $('#full-path-remove').click( function() {
        $("#full_photo_hidden").val(null);
        $("#full-path-pic").val('');
        $("#preview-full-path-pic").hide();
    });
   //End Full path
</script>

<script type="text/javascript">
 $(document).ready(function (e) 
 {
  $("#frm_civic_service").on('submit',(function(e) 
  {
    e.preventDefault();    
    var civic_id = $("#civic_id").val();
    $.ajax(
    {
        url: "<?php echo base_url();?>admin/Civic_service/save_civic_service",
        type: "POST",
        data:  new FormData(this),
        contentType: false,
        cache: false,
        processData:false,
        success: function(data)
        {
            if(data==1)
            {
                error_sweet_alert("Please enter civic service name..!");
            } 
            else if(data==2)
            {                
                error_sweet_alert("Civic service name already exist, please change...");
            } 
            else
            {
                if(civic_id!=="")
                {
                    success_sweet_alert("Civic service updated successfully!!");
                }
                else 
                {
                    success_sweet_alert("Civic service added successfully!!");
                }
                setTimeout(function () {
                    window.location = "<?php echo base_url()."civic-service-list"; ?>"; 
                }, 1000);
            }
        },
    });
  }));
 });
</script>
<!-- End Civic Service MODAL -->

<!-- Civic Service MODAL -->
<div class="modal fade" id="mdl_civic_service_sub">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header"> 
                <h4 class="modal-title"><?=$this->data['modal_title']; ?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
			<div class="modal-body">
			  <form id="frm_civic_service_sub" method="post" enctype="multipart/form-data">        
					<input type="hidden" name="sub_civic_id" id="sub_civic_id" value="">
                    <input type="hidden" class="form-control" name="sub_id" id="sub_id" value="">
                    <input type="hidden" name="sub_status_id" id="sub_status_id" value="1">

					<div class="form-group required">
						<label class="form-label">Civic Service Sub Name</label>    
						<input type="text" name="civic_service_sub_name" id="civic_service_sub_name" placeholder="Civic Service Sub Name" value="" class="form-control">
					</div>
                    <div class="form-group required">
						<label class="form-label">Civic Service Name</label>
                           
						<select name="civic_services_master_id" id="civic_services_master_id" class="form-control">
                           <option value="">Select Civic Service</option>
                            <?php foreach ($civic_service_name_data as $civic_service) { ?>
                               <option value="<?php echo $civic_service['civic_services_master_id']; ?>"><?php echo $civic_service['name']; ?></option>
                            <?php } ?>
                        </select>
					</div>
					<div class="form-group row">
						<div class="col-md-6">
                                <label class="form-label">Thumbnail Path:</label>
                                <div class="preview-img-panel" id='sub-preview-thumbnail-pic' style="display:none;">
                                    <img name="sub_thumbnail_photo" id="sub_thumbnail_photo" class="img-panel"/>
                                    <button type="button" class="btn btn-danger btn-sm img-panel-btn" id="sub-thumbnail-remove">Remove</button>
                                </div>
                                <input type="file" name="sub-thumbnail-pic" id="sub-thumbnail-pic"  class='form-control'/>
                                <input type="hidden" name="sub_thumbnail_photo_hidden" id="sub_thumbnail_photo_hidden" value="" class="form-control">

                        </div>

						<div class="col-md-6">
							    <label class="form-label">Full Path:</label>
                                <div class="preview-img-panel" id="sub-preview-full-path-pic" style="display:none;">
                                    <img name="sub_full_photo" id="sub_full_photo" class="img-panel"/>
                                    <button type="button" class="btn btn-danger btn-sm img-panel-btn" id="sub-full-path-remove">Remove</button>
                                </div>
                                <input type="file" name="sub-full-path-pic" id="sub-full-path-pic"  class='form-control'/>
                                <input type="hidden" name="sub_full_photo_hidden" id="sub_full_photo_hidden" placeholder="" value="" class="form-control">
                        </div>
					</div>
					<div class="form-group">
						<div class="checkbox-toggle -large">
							<input type="checkbox" id="sub_status_value" checked>					
							<label for="sub_status_value">Status</label>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						<button type="submit" class="btn btn-primary" id="submit">Save</button>
					</div>
			  </form>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
    $("#sub_status_value").on("click", function () 
    { 
        if($(this).prop("checked") == true)
        {
            $("#sub_status_id").val(1);
        }
        else
        {
            $("#sub_status_id").val(0);
        }
    });
    //Thumbnail path
    $('#sub-thumbnail-pic').change( function(event) {
        var tmppath = URL.createObjectURL(event.target.files[0]);
        var ext = $('#sub-thumbnail-pic').val().split('.').pop().toLowerCase();
        var size=event.target.files[0].size;
        if($.inArray(ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp']) == -1) 
        {
            error_sweet_alert("Invalid file format..");
            $("#sub-thumbnail-pic").val('');
            $("#sub-preview-thumbnail-pic").hide();
        }
        else
        {
            if(size<=(1024*2048))
            {
              $("#sub_thumbnail_photo").show().attr('src',tmppath);
              $("#sub_thumbnail_photo_hidden").val(tmppath);
              $("#sub-preview-thumbnail-pic").show();
            }
            else
            {
               error_sweet_alert("Image file size max 2 MB");
               $("#sub-thumbnail-pic").val('');
               $("#sub-preview-thumbnail-pic").hide();
            }
        }
       
    });
    
    $('#sub-thumbnail-remove').click( function() {
        $("#sub_thumbnail_photo_hidden").val(null);
        $("#sub-thumbnail-pic").val('');
        $("#sub-preview-thumbnail-pic").hide();
    });
   //End Thumbnail path

   //Full path
   $('#sub-full-path-pic').change( function(event) {
        var tmppath = URL.createObjectURL(event.target.files[0]);
        var ext = $('#sub-full-path-pic').val().split('.').pop().toLowerCase();
        var size=event.target.files[0].size;
        if($.inArray(ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp']) == -1) 
        {
            error_sweet_alert("Invalid file format..");
            $("#sub-full-path-pic").val('');
            $("#sub-preview-full-path-pic").hide();
        }
        else
        {
            if(size<=(1024*2048))
            {
              $("#sub_full_photo").show().attr('src',tmppath);
              $("#sub_full_photo_hidden").val(tmppath);
              $("#sub-preview-full-path-pic").show();
            }
            else
            {
               error_sweet_alert("Image file size max 2 MB");
               $("#sub-full-path-pic").val('');
               $("#sub-preview-full-path-pic").hide();
            }
        }
       
    });
    
    $('#sub-full-path-remove').click( function() {
        $("#sub_full_photo_hidden").val(null);
        $("#sub-full-path-pic").val('');
        $("#sub-preview-full-path-pic").hide();
    });
   //End Full path
</script>

<script type="text/javascript">
 $(document).ready(function (e) 
 {
     
  $("#frm_civic_service_sub").on('submit',(function(e) 
  {
    e.preventDefault();
    
    var sub_civic_id = $("#sub_civic_id").val();
    $.ajax(
    {
        url: "<?php echo base_url();?>admin/Civic_service/save_civic_service_sub",
        type: "POST",
        data:  new FormData(this),
        contentType: false,
        cache: false,
        processData:false,
        success: function(data)
        {
            if(data==1)
            {
                error_sweet_alert("Please enter civic service sub name..!");
            } 
            else if(data==2)
            {                
                error_sweet_alert("Civic service sub name already exist, please change...");
            } 
            else if(data==3)
            {
                error_sweet_alert("Please select civic service name..!");
            } 
            else
            {
                if(sub_civic_id!=="")
                {
                    success_sweet_alert("Civic service sub updated successfully!!");
                }
                else 
                {
                    success_sweet_alert("Civic service sub added successfully!!");
                }
                setTimeout(function () {
                    window.location = "<?php echo base_url()."civic-service-sub-list"; ?>"; 
                }, 1000);
            }
        },
    });
  }));
 });
</script>

 <div class="modal fade" id="mdl_civic_service_department">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header"> 
                <h4 class="modal-title"><?=$this->data['modal_title']; ?></h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
              <form id="frm_civic_service_department" method="post" enctype="multipart/form-data">        
                    <input type="hidden" name="department_civic_id" id="department_civic_id" value="">
                    
                    <input type="hidden" name="department_civic_id_status_id" id="department_civic_id_status_id" value="1">

                    <div class="form-group required">
                        <label class="form-label">Civic Service Department Name</label>    
                        <input type="text" name="civic_service_department_name" id="civic_service_department_name" placeholder="Department Name" value="" class="form-control">
                    </div>
                   
                    
                    <div class="form-group">
                        <div class="checkbox-toggle -large">
                            <input type="checkbox" id="department_status_value" checked>                   
                            <label for="department_status_value">Status</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="submit">Save</button>
                    </div>
              </form>
            </div>
        </div>
    </div>
</div>   
<!-- End Civic Service MODAL -->
<script type="text/javascript">
 $(document).ready(function (e) 
 {
    $("#department_status_value").on("click", function () 
    { 
        if($(this).prop("checked") == true)
        {
            $("#department_civic_id_status_id").val(1);
        }
        else
        {
            $("#department_civic_id_status_id").val(0);
        }
    }); 
     
  $("#frm_civic_service_department").on('submit',(function(e) 
  {
    e.preventDefault();
    
    var department_civic_id = $("#department_civic_id").val();
    $.ajax(
    {
        url: "<?php echo base_url();?>admin/Civic_service/save_civic_service_department",
        type: "POST",
        data:  new FormData(this),
        contentType: false,
        cache: false,
        processData:false,
        success: function(data)
        {
            if(data==1)
            {
                error_sweet_alert("Please enter civic service department name !");
            } 
            else if(data==2)
            {                
                error_sweet_alert("Civic service department name already exist,please change!");
            } 
            
            else
            {
                if(sub_civic_id!=="")
                {
                    success_sweet_alert("Civic service department updated successfully!!");
                }
                else 
                {
                    success_sweet_alert("Civic service department added successfully!!");
                }
                setTimeout(function () {
                    window.location = "<?php echo base_url()."civic-service-department-list"; ?>"; 
                }, 1000);
            }
        },
    });
  }));
 });
</script>
<!-- Civic Service City Mapping -->
<div class="modal fade" id="mdl_civic_service_city_mapping">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header"> 
                <h4 class="modal-title"><?=$this->data['modal_title']; ?></h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
              <form id="frm_civic_service_city_mapping" method="post" enctype="multipart/form-data">        
                    <input type="hidden" name="city_mapping_id" id="city_mapping_id" value="">
                    
                    <input type="hidden" name="city_mapping_status_id" id="city_mapping_status_id" value="1">
                    
                     <div class="form-group required">
                        <label class="form-label">City Name</label>
                        <select name="city_id" id="city_id" class="select2 form-control">
                           <option value="">Select City</option>
                            <?php foreach ($city_data as $val) { ?>
                               <option value="<?php echo $val['city_master_id']; ?>"><?php echo $val['name']; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                     
                      <div class="form-group required">
                        <label class="form-label">Civic Service Sub</label>
                        <select name="civic_sub_id" id="civic_sub_id" class="select2 form-control">
                           <option value="">Select Civic Service Sub </option>
                            <?php foreach ($civic_sub_data as $val) { ?>
                               <option value="<?php echo $val['civic_services_submaster_id']; ?>"><?php echo $val['name']; ?></option>
                            <?php } ?>
                        </select>
                    </div> 


                    
                   
                    
                    <div class="form-group">
                        <div class="checkbox-toggle -large">
                            <input type="checkbox" id="city_mapping_status_value" checked>                   
                            <label for="city_mapping_status_value">Status</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="submit">Save</button>
                    </div>
              </form>
            </div>
        </div>
    </div>
</div>
<!-- End Service City Mapping -->
<script type="text/javascript">
     $(document).ready(function (e) 
 {
    $("#city_mapping_status_value").on("click", function () 
    { 
        if($(this).prop("checked") == true)
        {
            $("#city_mapping_status_id").val(1);
        }
        else
        {
            $("#city_mapping_status_id").val(0);
        }
    }); 
     
  $("#frm_civic_service_city_mapping").on('submit',(function(e) 
  {
    e.preventDefault();
    
    var city_mapping_id = $("#city_mapping_id").val();
    $.ajax(
    {
        url: "<?php echo base_url();?>admin/Civic_service/save_civic_service_city_mapping",
        type: "POST",
        data:  new FormData(this),
        contentType: false,
        cache: false,
        processData:false,
        success: function(data)
        {
            if(data==1)
            {                
                error_sweet_alert("Please Select City Name !");
            }
            else if(data==2)
            {                
                error_sweet_alert("Please Select Civic Service Sub !");
            }
            else if(data==3)
            {                
                error_sweet_alert("This Civic Service Sub Already Exists in this City,Please Change Civic Service Sub");
            } 
            
            else
            {
                if(city_mapping_id!=="")
                {
                    success_sweet_alert("Civic service City Mapping updated successfully!!");
                }
                else 
                {
                    success_sweet_alert("Civic service City Mapping added successfully!!");
                }
                setTimeout(function () {
                    window.location = "<?php echo base_url()."civic-service-city-mapping"; ?>"; 
                }, 1000);
            }
        },
    });
  }));
 });
</script>
