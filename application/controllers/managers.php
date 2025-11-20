<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

	error_reporting(0);
	session_start();

	class Managers extends CI_Controller {
		var $data  	= 	array();
		var $csrf  	= 	array();
		var $token;
		# This is a constructor
		# ---------------------
		public function __construct(){
			parent::__construct();
			$_SESSION['admincat']	=	3;
			require_once('systemgenerics.php');
			$this->load->model('managermodel','manage');
			$this->load->helper(array('form', 'url'));
			$this->load->library('form_validation');				
			$this->csrf['name'] =	$this->security->get_csrf_token_name();
			$this->csrf['hash'] =	$this->security->get_csrf_hash();	
			$this->token 		=	$this->security->get_csrf_hash();
		}
		# -----------------
		# CALLING OF VIEWS
		# -----------------
		public function index(){	
			$this->sysmanagerlogin();
		}
		# ---------------------------------------------
		# This function calls the admin login interface
		# ---------------------------------------------
		public function sysmanagerlogin(){
			$_SESSION['managername']		=	"";
			$_SESSION['manageraccess']		=	"AD";
			$this->data['csrf']  			= 	$this->csrf;
			$this->data['transcript']  		= 	$this->load->view('links/managerjs.php', '', TRUE);
			$this->load->view('manager/login.php', $this->data);				
		}
		# ------------------------------------------------ 
		# SECTION FOR CALLING BASIC TRANSACTION INTERFACES
		#------------------------------------------------- 
		public function sysmanagerdashboard(){
			if (isset($_SESSION['manageraccess']) && $_SESSION['manageraccess']=='AG'){
				$this->data['csrf']  			= 	$this->csrf;
				$this->data['transcript']  		= 	$this->load->view('links/managerjs.php', '', TRUE);
				$this->load->view('manager/dashboard', $this->data);
			}else{
				redirect('sysmanager');	
			}
		}
		public function sysmanageraddupdatedivisions(){
			if (isset($_SESSION['manageraccess']) && $_SESSION['manageraccess']=='AG'){
				$this->data['csrf']  			= 	$this->csrf;
				$this->data['transcript']  		= 	$this->load->view('links/managerjs.php', '', TRUE);
				$this->load->view('manager/managedivisions', $this->data);
			}else{
				redirect('sysmanager');	
			}			
		}
		public function sysmanagerpasswordupdate(){
			if (isset($_SESSION['manageraccess']) && $_SESSION['manageraccess']=='AG'){
				$this->data['username']			=	$_SESSION['managername'];
				$this->data['csrf']  			= 	$this->csrf;
				$this->data['transcript']  		= 	$this->load->view('links/managerjs.php', '', TRUE);
				$this->load->view('manager/updatepassword', $this->data);
			}else{
				redirect('sysmanager');	
			}			
		}
		# ----------------------
		# TRANSACTION WITH MODEL
		#-----------------------
		public function sysmanagerauthenticator(){
			$result = $this->manage->sysmanagerauthenticator();
			echo $result;
		}
		public function sysmanageraudivision(){
			$result = $this->manage->sysmanageraudivision();
			echo $result;
		}
		public function sysmanagerpasswordchange(){
			$result = $this->manage->sysmanagerpasswordchange();
			echo $result;
		}
		# -------------------------------------
		# Fetching Single Record from the table
		# -------------------------------------		
		public function sysmanagerfetchdivision(){
			$result = $this->manage->sysmanagerfetchdivision();
			echo $result;
		}	
		# -----------------------------
		# FETCH RECORDS INTO DATA TABLE
		#------------------------------		
		public function sysmanagerfetchdivisiondt(){
			$result = $this->manage->sysmanagerfetchdivisiondt();
			echo $result;			
		}	
		# -------------------------------
		# DELETE SINGLE RECORD FROM TABLE
		#--------------------------------
		public function sysmanagerdeletedivision(){
			$result = $this->manage->sysmanagerdeletedivision();
			echo $result;
		}
		#--------------- 
		# LOGOUT SECTION
		# -------------- 
		function logout(){	
			$_SESSION['manageraccess']="";		
			$_SESSION['manageraccess']="AD";
			$this->session->sess_destroy();		
			redirect('sysmanager');				
		}
	}
	# End of Class

	/* End of file welcome.php */
	/* Location: ./application/controllers/welcome.php */
?>