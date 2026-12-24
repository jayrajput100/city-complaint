<!-- Country Modal -->
<div class="modal fade" id="mdl_country">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header"> 
                <h4 class="modal-title"><?=$this->data['modal_title']; ?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
			<div class="modal-body">
			  <form id="frm_country" method="post" enctype="multipart/form-data">        
					<input type="hidden" name="country_master_id" id="country_master_id" value="">
                    <input type="hidden" name="country_status_id" id="country_status_id" value="1">
					<div class="form-group required">
						<label class="form-label">Country Name</label>    
						<input type="text" name="country_name" id="country_name" value="" Placeholder="Country Name" class="form-control">
					</div>

                    <div class="form-group">
						<label class="form-label">Description</label>    
						<textarea name="country_description" id="country_description" class="form-control"></textarea>
					</div>
					
					<div class="form-group">
						<div class="checkbox-toggle -large">
							<input type="checkbox" id="country_status_value" checked>					
							<label for="country_status_value">Status</label>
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
    $("#country_status_value").on("click", function () 
    { 
        if($(this).prop("checked") == true)
        {
            $("#country_status_id").val(1);
        }
        else
        {
            $("#country_status_id").val(0);
        }
    });


</script>

<script type="text/javascript">
 $(document).ready(function (e) 
 {
  $("#frm_country").on('submit',(function(e) 
  {
    e.preventDefault();    
    var country_master_id = $("#country_master_id").val();
    $.ajax(
    {
        url: "<?php echo base_url();?>admin/Location/save_country",
        type: "POST",
        data:  new FormData(this),
        contentType: false,
        cache: false,
        processData:false,
        success: function(data)
        {
            if(data==1)
            {
                error_sweet_alert("Please enter country name..!");
            } 
            else if(data==2)
            {                
                error_sweet_alert("Country name already exist, please change...");
            } 
            else
            {
                if(country_master_id!=="")
                {
                    success_sweet_alert("Country updated successfully!!");
                }
                else 
                {
                    success_sweet_alert("Country added successfully!!");
                }
                setTimeout(function () {
                    window.location = "<?php echo base_url()."country-list"; ?>"; 
                }, 1000);
            }
        },
    });
  }));
 });
</script>
<!-- Country Modal End -->

<!-- State Modal -->
<div class="modal fade" id="mdl_state">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header"> 
				<h4 class="modal-title"><?=$this->data['modal_title']; ?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
			<div class="modal-body">
			  <form id="frm_state" method="post" enctype="multipart/form-data">        
					<input type="hidden" name="state_master_id" id="state_master_id" value="">
                    <input type="hidden" name="state_status_id" id="state_status_id" value="1">
					<div class="form-group required">
						<label class="form-label">State Name</label>    
						<input type="text" name="state_name" id="state_name" value="" Placeholder="State Name" class="form-control">
					</div>
                    <div class="form-group required">
						<label class="form-label">Country Name</label>
						<select name="country_id" id="country_id" class="form-control">
                           <option value="">Select Country</option>
                            <?php foreach ($country_data as $country) { ?>
                               <option value="<?php echo $country['country_master_id']; ?>"><?php echo $country['name']; ?></option>
                            <?php } ?>
                        </select>
					</div>
                    <div class="form-group">
						<label class="form-label">Description</label>    
						<textarea name="state_description" id="state_description" class="form-control"></textarea>
					</div>
					
					<div class="form-group">
						<div class="checkbox-toggle -large">
							<input type="checkbox" id="state_status_value" checked>					
							<label for="state_status_value">Status</label>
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
    $("#state_status_value").on("click", function () 
    { 
        if($(this).prop("checked") == true)
        {
            $("#state_status_id").val(1);
        }
        else
        {
            $("#state_status_id").val(0);
        }
    });
</script>

<script type="text/javascript">
 $(document).ready(function (e) 
 {
  $("#frm_state").on('submit',(function(e) 
  {
    e.preventDefault();    
    var state_master_id = $("#state_master_id").val();
    $.ajax(
    {
        url: "<?php echo base_url();?>admin/Location/save_state",
        type: "POST",
        data:  new FormData(this),
        contentType: false,
        cache: false,
        processData:false,
        success: function(data)
        {
            if(data==1)
            {
                error_sweet_alert("Please enter state name..!");
            } 
            else if(data==2)
            {                
                error_sweet_alert("State name already exist, please change...");
            } 
            else if(data==3)
            {                
                error_sweet_alert("Please select country name..!");
            } 
            else
            {
                if(state_master_id!=="")
                {
                    success_sweet_alert("State updated successfully!!");
                }
                else 
                {
                    success_sweet_alert("State added successfully!!");
                }
                setTimeout(function () {
                    window.location = "<?php echo base_url()."state-list"; ?>"; 
                }, 1000);
            }
        },
    });
  }));
 });
</script>
<!-- State Modal End -->

