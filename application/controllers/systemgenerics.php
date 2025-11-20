<?php
	$this->data['metacontentauthor'] 	= $this->load->view('sitebasics/metacontent_author.php', '', TRUE);
	$this->data['footer']           	= $this->load->view('sitebasics/footer.php', '', TRUE);
	$this->data['footer_login']     	= $this->load->view('sitebasics/footer_login.php', '', TRUE);
	$this->data['dependenciescss']  	= $this->load->view('sitebasics/dependencies_css.php', '', TRUE);
	$this->data['dependenciesjs']   	= $this->load->view('sitebasics/dependencies_js.php', '', TRUE);
	$this->data['header']           	= $this->load->view('sitebasics/header.php', '', TRUE);
	$this->data['appheader']           	= $this->load->view('sitebasics/appheader.php', '', TRUE);
	$this->data['managersidebar']       = $this->load->view('sitebasics/managersidebar.php', '', TRUE);
	$this->data['adminsidebar']        	= $this->load->view('sitebasics/adminsidebar.php', '', TRUE);
	$this->data['appsidebar']        	= $this->load->view('sitebasics/appsidebar.php', '', TRUE);
	$this->data['dsidebar']          	= $this->load->view('sitebasics/dsidebar.php', '', TRUE);
	$this->data['stylecustomizer']  	= $this->load->view('sitebasics/stylecustomizer.php', '', TRUE);
	$this->data['portletconfig']    	= $this->load->view('sitebasics/portletconfig.php', '', TRUE);
	$this->data['dialogs']           	= $this->load->view('sitebasics/dialogs.php', '', TRUE);
	$this->data['editcode']          	= $this->load->view('sitebasics/editcode.php', '', TRUE);
	$this->data['dependenciesxcss']   	= $this->load->view('sitebasics/dependenciesx_css.php', '', TRUE);
	$this->data['dependenciesxjs']    	= $this->load->view('sitebasics/dependenciesx_js.php', '', TRUE);
	$this->data['tbldependeciescss']   	= $this->load->view('sitebasics/tbldependecies_css.php', '', TRUE);
	$this->data['breadcrumb']   		= $this->load->view('sitebasics/breadcrumb.php', '', TRUE);
?>