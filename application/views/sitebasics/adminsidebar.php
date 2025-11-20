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
				</li>
				<li class="last">
					<a href="<?= base_url() ?>loadapps">
					<i class="icon-gift"></i> 
					<span class="title">All Applicants</span>
					</a>					
				</li>

				<li class="last ">
					<a href="<?= base_url() ?>regimeview">
					<i class="icon-gift"></i> 
					<span class="title">Regimes</span>
					</a>					
				</li>
				<li class="last ">
					<a href="<?= base_url() ?>establishedpositionsview">
					<i class="icon-gift"></i> 
					<span class="title">Established Positions</span>
					</a>					
				</li>

				<li class="last">
					<a href="<?= base_url() ?>loadfinalizedapps">
					<i class="icon-gift"></i> 
					<span class="title">Finalized Applicants</span>
					</a>					
				</li>
				<li class="last">
					<a href="<?= base_url() ?>loadpsm">
					<i class="icon-gift"></i> 
					<span class="title">Advertised Positions</span>
					</a>					
				</li>
				<li class="last">
					<a href="<?= base_url() ?>loadlestp">
					<i class="icon-gift"></i> 
					<span class="title">Position Requirement</span>
					</a>					
				</li>
				<!-- <li class="last">
					<a href="<?= base_url() ?>loadlestp">
					<i class="icon-gift"></i> 
					<span class="title">Established Positions</span>
					</a>					
				</li> -->
				<li class="last">
					<a href="<?= base_url() ?>manlogout">
					<i class="icon-key"></i> 
					<span class="title">Log Out</span>
					</a>					
				</li>
			</ul>
			<!-- END SIDEBAR MENU -->
		</div>
		<!-- END SIDEBAR -->