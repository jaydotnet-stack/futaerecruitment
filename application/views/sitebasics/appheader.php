	<?php
		error_reporting(0);
		session_start();
		$namearr 	= explode("|", $_SESSION['appfullname']);
		$surname  	= $namearr[0];
		$othernames = $namearr[1];					
		$fullname 	= $surname. " ".$othernames;
	?>

	<!-- BEGIN HEADER -->   
	<div class="header navbar navbar-inverse navbar-fixed-top" style="background-color: #C0C0C0;">
		<!-- BEGIN TOP NAVIGATION BAR -->
		<div class="navbar-inner">
			<div class="container-fluid">
				<!-- BEGIN LOGO -->
				<a class="brand" href="#">
				<img src="<?php echo base_url().'assets/img/logo.png'; ?>" alt="logo" />
				</a>
				<!-- END LOGO -->
				<!-- BEGIN RESPONSIVE MENU TOGGLER -->
				<a href="javascript:;" class="btn-navbar collapsed" data-toggle="collapse" data-target=".nav-collapse">
				<img src="<?php echo base_url().'assets/img/menu-toggler.png'; ?>" alt="" />
				</a>          
				<!-- END RESPONSIVE MENU TOGGLER -->            
				<!-- BEGIN TOP NAVIGATION MENU -->              
				<ul class="nav pull-right">
					<li class="dropdown user">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
						<img src="<?php echo base_url() . 'assets/img/deluxepro.png'; ?>" alt="" width="35px" height="35px"/>
						<span class="username">Welcome, <?= $fullname ?></span>
						<i class="icon-angle-down"></i>
						</a>
						<ul class="dropdown-menu">
							<li><a href="<?= base_url() ?>applogout"><i class="icon-key"></i> Log Out</a></li>
						</ul>
					</li>
					<!-- END USER LOGIN DROPDOWN -->
					<!-- END USER LOGIN DROPDOWN -->
				</ul>
				<!-- END TOP NAVIGATION MENU --> 
			</div>
		</div>
		<!-- END TOP NAVIGATION BAR -->
	</div>
	<!-- END HEADER -->
	