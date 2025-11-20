		<!-- BEGIN SIDEBAR -->
		<div class="page-sidebar nav-collapse collapse">
			<!-- BEGIN SIDEBAR MENU -->        
			<ul class="page-sidebar-menu">
				<li>
					<!-- BEGIN SIDEBAR TOGGLER BUTTON -->
					<div class="sidebar-toggler hidden-phone"></div>
					<!-- BEGIN SIDEBAR TOGGLER BUTTON -->
				</li>
				<li>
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

				<!---- DASHBOARD ---->
				<li class="start active">
					<a href="<?= base_url() ?>ddashboard">
					<i class="icon-home"></i> 
					<span class="title">Dashboard</span>
					<span class="selected"></span>
					</a>
				</li>
				<!---- END OF DASHBOARD ---->

				<!---- Meeting Matters---->
				<li >
					<a href="javascript:;">
					<i class="icon-briefcase"></i> 
					<span class="title">Meeting Matters</span>
					<span class="arrow "></span>
					</a>
					<ul class="sub-menu">
						<li>
							<a href="<?= base_url() ?>adminmm">Setup Meeting</a>
						</li>
						<li >
							<a href="<?= base_url() ?>adminmagd">Add Agenda Items</a>
						</li>
						<li >
							<a href="<?= base_url() ?>adminmagditem">Add Sub Agenda Items</a>
						</li>						
					</ul>
				</li>
				<!---- END OF UTILITIES--->

				<!---- UTILITIES ---->
				<li >
					<a href="javascript:;">
					<i class="icon-file-text"></i> 
					<span class="title">Utilities</span>
					<span class="arrow "></span>
					</a>
					<ul class="sub-menu">
						<li >
							<a href="<?= base_url() ?>adminpwdupdate">Password Update</a>
						</li>
					</ul>
				</li>
				<!---- END OF UTILITIES--->

				<!---- LOGOUT--->
				<li class="last ">
					<a href="<?= base_url() ?>dlogout">
					<i class="icon-key"></i> 
					<span class="title">Log Out</span>
					</a>					
				</li>
				<!---- END OF LOGOUT--->


			</ul>
			<!-- END SIDEBAR MENU -->
		</div>
		<!-- END SIDEBAR -->