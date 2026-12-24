	<!-- Sign In Popup -->
	<div id="sign-in-dialog" class="zoom-anim-dialog mfp-hide">
	  <div id="sign-in-modal">
        <div class="small-dialog-header">
			<h3>Sign In</h3>
		</div>
        <!--Signin form-->
		<form id="frm-sign-in" method="post" enctype="multipart/form-data">
			<div class="sign-in-wrapper">
				<a href="#0" class="social_bt facebook">Login with Facebook</a>
				<a href="#0" class="social_bt google">Login with Google</a>
				<div class="divider"><span>Or</span></div>
				<div class="form-group required">
					<label>Email</label>
					<input type="email" name="email" placeholder="Email" id="email" required="required" class="form-control">
                    <i class="icon_mail_alt"></i>
				</div>
				<div class="form-group required">
					<label>Password</label>
					<input type="password" name="password" id="password" placeholder="Password" required="required" class="form-control">
					<i class="icon_lock_alt"></i>
				</div>
				<div class="clearfix add_bottom_15">
					<!--<div class="checkboxes float-left">
						<label class="container_check">Remember me
						  <input type="checkbox">
						  <span class="checkmark"></span>
						</label>
					</div>-->
					<div class="float-right mt-1"><a id="forgot" href="javascript:void(0);">Forgot Password?</a></div>
                </div>
                <div class="text-center error_message"></div>
                <div class="text-center success-message"></div>

				<div class="text-center"><input type="submit" value="Log In" class="btn_1 full-width"></div>
				<div class="text-center">
					Don’t have an account? <strong><a href="javascript:" id="btn-signup">Sign Up</a></strong>
				</div>
				
			</div>
        </form>
        <!--End signin form -->
      </div>

        <!--<div id="forgot_pw">
            <div class="form-group required">
                <label>Please confirm login email below</label>
                <input type="email" name="email_forgot" id="email_forgot" required="required" class="form-control">
                <i class="icon_mail_alt"></i>
            </div>
            <p>You will receive an email containing a link allowing you to reset your password to a new preferred one.</p>
            <div class="text-center"><input type="submit" value="Reset Password" class="btn_1"></div>
		</div>-->
      
      <div id="sign-up-modal">
        <div class="small-dialog-header">
            <h3>Sign Up</h3>
        </div>
        <!--signup form -->
        <form id="frm-sign-up" method="post" enctype="multipart/form-data">
            <div class="row">            
                <div class="col-md-6"> 
                    <div class="form-group required">
                        <label>First Name</label>
                        <input type="text" name="user_first_name" id="user_first_name" required="required" placeholder="First Name" class="form-control" onkeypress="return onlyAlphabets(event)">
                        <i class="ti-user"></i>
                    </div>
                </div>

                <div class="col-md-6"> 
                    <div class="form-group required">
                        <label>Last Name</label>
                        <input type="text" name="user_last_name" id="user_last_name" placeholder="Last Name" required="required" class="form-control" onkeypress="return onlyAlphabets(event)">
                        <i class="ti-user"></i>
                    </div>
                </div>

                <div class="col-md-12"> 
                    <div class="form-group required">
                        <label>Mobile Number</label>
                        <input type="text" name="user_mobile_number" id="user_mobile_number" placeholder="Mobile Number" required="required" class="form-control" maxlength="10" minlength="10" onkeypress="return onlyNumbers(event)">
                        <i class="icon-phone"></i>
                        <div class="error_message"></div>
                    </div>
                </div>

                <div class="col-md-12"> 
                    <div class="form-group required">
                        <label>Email</label>
                        <input type="email" name="user_email" id="user_email" placeholder="Email" required="required" class="form-control">
                        <i class="icon_mail_alt"></i>
                        <div class="email_error_message"></div>
                    </div>
                </div>

                <div class="col-md-6"> 
                    <div class="form-group required">
                        <label>Password</label>
                        <input type="password" name="user_password" id="password1" placeholder="Password" required="required" class="form-control">
                        <i class="icon_lock_alt"></i>
                    </div>
                </div>
                
                <div class="col-md-6"> 
                    <div class="form-group required">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" id="password2" placeholder="Confirm Password" required="required" class="form-control">
                        <i class="icon_lock_alt"></i>
                    </div>
                </div>
                <div id="pass-info" class="clearfix"></div>
                <div class="col-md-12">
                   <div class="text-center success-message"></div>
                </div>
            </div>
            
            <div class="text-center"><input type="submit" class="btn_1 full-width" value="Register Now!"></div>
            <div class="text-center add_top_10">Already have an acccount? <strong><a href="javascript:" id="btn-signin">Sign In</a></strong></div>
        </form>
        <!--End signup form -->
        
        <!--signup form 
        <form id="frm-sign-up" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-4"> 
                    <div class="form-group required">
                        <label>First Name</label>
                        <input class="form-control" type="text" name="user_first_name" id="user_first_name" placeholder="First Name">
                        <i class="ti-user"></i>
                    </div>
                </div>

                <div class="col-md-4"> 
                    <div class="form-group required">
                        <label>Last Name</label>
                        <input class="form-control" type="text" name="user_last_name" id="user_last_name" placeholder="Last Name">
                        <i class="ti-user"></i>
                    </div>
                </div>

                <div class="col-md-4"> 
                    <div class="form-group required">
                        <label>Birth Date</label>
                        <input class="form-control" type="text" name="user_birth_date" id="user_birth_date" placeholder="Birth Date">
                        <i class="ti-calendar"></i>
                    </div>
                </div>
               
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Present Address</label>
                        <textarea class="form-control" name="present_address" id="present_address"></textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Permanent Address</label>
                        <textarea class="form-control" name="permanent_address" id="present_address"></textarea>
                    </div>
                </div>

                <div class="col-md-4"> 
                    <div class="form-group required">
                        <label>Country</label>
                        <select class="form-control" name="user_country" id="user_country">
                            <option value="">Select Country</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4"> 
                    <div class="form-group required">
                        <label>State</label>
                        <select class="form-control" name="user_state" id="user_state">
                            <option value="">Select State</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4"> 
                    <div class="form-group required">
                        <label>City</label>
                        <select class="form-control" name="user_city" id="user_city">
                            <option value="">Select City</option>
                        </select>
                        
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group required">
                        <label>Mobile Number</label>
                        <input class="form-control" type="text" name="user_mobile_number" id="user_mobile_number" placeholder="Mobile Number">
                        <i class="icon-phone"></i>
                    </div>
                </div>

                <div class="col-md-4"> 
                    <div class="form-group required">
                        <label>Pin Code</label>
                        <input class="form-control" type="text" name="user_pincode" id="user_pincode" placeholder="Pin Code">
                        <i class="ti-user"></i>
                    </div>
                </div>

                <div class="col-md-4"> 
                    <div class="form-group required">
                        <label>Aadhar Card Number</label>
                        <input class="form-control" type="text" name="user_aadharcard" id="user_aadharcard" placeholder="Aadhar Card Number">
                        <i class="ti-user"></i>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group required">
                        <label>Photo</label>
                        <input class="form-control" type="file" name="full_photo_path" id="full_photo_path" placeholder="Email">
                        <i class="icon-picture"></i>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group required">
                        <label>Residental proof</label>
                        <input class="form-control" type="file" name="residental_proof" id="residental_proof" placeholder="Email">
                        <i class="icon-attach-1"></i>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group required">
                        <label>Email</label>
                        <input class="form-control" type="email" name="user_email" id="user_email" placeholder="Email">
                        <i class="icon_mail_alt"></i>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group required">
                        <label>Password</label>
                        <input class="form-control" type="password" name="user_password" id="user_password" placeholder="Password">
                        <i class="icon_lock_alt"></i>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group required">
                        <label>Confirm Password</label>
                        <input class="form-control" type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password">
                        <i class="icon_lock_alt"></i>
                    </div>
                </div>
               
            </div>
            <div id="pass-info" class="clearfix"></div>
            <div class="text-center"><input type="submit" class="btn_1 full-width" value="Register Now!"></div>
            <div class="text-center add_top_10">Already have an acccount? <strong><a href="javascript:" id="btn-signin">Sign In</a></strong></div>
        </form>
        <!--End signup form -->
      </div>
	</div>
    <!-- /Sign In Popup -->

