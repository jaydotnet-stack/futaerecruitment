		<?php
			error_reporting(0);
			session_start();
		?>
		<div class="navbar-inner">
			<div class="container-fluid">
				<!-- BEGIN LOGO -->
				<a class="brand" href="javascript:void(0)" style="padding-right: 2%;">
				<img src="<?php echo base_url().'assets/img/logo.png'; ?>" alt="logo" />
				</a>
				<!-- END LOGO -->
				<!-- BEGIN HORIZANTAL MENU -->
				<div class="navbar hor-menu hidden-phone hidden-tablet">
					<div class="navbar-inner">
						<ul class="nav">
							<span style="color:white; "><h4><b>UNIMED eSenate/eMeeting Manager</b></h4></span>
						</ul>
					</div>
				</div>
				<!-- END HORIZANTAL MENU -->
				<!-- BEGIN RESPONSIVE MENU TOGGLER -->
				<a href="javascript:;" class="btn-navbar collapsed" data-toggle="collapse" data-target=".nav-collapse">
				<img src="<?php echo base_url().'assets/img/menu-toggler.png'; ?>" alt="" />
				</a>          
				<!-- END RESPONSIVE MENU TOGGLER -->            
				<!-- BEGIN TOP NAVIGATION MENU -->              
				<ul class="nav pull-right">
					<!-- BEGIN USER LOGIN DROPDOWN -->
					<li class="dropdown user">
						<a href="#" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
						<img src="<?php echo base_url() . 'assets/img/deluxepro.png'; ?>" alt="" width="35px" height="35px"/>
						<?php if($_SESSION['senatorref']==1){ ?>
							<span class="username">Welcome <?php echo $_SESSION['senatorname']; ?></span>
						<?php } elseif ($_SESSION['senatorref']==3) { ?>
							<span class="username">Welcome <?php echo $_SESSION['accessname']; ?></span>
						<?php } ?>
						<i class="icon-angle-down"></i>
						</a>
						<ul class="dropdown-menu">							
							<?php if($_SESSION['senatorref']==1){ ?>
								<li><a href="<?= base_url() ?>senatormeet"><i class="icon-file-text"></i> Refresh</a></li>
								<li><a href="javascript:void(0)" id="lnkvote"><i class="icon-legal"></i> Vote</a></li>
								<li><a href="<?= base_url() ?>senatorexit"><i class="icon-key"></i> Log Out</a></li>
							<?php } elseif ($_SESSION['senatorref']==3) { ?>
								<li><a href="<?= base_url() ?>divmeet"><i class="icon-file-text"></i> Refresh</a></li>
								<li><a href="<?= base_url() ?>divexit"><i class="icon-key"></i> Log Out</a></li>
							<?php } ?>
						</ul>
					</li>
					<!-- END USER LOGIN DROPDOWN -->
					<!-- END USER LOGIN DROPDOWN -->
				</ul>
				<!-- END TOP NAVIGATION MENU --> 
			</div>
		</div>