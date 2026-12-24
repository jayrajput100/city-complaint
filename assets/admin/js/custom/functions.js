window.redirect_to = function(url) {
	location = url;
};

window.reset = function() {
	$(".input_error").remove();
	$(".error").remove();
};

window.setLocalIp = function() {
	// get visitor system ip address.

	var myIP = "";

	window.RTCPeerConnection =
		window.RTCPeerConnection ||
		window.mozRTCPeerConnection ||
		window.webkitRTCPeerConnection; //compatibility for Firefox and chrome

	var pc = new RTCPeerConnection({
			iceServers: []
		}),
		noop = function() {};

	pc.createDataChannel("");
	//create a bogus data channel

	pc.createOffer(pc.setLocalDescription.bind(pc), noop);
	// create offer and set local description

	pc.onicecandidate = function(ice) {
		if (ice && ice.candidate && ice.candidate.candidate) {
			var myIP = /([0-9]{1,3}(\.[0-9]{1,3}){3}|[a-f0-9]{1,4}(:[a-f0-9]{1,4}){7})/.exec(
				ice.candidate.candidate
			)[1];

			pc.onicecandidate = noop;

			console.log("My IP: " + myIP);

			localStorage.setItem("local_ip_address", myIP);

			$.get("ajax/set_local_ip_address/" + myIP);

			return myIP;
		}
	};

	return myIP;
};

$(function() {
	$(".alert-success")
		.fadeTo(2000, 1000)
		.slideUp(1000, function() {
			$(".alert-success").slideUp(1000);
		});

	$(".alert-danger")
		.fadeTo(2000, 1000)
		.slideUp(1000, function() {
			$(".alert-danger").slideUp(1000);
		});
});

window.error_sweet_alert = function(title) {
	swal({
		title: title,
		type: "error",
		confirmButtonClass: "btn-danger",
        confirmButtonText: "Ok",
		timer: 5000
	});
};

window.success_sweet_alert = function(title) {
	swal({
		title: "Success!",
		text: title,
		type: "success",
		confirmButtonClass: "btn-success",
        confirmButtonText: "Ok",
		timer: 5000
	});

	// 	swal({
	// 		title: title,
	// 		type: "success",
	// 		cancelButtonClass: "btn-success btn-sm",
	// 		showConfirmButton: false,
	// 		showCancelButton: true,
	// 		cancelButtonText: "Close",
	// 		timer: 5000
	// 	});
};

$(".modal[data-color]").on("show hidden", function() {
	$("body").toggleClass("modal-color-" + $(this).data("color"));
});

$(".modal").on("show.bs.modal", function() {
	$(this)
		.find(".modal-body")
		.css({
			"max-height": "100%"
		});
});

$("textarea").keyup(function() {
	$this = $(this);
	var max = $this.attr("data-max");
	if (max > 0) {
		var len = $this.val().length;
		var left = max - len;
		if (left < 0) {
			left = 0;
		} else if (len > max) {
			$(this).addClass("error");
			return false;
		}
		$this
			.parent()
			.find(".textarea_counter")
			.text(left);
	}
});

$('input[type="text"]').keyup(function() {
	$this = $(this);
	var max = $this.attr("data-max");

	if (max > 0) {
		var len = $this.val().length;
		var left = max - len;

		if (left < 0) {
			left = 0;
		} else if (len > max) {
			$this.addClass("error");
			return false;
		}

		$this
			.parent()
			.find(".textbox_counter")
			.text(left);
	}
});

/*jQuery(document).ready(function()
{
	//Thumbnail path
	jQuery('#change-thumbnail-path').on('click', function(e){
        jQuery('#thumbnail_pic_modal').modal({show:true});   
        $('#thumbnail-pic').val('');
	});	
	
	jQuery('#thumbnail-pic').on('change', function()	
	{
		jQuery("#preview-thumbnail-pic").html('');
		jQuery("#preview-thumbnail-pic").html('Uploading....');
        $("#save_thumbnail").show();
		jQuery("#frm_civic_service").ajaxForm({
			target: '#preview-thumbnail-pic',
			success: function() 
			{ 
			  jQuery('#thumbnail_image_name').val(jQuery('#thumbnail_photo').attr('file-name'));
			}
		}).submit();

	});
	//End Thumbnail path

	//Full Photo Path
	jQuery('#change-full-photo-path').on('click', function(e){
        jQuery('#full_pic_modal').modal({show:true});   
        $('#full-path-pic').val('');
	});	
	
	jQuery('#full-path-pic').on('change', function()	
	{
		jQuery("#preview-full-path-pic").html('');
		jQuery("#preview-full-path-pic").html('Uploading....');
        $("#save_full_path").show();
		jQuery("#full_path_image").ajaxForm({
			target: '#preview-full-path-pic',
			success: function() 
			{ 
			  jQuery('#full_path_image_name').val(jQuery('#full_photo').attr('file-name'));
			}
		}).submit();

	});
	//End Full Photo Path
});*/