<script type="text/javascript">

    $("#sign-up-modal").hide();
    
    //Error
    $(".error_message").hide()
    $(".email_error_message").hide()
    
    //Success
    $(".success-message").hide();

    $("#sign-in-modal").show();
    
    //Signin form
    $("#btn-signin").on("click", function () 
    { 
        $("#sign-in-modal").show();
        $("#sign-up-modal").hide();
        //Error
        $(".error_message").hide()
        $(".email_error_message").hide()
        
        //Success
        $(".success-message").hide();
        
        document.getElementById("sign-in-dialog").style.maxWidth = "30%";
    });

    //Signup form
    $("#btn-signup").on("click", function () 
    { 
        $("#sign-in-modal").hide();

        //Error
        $(".error_message").hide()
        $(".email_error_message").hide()
            
        //Success
        $(".success-message").hide();  

        $("#sign-up-modal").show();
        $("#pass-info").show(); 

        $("#pass-info").attr("class","");
        $("#pass-info").html(""); 

        document.getElementById("sign-in-dialog").style.maxWidth = "50%";
    });
    
    
</script>
<script type="text/javascript">
 $(document).ready(function (e) 
 {
  $("#frm-sign-in").on('submit',(function(e) 
  {
    e.preventDefault();
    
    $.ajax(
    {
        url: "<?php echo base_url();?>Front/login_user",
        type: "POST",
        data:  new FormData(this),
        contentType: false,
        cache: false,
        processData:false,
        success: function(data)
        {
            if(data==1)
            {
                $(".error_message").show().html("Invalid email or password.");
                $(".success-message").hide();
            }
            else if(data==2)
            {
                $(".error_message").show().html("Account is inactive.");
                $(".success-message").hide();
            } 
            else
            {
                $(".error_message").hide();
                $(".success-message").show().html("<strong>Login Successfully.</strong>");
                setTimeout(function () {
                    window.location = "<?php echo base_url(); ?>"; 
                }, 1000);
            }
        },
    });
  }));

  //Start register signin form  
  $("#frm-sign-up").on('submit',(function(e) 
  {
    e.preventDefault();
    $.ajax(
    {
            url: "<?php echo base_url();?>Front/save_user",
            type: "POST",
            data:  new FormData(this),
            contentType: false,
            cache: false,
            processData:false,
            success: function(data)
            {
                if(data==1)
                {
                    $(".error_message").show().html("Phone number can only contain numbers.");
                    $(".email_error_message").hide();
                }
                else if(data==2)
                {
                    $(".email_error_message").show().html("Email already exist, please change...");
                    $(".error_message").hide();
                }
                else
                {
                    $("#pass-info").hide(); 
                    $(".success-message").show().html("<strong>User added successfully!!.</strong>");   
                    $(".error_message").hide();
                    $(".email_error_message").hide();

                    setTimeout(function () {
                        $('#frm-sign-up')[0].reset();
                        $(".success-message").hide();   
                        $("#sign-up-modal").hide();
                        $("#sign-in-modal").show();
                         
                        document.getElementById("sign-in-dialog").style.maxWidth = "30%";
                    }, 1000);
                }
            },
    });
  }));
  //End register signin form  

 });
</script>