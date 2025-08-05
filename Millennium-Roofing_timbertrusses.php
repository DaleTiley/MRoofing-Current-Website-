<!DOCTYPE html>
 <?PHP
$a=rand(1, 5);
$b=rand(1, 5);

$fromAd = $_GET['ad'];
if ($fromAd == "f") {$fromAd = "Facebook";}
if ($fromAd == "g") {$fromAd = "Google";}
?>

<html>
<head>
<title> Millennium Roofing - Quality Pine Roof Truss Design and Manufacture </title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" CONTENT="We Design and Manufacture Trusses for Residential and Commercial Roofing.">
<meta name="keywords" content="Roof Design, Truss Manufacturing, Prefabricated Roof Trusses, Timber Roofs, Timber trusses, Roof manufacturers, Laminated Timber Beams, Custom Roof Trusses">
<link rel='stylesheet' id='googlefonts-css'  href='https://fonts.googleapis.com/css?family=Work+Sans%3A300%2C400%2C600%2C700&#038;ver=4.8.7' type='text/css' media='all' />
<link rel='stylesheet' id='sage/css-css'  href='https://www.mroofing.co.za/wp-content/themes/ca_labs/dist/styles/main.css' type='text/css' media='all' />
<style>
.main {width:98%; margin: 0 auto;}

