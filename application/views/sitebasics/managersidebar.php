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
					<a href="<?= base_url() ?>senadmindb">
					<i class="icon-home"></i> 
					<span class="title">Dashboard</span>
					<span class="selected"></span>
					</a>
				</li>
				<!---- END OF DASHBOARD ---->

				<!-- MANAGE MEETING -->
				<li>
					<a href="javascript:;">
					<i class="icon-gift"></i> 
					<span class="title">Transactions</span>
					<span class="arrow "></span>
					</a>
					<ul class="sub-menu">
						<li >
							<a href="<?= base_url() ?>sysaudivisions">Add/Update Divisions</a>
						</li>
					</ul>
				</li>
				<!-- END OF MANAGE MEETING -->

				<!---- UTILITIES ---->
				<li >
					<a href="javascript:;">
					<i class="icon-file-text"></i> 
					<span class="title">Utilities</span>
					<span class="arrow "></span>
					</a>
					<ul class="sub-menu">
						<li >
							<a href="<?= base_url() ?>smvpwdupdate">Password Update</a>
						</li>
					</ul>
				</li>
				<!---- END OF UTILITIES--->
				<!---- REPORTING--->
				<!--
				<li >
					<a href="javascript:;">
					<i class="icon-th"></i> 
					<span class="title">Reporting</span>
					<span class="arrow "></span>
					</a>
					<ul class="sub-menu">
						<li >
							<a href="<?= base_url() ?>esaadminrptsenators" target="_blank">Senate Members (I)</a>
						</li>
					</ul>
				</li>
				-->
				<!---- END OF REPORTING--->
				<li class="last ">
					<a href="<?= base_url() ?>sysmanlogout">
					<i class="icon-key"></i> 
					<span class="title">Log Out</span>
					</a>					
				</li>

			</ul>
			<!-- END SIDEBAR MENU -->
		</div>
		<!-- END SIDEBAR -->