		<div class="navbar-inner">
			<div class="container-fluid">
				<!-- BEGIN LOGO -->
				<a class="brand" href="javascript:void(0)" style="padding-right: 13%;">
				<img src="<?php echo base_url().'assets/img/logo.png'; ?>" alt="logo" />
				</a>
				<!-- END LOGO -->
				<!-- BEGIN HORIZANTAL MENU -->
				<div class="navbar hor-menu hidden-phone hidden-tablet">
					<div class="navbar-inner">
						<ul class="nav">
							<li class="visible-phone visible-tablet">
								<!-- BEGIN RESPONSIVE QUICK SEARCH FORM -->
								<form class="sidebar-search">
									<div class="input-box">
										<a href="javascript:;" class="remove"></a>
										<input type="text" placeholder="Search..." />            
										<input type="button" class="submit" value=" " />
									</div>
								</form>
								<!-- END RESPONSIVE QUICK SEARCH FORM -->
							</li>
							<li>
								<a href="<?php echo site_url('exammanager/sysdashboard'); ?>">Dashboard</a>
							</li>
							<!--
							<li>
								<a href="<?php echo site_url('exammanager/subject'); ?>">Subjects</a>
							</li>
							-->							
							<li  class="active">
								<a data-toggle="dropdown" class="dropdown-toggle" href="javascript:;">
								<span class="selected"></span>
								Layouts
								<span class="arrow"></span>     
								</a>
								<ul class="dropdown-menu">						
									<li class="active">
										<a href="<?php echo site_url('exammanager/subject'); ?>">
										Load Registered Subjects           </a>
									</li>
									<li >
										<a href="<?php echo site_url('exammanager/setupquestion1'); ?>">
										Enter Multiple Choice Questions    </a>
									</li>
									<li>
										<a href="<?php echo site_url('exammanager/questionedit1'); ?>">
										Edit Multiple Choice Questions      </a>
									</li>
								</ul>
								<b class="caret-out"></b>                        
							</li>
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
						<span class="username">Welcome, <?php echo $_SESSION['username']; ?></span>
						<i class="icon-angle-down"></i>
						</a>
						<ul class="dropdown-menu">
							<li><a href="<?php echo site_url('exammanager/adminlogout'); ?>"><i class="icon-key"></i> Log Out</a></li>
						</ul>
					</li>
					<!-- END USER LOGIN DROPDOWN -->
					<!-- END USER LOGIN DROPDOWN -->
				</ul>
				<!-- END TOP NAVIGATION MENU --> 
			</div>
		</div>