.tick { color:#ec9413; }

/* Full-width input fields */
input[type=text], input[type=password], input[type=email], input[type=tel], textarea, select {
    width: 100%;
    padding: 10px 10px;
    margin: 0;
    display: block;
    border: 1px solid #ccc;
	border-radius: 8px;
    box-sizing: border-box;
}


/* Set a style for all buttons */
input[type=submit] {
    background-color: #ec9413;
    color: white;
    padding: 10px 20px;
    margin: 8px 0;
    border: 0;
	border-radius:18px;
    cursor: pointer;
	text-transform: uppercase;
	font-size:16px;
   }

 	/* Medium devices (landscape tablets, 768px and up) */
@media only screen and (max-width: 768px) {
    
	
	/* Force table to not be like tables anymore */
	table, thead, tbody, th, td, tr { 
		display: block; 
	}
	
	/* Hide table headers (but not display: none;, for accessibility) */
	thead tr { 
		position: absolute;
		top: -9999px;
		left: -9999px;
	}
	
	tr {}
	
	td { 
		/* Behave  like a "row" */
		width:98%;
		border: none;
		position: relative;
		padding:10px;
		 
	}
	
	td:before { 
		/* Now like a table header */
		position: absolute;
		/* Top/left values mimic padding */
		top: 6px;
		left: 6px;
		width: 45%; 
		padding-right: 10px; 
		white-space: nowrap;
	}


	}
</style>	
<!-- Global site tag (gtag.js) - Google Ads: 786512683 -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-786512683"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-786512683');
</script>

</head>

<body>
<br>
<table  width=100% ><tr>
<td width=5% style="background:#ec9413;"></td>
<td width=180 align=center><a href="http://millenniumroofing.co.za"><img src="logo_250.png" height=100 title="Millennium Roofing" > </a></td>
<td bgcolor=#ec9413 align=center ></td>
</td></tr></table>
<br/>
<div class="main">
<table align=center width=100% cellpadding=20 ><tr>
<td valign=top width=48%><p align=center>
<img src="millennium-roofing001.jpg" width="100%" >
<p>
<img src="millennium-roofing002.jpg" width="100%" >
<p>
<img src="http://www.mroofing.co.za/wp-content/uploads/2018/03/MF_Services_PineRoof.jpg" width="100%" >
<p>
<img src="millennium-roofing005.jpg" width="100%" >
</td><td valign=top width=52%>
 <h2> Prefabricated Roof Trusses for a Perfect Fit </h2>
  <br/><p> We Design and Manufacture Trusses for Residential and Commercial Roofing. 
 <br><p> We provide detailed truss layouts with every truss delivery for ease of erection.
<!--<p>
We are able to produce 3D roof designs to give you a clear understanding of what your roof will look like once complete. 
-->
<br/><br/>

<h3>Get a FREE No-Obligation Cost Estimate</h3>

 Leave your contact details and we will phone you or contact Pieter on 082 554 4862.

<br/><br/>
<form id="aForm" METHOD="POST" ACTION="mailtoMil.php" id="aForm" name="aForm" autocomplete=off>
<!--<input type="hidden"  name="area" value="Andeon Development " >-->
<input type="hidden"  name="fromAd" value="<?php echo $fromAd; ?>" >

<input style="font-size:18px" type="text" placeholder="Name" name="client" value="">
<br/>
<input style="font-size:18px"  type="text" placeholder="Phone Number" name="phone" value="">
<br/>
<input style="font-size:18px"  type="text" placeholder="Email" name="email" value="">
<br/>
<input style="font-size:18px"  type="text" placeholder="Message" name="blabla" value="">
<br/>
 Are you human? <?PHP echo $a." + ".$b." = "; ?><input type="text" name="ab" style="display: inline; width:8%; padding: 8px;" > 
<input type="hidden" value="<?PHP echo $a; ?>" name="a" >
<input type="hidden" value="<?PHP echo $b; ?>" name="b" >

<br/><input type="submit"  value="Please contact me ">
<span><?PHP echo $existsError; ?></span>

<br><br><div><b> We deliver in Gauteng, North West, Limpopo and Mpumalanga </b></div>

 </td></tr></table>
<table align=center width=100% cellpadding=20 ><tr>
<td valign=top width=100%> 

<h4> Quality Pine Roof Truss Design and Manufacture  </h4>
<br/>
<p> We are a proud member of ITC-SA. Our production facilities are audited annually by the ITC to ensure that we adhere to the highest quality standards. We are able to facilitate and provide our clients with an ITC A19 Engineers Certificate. 

<p>We also do Roof construction. Our Installations include Flashings, Fascias & Barge Boards.

<table align=center width=100% ><tr>
<td> 

<ul class="ticked"><h4> Our Services</h4>
<li> <span class="tick">&#x2714 </span> Roof Truss Designs</li>
<li> <span class="tick">&#x2714 </span> Roof Covering</li>
<li> <span class="tick">&#x2714 </span> Ultra Span</li>
<li> <span class="tick">&#x2714 </span> Millennium Construction</li>
</ul>
</td><td>

<ul class="ticked"><h4> Our Strengths</h4>
<li> <span class="tick">&#x2714 </span> Free No-Obligation Cost Estimates</li>
<li> <span class="tick">&#x2714 </span> Specialised Advice</li>
<li> <span class="tick">&#x2714 </span> High Quality Workmanship</li>
<li> <span class="tick">&#x2714 </span> Tailormade Designs</li>

</ul>
</td></tr></table>

</td></tr></table>
<br><p align=center>
</div>

<br>
<table  width=100% height=50><tr>
<td> <footer style="background: #ec9413;">
  <div class="content-info" style="padding:20px; ">
  <div class="container">
    <section class="widget text-2 widget_text col-sm-5"><div class="textwidget"><img src="http://www.mroofing.co.za/wp-content/uploads/2018/03/footer_logo.png" />
</div>
		</section>
		<section class="widget text-4 widget_text col-sm-7"><br/><div class="textwidget"><p>Corner of Welthagen &amp; Miechaelson Street, Warehouse no. 30, Hermanstad, Pretoria</p>
<p><a style="color: white"  href="tel:+27(0)123773553">+27(0)12 377 3553</a> | <a style="color: white" href="mailto:info@mroofing.co.za">info@mroofing.co.za</a></p>
</div>
		</section>  </div>
  </div>
  
</footer>
</td></tr></table>

</body>

</html>