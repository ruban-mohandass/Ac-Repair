<?php
extract($_POST);
session_start(); 
include("dbconnect.php");

$uid=$_SESSION['uid'];
$name=$_SESSION['name'];
$uname=$_SESSION['uname'];

$bid=$_REQUEST['bid'];

if(isset($_POST['btn']))
{
$qry="update  customer_request set status=2 where id='$bid'";
if ($conn->query($qry) === TRUE)
{
 ?>					
	<script language="javascript">
	alert("Payment Success");
	window.location.href="customer_request_status.php";
	</script>
	<?php

	}  
	else
	{
 
	?>					
	<script language="javascript">
	alert("Invalid username and password");
	</script>
	<?php

	}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title>Ac Complaint And Service Syatem</title>
	<!-- for-meta-tags -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="keywords" content="Radiant Energy Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
	<script type="application/x-javascript">
		addEventListener("load", function () {
			setTimeout(hideURLbar, 0);
		}, false);

		function hideURLbar() {
			window.scrollTo(0, 1);
		}
	</script>
	<!-- //for-meta-tags -->
	<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
	<!-- pop-up-box -->
	<link href="css/popuo-box.css" rel="stylesheet" type="text/css" media="all" />
	<!-- //pop-up-box -->
	<link rel="stylesheet" href="css/owl.carousel.css" type="text/css" media="all">
	<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
	<!-- font-awesome icons -->
	<link rel="stylesheet" href="css/font-awesome.css" />
	<!-- //font-awesome icons -->
	<link href="//fonts.googleapis.com/css?family=Cabin+Condensed:400,500,600,700" rel="stylesheet">
	<link href='//fonts.googleapis.com/css?family=Open+Sans:100,400,300,300italic,400italic,600,600italic,700,700italic,800,800italic'
	    rel='stylesheet' type='text/css'>

    <style type="text/css">
<!--
.style8 {color: #784030}
-->
    </style>
		<script language="javascript">
            function booking_details()
            {
              //alert("");
               
				
				if (document.form1.cardno.value == "")
                {
                    alert("Enter the Card No");
                    document.form1.cardno.focus();
                    return false;
                }
				if (document.form1.cardno.value != "")
                {
                  var z = document.form1.cardno.value;
             if(!/^[0-9]+$/.test(z)){
   
        alert("enter 0-9 Card No  Numbers only")
       document.form1.cardno.focus();
        return false;
        }   
                }
				
                if (document.form1.cvvno.value == "")
                {
                    alert("Enter the cvvno");
                    document.form1.cvvno.focus();
                    return false;
                }
				if (document.form1.cvvno.value != "")
                {
                  var z = document.form1.cvvno.value;
             if(!/^[0-9]+$/.test(z)){
   
        alert("enter 0-9 CVVNo Numbers only")
       document.form1.cvvno.focus();
        return false;
        }   
                }
                //finishMD();
                return true;
            }
        </script>
</head>

<body>
	<!-- banner -->
	<div class="banner_inner_agileits">
		<div class="container">
			<nav class="navbar navbar-default">
				<div class="navbar-header navbar-left">
					<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
						<span class="sr-only">Toggle navigation</span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</button>
					<h1><a class="navbar-brand" href="#"><span>Ac</span>Complaint And Service</a></h1>
				</div>
				<!-- Collect the nav links, forms, and other content for toggling -->
				
				<div class="collapse navbar-collapse navbar-right" id="bs-example-navbar-collapse-1">
					<nav class="menu--puck">
						<ul class="menu__list">
							<li class="menu__item "><a href="customer_home.php" class="menu__link">Home</a></li>
							<li class="menu__item "><a href="customer_view_products.php" class="menu__link">View Products</a></li>
							<li class="menu__item"><a href="customer_serivce_request.php" class="menu__link">Service Request</a></li>
							<li class="menu__item  menu__item--current "><a href="customer_request_status.php" class="menu__link">Request Status</a></li>
							<li class="menu__item "><a href="logout.php" class="menu__link">Logout</a></li>
						</ul>
					</nav>

				</div>
				<div class="clearfix"></div>
			</nav>
			<div class="w3layouts_banner_info_inner">
				<h2>Admin</h2>
				<p>&nbsp;</p>
			</div>
		</div>
	</div>
	
	<p>
	  <!-- //banner -->
</p>
	<form name="form1" method="post" action="">
	  <h1 align="center">&nbsp;</h1>
	  <h1 align="center">Payment</h1>
	  <p align="center">&nbsp;</p>
	  <table width="373" height="318" border="0" align="center">
        <tr>
          <td>UserName</td>
          <td><?php echo $uname;?></td>
        </tr>
        <tr>
          <td>Holder Name </td>
          <td><input name="holder_name" type="text" id="accno" required></td>
        </tr>
        <tr>
          <td>Account No </td>
          <td><label>
            <input name="cardno" type="text" id="cardno">
          </label></td>
        </tr>
        <tr>
          <td>CVV No </td>
          <td><label>
            <input name="cvvno" type="text" id="cvvno">
          </label></td>
        </tr>
        <tr>
          <td>Valid Date </td>
          <td><label>
            <input name="vdate" type="date" id="vdate" required>
          </label></td>
        </tr>
        <tr>
          <td>&nbsp;</td>
          <td><label>
            <input name="btn" type="submit" id="btn" value="Payment" onClick="return booking_details()">
          </label></td>
        </tr>
      </table>
	  <p>&nbsp;</p>
	  
      
      <p>&nbsp;</p>
      <p>&nbsp;</p>
	</form>
	<p>
	  <!-- pop-up-box -->
    </p>
	
	<!-- //pop-up-box -->
	<!-- banner-bottom -->
	
	<!-- /services -->
	
	<!-- //services -->
	
	<!-- //feedback -->
	<!-- footer -->
	<div class="footer">
		<div class="container">
			
			
			
			
		</div>
	</div>
	<div class="agileinfo_copy_right">
		<div class="container">
			<div class="agileinfo_copy_right_left">
				<p>©  All rights reserved | Design by <a href="#">Admin</a></p>
			</div>
			<div class="agileinfo_copy_right_right">
				
				</ul>
			</div>
			<div class="clearfix"> </div>
		</div>
	</div>
	<!-- //footer -->


	<!-- js -->
	<script type="text/javascript" src="js/jquery-2.1.4.min.js"></script>
	<!-- //js -->
	<!-- password-script -->
	<script type="text/javascript">
		window.onload = function () {
			document.getElementById("password1").onchange = validatePassword;
			document.getElementById("password2").onchange = validatePassword;
		}

		function validatePassword() {
			var pass2 = document.getElementById("password2").value;
			var pass1 = document.getElementById("password1").value;
			if (pass1 != pass2)
				document.getElementById("password2").setCustomValidity("Passwords Don't Match");
			else
				document.getElementById("password2").setCustomValidity('');
			//empty string means no validation error
		}
	</script>
	<!-- //password-script -->

	<script type="text/javascript">
		$(function () {
			$("#bars li .bar").each(function (key, bar) {
				var percentage = $(this).data('percentage');

				$(this).animate({
					'height': percentage + '%'
				}, 1000);
			})
		})
	</script>
	<script src="js/classie.js"></script>
	<script src="js/clipboard.min.js"></script>
	<script>
		(function () {
			[].slice.call(document.querySelectorAll('.menu')).forEach(function (menu) {
				var menuItems = menu.querySelectorAll('.menu__link'),
					setCurrent = function (ev) {
						ev.preventDefault();

						var item = ev.target.parentNode; // li

						// return if already current
						if (classie.has(item, 'menu__item--current')) {
							return false;
						}
						// remove current
						classie.remove(menu.querySelector('.menu__item--current'), 'menu__item--current');
						// set current
						classie.add(item, 'menu__item--current');
					};

				[].slice.call(menuItems).forEach(function (el) {
					el.addEventListener('click', setCurrent);
				});
			});

			[].slice.call(document.querySelectorAll('.link-copy')).forEach(function (link) {
				link.setAttribute('data-clipboard-text', location.protocol + '//' + location.host + location.pathname + '#' +
					link.parentNode.id);
				new Clipboard(link);
				link.addEventListener('click', function () {
					classie.add(link, 'link-copy--animate');
					setTimeout(function () {
						classie.remove(link, 'link-copy--animate');
					}, 300);
				});
			});
		})(window);
	</script>
	<script src="js/jquery.magnific-popup.js" type="text/javascript"></script>
	<script>
		$(document).ready(function () {
			$('.popup-with-zoom-anim').magnificPopup({
				type: 'inline',
				fixedContentPos: false,
				fixedBgPos: true,
				overflowY: 'auto',
				closeBtnInside: true,
				preloader: false,
				midClick: true,
				removalDelay: 300,
				mainClass: 'my-mfp-zoom-in'
			});

		});
	</script>
	<!-- odometer-script -->
	<script src="js/odometer.js"></script>
	<script>
		window.odometerOptions = {
			format: '(ddd).dd'
		};
	</script>
	<script>
		setTimeout(function () {
			jQuery('#w3l_stats1').html(25);
		}, 1500);
	</script>
	<script>
		setTimeout(function () {
			jQuery('#w3l_stats2').html(330);
		}, 1500);
	</script>
	<script>
		setTimeout(function () {
			jQuery('#w3l_stats3').html(542);
		}, 1500);
	</script>
	<!-- //odometer-script -->
	<!-- flexisel -->
	<script type="text/javascript" src="js/jquery.flexisel.js"></script>
	<script type="text/javascript">
		$(window).load(function () {
			$("#flexiselDemo1").flexisel({
				visibleItems: 4,
				animationSpeed: 1000,
				autoPlay: true,
				autoPlaySpeed: 3000,
				pauseOnHover: true,
				enableResponsiveBreakpoints: true,
				responsiveBreakpoints: {
					portrait: {
						changePoint: 480,
						visibleItems: 1
					},
					landscape: {
						changePoint: 640,
						visibleItems: 2
					},
					tablet: {
						changePoint: 768,
						visibleItems: 3
					}
				}
			});

		});
	</script>
	<!-- //flexisel -->
	<!-- start-smoth-scrolling -->
	<script type="text/javascript" src="js/move-top.js"></script>
	<script type="text/javascript" src="js/easing.js"></script>
	<script type="text/javascript">
		jQuery(document).ready(function ($) {
			$(".scroll").click(function (event) {
				event.preventDefault();
				$('html,body').animate({
					scrollTop: $(this.hash).offset().top
				}, 1000);
			});
		});
	</script>
	<!-- start-smoth-scrolling -->
	<!-- carousel -->
	<script src="js/owl.carousel.js"></script>
	<script>
		$(document).ready(function () {
			$("#owl-demo").owlCarousel({
				items: 3,
				itemsDesktop: [768, 2],
				itemsDesktopSmall: [414, 1],
				lazyLoad: true,
				autoPlay: true,
				navigation: true,

				navigationText: false,
				pagination: true,

			});

		});
	</script>
	<!-- //carousel -->



	<!-- here stars scrolling icon -->
	<script type="text/javascript">
		$(document).ready(function () {
			/*
				var defaults = {
				containerID: 'toTop', // fading element id
				containerHoverID: 'toTopHover', // fading element hover id
				scrollSpeed: 1200,
				easingType: 'linear' 
				};
			*/

			$().UItoTop({
				easingType: 'easeOutQuart'
			});

		});
	</script>
	<!-- //here ends scrolling icon -->
	<!-- for bootstrap working -->
	<script src="js/bootstrap.js"></script>
	<!-- //for bootstrap working -->
</body>

</html>