		<?php
			error_reporting(0);
			session_start();
			//echo $_SESSION['admintag'];
		?>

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
					<a href="<?= base_url() ?>appdb">
					<i class="icon-home"></i> 
					<span class="title">Dashboard</span>
					<span class="selected"></span>
					</a>
				</li>
				<!---- END OF DASHBOARD ---->

				<!---- APPLICATION ---->
				<li class="last ">
					<a href="<?= base_url() ?>appfrm">
					<i class="icon-book"></i> 
					<span class="title">Application Form</span>
					</a>					
				</li>
				<!---- END OF APPLICATION ---->

				<!---- APPLICATION ---->
				<!--
				<li class="last ">
					<a href="javascript:void(0)">
					<i class="icon-th"></i> 
					<span class="title">Print My CV</span>
					</a>					
				</li>
				-->
				<!---- END OF APPLICATION ---->

				<li class="last ">
					<a href="<?= base_url() ?>applogout">
					<i class="icon-key"></i> 
					<span class="title">Log Out</span>
					</a>					
				</li>

			</ul>
			<!-- END SIDEBAR MENU -->
		</div>
		<!-- END SIDEBAR -->