<!-- City Modal -->
<div class="modal fade" id="mdl_city">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header"> 
                <h4 class="modal-title"><?=$this->data['modal_title']; ?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
			<div class="modal-body">
			  <form id="frm_city" method="post" enctype="multipart/form-data">        
					<input type="hidden" name="city_master_id" id="city_master_id" value="">
                    <input type="hidden" class="form-control" name="last_city_id" id="last_city_id" value="">
                    <input type="hidden" name="selected_state_id" id="selected_state_id" value="">
                    <input type="hidden" name="city_status_id" id="city_status_id" value="1">

					<div class="form-group required">
						<label class="form-label">City Name</label>    
						<input type="text" name="city_name" id="city_name" value="" Placeholder="City Name" class="form-control">
					</div>

                    <div class="row">
                        <div class="col-md-6 form-group required">
                            <label class="form-label">Country Name</label>
                            <select name="country_mid" id="country_mid" class="form-control" onchange="get_state_name(this.value)">
                            <option value="">Select Country</option>
                                <?php foreach ($country_data as $country) { ?>
                                <option value="<?php echo $country['country_master_id']; ?>"><?php echo $country['name']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-6 form-group required">
                            <label class="form-label">State Name</label>
                            
                            <select name="state_mid" id="state_mid" class="form-control">
                            <option value="">Select State</option>
                                <?php foreach ($state_data as $state) { ?>
                                <option value="<?php echo $state['state_master_id']; ?>"><?php echo $state['name']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group required row">
						<div class="col-md-6">
                                <label class="form-label">Thumbnail Path:</label>

                                <div class="preview-img-panel" id='preview-thumbnail-pic' style="display:none;">
                                    <img name="thumbnail_photo" id="thumbnail_photo" class="img-panel"/>
                                    <button type="button" class="btn btn-danger btn-sm img-panel-btn" id="thumbnail-remove">Remove</button>
                                </div>
                                <input type="file" name="thumbnail-pic" id="thumbnail-pic"  class='form-control'/>
                                <input type="text" name="thumbnail_photo_hidden" id="thumbnail_photo_hidden" placeholder="" value="" class="form-control">

                        </div>

						<div class="col-md-6">
							    <label class="form-label">Banner:</label>
                                <div class="preview-img-panel" id="preview-banner-pic" style="display:none;">
                                    <img name="banner_photo" id="banner_photo" class="img-panel"/>
                                    <button type="button" class="btn btn-danger btn-sm img-panel-btn" id="banner-remove">Remove</button>
                                </div>
                                <input type="file" name="banner-pic" id="banner-pic"  class='form-control'/>
                                <input type="text" name="banner_photo_hidden" id="banner_photo_hidden" placeholder="" value="" class="form-control">
                        </div>
					</div>

                    <div class="form-group required row">
						<div class="col-md-6">
                                <label class="form-label">Title:</label>
                                <input type="text" name="title" id="title" Placeholder="Title" class="form-control"/>
                        </div>

						<div class="col-md-6 required">
                                <label class="form-label">Sub Title:</label>
                                <input type="text" name="subtitle" id="subtitle" Placeholder="Sub Title" class="form-control"/>
                        </div>
					</div>

                    <div class="form-group">
						<label class="form-label">Description</label>    
						<textarea name="city_description" id="city_description" class="form-control"></textarea>
					</div>
					
					<div class="form-group">
						<div class="checkbox-toggle -large">
							<input type="checkbox" id="city_status_value" checked>					
							<label for="city_status_value">Status</label>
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
    function get_state_name(id)
	{	
        var selected_state_id=$("#selected_state_id").val();
        $.ajax(
        {
            type: "POST",
            url: '<?php echo base_url();?>admin/Location/get_state_data',
            data: {country_master_id:id},
            success: function(data)
            {
                $("#state_mid").empty().html('<option value="">Select State</option>');
                
                var opts = $.parseJSON(data);
                $.each(opts, function(k, v) {

                    if(v['state_master_id']==selected_state_id)
                    {
                        $("#state_mid").append('<option selected="selected" value="' + v['state_master_id'] + '">' + v['name'] + '</option>');
                    }
                    else
                    {
                        $("#state_mid").append('<option value="' + v['state_master_id'] + '">' + v['name'] + '</option>');
                    }
                });
            },
        });
	}
    $("#city_status_value").on("click", function () 
    { 
        if($(this).prop("checked") == true)
        {
            $("#city_status_id").val(1);
        }
        else
        {
            $("#city_status_id").val(0);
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
   $('#banner-pic').change( function(event) {
        var tmppath = URL.createObjectURL(event.target.files[0]);
        var ext = $('#banner-pic').val().split('.').pop().toLowerCase();
        var size=event.target.files[0].size;
        if($.inArray(ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp']) == -1) 
        {
            error_sweet_alert("Invalid file format..");
            $("#banner-pic").val('');
            $("#preview-banner-pic").hide();
        }
        else
        {
            if(size<=(1024*2048))
            {
              $("#banner_photo").show().attr('src',tmppath);
              $("#banner_photo_hidden").val(tmppath);
              $("#preview-banner-pic").show();
            }
            else
            {
               error_sweet_alert("Image file size max 2 MB");
               $("#banner-pic").val('');
               $("#preview-banner-pic").hide();
            }
        }
       
    });
    
    $('#banner-remove').click( function() {
        $("#banner_photo_hidden").val(null);
        $("#banner-pic").val('');
        $("#preview-banner-pic").hide();
    });
   //End Full path
</script>

<script type="text/javascript">
 $(document).ready(function (e) 
 {
  $("#frm_city").on('submit',(function(e) 
  {
    e.preventDefault();    
    var city_master_id = $("#city_master_id").val();
    $.ajax(
    {
        url: "<?php echo base_url();?>admin/Location/save_city",
        type: "POST",
        data:  new FormData(this),
        contentType: false,
        cache: false,
        processData:false,
        success: function(data)
        {
            if(data==1)
            {
                error_sweet_alert("Please enter city name..!");
            } 
            else if(data==2)
            {                
                error_sweet_alert("Please select country name..!");
            } 
            else if(data==3)
            {                
                error_sweet_alert("Please select state name..!");
            } 
            else if(data==4)
            {                
                error_sweet_alert("Please upload thumbnail path..!");
            } 
            else if(data==5)
            {                
                error_sweet_alert("Please upload banner..!");
            } 
            else if(data==6)
            {
                error_sweet_alert("Please enter title..!");
            } 
            else if(data==7)
            {
                error_sweet_alert("Please enter subtitle..!");
            } 
            else if(data==8)
            {                
                error_sweet_alert("City name already exist, please change...");
            } 
            else
            {
                if(city_master_id!=="")
                {
                    success_sweet_alert("City updated successfully!!");
                }
                else 
                {
                    success_sweet_alert("City added successfully!!");
                }
                setTimeout(function () {
                    window.location = "<?php echo base_url()."city-list"; ?>"; 
                }, 1000);
            }
        },
    });
  }));
 });
</script>
<!-- City Modal End-->

<!--City Area Modal-->
<div class="modal fade" id="mdl_city_area">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header"> 
                <h4 class="modal-title"><?=$this->data['modal_title']; ?></h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
              <form id="frm_city_area_master" method="post" enctype="multipart/form-data">        
                    <input type="hidden" name="city_area_id" id="city_area_id" value="">
                    
                    <input type="hidden" name="city_area_id_status_id" id="city_area_id_status_id" value="1">

                    <div class="form-group required">
                        <label class="form-label">City Area Name</label>    
                        <input type="text" name="area_name" id="area_name" placeholder="City Area Name" value="" class="form-control">
                    </div>
                     <div class="form-group required">
                        <label class="form-label">City Name</label>
                        <select name="city_id" id="city_id" class="select2 form-control">
                           <option value="">Select City</option>
                            <?php foreach ($city_data as $val) { ?>
                               <option value="<?php echo $val['city_master_id']; ?>"><?php echo $val['name']; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>    
                        <textarea name="description" id="description" class="form-control"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <div class="checkbox-toggle -large">
                            <input type="checkbox" id="city_area_status_value" checked>                   
                            <label for="city_area_status_value">Status</label>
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
    $("#city_area_status_value").on("click", function () 
    { 
        if($(this).prop("checked") == true)
        {
            $("#city_area_id_status_id").val(1);
        }
        else
        {
            $("#city_area_id_status_id").val(0);
        }
    }); 
</script>
<script type="text/javascript">   
    $(document).ready(function (e) 
    {
        $("#frm_city_area_master").on('submit',(function(e) 
        {
            e.preventDefault();
            
            var city_area_id = $("#city_area_id").val();
            $.ajax(
            {
                url: "<?php echo base_url();?>admin/Location/save_city_area",
                type: "POST",
                data:  new FormData(this),
                contentType: false,
                cache: false,
                processData:false,
                success: function(data)
                {
                    if(data==1)
                    {
                        error_sweet_alert("Please enter city area name !");
                    } 
                    else if(data==2)
                    {                
                        error_sweet_alert("City area name already exist,please change!");
                    }
                    else if(data==3)
                    {                
                        error_sweet_alert("Please select city name !");
                    } 
                    
                    else
                    {
                        if(city_area_id!=="")
                        {
                            success_sweet_alert("City area updated successfully!!");
                        }
                        else 
                        {
                            success_sweet_alert("City area added successfully!!");
                        }
                        setTimeout(function () {
                            window.location = "<?php echo base_url()."city-area-list"; ?>"; 
                        }, 1000);
                    }
                },
            });
        }));
    });
</script>
<!--City Area Modal End-->

