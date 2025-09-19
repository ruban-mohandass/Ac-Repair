
<?php
extract($_POST);
session_start(); 
include("dbconnect.php");
$name=$_SESSION['name'];
 $id=$_SESSION['id'];
 
 
 

$name=$_SESSION['name'];
$uname=$_SESSION['uname'];
 
date_default_timezone_set('Asia/Kolkata');
$date = date('d-m-y h:i:s');
$date;

$cate=$_REQUEST['cate'];
$bid=$_REQUEST['bid'];
$search=$_REQUEST['search'];
$qr="select * from   add_products where id='$bid'";
$result = $conn->query($qr);
$row1 = $result->fetch_assoc();

$sname=$row1['product_name'];
$cate=$row1['brand'];
$amount=$row1['amount'];
$qy=$row1['quantity'];


if(isset($_POST['btn'])) 
{ 
$quanty=$_REQUEST['qunty'];
$at=$_REQUEST['total'];
$amount_total=$at+$gst;
$cardno=$_REQUEST['cardno'];
$cvvno=$_REQUEST['cvvno'];
$vdate=$_REQUEST['vdate'];
$hname=$_REQUEST['hname'];

$q=$qy-$quanty;
 
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
$qrys1="select id from  user_purchase ORDER BY id ASC";
$result = $conn->query($qrys1);
$sid=0;
 while($row = $result->fetch_assoc())
 {
 $sid=$row['id'];
 }
$id=$sid+1; 
$rdate=date("d-m-y");
  
  if($quanty<$qy)
  {
 $qrys1="insert into  user_purchase values($id,'$name','$cate','$sname','$bid','$quanty','$at','$date','0','$cardno','$cvvno','$vdate','$hname')";
  if ($conn->query($qrys1) === TRUE) {
  
  $update="update add_products set quantity='$q' where id='$bid'";
  if ($conn->query($update) === TRUE) {
  ?>					
	<script language="javascript">
	alert("User Products Purchase Successfully");
	window.location.href="customer_view_products.php";
	</script>
	<?php
 }
 }
 else
{
    
 ?>					
<script language="javascript">
alert("Registration Failed");
</script>
<?php
}
}
else
{
 ?>					
<script language="javascript">
alert("Low Quantity");
</script>
<?php
}
$conn->close();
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
.style10 {color: #000000}
-->
    </style>
		<script language="javascript">
            function buyer_register()
            {
              // alert("");
               
			
				
				if (document.form1.cardno.value == "")
                {
                    alert("Enter the cardno");
                    document.form1.cardno.focus();
                    return false;
                } 
                if (document.form1.cardno.value != "")
                {
                  var z = document.form1.cardno.value;
             if(!/^[0-9]+$/.test(z)){
   
        alert("enter 0-9 Cardno")
       document.form1.cardno.focus();
        return false;
        }   
                }
                  
                      
               if (document.form1.cardno.value != "")
                {
                   var a=document.form1.cardno.value;
                   if(!(a.length ==12)) //i got a problem with this one i think
  {
  alert("Enter  12 characters  length");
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
   
        alert("enter 0-9 cvvno")
       document.form1.cvvno.focus();
        return false;
        }   
                }
                  
                      
               if (document.form1.cvvno.value != "")
                {
                   var a=document.form1.cvvno.value;
                   if(!(a.length ==3)) //i got a problem with this one i think
  {
  alert("Enter  3 characters  length");
    document.form1.cvvno.focus();

  return false;
  }
  
 
                }
				 		
				
				
				 if (document.form1.vdate.value == "")
                {
                    alert("Enter the Vaild date");
                    document.form1.vdate.focus();
                    return false;
                } 
               
               
               
                //finishMD();
                return true;
            }
        </script>
	
	<script>
    function get_value()
{
    var get_price=document.getElementById('amount').value;
	var quantity=document.getElementById('qunty').value;
    
	//alert(quantity);
    var tot_amount=get_price*quantity;
	//var tot=gst + tot_amount;
	

	document.getElementById('total').value=tot_amount; 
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
							<li class="menu__item  menu__item--current"><a href="customer_view_products.php" class="menu__link">View Products</a></li>
							<li class="menu__item"><a href="customer_serivce_request.php" class="menu__link">Service Request</a></li>
							<li class="menu__item "><a href="customer_request_status.php" class="menu__link">Request Status</a></li>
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
	  <h1 align="center">Buy Product </h1>
	  <p>&nbsp;</p>
	  
      
      <table width="406" height="478" border="0" align="center">
        <tr>
          <th scope="row"><span class="style10">Pid</span></th>
          <td><label><?php echo $bid;?></label></td>
        </tr>
        <tr>
          <th scope="row"><span class="style10">Product</span></th>
          <td><label><?php echo $sname;?></label></td>
        </tr>
        <tr>
          <th scope="row"><span class="style10">Brand</span></th>
          <td><label><?php echo $cate;?></label></td>
        </tr>
        <tr>
          <th scope="row"><span class="style10">Amount</span></th>
          <td><label>
            <input name="amount" type="text" id="amount" required readonly="" value="<?php echo $amount;?>">
          </label></td>
        </tr>
        <tr>
          <th scope="row"><span class="style10">Quantity</span></th>
          <td><label>
            <input name="qunty" type="text" id="qunty" onChange="get_value()">
          </label></td>
        </tr>

        <tr>
          <th scope="row"><span class="style10">Total Amount </span></th>
          <td><label>
            <input name="total" type="text" id="total" required readonly="">
          </label></td>
        </tr>
        <tr>
          <th scope="row"><span class="style10">Holder Name </span></th>
          <td><label>
            <input name="hname" type="text" id="hname" required>
          </label></td>
        </tr>
        <tr>
          <th scope="row"><span class="style10">CardNo</span></th>
          <td><label>
            <input name="cardno" type="text" id="cardno" required>
          </label></td>
        </tr>
        <tr>
          <th scope="row"><span class="style10">Cvvno</span></th>
          <td><label>
            <input name="cvvno" type="text" id="cvvno" required>
          </label></td>
        </tr>
        <tr>
          <th scope="row"><span class="style10">Vaild date</span></th>
          <td><label>
            <input name="vdate" type="date" id="vdate" required>
          </label></td>
        </tr>
        <tr>
          <th scope="row">&nbsp;</th>
          <td><label>
            <input name="btn" type="submit" id="btn" value="Buy" onClick="return buyer_register()">
          </label></td>
        </tr>
      </table>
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